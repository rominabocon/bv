<?php

namespace App\Services\Airtable;

use App\Services\Config\ApiConfigService;
use App\Services\Sync\SyncBaseService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class AirtablePMStaffSyncService extends SyncBaseService
{
    private const TABLE_NAME = 'Staff';

    public function __construct(
        private readonly AirtableApiClient $client,
        private readonly ApiConfigService $config
    ) {
    }

    public function sync(): int
    {
        $baseId = $this->config->getAirtablePmBaseId();
        $since = $this->getLastSyncTime('airtable_staff') ?? CarbonImmutable::now()->subDays(30);
        $sinceDateTime = $since->toIso8601String();
        Log::info('Airtable PM staff request', ['table' => self::TABLE_NAME]);

        try {
            $preview = $this->client->getRecords($baseId, self::TABLE_NAME, ['maxRecords' => 1], $sinceDateTime);
            $this->logFieldNames(self::TABLE_NAME, $preview);

            $records = $this->client->getRecords($baseId, self::TABLE_NAME, [], $sinceDateTime);
        } catch (RuntimeException $exception) {
            if ($this->isForbidden($exception)) {
                Log::warning('PM staff table not found or no access', ['table' => self::TABLE_NAME]);

                return 0;
            }

            throw $exception;
        }

        if ($records === []) {
            return 0;
        }

        $rows = collect($records)
            ->map(fn (array $record) => $this->mapFields($record))
            ->filter(fn (array $row) => $row['airtable_record_id'] !== null && $row['email'] !== null)
            ->values()
            ->all();

        if ($rows === []) {
            return 0;
        }

        DB::table('team_members')->upsert(
            $rows,
            ['airtable_record_id'],
            [
                'name',
                'email',
                'freedcamp_user_id',
                'updated_at',
            ]
        );

        return count($rows);
    }

    /**
     * @param array<string, mixed> $record
     * @return array<string, mixed>
     */
    private function mapFields(array $record): array
    {
        $fields = $record['fields'] ?? [];
        $name = $this->getField($fields, ['Name']);
        $email = $this->getField($fields, ['Email']);
        $freedcampUserId = $this->getField($fields, ['Freedcamp user', 'Freedcamp User', 'Freedcamp ID']);
        $recordId = $this->getField($fields, ['Staff record ID (Local)', 'Staff record ID (PM)', 'Record ID (Local)'])
            ?? ($record['id'] ?? null);

        return [
            'id' => Str::uuid()->toString(),
            'airtable_record_id' => $recordId ? (string) $recordId : null,
            'name' => $name ? (string) $name : null,
            'email' => $email ? (string) $email : null,
            'freedcamp_user_id' => $freedcampUserId ? (string) $freedcampUserId : null,
            'role' => 'staff',
            'is_active' => true,
            'created_at' => CarbonImmutable::now(),
            'updated_at' => CarbonImmutable::now(),
        ];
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

    private function isForbidden(RuntimeException $exception): bool
    {
        return $exception->getCode() === 403
            || str_contains($exception->getMessage(), 'status 403');
    }
}
