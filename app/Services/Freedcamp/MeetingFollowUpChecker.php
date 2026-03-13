<?php

namespace App\Services\Freedcamp;

use App\Models\CalendarEvent;
use App\Models\FreedcampTask;
use Carbon\CarbonImmutable;

class MeetingFollowUpChecker
{
    public function checkAllMeetings(): int
    {
        $events = CalendarEvent::query()
            ->where('has_follow_up_task', false)
            ->get();

        $checked = 0;

        foreach ($events as $event) {
            $checked++;

            if (!$event->end_time) {
                continue;
            }

            $end = CarbonImmutable::parse($event->end_time);
            $windowEnd = $end->addHours(24);

            $match = FreedcampTask::query()
                ->where('client_id', $event->client_id)
                ->whereBetween('created_at', [$end->toDateTimeString(), $windowEnd->toDateTimeString()])
                ->exists();

            if ($match) {
                $event->forceFill(['has_follow_up_task' => true])->save();
            }
        }

        return $checked;
    }
}
