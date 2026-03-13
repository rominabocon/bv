<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        $domain = $this->faker->unique()->domainName();

        return [
            'id' => (string) Str::uuid(),
            'name' => $this->faker->unique()->company(),
            'primary_email' => 'contact@'.$domain,
            'email_domain' => $domain,
            'division' => $this->faker->randomElement(['marketing', 'development', 'design', null]),
            'contract_hours' => $this->faker->randomFloat(2, 10, 160),
            'monthly_rate' => $this->faker->randomFloat(2, 500, 10000),
            'is_active' => true,
            'stripe_account_id' => null,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
