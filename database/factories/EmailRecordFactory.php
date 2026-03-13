<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\EmailRecord;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<EmailRecord>
 */
class EmailRecordFactory extends Factory
{
    protected $model = EmailRecord::class;

    public function definition(): array
    {
        $sentAt = $this->faker->dateTimeBetween('-90 days', 'now');
        $firstRepliedAt = $this->faker->optional(0.7)->dateTimeBetween($sentAt, 'now');

        return [
            'id' => (string) Str::uuid(),
            'graph_message_id' => $this->faker->unique()->uuid(),
            'thread_id' => $this->faker->uuid(),
            'client_id' => Client::factory(),
            'sender_email' => $this->faker->safeEmail(),
            'recipient_emails' => [$this->faker->safeEmail()],
            'subject' => $this->faker->sentence(6),
            'body_excerpt' => $this->faker->paragraph(),
            'sent_at' => $sentAt,
            'first_replied_at' => $firstRepliedAt,
            'response_time_minutes' => $firstRepliedAt ? $this->faker->numberBetween(5, 2880) : null,
            'sentiment_score' => $this->faker->randomFloat(2, -1, 1),
            'sentiment_label' => $this->faker->randomElement(['positive', 'neutral', 'negative']),
            'has_attachments' => $this->faker->boolean(20),
            'flags' => [],
            'is_processed' => true,
        ];
    }

    public function unprocessed(): static
    {
        return $this->state(['is_processed' => false]);
    }
}
