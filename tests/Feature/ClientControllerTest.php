<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientControllerTest extends TestCase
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
        $this->getJson('/api/v1/clients')->assertUnauthorized();
    }

    public function test_index_returns_active_clients(): void
    {
        Client::factory()->count(3)->create(['is_active' => true]);
        Client::factory()->inactive()->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson('/api/v1/clients');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_show_returns_client_detail(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')->getJson("/api/v1/clients/{$client->id}");

        $response->assertOk();
        $response->assertJsonFragment(['id' => $client->id]);
    }

    public function test_show_returns_404_for_missing_client(): void
    {
        $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/clients/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_update_modifies_client(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/clients/{$client->id}", [
                'monthly_rate' => 5000,
            ]);

        $response->assertOk();
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'monthly_rate' => 5000]);
    }
}
