<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\FreedcampTask;
use App\Models\TeamMember;
use App\Models\TimeEntry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TimeEntry>
 */
class TimeEntryFactory extends Factory
{
    protected $model = TimeEntry::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'freedcamp_entry_id' => (string) $this->faker->unique()->numberBetween(1000000, 9999999),
            'task_id' => FreedcampTask::factory(),
            'member_id' => TeamMember::factory(),
            'client_id' => Client::factory(),
            'duration_minutes' => $this->faker->numberBetween(15, 480),
            'code_prefix' => $this->faker->randomElement(['DEV', 'DES', 'PM', 'MKT', 'ADM']),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'logged_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'sop_compliant' => $this->faker->boolean(85),
            'sop_reviewed_at' => null,
            'violation_types' => null,
        ];
    }

    public function nonCompliant(): static
    {
        return $this->state([
            'sop_compliant' => false,
            'violation_types' => $this->faker->randomElements(['missing_code', 'invalid_prefix', 'no_description'], 2),
        ]);
    }
}
