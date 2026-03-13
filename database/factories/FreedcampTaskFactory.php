<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\FreedcampTask;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FreedcampTask>
 */
class FreedcampTaskFactory extends Factory
{
    protected $model = FreedcampTask::class;

    public function definition(): array
    {
        $status = $this->faker->randomElement(['on_hold', 'open', 'in_progress', 'qa', 'done']);
        $completedAt = $status === 'done' ? $this->faker->dateTimeBetween('-30 days', 'now') : null;

        return [
            'id' => (string) Str::uuid(),
            'freedcamp_task_id' => (string) $this->faker->unique()->numberBetween(1000000, 9999999),
            'project_id' => (string) $this->faker->numberBetween(100000, 999999),
            'client_id' => Client::factory(),
            'assignee_member_id' => TeamMember::factory(),
            'title' => $this->faker->sentence(5),
            'status' => $status,
            'due_date' => $this->faker->optional()->dateTimeBetween('now', '+60 days'),
            'completed_at' => $completedAt,
            'naming_convention_valid' => $this->faker->boolean(80),
            'time_logged_minutes' => $this->faker->numberBetween(0, 480),
        ];
    }

    public function done(): static
    {
        return $this->state([
            'status' => 'done',
            'completed_at' => now(),
        ]);
    }
}
