<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Client;
use App\Models\EmailRecord;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $viewer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->viewer = User::factory()->create(['role' => 'viewer']);
    }

    // ── Admin-only route guards ──

    public function test_viewer_cannot_update_client(): void
    {
        $client = Client::factory()->create();

        $this->actingAs($this->viewer, 'sanctum')
            ->putJson("/api/v1/clients/{$client->id}", ['name' => 'New Name'])
            ->assertForbidden();
    }

    public function test_admin_can_update_client(): void
    {
        $client = Client::factory()->create();

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/clients/{$client->id}", ['name' => 'New Name'])
            ->assertOk();
    }

    public function test_viewer_cannot_update_team_member(): void
    {
        $member = TeamMember::factory()->create();

        $this->actingAs($this->viewer, 'sanctum')
            ->putJson("/api/v1/team-members/{$member->id}", ['role' => 'designer'])
            ->assertForbidden();
    }

    public function test_viewer_cannot_dismiss_alert(): void
    {
        $alert = Alert::factory()->create(['is_active' => true]);

        $this->actingAs($this->viewer, 'sanctum')
            ->putJson("/api/v1/alerts/{$alert->id}/dismiss")
            ->assertForbidden();
    }

    public function test_admin_can_dismiss_alert(): void
    {
        $alert = Alert::factory()->create(['is_active' => true]);

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/v1/alerts/{$alert->id}/dismiss")
            ->assertOk();
    }

    public function test_viewer_cannot_trigger_sync(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->postJson('/api/v1/sync/run')
            ->assertForbidden();
    }

    public function test_viewer_cannot_save_thresholds(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->postJson('/api/v1/settings/thresholds', ['thresholds' => ['key' => 'val']])
            ->assertForbidden();
    }

    public function test_viewer_cannot_test_connections(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/settings/test-graph')
            ->assertForbidden();
    }

    public function test_viewer_cannot_generate_report(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->postJson('/api/v1/reports/generate', [
                'client_id' => 'test',
                'start_date' => '2026-01-01',
                'end_date' => '2026-01-31',
            ])
            ->assertForbidden();
    }

    // ── Read-only access for viewers ──

    public function test_viewer_can_read_clients(): void
    {
        Client::factory()->create();

        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/clients')
            ->assertOk();
    }

    public function test_viewer_can_read_team_members(): void
    {
        TeamMember::factory()->create();

        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/team-members')
            ->assertOk();
    }

    public function test_viewer_can_read_alerts(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/alerts')
            ->assertOk();
    }

    public function test_viewer_can_read_sync_status(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/sync/status')
            ->assertOk();
    }

    public function test_viewer_can_read_thresholds(): void
    {
        $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/settings/thresholds')
            ->assertOk();
    }

    // ── Resource field filtering ──

    public function test_email_resource_hides_sensitive_fields_from_viewer(): void
    {
        $client = Client::factory()->create();
        EmailRecord::factory()->create([
            'client_id' => $client->id,
            'sender_email' => 'secret@example.com',
            'body_excerpt' => 'Confidential content',
        ]);

        $response = $this->actingAs($this->viewer, 'sanctum')
            ->getJson("/api/v1/clients/{$client->id}");

        $response->assertOk();
        $emails = $response->json('data.recent_emails');
        $this->assertNotEmpty($emails);
        $this->assertNull($emails[0]['sender_email']);
        $this->assertNull($emails[0]['recipient_emails']);
        $this->assertNull($emails[0]['body_excerpt']);
        $this->assertNotNull($emails[0]['subject']);
    }

    public function test_email_resource_shows_sensitive_fields_to_admin(): void
    {
        $client = Client::factory()->create();
        EmailRecord::factory()->create([
            'client_id' => $client->id,
            'sender_email' => 'visible@example.com',
            'body_excerpt' => 'Visible content',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/v1/clients/{$client->id}");

        $response->assertOk();
        $emails = $response->json('data.recent_emails');
        $this->assertNotEmpty($emails);
        $this->assertEquals('visible@example.com', $emails[0]['sender_email']);
        $this->assertEquals('Visible content', $emails[0]['body_excerpt']);
    }

    public function test_team_member_resource_hides_email_from_viewer(): void
    {
        TeamMember::factory()->create(['email' => 'hidden@brightvessel.com']);

        $response = $this->actingAs($this->viewer, 'sanctum')
            ->getJson('/api/v1/team-members');

        $response->assertOk();
        $members = $response->json('data');
        $this->assertNotEmpty($members);
        $this->assertNull($members[0]['email']);
        $this->assertNotNull($members[0]['name']);
    }

    public function test_team_member_resource_shows_email_to_admin(): void
    {
        TeamMember::factory()->create(['email' => 'admin-sees@brightvessel.com']);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/team-members');

        $response->assertOk();
        $members = $response->json('data');
        $this->assertNotEmpty($members);
        $this->assertEquals('admin-sees@brightvessel.com', $members[0]['email']);
    }
}
