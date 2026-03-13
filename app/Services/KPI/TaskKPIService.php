<?php

namespace App\Services\KPI;

use App\Models\FreedcampTask;
use App\Models\KpiSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TaskKPIService
{
    /**
     * @return Collection<int, FreedcampTask>
     */
    public function getOverdueTasks(string $clientId): Collection
    {
        $tasks = FreedcampTask::query()
            ->where('client_id', $clientId)
            ->whereNotNull('due_date')
            ->where('due_date', '<', Carbon::today())
            ->where('status', '!=', 'done')
            ->get();

        $this->saveSnapshot($clientId, null, 'tasks_overdue', $tasks->count(), 'current');

        return $tasks;
    }

    /**
     * @return Collection<int, FreedcampTask>
     */
    public function getTasksInQAOverdue(int $hours): Collection
    {
        $cutoff = Carbon::now()->subHours($hours);

        $tasks = FreedcampTask::query()
            ->where('status', 'qa')
            ->where('updated_at', '<=', $cutoff)
            ->get();

        $this->saveSnapshot(null, null, 'tasks_qa_overdue', $tasks->count(), 'older_than_'.$hours.'h');

        return $tasks;
    }

    public function getCompletionRate(string $clientId, Carbon $from, Carbon $to): float
    {
        $total = FreedcampTask::query()
            ->where('client_id', $clientId)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $completed = FreedcampTask::query()
            ->where('client_id', $clientId)
            ->whereBetween('completed_at', [$from, $to])
            ->where('status', 'done')
            ->count();

        $rate = $total > 0 ? $completed / $total : 0.0;

        $this->saveSnapshot($clientId, null, 'tasks_completion_rate', $rate, $this->periodLabel($from, $to));

        return $rate;
    }

    public function getNamingComplianceRate(string $projectId): float
    {
        $total = FreedcampTask::query()
            ->where('project_id', $projectId)
            ->count();

        $compliant = FreedcampTask::query()
            ->where('project_id', $projectId)
            ->where('naming_convention_valid', true)
            ->count();

        $rate = $total > 0 ? $compliant / $total : 0.0;

        $this->saveSnapshot(null, null, 'tasks_naming_compliance_rate', $rate, 'project_'.$projectId);

        return $rate;
    }

    /**
     * @return Collection<int, FreedcampTask>
     */
    public function getTasksSkippingQA(Carbon $from, Carbon $to): Collection
    {
        $tasks = FreedcampTask::query()
            ->where('status', 'done')
            ->whereBetween('completed_at', [$from, $to])
            ->get();

        $this->saveSnapshot(null, null, 'tasks_skipping_qa', $tasks->count(), $this->periodLabel($from, $to));

        return $tasks;
    }

    /**
     * @return Collection<int, FreedcampTask>
     */
    public function getTasksDoneWithNoTime(): Collection
    {
        $tasks = FreedcampTask::query()
            ->where('status', 'done')
            ->where('time_logged_minutes', 0)
            ->get();

        $this->saveSnapshot(null, null, 'tasks_done_no_time', $tasks->count(), 'current');

        return $tasks;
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
