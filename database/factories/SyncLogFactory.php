<?php

namespace Database\Factories;

use App\Models\SyncLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SyncLog>
 */
class SyncLogFactory extends Factory
{
    protected $model = SyncLog::class;

    public function definition(): array
    {
        $started = $this->faker->dateTimeBetween('-7 days', 'now');
        $completed = $this->faker->optional()->dateTimeBetween($started, 'now');
        $status = $this->faker->randomElement(['success', 'failed', 'partial']);

        return [
            'id' => (string) Str::uuid(),
            'service_name' => $this->faker->randomElement(['airtable', 'freedcamp', 'graph', 'claude']),
            'started_at' => $started,
            'completed_at' => $completed,
            'status' => $status,
            'records_processed' => $this->faker->numberBetween(0, 500),
            'error_message' => $status === 'failed' ? $this->faker->sentence(8) : null,
        ];
    }
}
