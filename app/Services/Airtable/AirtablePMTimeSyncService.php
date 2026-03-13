<?php

namespace App\Services\Airtable;

use App\Models\Client;
use App\Models\TeamMember;
use App\Services\Config\ApiConfigService;
use App\Services\Sync\SyncBaseService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class AirtablePMTimeSyncService extends SyncBaseService
{
    private const TABLE_NAME = 'Timetracking';
    private const VALID_PREFIXES = ['DEV', 'FIX', 'QA', 'SUP', 'OPS', 'DOC', 'PM', 'MT'];

    /** @var callable|null */
    private $progressCallback = null;

    public function __construct(
        private readonly AirtableApiClient $client,
        private readonly ApiConfigService $config
    ) {
    }

    public function setProgressCallback(?callable $callback): void
    {
        $this->progressCallback = $callback;
    }

    public function sync(): int
    {
        ini_set('memory_limit', '512M');
        $baseId = $this->config->getAirtablePmBaseId();
    $timeConfig = config('services.airtable_pm_time', []);
        $projectFieldName = (string) ($timeConfig['project_field'] ?? 'Project name');
        $dateFieldName = (string) ($timeConfig['date_field'] ?? 'Date logged');
        $year = (int) ($timeConfig['year'] ?? Carbon::now()->year);
    $timeoutSeconds = (int) ($timeConfig['timeout_seconds'] ?? 1200);
    $projectNamesRaw = $this->parseProjectNames((string) ($timeConfig['projects'] ?? ''));
    $projectNames = $this->normalizeProjectNames($projectNamesRaw);

        $yearStart = CarbonImmutable::create($year, 1, 1)->startOfDay();
        $lastSync = $this->getLastSyncTime('airtable_time');
        $sinceMoment = $lastSync && $lastSync->greaterThan($yearStart) ? CarbonImmutable::instance($lastSync) : $yearStart;
        $sinceDateTime = $sinceMoment->toIso8601String();
        Log::info('Airtable PM time request', ['table' => self::TABLE_NAME]);
        Log::info('Airtable PM time filters', [
            'year' => $year,
            'projects' => $projectNames,
            'since' => $sinceDateTime,
        ]);

        try {
            $preview = $this->client->getRecords($baseId, self::TABLE_NAME, ['maxRecords' => 1], $sinceDateTime);
            $this->logFieldNames(self::TABLE_NAME, $preview);
        } catch (RuntimeException $exception) {
            if ($this->isForbidden($exception)) {
                Log::warning('PM timetracking table not found or no access', ['table' => self::TABLE_NAME]);

                return 0;
            }

            throw $exception;
        }

        $membersByRecordId = TeamMember::query()
            ->whereNotNull('airtable_record_id')
            ->pluck('id', 'airtable_record_id')
            ->all();

        $clientIdsByProjectName = Client::query()
            ->pluck('id', 'name')
            ->mapWithKeys(fn ($clientId, $name) => [mb_strtolower((string) $name) => $clientId])
            ->all();

    $total = 0;
    $startedAt = microtime(true);

        try {
            $filterFormula = $this->buildFilterFormula($year, $projectNamesRaw, $dateFieldName, $projectFieldName);
            $params = ['pageSize' => 100];
            if ($filterFormula) {
                $params['filterByFormula'] = $filterFormula;
            }

            foreach ($this->client->getRecordPages($baseId, self::TABLE_NAME, $params, $sinceDateTime) as $records) {
                if ($records === []) {
                    continue;
                }

                $rows = [];

                foreach ($records as $record) {
                    if (!is_array($record)) {
                        continue;
                    }

                    $fields = $record['fields'] ?? [];
                    if (!is_array($fields)) {
                        continue;
                    }

                    $entryId = $this->getField($fields, ['ID', 'Time Entry ID', 'Entry ID']);
                    $loggedDate = $this->getField($fields, ['Date logged', 'Logged date', 'Date']);

                    if ($entryId === null || $loggedDate === null) {
                        continue;
                    }

                    $description = (string) ($this->getField($fields, ['Description', 'Calculation']) ?? '');
                    $codePrefix = $this->getField($fields, ['Task Code', 'Code']);
                    $title = (string) ($this->getField($fields, ['Task Type', 'Title']) ?? $description);

                    $staffRecordId = $this->getField($fields, ['Staff record ID (PM)', 'Staff record ID', 'Staff']);
                    $memberId = $staffRecordId !== null && isset($membersByRecordId[$staffRecordId])
                        ? $membersByRecordId[$staffRecordId]
                        : null;

                    $projectName = $this->getField($fields, ['Project name', 'ℹ️ Project name', 'Project']);
                    $clientId = $projectName !== null
                        ? $this->resolveClientId((string) $projectName, $clientIdsByProjectName)
                        : null;

                    if (!$this->shouldIncludeEntry($loggedDate, $projectName, $year, $projectNames)) {
                        continue;
                    }

                    $hours = $this->getField($fields, ['Hours', 'Logged hours']);
                    $durationMinutes = $hours !== null ? (int) round(((float) $hours) * 60) : 0;

                    $prefix = $codePrefix !== null && $codePrefix !== '' ? (string) $codePrefix : null;
                    $prefixValid = $prefix !== null && in_array($prefix, self::VALID_PREFIXES, true);

                    $hasDescription = $description !== '';
                    $hasDid = str_contains($description, 'Did:');
                    $hasResult = str_contains($description, 'Result:');

                    $violations = $this->buildViolations($prefix, $prefixValid, $hasDescription, $hasDid, $hasResult);
                    $sopCompliant = $prefixValid && $hasDid && $hasResult;

                    $rows[] = [
                        'id' => (string) Str::uuid(),
                        'freedcamp_entry_id' => (string) $entryId,
                        'task_id' => null,
                        'member_id' => $memberId,
                        'client_id' => $clientId,
                        'duration_minutes' => $durationMinutes,
                        'code_prefix' => $prefix,
                        'title' => $title,
                        'description' => $description,
                        'logged_at' => Carbon::parse($loggedDate),
                        'sop_compliant' => $sopCompliant,
                        'violation_types' => json_encode($violations),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if ($rows === []) {
                    unset($records);
                    continue;
                }

                $rows = collect($rows)->keyBy('freedcamp_entry_id')->values()->toArray();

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

                $total += count($rows);

                $this->reportProgress('page', [
                    'page_records' => count($rows),
                    'total' => $total,
                ]);

                if ($timeoutSeconds > 0 && (microtime(true) - $startedAt) > $timeoutSeconds) {
                    throw new RuntimeException(
                        'airtable_time exceeded '.$timeoutSeconds.'s after processing '.$total.' records. '
                        .'Narrow the year/project filters or increase AIRTABLE_PM_TIME_TIMEOUT_SECONDS.'
                    );
                }

                unset($rows, $records);
            }
        } catch (RuntimeException $exception) {
            if ($this->isForbidden($exception)) {
                Log::warning('PM timetracking table not found or no access', ['table' => self::TABLE_NAME]);

                return 0;
            }

            throw $exception;
        }

        return $total;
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
    /**
     * @return array<int, string>
     */
    private function parseProjectNames(string $projectList): array
    {
        return array_values(array_unique(array_filter(
            array_map('trim', preg_split('/[\n,]+/', $projectList) ?: [])
        )));
    }

    /**
     * @param array<int, string> $projects
     * @return array<int, string>
     */
    private function normalizeProjectNames(array $projects): array
    {
        return array_values(array_unique(array_map(
            static fn (string $name) => mb_strtolower($name),
            $projects
        )));
    }

    private function shouldIncludeEntry(mixed $loggedDate, mixed $projectName, int $year, array $projectNames): bool
    {
        if ($loggedDate === null) {
            return false;
        }

        $loggedAt = Carbon::parse($loggedDate);
        if ((int) $loggedAt->format('Y') !== $year) {
            return false;
        }

        if ($projectNames === []) {
            return true;
        }

        if ($projectName === null) {
            return false;
        }

        return in_array(mb_strtolower((string) $projectName), $projectNames, true);
    }

    /**
     * @param array<int, string> $projectNames
     */
    private function buildFilterFormula(int $year, array $projectNames, string $dateFieldName, string $projectFieldName): ?string
    {
        $clauses = [];
        $clauses[] = 'YEAR({'.$dateFieldName.'})='.$year;

        if ($projectNames !== []) {
            $projectClauses = array_map(function (string $project) use ($projectFieldName) {
                $escaped = str_replace('"', '\\"', $project);

                return '{'.$projectFieldName.'}="'.$escaped.'"';
            }, $projectNames);

            $clauses[] = count($projectClauses) === 1
                ? $projectClauses[0]
                : 'OR('.implode(',', $projectClauses).')';
        }

        if ($clauses === []) {
            return null;
        }

        if (count($clauses) === 1) {
            return $clauses[0];
        }

        return 'AND('.implode(',', $clauses).')';
    }

    /**
     * @param array<int, array<string, mixed>> $records
     */
    private function logFieldNames(string $table, array $records): void
    {
        $fields = $records[0]['fields'] ?? [];

        if (is_array($fields)) {
            Log::info('Airtable PM field preview', ['table' => $table, 'fields' => array_keys($fields)]);
        }
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<int, string> $names
     */
    private function getField(array $fields, array $names): mixed
    {
        foreach ($names as $name) {
            if (array_key_exists($name, $fields)) {
                return $this->normalizeValue($fields[$name]);
            }
        }

        return null;
    }

    private function normalizeValue(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }

        if ($value === []) {
            return null;
        }

        $first = $value[0] ?? null;
        if (is_array($first)) {
            return $first['name'] ?? $first['id'] ?? null;
        }

        return $first;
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

    private function isForbidden(RuntimeException $exception): bool
    {
        return $exception->getCode() === 403
            || str_contains($exception->getMessage(), 'status 403');
    }

    /**
     * Match a project name to a Client record.
     * Tries exact match first, then substring contains.
     *
     * @param array<string, string> $clientsByName lowercased client name => client ID
     */
    private function resolveClientId(string $projectName, array $clientsByName): ?string
    {
        $needle = mb_strtolower(trim($projectName));

        if ($needle === '') {
            return null;
        }

        if (isset($clientsByName[$needle])) {
            return $clientsByName[$needle];
        }

        foreach ($clientsByName as $name => $id) {
            if (str_contains($name, $needle) || str_contains($needle, $name)) {
                return $id;
            }
        }

        return null;
    }
}
