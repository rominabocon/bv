<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Config\ApiConfigService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    public function __invoke(ApiConfigService $config): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'services' => [
                'microsoft_graph' => $this->hasValues($config->microsoftGraph(), ['tenant_id', 'client_id', 'client_secret']),
                'freedcamp' => $this->hasValues($config->freedcamp(), ['api_key', 'api_secret', 'base_url']),
                'claude' => $this->hasValues($config->claude(), ['api_key', 'model', 'base_url']),
            ],
        ]);
    }

    public function verbose(ApiConfigService $config): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'services' => [
                'microsoft_graph' => $this->hasValues($config->microsoftGraph(), ['tenant_id', 'client_id', 'client_secret']),
                'freedcamp' => $this->hasValues($config->freedcamp(), ['api_key', 'api_secret', 'base_url']),
                'claude' => $this->hasValues($config->claude(), ['api_key', 'model', 'base_url']),
            ],
            'dependencies' => [
                'database' => $this->checkDatabase(),
                'redis' => $this->checkRedis(),
            ],
        ]);
    }

    /**
     * @param array<string, mixed> $config
     * @param array<int, string> $required
     */
    private function hasValues(array $config, array $required): bool
    {
        foreach ($required as $key) {
            $value = $config[$key] ?? null;

            if ($value === null || $value === '') {
                return false;
            }
        }

        return true;
    }

    private function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $exception) {
            return false;
        }

        return true;
    }

    private function checkRedis(): bool
    {
        try {
            $pong = Redis::connection()->ping();
        } catch (\Throwable $exception) {
            return false;
        }

        return is_string($pong) && strcasecmp($pong, 'PONG') === 0;
    }
}
