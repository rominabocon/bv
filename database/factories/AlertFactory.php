<?php

namespace Database\Factories;

use App\Models\Alert;
use App\Models\Client;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Alert>
 */
class AlertFactory extends Factory
{
    protected $model = Alert::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'type' => $this->faker->randomElement(['email_unanswered', 'client_silent', 'sop_violation', 'contract_renewal']),
            'severity' => $this->faker->randomElement(['low', 'medium', 'high', 'critical']),
            'client_id' => Client::factory(),
            'member_id' => null,
            'description' => $this->faker->sentence(),
            'triggered_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'dismissed_at' => null,
            'is_active' => true,
        ];
    }

    public function dismissed(): static
    {
        return $this->state([
            'is_active' => false,
            'dismissed_at' => now(),
        ]);
    }

    public function forMember(): static
    {
        return $this->state(['member_id' => TeamMember::factory()]);
    }
}
