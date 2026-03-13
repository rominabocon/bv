<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthEndpointTest extends TestCase
{
    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'services' => [
                'microsoft_graph',
                'freedcamp',
                'claude',
            ],
        ]);
    }

    public function test_verbose_health_endpoint_returns_dependencies(): void
    {
        $response = $this->getJson('/api/health/verbose');

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'services' => [
                'microsoft_graph',
                'freedcamp',
                'claude',
            ],
            'dependencies' => [
                'database',
                'redis',
            ],
        ]);
    }
}
