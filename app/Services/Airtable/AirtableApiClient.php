<?php

namespace App\Services\Airtable;

use App\Services\Config\ApiConfigService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AirtableApiClient
{
    private const BASE_URI = 'https://api.airtable.com/v0';

    public function __construct(private readonly ApiConfigService $config, private readonly Client $client = new Client())
    {
    }

    /**
     * @param array<string, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    public function getRecords(string $baseId, string $tableIdOrName, array $params = [], ?string $sinceDateTime = null): array
    {
        $records = [];

        foreach ($this->getRecordPages($baseId, $tableIdOrName, $params, $sinceDateTime) as $pageRecords) {
            $records = array_merge($records, $pageRecords);
        }

        return $records;
    }

    /**
     * @param array<string, mixed> $params
     * @return iterable<int, array<int, array<string, mixed>>>
     */
    public function getRecordPages(string $baseId, string $tableIdOrName, array $params = [], ?string $sinceDateTime = null): iterable
    {
        $apiKey = (string) $this->config->airtable()['api_key'];
        $url = rtrim(self::BASE_URI, '/').'/'.trim($baseId).'/'.ltrim($tableIdOrName, '/');
        $offset = null;

        if ($sinceDateTime) {
            $sinceFilter = 'LAST_MODIFIED_TIME() > "'.$sinceDateTime.'"';
            $existingFilter = $params['filterByFormula'] ?? null;

            $params['filterByFormula'] = $existingFilter
                ? 'AND('.$existingFilter.','.$sinceFilter.')'
                : $sinceFilter;
        }

        do {
            $query = $params;
            if ($offset !== null) {
                $query['offset'] = $offset;
            }

            Log::debug('Airtable API GET', ['url' => $url, 'params' => $query]);

            try {
                $response = $this->client->get($url, [
                    'query' => $query,
                    'headers' => [
                        'Authorization' => 'Bearer '.$apiKey,
                        'Accept' => 'application/json',
                    ],
                    'http_errors' => false,
                ]);
            } catch (GuzzleException $exception) {
                throw new RuntimeException('Airtable API request failed.', 0, $exception);
            }

            $status = $response->getStatusCode();

            if ($status === 401) {
                throw new AirtableAuthException('Airtable API authentication failed (401).');
            }

            if ($status === 429) {
                $retryAfter = (int) ($response->getHeaderLine('Retry-After') ?: 5);
                sleep(max(1, $retryAfter));
                continue;
            }

            if ($status < 200 || $status >= 300) {
                throw new RuntimeException("Airtable API request failed with status {$status}.", $status);
            }

            $payload = json_decode((string) $response->getBody(), true);
            if (!is_array($payload)) {
                throw new RuntimeException('Airtable API response was not valid JSON.');
            }

            $pageRecords = $payload['records'] ?? [];
            yield is_array($pageRecords) ? $pageRecords : [];

            $offset = $payload['offset'] ?? null;
        } while ($offset !== null);
    }
}
