<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\ClientHealthScore;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClientHealthScore>
 */
class ClientHealthScoreFactory extends Factory
{
    protected $model = ClientHealthScore::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'client_id' => Client::factory(),
            'overall_score' => $this->faker->randomFloat(2, 0, 100),
            'sentiment_score' => $this->faker->randomFloat(2, 0, 100),
            'response_score' => $this->faker->randomFloat(2, 0, 100),
            'task_score' => $this->faker->randomFloat(2, 0, 100),
            'issue_score' => $this->faker->randomFloat(2, 0, 100),
            'comm_score' => $this->faker->randomFloat(2, 0, 100),
            'health_label' => $this->faker->randomElement(['healthy', 'monitor', 'at_risk']),
            'calculated_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
