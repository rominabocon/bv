<?php

namespace App\Services\Freedcamp;

use App\Models\FreedcampTask;
use App\Models\TeamMember;
use App\Services\Config\ApiConfigService;
use App\Services\Sync\SyncBaseService;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TimeEntrySyncService extends SyncBaseService
{
    private const VALID_PREFIXES = ['DEV', 'FIX', 'QA', 'SUP', 'OPS', 'DOC', 'PM', 'MT'];

    public function __construct(
        private readonly FreedcampApiClient $client,
        private readonly ApiConfigService $config
    ) {
    }

    public function syncTimeEntries(string $projectId, Carbon $since): int
    {
        $payload = $this->client->get('/times', [
            'project_id' => $projectId,
            'since' => $since->toDateString(),
        ]);
        $entries = $payload['record'] ?? $payload['data'] ?? $payload['time_entries'] ?? [];

        if (is_array($entries) && $entries !== []) {
            $firstEntry = null;
            foreach ($entries as $entryCandidate) {
                if (is_array($entryCandidate) && isset($entryCandidate['id'])) {
                    $firstEntry = $entryCandidate;
                    break;
                }
            }

            if ($firstEntry !== null) {
                Log::info('Freedcamp time entry sample', ['fields' => $firstEntry]);
            }
        }
        $rows = [];

        foreach ($entries as $entry) {
            Log::info('FC time raw', ['record' => $entry]);

            if (!is_array($entry) || !isset($entry['id'])) {
                continue;
            }

            $description = (string) Arr::get($entry, 'description', '');
            $title = (string) Arr::get($entry, 'title', $description);
            $prefix = $this->extractPrefix($title);
            $prefixValid = $prefix !== null && in_array($prefix, self::VALID_PREFIXES, true);

            $assignedToId = Arr::get($entry, 'assigned_to_id');
            $memberId = $assignedToId
                ? TeamMember::query()->where('freedcamp_user_id', $assignedToId)->value('id')
                : null;

            $linkItemId = Arr::get($entry, 'link_item_id');
            $task = $linkItemId
                ? FreedcampTask::query()
                    ->where('freedcamp_task_id', $linkItemId)
                    ->first(['id', 'client_id'])
                : null;

            $hasDescription = $description !== '';
            $hasDid = str_contains($description, 'Did:');
            $hasResult = str_contains($description, 'Result:');

            $violations = $this->buildViolations($prefix, $prefixValid, $hasDescription, $hasDid, $hasResult);
            $sopCompliant = $prefixValid && $hasDid && $hasResult;

            $rows[] = [
                'id' => (string) Str::uuid(),
                'freedcamp_entry_id' => (string) $entry['id'],
                'task_id' => $task?->id,
                'member_id' => $memberId,
                'client_id' => $task?->client_id,
                'duration_minutes' => (int) Arr::get($entry, 'minutes_count', 0),
                'code_prefix' => $prefix,
                'title' => $title,
                'description' => $description,
                'logged_at' => Carbon::createFromTimestamp((int) Arr::get($entry, 'date_ts')),
                'sop_compliant' => $sopCompliant,
                'violation_types' => json_encode($violations),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($rows === []) {
            return 0;
        }

        DB::table('time_entries')->upsert(
            $rows,
            ['freedcamp_entry_id'],
            [
                'task_id',
                'member_id',
                'client_id',
                'duration_minutes',
                'code_prefix',
                'title',
                'description',
                'logged_at',
                'sop_compliant',
                'violation_types',
                'updated_at',
            ]
        );

        return count($rows);
    }

    private function extractPrefix(string $title): ?string
    {
        if (!str_contains($title, ':')) {
            return null;
        }

        [$prefix] = explode(':', $title, 2);
        $prefix = trim($prefix);

        return $prefix !== '' ? $prefix : null;
    }

    /**
     * @return array<int, string>
     */
    private function buildViolations(?string $prefix, bool $prefixValid, bool $hasDescription, bool $hasDid, bool $hasResult): array
    {
        $violations = [];

        if ($prefix === null) {
            $violations[] = 'MISSING_PREFIX';
        } elseif (!$prefixValid) {
            $violations[] = 'INVALID_PREFIX';
        }

        if (!$hasDescription) {
            $violations[] = 'NO_DESCRIPTION';
        }

        if ($hasDescription && !$hasDid) {
            $violations[] = 'MISSING_DID';
        }

        if ($hasDescription && !$hasResult) {
            $violations[] = 'MISSING_RESULT';
        }

        return $violations;
    }

}
