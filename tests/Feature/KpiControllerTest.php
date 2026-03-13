<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientHealthScore;
use App\Models\KpiSnapshot;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KpiControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_client_kpi_requires_authentication(): void
    {
        $client = Client::factory()->create();

        $this->getJson("/api/v1/kpi/client/{$client->id}")->assertUnauthorized();
    }

    public function test_client_kpi_returns_grouped_snapshots(): void
    {
        $client = Client::factory()->create();
        KpiSnapshot::factory()->count(3)->create(['client_id' => $client->id]);

        $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/kpi/client/{$client->id}");

        $response->assertOk();
        $response->assertJsonPath('data.client_id', $client->id);
        $response->assertJsonStructure(['data' => ['client_id', 'from', 'to', 'snapshots']]);
    }

    public function test_team_kpi_requires_authentication(): void
    {
        $member = TeamMember::factory()->create();

        $this->getJson("/api/v1/kpi/team/{$member->id}")->assertUnauthorized();
    }

    public function test_team_kpi_returns_grouped_snapshots(): void
    {
        $member = TeamMember::factory()->create();
        KpiSnapshot::factory()->forMember()->count(2)->create(['member_id' => $member->id]);

        $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/kpi/team/{$member->id}");

        $response->assertOk();
        $response->assertJsonPath('data.member_id', $member->id);
        $response->assertJsonStructure(['data' => ['member_id', 'snapshots']]);
    }

    public function test_health_scores_requires_authentication(): void
    {
        $this->getJson('/api/v1/kpi/health-scores')->assertUnauthorized();
    }

    public function test_health_scores_returns_latest_score_per_active_client(): void
    {
        $active = Client::factory()->create(['is_active' => true]);
        Client::factory()->inactive()->create();
        ClientHealthScore::factory()->create(['client_id' => $active->id]);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/kpi/health-scores');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
    }
}
