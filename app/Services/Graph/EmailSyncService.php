<?php

namespace App\Services\Graph;

use App\Models\Client as ClientModel;
use App\Models\EmailRecord;
use App\Models\Setting;
use App\Models\TeamMember;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class EmailSyncService
{
    private const BASE_URI = 'https://graph.microsoft.com/v1.0/';

    private ?array $allowedEmailCache = null;

    public function __construct(
        private readonly AzureAuthService $authService,
        private readonly ClientEmailMapper $clientEmailMapper,
        private readonly Client $client = new Client(['base_uri' => self::BASE_URI])
    ) {
    }

    public function syncEmailsForMember(string $outlookUserId, Carbon $since): int
    {
        $deltaLink = $this->getDeltaLink($outlookUserId);
        $query = [];

        if ($deltaLink) {
            $url = $deltaLink;
            $useSkipPaging = false;
        } else {
            $url = "users/{$outlookUserId}/mailFolders/SentItems/messages";
            $useSkipPaging = true;
        }
        $skipOffset = 0;
        $total = 0;
        $debugEnabled = $this->emailDebugEnabled();
        $debugTotals = [
            'seen' => 0,
            'matched' => 0,
            'skipped_no_client' => 0,
            'skipped_inbound' => 0,
        ];
        $debugSamples = [];
        $page = 0;

        // Announce scan start
        if (!$deltaLink) {
            $this->reportProgress("graph_email: user {$outlookUserId} — scanning sent mail since {$since->toDateString()} (newest-first, stopping at date boundary)");
        }

        do {
            if ($useSkipPaging) {
                $query = [
                    '$orderby' => 'sentDateTime desc',
                    '$select' => 'id,conversationId,subject,from,toRecipients,ccRecipients,sentDateTime,bodyPreview,hasAttachments',
                    '$top' => 50,
                    '$skip' => $skipOffset,
                ];
            }

            try {
                $response = $this->requestWithRetry('GET', $url, ['query' => $query]);
                $payload = json_decode((string) $response, true);
            } catch (RuntimeException $exception) {
                if ($this->isDeltaUnsupported($exception) && $this->deltaEnabled() && $deltaLink === null) {
                    $this->disableDeltaForUser($outlookUserId);
                    $url = "users/{$outlookUserId}/messages";
                    $query = [
                        '$filter' => "sentDateTime ge {$since->copy()->toIso8601String()}",
                        '$orderby' => 'sentDateTime desc',
                        '$select' => 'id,conversationId,subject,from,toRecipients,ccRecipients,sentDateTime,bodyPreview,hasAttachments,meetingMessageType',
                        '$top' => 50,
                    ];
                    $response = $this->requestWithRetry('GET', $url, ['query' => $query]);
                    $payload = json_decode((string) $response, true);
                } else {
                    throw $exception;
                }
            }

            if (!is_array($payload)) {
                throw new RuntimeException('Invalid response from Microsoft Graph API.');
            }

            $page++;
            $pageRows = [];
            $oldestOnPage = null;
            $hitDateBoundary = false;
            $allMessages = $payload['value'] ?? [];

            foreach ($allMessages as $message) {
                $debugTotals['seen']++;
                if (isset($message['@removed'])) {
                    continue;
                }

                $messageId = Arr::get($message, 'id');
                if (!$messageId) {
                    continue;
                }

                // Since messages are ordered desc, once we hit pre-since we're done
                $msgSentAt = Arr::get($message, 'sentDateTime');
                if ($msgSentAt !== null) {
                    $msgCarbon = Carbon::parse($msgSentAt);
                    if ($msgCarbon->lt($since)) {
                        $hitDateBoundary = true;
                        break;
                    }
                    if ($oldestOnPage === null || $msgCarbon->lt($oldestOnPage)) {
                        $oldestOnPage = $msgCarbon;
                    }
                }
                $threadId = $message['conversationId'] ?? $message['id'] ?? (string) Str::uuid();
                $senderEmail = Arr::get($message, 'from.emailAddress.address');
                $recipientEmails = $this->collectRecipients($message);
                if ($this->outboundOnlyEnabled() && !empty($senderEmail)) {
                    if (mb_strtolower($senderEmail) !== mb_strtolower($outlookUserId)) {
                        $debugTotals['skipped_inbound']++;
                        continue;
                    }
                }
                $clientId = $this->resolveClientId(array_filter([
                    // SentItems — sender is always us, so only match against recipients
                    ...$recipientEmails,
                ]));

                if ($clientId === null) {
                    $debugTotals['skipped_no_client']++;
                    if ($debugEnabled && count($debugSamples) < 5) {
                        $debugSamples[] = [
                            'sender' => $senderEmail,
                            'recipients' => $recipientEmails,
                            'subject' => Arr::get($message, 'subject', ''),
                        ];
                    }
                    continue;
                }

                $debugTotals['matched']++;

                $pageRows[] = [
                    'id' => (string) Str::uuid(),
                    'graph_message_id' => $messageId,
                    'thread_id' => $threadId,
                    'client_id' => $clientId,
                    'sender_email' => $senderEmail,
                    'recipient_emails' => $recipientEmails === [] ? '[]' : json_encode($recipientEmails),
                    'subject' => Arr::get($message, 'subject', ''),
                    'body_excerpt' => Arr::get($message, 'bodyPreview', ''),
                    'sent_at' => Arr::get($message, 'sentDateTime'),
                    'first_replied_at' => null,
                    'response_time_minutes' => null,
                    'sentiment_score' => null,
                    'sentiment_label' => null,
                    'has_attachments' => (bool) Arr::get($message, 'hasAttachments', false),
                    'flags' => null,
                    'is_processed' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if ($pageRows !== []) {
                DB::table(EmailRecord::query()->getModel()->getTable())
                    ->upsert(
                        $pageRows,
                        ['graph_message_id'],
                        [
                            'client_id',
                            'sender_email',
                            'recipient_emails',
                            'subject',
                            'body_excerpt',
                            'sent_at',
                            'has_attachments',
                            'flags',
                            'is_processed',
                            'updated_at',
                        ]
                    );
            }

            $total += count($pageRows);
            $seenSoFar = $debugTotals['seen'];
            $this->reportProgress("graph_email: user {$outlookUserId} page {$page} — scanned {$seenSoFar} — saved {$total} matched");

            if ($this->pageLimitReached($page)) {
                break;
            }

            // Stop paginating once we've seen a message older than our since date
            if ($hitDateBoundary) {
                break;
            }

            if ($useSkipPaging) {
                // Advance skip offset; stop if Graph returned fewer items than requested (last page)
                if (count($allMessages) < 50) {
                    break;
                }
                $skipOffset += 50;
                // $url stays the same; $query rebuilt at top of loop with new $skip
            } else {
                $nextLink = $payload['@odata.nextLink'] ?? null;
                $deltaLink = $payload['@odata.deltaLink'] ?? $deltaLink;
                $url = $nextLink ?: null;
                $query = [];
            }
        } while ($useSkipPaging || $url);

        if ($deltaLink) {
            $this->storeDeltaLink($outlookUserId, $deltaLink);
        }

        if ($debugEnabled) {
            $this->reportProgress(
                "graph_email_debug: user {$outlookUserId} seen {$debugTotals['seen']} matched {$debugTotals['matched']} skipped_no_client {$debugTotals['skipped_no_client']} skipped_inbound {$debugTotals['skipped_inbound']}"
            );

            if ($debugSamples !== []) {
                $this->reportProgress('graph_email_debug_samples: '.json_encode($debugSamples));
            }
        }

        return $total;
    }

    public function syncAllMembers(Carbon $since): int
    {
        $total = 0;

        $singleUser = (string) config('services.microsoft_graph.email_single_user', '');
        $membersQuery = TeamMember::query()
            ->where('is_active', true)
            ->whereNotNull('outlook_user_id');

        if ($singleUser !== '') {
            $membersQuery->where('outlook_user_id', $singleUser);
        }

        $members = $membersQuery->pluck('outlook_user_id');
        foreach ($members as $outlookUserId) {
            $total += $this->syncEmailsForMember($outlookUserId, $since);
        }

        return $total;
    }

    /**
     * @return array<int, string>
     */
    private function collectRecipients(array $message): array
    {
        $recipients = collect(Arr::get($message, 'toRecipients', []))
            ->merge(Arr::get($message, 'ccRecipients', []))
            ->map(fn ($recipient) => Arr::get($recipient, 'emailAddress.address'))
            ->filter(fn ($email) => is_string($email) && $email !== '')
            ->values()
            ->all();

        return array_values(array_unique($recipients));
    }

    private function getDeltaLink(string $outlookUserId): ?string
    {
        if (!$this->deltaEnabled() || $this->deltaUnsupported($outlookUserId)) {
            return null;
        }

        return Setting::query()
            ->where('key', $this->deltaKey($outlookUserId))
            ->value('value');
    }

    private function storeDeltaLink(string $outlookUserId, string $deltaLink): void
    {
        if (!$this->deltaEnabled() || $this->deltaUnsupported($outlookUserId)) {
            return;
        }

        Setting::query()->updateOrCreate(
            ['key' => $this->deltaKey($outlookUserId)],
            ['value' => $deltaLink, 'updated_at' => now()]
        );
    }

    private function deltaEnabled(): bool
    {
        return (bool) config('services.microsoft_graph.email_delta_enabled', true);
    }

    private function deltaKey(string $outlookUserId): string
    {
        return 'graph.email.delta.'.mb_strtolower($outlookUserId);
    }

    private function deltaUnsupported(string $outlookUserId): bool
    {
        return (bool) Setting::query()
            ->where('key', $this->deltaUnsupportedKey($outlookUserId))
            ->value('value');
    }

    private function disableDeltaForUser(string $outlookUserId): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $this->deltaUnsupportedKey($outlookUserId)],
            ['value' => '1', 'updated_at' => now()]
        );
    }

    private function deltaUnsupportedKey(string $outlookUserId): string
    {
        return 'graph.email.delta_unsupported.'.mb_strtolower($outlookUserId);
    }

    private function isDeltaUnsupported(RuntimeException $exception): bool
    {
        return str_contains($exception->getMessage(), 'Change tracking is not supported');
    }

    private function requestWithRetry(string $method, string $url, array $options, int $maxRetries = 3): string
    {
        $headers = array_merge($this->authService->getAuthHeaders(), [
            'Accept' => 'application/json',
        ]);

        $options['headers'] = array_merge($options['headers'] ?? [], $headers);

        $attempt = 0;

        do {
            try {
                $response = $this->client->request($method, $url, $options);
                return (string) $response->getBody();
            } catch (GuzzleException $exception) {
                $response = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;
                $status = $response?->getStatusCode();
                $body = $response ? (string) $response->getBody() : '';

                if ($status !== null) {
                    Log::warning('Microsoft Graph email request failed.', [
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

                $message = $body !== ''
                    ? 'Microsoft Graph request failed. '.$body
                    : 'Microsoft Graph request failed.';
                throw new RuntimeException($message, 0, $exception);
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

    private function pageLimitReached(int $page): bool
    {
        $limit = config('services.microsoft_graph.email_page_limit');
        if ($limit === null || $limit === '') {
            return false;
        }

        return $page >= (int) $limit;
    }

    private function resolveClientId(array $emails): ?string
    {
        if ($this->directEmailMatchEnabled()) {
            return $this->matchClientByAllowedEmail($emails);
        }

        return $this->clientEmailMapper->identifyClient($emails);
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
        if ($email === '') {
            return null;
        }

        $client = ClientModel::query()
            ->whereRaw('lower(primary_email) = ?', [$email])
            ->first();

        if ($client) {
            return $client;
        }

        $domain = str_contains($email, '@') ? substr($email, strpos($email, '@') + 1) : '';
        $name = $email;

    return ClientModel::query()->create([
            'name' => $name,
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

    private function emailDebugEnabled(): bool
    {
        return (bool) config('services.microsoft_graph.email_debug', false);
    }

    private function directEmailMatchEnabled(): bool
    {
        return (bool) config('services.microsoft_graph.email_direct_match', false);
    }

    private function outboundOnlyEnabled(): bool
    {
        return (bool) config('services.microsoft_graph.email_outbound_only', true);
    }
}
