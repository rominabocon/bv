<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    protected $model = TeamMember::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'outlook_user_id' => (string) Str::uuid(),
            'freedcamp_user_id' => (string) $this->faker->numberBetween(100000, 999999),
            'airtable_record_id' => 'rec'.$this->faker->regexify('[A-Za-z0-9]{14}'),
            'role' => $this->faker->randomElement(['account_manager', 'developer', 'designer', 'project_manager']),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
