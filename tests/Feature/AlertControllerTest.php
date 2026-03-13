<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlertControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_index_requires_authentication(): void
    {
        $this->getJson('/api/v1/alerts')->assertUnauthorized();
    }

    public function test_index_returns_active_alerts(): void
    {
        Alert::factory()->count(3)->create(['is_active' => true]);
        Alert::factory()->dismissed()->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/alerts');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_index_filters_by_severity(): void
    {
        Alert::factory()->create(['severity' => 'critical', 'is_active' => true]);
        Alert::factory()->create(['severity' => 'low', 'is_active' => true]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/alerts?severity=critical');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['severity' => 'critical']);
    }

    public function test_dismiss_deactivates_alert(): void
    {
        $alert = Alert::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/alerts/{$alert->id}/dismiss");

        $response->assertOk();
        $this->assertDatabaseHas('alerts', ['id' => $alert->id, 'is_active' => false]);
    }

    public function test_history_returns_recently_dismissed_alerts(): void
    {
        Alert::factory()->dismissed()->create();
        Alert::factory()->create(['is_active' => true]);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/alerts/history');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
    }
}
