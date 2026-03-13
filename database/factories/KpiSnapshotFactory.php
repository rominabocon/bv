<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\KpiSnapshot;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<KpiSnapshot>
 */
class KpiSnapshotFactory extends Factory
{
    protected $model = KpiSnapshot::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'client_id' => Client::factory(),
            'member_id' => null,
            'kpi_type' => $this->faker->randomElement(['email_response_time', 'task_completion', 'sop_compliance', 'time_logged', 'meeting_follow_up']),
            'value' => $this->faker->randomFloat(2, 0, 100),
            'period' => now()->format('Y-m'),
            'calculated_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function forMember(): static
    {
        return $this->state([
            'client_id' => null,
            'member_id' => TeamMember::factory(),
        ]);
    }
}
