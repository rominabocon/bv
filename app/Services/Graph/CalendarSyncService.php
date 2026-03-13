<?php

namespace App\Services\Graph;

use App\Models\CalendarEvent;
use App\Models\Client as ClientModel;
use App\Models\TeamMember;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class CalendarSyncService
{
    private const BASE_URI = 'https://graph.microsoft.com/v1.0/';

    private ?array $allowedEmailCache = null;

    public function __construct(
        private readonly AzureAuthService $authService,
        private readonly ClientEmailMapper $clientEmailMapper,
        private readonly Client $client = new Client(['base_uri' => self::BASE_URI])
    ) {
    }

    public function syncEventsForMember(string $outlookUserId, Carbon $start, Carbon $end): int
    {
        $query = [
            'startDateTime' => $start->copy()->toIso8601String(),
            'endDateTime' => $end->copy()->toIso8601String(),
            '$select' => 'id,subject,start,end,organizer,attendees,recurrence',
            '$top' => 50,
        ];

        $url = "users/{$outlookUserId}/calendarView";
        $total = 0;
        $page = 0;

        do {
            $payload = $this->requestWithRetry('GET', $url, ['query' => $query]);

            if (!is_array($payload)) {
                throw new RuntimeException('Invalid response from Microsoft Graph API.');
            }

            $page++;
            $pageRows = [];

            foreach (($payload['value'] ?? []) as $event) {
                $attendees = $this->collectAttendees($event);
                $organizerEmail = Arr::get($event, 'organizer.emailAddress.address');
                $organizerId = $this->mapOrganizerId($organizerEmail);
                $clientId = $this->matchClientByAllowedEmail($attendees);

                if ($clientId === null) {
                    continue;
                }

                $startAt = Arr::get($event, 'start.dateTime');
                $endAt = Arr::get($event, 'end.dateTime');
                $duration = $this->calculateDuration($startAt, $endAt);

                $pageRows[] = [
                    'id' => (string) Str::uuid(),
                    'client_id' => $clientId,
                    'organizer_member_id' => $organizerId,
                    'title' => Arr::get($event, 'subject', ''),
                    'start_time' => $startAt,
                    'end_time' => $endAt,
                    'duration_minutes' => $duration,
                    'attendee_emails' => $attendees === [] ? '[]' : json_encode($attendees),
                    'is_recurring' => Arr::get($event, 'recurrence') !== null,
                    'has_follow_up_task' => false,
                    'outlook_event_id' => Arr::get($event, 'id', (string) Str::uuid()),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if ($pageRows !== []) {
                DB::table(CalendarEvent::query()->getModel()->getTable())
                    ->upsert(
                        $pageRows,
                        ['outlook_event_id'],
                        [
                            'client_id',
                            'organizer_member_id',
                            'title',
                            'start_time',
                            'end_time',
                            'duration_minutes',
                            'attendee_emails',
                            'is_recurring',
                            'has_follow_up_task',
                            'updated_at',
                        ]
                    );
            }

            $total += count($pageRows);
            $this->reportProgress("graph_calendar: user {$outlookUserId} page {$page} (+".count($pageRows).") total {$total}");

            $nextLink = $payload['@odata.nextLink'] ?? null;
            $url = $nextLink ?: null;
            $query = [];
        } while ($url);

        return $total;
    }

    public function syncAllMembers(Carbon $start, Carbon $end): int
    {
        $total = 0;

        $singleUser = (string) config('services.microsoft_graph.calendar_single_user', '');
        $membersQuery = TeamMember::query()
            ->where('is_active', true)
            ->whereNotNull('outlook_user_id');

        if ($singleUser !== '') {
            $membersQuery->where('outlook_user_id', $singleUser);
        }

        $members = $membersQuery->pluck('outlook_user_id');

        foreach ($members as $outlookUserId) {
            try {
                $total += $this->syncEventsForMember($outlookUserId, $start, $end);
            } catch (RuntimeException $exception) {
                Log::warning('Skipping calendar user after error.', [
                    'user' => $outlookUserId,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return $total;
    }

    /**
     * @return array<int, string>
     */
    private function collectAttendees(array $event): array
    {
        return collect(Arr::get($event, 'attendees', []))
            ->map(fn ($attendee) => Arr::get($attendee, 'emailAddress.address'))
            ->filter(fn ($email) => is_string($email) && $email !== '')
            ->map(fn (string $email) => strtolower($email))
            ->values()
            ->all();
    }

    private function mapOrganizerId(?string $email): ?string
    {
        if (!$email) {
            return null;
        }

        return TeamMember::query()
            ->where('email', $email)
            ->value('id');
    }

    private function calculateDuration(?string $startAt, ?string $endAt): int
    {
        if (!$startAt || !$endAt) {
            return 0;
        }

        $start = Carbon::parse($startAt);
        $end = Carbon::parse($endAt);

        return max($start->diffInMinutes($end), 0);
    }

    private function matchClientByAllowedEmail(array $emails): ?string
    {
        $allowed = $this->getAllowedEmails();
        if ($allowed === []) {
            return null;
        }

        $allowedLookup = array_flip($allowed);

        foreach ($emails as $email) {
            if (!is_string($email) || $email === '') {
                continue;
            }
            $normalized = mb_strtolower($email);
            if (!isset($allowedLookup[$normalized])) {
                continue;
            }
            return $this->findOrCreateClientByEmail($normalized)?->id;
        }

        return null;
    }

    private function findOrCreateClientByEmail(string $email): ?ClientModel
    {
        $client = ClientModel::query()
            ->whereRaw('lower(primary_email) = ?', [$email])
            ->first();

        if ($client) {
            return $client;
        }

        $domain = str_contains($email, '@') ? substr($email, strpos($email, '@') + 1) : '';

        return ClientModel::query()->create([
            'name' => $email,
            'primary_email' => $email,
            'email_domain' => $domain,
            'contract_hours' => 0,
            'monthly_rate' => 0,
            'is_active' => true,
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function getAllowedEmails(): array
    {
        if ($this->allowedEmailCache !== null) {
            return $this->allowedEmailCache;
        }

        $raw = (string) config('services.airtable.allowed_client_emails', '');
        if ($raw === '') {
            $this->allowedEmailCache = [];
            return [];
        }

        $normalizedRaw = str_replace(["\r", "\n"], ',', $raw);
        $values = array_filter(array_map('trim', str_getcsv($normalizedRaw)), fn (string $value) => $value !== '');
        $this->allowedEmailCache = array_values(array_map(fn (string $value) => mb_strtolower($value), $values));

        return $this->allowedEmailCache;
    }

    /**
     * @return array<string, mixed>
     */
    private function requestWithRetry(string $method, string $url, array $options, int $maxRetries = 3): array
    {
        $headers = array_merge($this->authService->getAuthHeaders(), [
            'Accept' => 'application/json',
        ]);

        $options['headers'] = array_merge($options['headers'] ?? [], $headers);

        $attempt = 0;

        do {
            try {
                $response = $this->client->request($method, $url, $options);
                $payload = json_decode((string) $response->getBody(), true);

                return is_array($payload) ? $payload : [];
            } catch (GuzzleException $exception) {
                $response = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;
                $status = $response?->getStatusCode();
                $body = $response ? (string) $response->getBody() : '';

                if ($status !== null) {
                    Log::warning('Microsoft Graph calendar request failed.', [
                        'status' => $status,
                        'url' => $url,
                        'body' => mb_substr($body, 0, 1000),
                    ]);
                }

                if ($status === 429 && $attempt < $maxRetries) {
                    $retryAfter = (int) ($response?->getHeaderLine('Retry-After') ?: 1);
                    sleep(max($retryAfter, 1));
                    $attempt++;
                    continue;
                }

                throw new RuntimeException('Microsoft Graph request failed.', 0, $exception);
            }
        } while ($attempt <= $maxRetries);

        throw new RuntimeException('Microsoft Graph request failed after retries.');
    }

    private function reportProgress(string $message): void
    {
        if (app()->runningInConsole()) {
            fwrite(STDOUT, $message.PHP_EOL);
        }
    }
}
