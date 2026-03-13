<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Claude\ClaudeApiClient;
use App\Services\Config\ApiConfigService;
use App\Services\Freedcamp\FreedcampApiClient;
use App\Services\Graph\AzureAuthService;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingsController extends Controller
{
    public function thresholds(): JsonResource
    {
        $settings = Setting::query()->get(['key', 'value']);

        return JsonResource::make($settings->pluck('value', 'key'));
    }

    public function saveThresholds(Request $request): JsonResource
    {
        $data = $request->validate([
            'thresholds' => ['required', 'array'],
        ]);

        foreach ($data['thresholds'] as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => (string) $key],
                ['value' => (string) $value, 'updated_at' => now()]
            );
        }

        return $this->thresholds();
    }

    public function testGraph(AzureAuthService $service): JsonResource
    {
        try {
            $service->getAccessToken();
            return JsonResource::make(['status' => 'ok']);
        } catch (\Throwable $exception) {
            return JsonResource::make(['status' => 'error', 'message' => $exception->getMessage()]);
        }
    }

    public function testFreedcamp(FreedcampApiClient $service): JsonResource
    {
        try {
            $service->get('/projects');
            return JsonResource::make(['status' => 'ok']);
        } catch (\Throwable $exception) {
            return JsonResource::make(['status' => 'error', 'message' => $exception->getMessage()]);
        }
    }

    public function testAirtable(ApiConfigService $config): JsonResource
    {
        try {
            $client = new Client([
                'base_uri' => 'https://api.airtable.com/v0/',
                'headers' => [
                    'Authorization' => 'Bearer '.$config->airtable()['api_key'],
                    'Accept' => 'application/json',
                ],
            ]);

            $baseId = $config->getAirtablePmBaseId();
            $response = $client->get("meta/bases/{$baseId}/tables");

            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
                return JsonResource::make(['status' => 'ok']);
            }

            return JsonResource::make(['status' => 'error', 'message' => 'Unexpected Airtable response.']);
        } catch (\Throwable $exception) {
            return JsonResource::make(['status' => 'error', 'message' => $exception->getMessage()]);
        }
    }

    public function testClaude(ClaudeApiClient $service): JsonResource
    {
        try {
            $service->sendMessage('Return OK.', 'OK', 10);
            return JsonResource::make(['status' => 'ok']);
        } catch (\Throwable $exception) {
            return JsonResource::make(['status' => 'error', 'message' => $exception->getMessage()]);
        }
    }
}
