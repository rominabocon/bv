<?php

namespace App\Services\KPI;

use App\Models\KpiSnapshot;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TimeKPIService
{
    public function getTotalHoursForClient(string $clientId, Carbon $from, Carbon $to): float
    {
        $minutes = (int) TimeEntry::query()
            ->where('client_id', $clientId)
            ->whereBetween('logged_at', [$from, $to])
            ->sum('duration_minutes');

        $hours = $minutes / 60;

        $this->saveSnapshot($clientId, null, 'time_hours_client', $hours, $this->periodLabel($from, $to));

        return $hours;
    }

    public function getTotalHoursForMember(string $memberId, Carbon $from, Carbon $to): float
    {
        $minutes = (int) TimeEntry::query()
            ->where('member_id', $memberId)
            ->whereBetween('logged_at', [$from, $to])
            ->sum('duration_minutes');

        $hours = $minutes / 60;

        $this->saveSnapshot(null, $memberId, 'time_hours_member', $hours, $this->periodLabel($from, $to));

        return $hours;
    }

    public function getAverageEntryDurationForClient(string $clientId, Carbon $from, Carbon $to): float
    {
        $avgMinutes = (float) TimeEntry::query()
            ->where('client_id', $clientId)
            ->whereBetween('logged_at', [$from, $to])
            ->avg('duration_minutes');

        $this->saveSnapshot($clientId, null, 'time_avg_entry_minutes', $avgMinutes, $this->periodLabel($from, $to));

        return $avgMinutes;
    }

    public function getSopComplianceRateForMember(string $memberId, Carbon $from, Carbon $to): float
    {
        $total = TimeEntry::query()
            ->where('member_id', $memberId)
            ->whereBetween('logged_at', [$from, $to])
            ->count();

        $compliant = TimeEntry::query()
            ->where('member_id', $memberId)
            ->whereBetween('logged_at', [$from, $to])
            ->where('sop_compliant', true)
            ->count();

        $rate = $total > 0 ? $compliant / $total : 0.0;

        $this->saveSnapshot(null, $memberId, 'time_sop_compliance_rate', $rate, $this->periodLabel($from, $to));

        return $rate;
    }

    /**
     * @return Collection<int, TimeEntry>
     */
    public function getNonCompliantEntries(Carbon $from, Carbon $to): Collection
    {
        $entries = TimeEntry::query()
            ->whereBetween('logged_at', [$from, $to])
            ->where('sop_compliant', false)
            ->get();

        $this->saveSnapshot(null, null, 'time_noncompliant_entries', $entries->count(), $this->periodLabel($from, $to));

        return $entries;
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
