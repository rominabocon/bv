<?php

namespace App\Services\Claude;

use App\Services\Config\ApiConfigService;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ClaudeApiClient
{
    private const ENDPOINT = 'https://api.anthropic.com/v1/messages';
    private const CACHE_TTL_SECONDS = 3600;

    public function __construct(private readonly ApiConfigService $config, private readonly Client $client = new Client())
    {
    }

    public function sendMessage(string $systemPrompt, string $userMessage, int $maxTokens = 2000): ?string
    {
        $cacheKey = md5($systemPrompt.'|'.$userMessage.'|'.$maxTokens);
        $cached = Cache::get($cacheKey);

        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $claude = $this->config->claude();
        $baseUrl = rtrim((string) $claude['base_url'], '/');
        $endpoint = $baseUrl.'/v1/messages';
    $timeoutSeconds = (int) ($claude['timeout_seconds'] ?? 60);
    $connectTimeoutSeconds = (int) ($claude['connect_timeout_seconds'] ?? 10);

        $payload = [
            'model' => $claude['model'],
            'max_tokens' => $maxTokens,
            'system' => $systemPrompt,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $userMessage,
                ],
            ],
        ];

        $attempts = 0;
        $rateLimitAttempts = 0;

        while (true) {
            try {
                sleep(2);
                Log::info('Claude API request', ['payload' => $payload]);

                $response = $this->client->post($endpoint, [
                    'headers' => [
                        'x-api-key' => $claude['api_key'],
                        'anthropic-version' => '2023-06-01',
                        'content-type' => 'application/json',
                    ],
                    'json' => $payload,
                    'timeout' => max(1, $timeoutSeconds),
                    'connect_timeout' => max(1, $connectTimeoutSeconds),
                ]);

                $rawBody = (string) $response->getBody();
                Log::debug('Claude API response', ['body' => $rawBody]);

                $data = json_decode($rawBody, true);

                if (!is_array($data)) {
                    throw new RuntimeException('Claude response was invalid JSON.');
                }

                $content = $data['content'][0]['text'] ?? null;

                if (!is_string($content)) {
                    throw new RuntimeException('Claude response did not include text content.');
                }

                $usage = $data['usage'] ?? [];
                Log::info('Claude token usage', [
                    'input_tokens' => $usage['input_tokens'] ?? null,
                    'output_tokens' => $usage['output_tokens'] ?? null,
                ]);

                Cache::put($cacheKey, $content, self::CACHE_TTL_SECONDS);

                return $content;
            } catch (GuzzleException $exception) {
                $response = method_exists($exception, 'getResponse') ? $exception->getResponse() : null;
                $status = $response?->getStatusCode();
                $responseBody = $response ? (string) $response->getBody() : null;

                Log::error('Claude API request failed', [
                    'status' => $status,
                    'message' => $exception->getMessage(),
                    'response_body' => $responseBody,
                ]);

                if ($status === 429) {
                    $rateLimitAttempts++;

                    if ($rateLimitAttempts === 1) {
                        sleep(60);
                        continue;
                    }

                    if ($rateLimitAttempts === 2) {
                        sleep(120);
                        continue;
                    }

                    Log::error('Claude API rate limit exceeded after retries.', [
                        'status' => $status,
                        'response_body' => $responseBody,
                    ]);

                    return null;
                }

                if ($status === 529 && $attempts < 1) {
                    sleep(30);
                    $attempts++;
                    continue;
                }

                throw new RuntimeException('Claude API request failed.', 0, $exception);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function sendMessageAsJson(string $systemPrompt, string $userMessage, int $maxTokens = 2000): ?array
    {
        $response = $this->sendMessage($systemPrompt, $userMessage, $maxTokens);

        if ($response === null) {
            return null;
        }

        Log::info('Claude raw response', ['response' => $response]);

        $cleaned = preg_replace('/^```[a-zA-Z]*\n|```$/m', '', trim($response));
        $decoded = json_decode((string) $cleaned, true);

        if (!is_array($decoded)) {
            throw new ClaudeResponseException('Claude response was not valid JSON.');
        }

        return $decoded;
    }
}
