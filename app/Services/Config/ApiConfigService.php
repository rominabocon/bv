<?php

namespace App\Services\Config;

use RuntimeException;

class ApiConfigService
{
    /** @var array<string, mixed> */
    private array $microsoftGraph;

    /** @var array<string, mixed> */
    private array $freedcamp;

    /** @var array<string, mixed> */
    private array $claude;

    /** @var array<string, mixed> */
    private array $airtable;

    /**
     * @param array<string, mixed> $servicesConfig
     */
    public function __construct(array $servicesConfig)
    {
        $this->microsoftGraph = $this->validate(
            'microsoft_graph',
            $servicesConfig['microsoft_graph'] ?? [],
            ['tenant_id', 'client_id', 'client_secret']
        );

        $this->freedcamp = $this->validate(
            'freedcamp',
            $servicesConfig['freedcamp'] ?? [],
            ['api_key', 'api_secret', 'base_url']
        );

        $this->claude = $this->validate(
            'claude',
            $servicesConfig['claude'] ?? [],
            ['api_key', 'model', 'base_url']
        );

        $this->airtable = $this->validate(
            'airtable',
            $servicesConfig['airtable'] ?? [],
            ['api_key', 'base_id_pm']
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function microsoftGraph(): array
    {
        return $this->microsoftGraph;
    }

    /**
     * @return array<string, mixed>
     */
    public function freedcamp(): array
    {
        return $this->freedcamp;
    }

    /**
     * @return array<string, mixed>
     */
    public function claude(): array
    {
        return $this->claude;
    }

    /**
     * @return array<string, mixed>
     */
    public function airtable(): array
    {
        return $this->airtable;
    }

    public function getAirtablePmBaseId(): string
    {
        return (string) $this->airtable['base_id_pm'];
    }

    /**
     * @param array<string, mixed> $config
     * @param array<int, string> $required
     * @return array<string, mixed>
     */
    private function validate(string $serviceName, array $config, array $required): array
    {
        $missing = [];

        foreach ($required as $key) {
            $value = $config[$key] ?? null;

            if ($value === null || $value === '') {
                $missing[] = $key;
            }
        }

        if ($missing !== []) {
            $missingList = implode(', ', $missing);

            throw new RuntimeException(
                "Missing required {$serviceName} config value(s): {$missingList}. "
                . 'Check your .env and config/services.php entries.'
            );
        }

        return $config;
    }
}
