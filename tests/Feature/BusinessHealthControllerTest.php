<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessHealthControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_summary_requires_authentication(): void
    {
        $this->getJson('/api/v1/business-health/summary')->assertUnauthorized();
    }

    public function test_summary_returns_expected_keys(): void
    {
        Client::factory()->count(3)->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/business-health/summary');

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => ['active_clients'],
        ]);
        $response->assertJsonPath('data.active_clients', 3);
    }

    public function test_profitability_returns_client_rates(): void
    {
        $client = Client::factory()->create(['monthly_rate' => 5000]);
        TimeEntry::factory()->create([
            'client_id' => $client->id,
            'duration_minutes' => 600,
            'logged_at' => now(),
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/business-health/profitability');

        $response->assertOk();
        $data = collect($response->json('data'));
        $row = $data->firstWhere('client.id', $client->id);
        $this->assertNotNull($row);
        $this->assertEquals(10.0, $row['hours_delivered']);
        $this->assertEquals(500.0, $row['effective_hourly_rate']);
    }

    public function test_profitability_shows_null_rate_for_zero_hours(): void
    {
        Client::factory()->create(['monthly_rate' => 3000]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/business-health/profitability');

        $response->assertOk();
        $data = collect($response->json('data'));
        $this->assertNull($data->first()['effective_hourly_rate']);
    }
}
