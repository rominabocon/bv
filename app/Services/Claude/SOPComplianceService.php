<?php

namespace App\Services\Claude;

use App\Models\Client;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SOPComplianceService
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You must respond with valid JSON only. No markdown, no code fences, no explanation. Your entire response must be parseable by json_decode().
You are auditing Bright Vessel SOP compliance for time entries. Valid prefixes: DEV/FIX/QA/SUP/OPS/DOC/PM/MT.
Each entry must include a valid prefix and a description containing "Did:" and "Result:". Return STRICT JSON array of objects with:
entry_id, compliant (true/false), violations (array), suggested_title, suggested_description.
Do not include markdown.
PROMPT;

    /** @var callable|null */
    private $progressCallback = null;

    public function __construct(private readonly ClaudeApiClient $client)
    {
    }

    public function setProgressCallback(?callable $callback): void
    {
        $this->progressCallback = $callback;
    }

    /**
     * @param array<int, array<string, mixed>> $timeEntries
     * @return array<int, array<string, mixed>>
     */
    public function reviewEntries(array $timeEntries): array
    {
        $response = $this->client->sendMessageAsJson(
            self::SYSTEM_PROMPT,
            json_encode($timeEntries, JSON_THROW_ON_ERROR),
            4000
        );

        if ($response === null) {
            return [];
        }

        foreach ($response as $result) {
            $entryId = $result['entry_id'] ?? null;

            if (!$entryId) {
                continue;
            }

            TimeEntry::query()
                ->where('id', $entryId)
                ->update([
                    'sop_compliant' => (bool) ($result['compliant'] ?? false),
                    'sop_reviewed_at' => now(),
                    'violation_types' => $result['violations'] ?? [],
                    'title' => $result['suggested_title'] ?? null,
                    'description' => $result['suggested_description'] ?? null,
                    'updated_at' => now(),
                ]);
        }

        return $response;
    }

    public function getTeamMemberComplianceScore(string $memberId, Carbon $from, Carbon $to): float
    {
        $total = TimeEntry::query()
            ->where('member_id', $memberId)
            ->whereBetween('logged_at', [$from, $to])
            ->count();

        if ($total === 0) {
            return 0.0;
        }

        $compliant = TimeEntry::query()
            ->where('member_id', $memberId)
            ->whereBetween('logged_at', [$from, $to])
            ->where('sop_compliant', true)
            ->count();

        return $compliant / $total;
    }

    public function reviewAllPendingEntries(): int
    {
        $processed = 0;
        $projectNames = $this->normalizeProjectNames((string) config('services.claude_sop.projects', ''));
        $limit = (int) config('services.claude_sop.limit', 25);
    $timeoutSeconds = (int) config('services.claude_sop.timeout_seconds', 900);
    $maxBatches = (int) config('services.claude_sop.max_batches', 5);
        $startedAt = microtime(true);

        $clientIds = [];
        if ($projectNames !== []) {
            $clientIds = $this->lookupClientIds($projectNames);
        }

        $batchesRun = 0;
        do {
            $query = TimeEntry::query()
                ->where('sop_compliant', false)
                ->whereNull('sop_reviewed_at');

            if ($clientIds !== []) {
                $query->whereIn('client_id', $clientIds);
            }

            if ($limit > 0) {
                $query->limit($limit);
            }

            $entries = $query->orderBy('logged_at')->get();
            $batchCount = $entries->count();
            $remaining = $this->countRemainingEntries($clientIds);

            if ($batchCount === 0) {
                break;
            }

            Log::info('Claude SOP batch starting', [
                'batch_count' => $batchCount,
                'processed_total' => $processed,
                'limit' => $limit,
                'remaining' => $remaining,
            ]);

            $this->reportProgress('batch_start', [
                'batch_count' => $batchCount,
                'processed_total' => $processed,
                'remaining' => $remaining,
            ]);

            $entries->chunk(5)->each(function ($chunk) use (&$processed): void {
                $payload = $chunk->map(function (TimeEntry $entry): array {
                    return [
                        'entry_id' => $entry->id,
                        'title' => $entry->title,
                        'description' => $entry->description,
                        'logged_at' => $entry->logged_at?->toIso8601String(),
                    ];
                })->values()->all();

                $response = $this->reviewEntries($payload);

                if ($response !== []) {
                    $processed += count($payload);
                }
            });

            $this->reportProgress('batch_complete', [
                'batch_count' => $batchCount,
                'processed_total' => $processed,
                'remaining' => $this->countRemainingEntries($clientIds),
            ]);

            $batchesRun++;
            if ($maxBatches > 0 && $batchesRun >= $maxBatches) {
                Log::info('Claude SOP batch cap reached', [
                    'processed_total' => $processed,
                    'max_batches' => $maxBatches,
                    'remaining' => $this->countRemainingEntries($clientIds),
                ]);
                break;
            }

            if ($timeoutSeconds > 0 && (microtime(true) - $startedAt) > $timeoutSeconds) {
                Log::warning('Claude SOP timed out', [
                    'processed_total' => $processed,
                    'timeout_seconds' => $timeoutSeconds,
                ]);
                break;
            }
        } while (true);

        Log::info('Claude SOP complete', ['processed_total' => $processed]);

    $this->reportProgress('complete', ['processed_total' => $processed]);

        return $processed;
    }

    /**
     * @param array<int, string> $clientIds
     */
    private function countRemainingEntries(array $clientIds): int
    {
        $query = TimeEntry::query()
            ->where('sop_compliant', false)
            ->whereNull('sop_reviewed_at');

        if ($clientIds !== []) {
            $query->whereIn('client_id', $clientIds);
        }

        return $query->count();
    }

    /**
     * @param array<string, mixed> $context
     */
    private function reportProgress(string $stage, array $context = []): void
    {
        if ($this->progressCallback) {
            ($this->progressCallback)($stage, $context);
        }
    }

    /**
     * @return array<int, string>
     */
    private function normalizeProjectNames(string $projectList): array
    {
        $projects = array_filter(array_map('trim', preg_split('/[\n,]+/', $projectList) ?: []));

        return array_values(array_unique(array_map(
            static fn (string $name) => mb_strtolower($name),
            $projects
        )));
    }

    /**
     * @param array<int, string> $projectNames
     * @return array<int, string>
     */
    private function lookupClientIds(array $projectNames): array
    {
        $clients = Client::query()
            ->whereNotNull('name')
            ->get(['name', 'id']);

        return $clients
            ->filter(fn ($client) => in_array(mb_strtolower((string) $client->name), $projectNames, true))
            ->pluck('id')
            ->values()
            ->all();
    }
}
