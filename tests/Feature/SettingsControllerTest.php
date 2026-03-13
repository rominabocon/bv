<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_thresholds_requires_authentication(): void
    {
        $this->getJson('/api/v1/settings/thresholds')->assertUnauthorized();
    }

    public function test_thresholds_returns_all_settings_as_key_value(): void
    {
        Setting::factory()->create(['key' => 'sop_threshold', 'value' => '80']);
        Setting::factory()->create(['key' => 'health_score_warning', 'value' => '60']);

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/settings/thresholds');

        $response->assertOk();
        $response->assertJsonPath('data.sop_threshold', '80');
        $response->assertJsonPath('data.health_score_warning', '60');
    }

    public function test_save_thresholds_requires_authentication(): void
    {
        $this->postJson('/api/v1/settings/thresholds', ['thresholds' => ['key' => 'value']])->assertUnauthorized();
    }

    public function test_save_thresholds_validates_required_fields(): void
    {
        $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/settings/thresholds', [])
            ->assertUnprocessable();
    }

    public function test_save_thresholds_creates_and_updates_settings(): void
    {
        Setting::factory()->create(['key' => 'existing_key', 'value' => 'old_value']);

        $response = $this->actingAs($this->user, 'sanctum')->postJson('/api/v1/settings/thresholds', [
            'thresholds' => [
                'existing_key' => 'new_value',
                'new_key' => '42',
            ],
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('settings', ['key' => 'existing_key', 'value' => 'new_value']);
        $this->assertDatabaseHas('settings', ['key' => 'new_key', 'value' => '42']);
    }
}
