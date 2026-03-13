<?php

namespace App\Services\Graph;

use App\Services\Config\ApiConfigService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class AzureAuthService
{
    private const CACHE_KEY = 'graph.access_token';

    public function __construct(private readonly ApiConfigService $config, private readonly Client $client = new Client())
    {
    }

    public function getAccessToken(): string
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $graph = $this->config->microsoftGraph();
        $tenantId = $graph['tenant_id'];
        $clientId = $graph['client_id'];
        $clientSecret = $graph['client_secret'];

        try {
            $response = $this->client->post(
                "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token",
                [
                    'form_params' => [
                        'client_id' => $clientId,
                        'client_secret' => $clientSecret,
                        'grant_type' => 'client_credentials',
                        'scope' => 'https://graph.microsoft.com/.default',
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                ]
            );
        } catch (GuzzleException $exception) {
            throw new RuntimeException('Failed to obtain Microsoft Graph access token.', 0, $exception);
        }

        $payload = json_decode((string) $response->getBody(), true);

        if (!is_array($payload) || empty($payload['access_token'])) {
            throw new RuntimeException('Microsoft Graph token response was invalid.');
        }

        $expiresIn = (int) ($payload['expires_in'] ?? 3600);
        $ttl = max($expiresIn - 60, 60);

        Cache::put(self::CACHE_KEY, $payload['access_token'], $ttl);

        return $payload['access_token'];
    }

    /**
     * @return array<string, string>
     */
    public function getAuthHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->getAccessToken(),
        ];
    }
}
