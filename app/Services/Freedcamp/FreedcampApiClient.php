<?php

namespace App\Services\Freedcamp;

use App\Services\Config\ApiConfigService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FreedcampApiClient
{
    private const BASE_URI = 'https://freedcamp.com/api/v1';

    public function __construct(private readonly ApiConfigService $config, private readonly Client $client = new Client())
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $endpoint, array $params = []): array
    {
        $baseUrl = (string) ($this->config->freedcamp()['base_url'] ?? self::BASE_URI);
        $url = rtrim($baseUrl, '/').'/'.ltrim($endpoint, '/');
        $query = $this->signedParams($params);

        Log::info('Freedcamp API GET', ['url' => $url, 'params' => $query]);

        $attempts = 0;

        do {
            try {
                $response = $this->client->get($url, ['query' => $query, 'headers' => ['Accept' => 'application/json']]);
                $payload = json_decode((string) $response->getBody(), true);

                return is_array($payload) ? $payload : [];
            } catch (GuzzleException $exception) {
                $response = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;
                $status = $response?->getStatusCode();
                $responseBody = $response ? (string) $response->getBody() : null;

                Log::error('Freedcamp API request failed', [
                    'status' => $status,
                    'message' => $exception->getMessage(),
                    'response_body' => $responseBody,
                ]);

                if ($status === 429 && $attempts < 1) {
                    sleep(5);
                    $attempts++;
                    continue;
                }

                throw new RuntimeException('Freedcamp API request failed.', 0, $exception);
            }
        } while ($attempts <= 1);

        return [];
    }

    /**
     * @return array<string, mixed>
     */
    private function signedParams(array $params): array
    {
        if (!array_key_exists('limit', $params) && !array_key_exists('count', $params)) {
            $params['limit'] = 100;
            $params['count'] = 100;
        }

        $freedcamp = $this->config->freedcamp();
        $apiKey = $freedcamp['api_key'];
        $apiSecret = $freedcamp['api_secret'];
        $timestamp = time();

        $signature = hash_hmac('sha1', $apiKey.$timestamp, $apiSecret);

        return array_merge($params, [
            'api_key' => $apiKey,
            'timestamp' => (string) $timestamp,
            'hash' => $signature,
        ]);
    }
}
