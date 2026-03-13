<?php

namespace Tests\Feature;

use App\Jobs\RunFullSyncJob;
use App\Models\SyncLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SyncControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_run_requires_authentication(): void
    {
        $this->postJson('/api/v1/sync/run')->assertUnauthorized();
    }

    public function test_run_dispatches_sync_job(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->user, 'sanctum')->postJson('/api/v1/sync/run');

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['job_id']]);
        Queue::assertPushed(RunFullSyncJob::class);
    }

    public function test_status_requires_authentication(): void
    {
        $this->getJson('/api/v1/sync/status')->assertUnauthorized();
    }

    public function test_status_returns_latest_per_service(): void
    {
        SyncLog::factory()->create(['service_name' => 'airtable', 'status' => 'success']);
        SyncLog::factory()->create(['service_name' => 'airtable', 'status' => 'failed']);
        SyncLog::factory()->create(['service_name' => 'graph', 'status' => 'success']);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/sync/status');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
    }

    public function test_history_requires_authentication(): void
    {
        $this->getJson('/api/v1/sync/history')->assertUnauthorized();
    }

    public function test_history_returns_sync_logs(): void
    {
        SyncLog::factory()->count(5)->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/sync/history');

        $response->assertOk();
        $response->assertJsonCount(5, 'data');
    }
}
