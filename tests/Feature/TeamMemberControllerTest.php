<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberControllerTest extends TestCase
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
        $this->getJson('/api/v1/team-members')->assertUnauthorized();
    }

    public function test_index_returns_active_members_only(): void
    {
        TeamMember::factory()->count(3)->create(['is_active' => true]);
        TeamMember::factory()->inactive()->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/team-members');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_show_requires_authentication(): void
    {
        $member = TeamMember::factory()->create();

        $this->getJson("/api/v1/team-members/{$member->id}")->assertUnauthorized();
    }

    public function test_show_returns_member_detail(): void
    {
        $member = TeamMember::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/team-members/{$member->id}");

        $response->assertOk();
        $response->assertJsonPath('data.member.id', $member->id);
        $response->assertJsonStructure(['data' => ['member', 'sop_violations', 'time_entries', 'task_history', 'activity_heatmap']]);
    }

    public function test_show_returns_404_for_missing_member(): void
    {
        $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/team-members/non-existent-id')
            ->assertNotFound();
    }

    public function test_update_modifies_member(): void
    {
        $member = TeamMember::factory()->create(['role' => 'developer']);

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/team-members/{$member->id}", ['role' => 'designer']);

        $response->assertOk();
        $response->assertJsonPath('data.role', 'designer');
        $this->assertDatabaseHas('team_members', ['id' => $member->id, 'role' => 'designer']);
    }
}
