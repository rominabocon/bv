<?php

namespace App\Services\KPI;

use App\Models\CalendarEvent;
use App\Models\KpiSnapshot;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CalendarKPIService
{
    public function getMeetingHours(string $clientId, Carbon $from, Carbon $to): float
    {
        $minutes = (int) CalendarEvent::query()
            ->where('client_id', $clientId)
            ->whereBetween('start_time', [$from, $to])
            ->sum('duration_minutes');

        $hours = $minutes / 60;

        $this->saveSnapshot($clientId, null, 'meeting_hours', $hours, $this->periodLabel($from, $to));

        return $hours;
    }

    /**
     * @return Collection<int, CalendarEvent>
     */
    public function getMeetingsWithNoFollowUp(Carbon $from, Carbon $to): Collection
    {
        $events = CalendarEvent::query()
            ->where('has_follow_up_task', false)
            ->whereBetween('start_time', [$from, $to])
            ->get();

        $this->saveSnapshot(null, null, 'meetings_no_follow_up', $events->count(), $this->periodLabel($from, $to));

        return $events;
    }

    public function getMeetingVsWorkRatio(string $clientId, Carbon $from, Carbon $to): float
    {
        $meetingHours = $this->getMeetingHours($clientId, $from, $to);
        $workMinutes = (int) TimeEntry::query()
            ->where('client_id', $clientId)
            ->whereBetween('logged_at', [$from, $to])
            ->sum('duration_minutes');

        $workHours = $workMinutes / 60;
        $ratio = $workHours > 0 ? $meetingHours / $workHours : 0.0;

        $this->saveSnapshot($clientId, null, 'meeting_vs_work_ratio', $ratio, $this->periodLabel($from, $to));

        return $ratio;
    }

    private function saveSnapshot(?string $clientId, ?string $memberId, string $type, float|int $value, string $period): void
    {
        KpiSnapshot::query()->create([
            'client_id' => $clientId,
            'member_id' => $memberId,
            'kpi_type' => $type,
            'value' => $value,
            'period' => $period,
            'calculated_at' => now(),
        ]);
    }

    private function periodLabel(Carbon $from, Carbon $to): string
    {
        return $from->toDateString().'_to_'.$to->toDateString();
    }
}
