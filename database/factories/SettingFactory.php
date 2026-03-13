<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'key' => $this->faker->unique()->slug(3, '_'),
            'value' => (string) $this->faker->numberBetween(1, 100),
            'updated_at' => now(),
        ];
    }
}
