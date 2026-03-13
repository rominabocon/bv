<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use App\Models\Client;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CalendarEvent>
 */
class CalendarEventFactory extends Factory
{
    protected $model = CalendarEvent::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-60 days', '+30 days');
        $durationMinutes = $this->faker->randomElement([30, 45, 60, 90, 120]);
        $end = (clone $start)->modify("+{$durationMinutes} minutes");

        return [
            'id' => (string) Str::uuid(),
            'client_id' => Client::factory(),
            'organizer_member_id' => TeamMember::factory(),
            'title' => $this->faker->sentence(4),
            'start_time' => $start,
            'end_time' => $end,
            'duration_minutes' => $durationMinutes,
            'attendee_emails' => [$this->faker->safeEmail(), $this->faker->safeEmail()],
            'is_recurring' => $this->faker->boolean(20),
            'has_follow_up_task' => $this->faker->boolean(50),
            'outlook_event_id' => $this->faker->unique()->uuid(),
        ];
    }

    public function withFollowUp(): static
    {
        return $this->state(['has_follow_up_task' => true]);
    }
}
