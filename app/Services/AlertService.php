<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\CalendarEvent;
use App\Models\Client;
use App\Models\EmailRecord;
use App\Models\FreedcampTask;
use App\Models\TeamMember;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AlertService
{
    public function checkAllAlerts(): int
    {
        $total = 0;

        $total += $this->checkUnansweredEmails();
        $total += $this->checkSilentClients();
        $total += $this->checkNegativeSentiment();

        $total += $this->checkMeetingsWithNoFollowUp();

        $total += $this->checkOverdueTasks();
        $total += $this->checkQABottleneck();
        $total += $this->checkNamingViolations();
        $total += $this->checkTasksDoneNoTime();

        $total += $this->checkSOPCompliance();
        $total += $this->checkZeroTimeLogged();

        $total += $this->checkContractUtilization();

        return $total;
    }

    public function checkUnansweredEmails(): int
    {
        $highCutoff = Carbon::now()->subHours(24);
        $criticalCutoff = Carbon::now()->subHours(48);

        $rows = EmailRecord::query()
            ->whereNull('first_replied_at')
            ->where('sent_at', '<=', $highCutoff)
            ->whereHas('client', fn ($query) => $query->where('is_active', true))
            ->selectRaw('thread_id, client_id, MAX(sent_at) as last_sent_at, MAX(subject) as subject')
            ->groupBy('thread_id', 'client_id')
            ->get();

        $count = 0;

        foreach ($rows as $row) {
            $lastSent = Carbon::parse($row->last_sent_at);
            $severity = $lastSent->lessThanOrEqualTo($criticalCutoff) ? 'critical' : 'high';
            $description = "Unanswered email thread {$row->thread_id} since {$lastSent->toDateTimeString()} ({$row->subject}).";

            $count += $this->storeAlert("email_unanswered:{$row->thread_id}", $severity, $description, $row->client_id);
        }

        return $count;
    }

    public function checkSilentClients(): int
    {
        $cutoff = Carbon::now()->subDays(14);

        $clients = Client::query()
            ->where('is_active', true)
            ->whereDoesntHave('emailRecords', function ($query) use ($cutoff): void {
                $query->where('sent_at', '>=', $cutoff);
            })
            ->get();

        $count = 0;

        foreach ($clients as $client) {
            $description = "No email contact with {$client->name} in the past 14 days.";
            $count += $this->storeAlert('email_silent', 'medium', $description, $client->id);
        }

        return $count;
    }

    public function checkNegativeSentiment(): int
    {
        $clients = Client::query()->where('is_active', true)->get();
        $count = 0;

        foreach ($clients as $client) {
            $emails = EmailRecord::query()
                ->where('client_id', $client->id)
                ->whereNotNull('sentiment_label')
                ->orderByDesc('sent_at')
                ->limit(3)
                ->get();

            if ($emails->count() < 3) {
                continue;
            }

            $allNegative = $emails->every(fn ($email) => in_array($email->sentiment_label, ['negative', 'at_risk'], true));

            if (!$allNegative) {
                continue;
            }

            $latest = Carbon::parse($emails->first()->sent_at);
            $description = "Last 3 emails for {$client->name} show negative sentiment (latest {$latest->toDateTimeString()}).";

            $count += $this->storeAlert('email_negative_sentiment', 'critical', $description, $client->id);
        }

        return $count;
    }

    public function checkMeetingsWithNoFollowUp(): int
    {
        $cutoff = Carbon::now()->subHours(24);

        $events = CalendarEvent::query()
            ->where('has_follow_up_task', false)
            ->where('start_time', '<=', $cutoff)
            ->get();

        $count = 0;

        foreach ($events as $event) {
            $description = "Meeting '{$event->title}' on {$event->start_time} has no follow-up task.";
            $count += $this->storeAlert("meeting_no_followup:{$event->id}", 'high', $description, $event->client_id);
        }

        return $count;
    }

    public function checkOverdueTasks(): int
    {
        $today = Carbon::today();

        $tasks = FreedcampTask::query()
            ->whereNotNull('due_date')
            ->where('status', '!=', 'done')
            ->where('due_date', '<', $today)
            ->get();

        $count = 0;

        foreach ($tasks as $task) {
            $dueDate = Carbon::parse($task->due_date);
            $daysOverdue = $dueDate->diffInDays($today);
            $severity = $daysOverdue >= 7 ? 'critical' : 'high';
            $description = "Task '{$task->title}' is {$daysOverdue} days overdue (due {$dueDate->toDateString()}).";

            $count += $this->storeAlert("task_overdue:{$task->id}", $severity, $description, $task->client_id);
        }

        return $count;
    }

    public function checkQABottleneck(): int
    {
        $cutoff = Carbon::now()->subHours(48);

        $tasks = FreedcampTask::query()
            ->where('status', 'qa')
            ->where('updated_at', '<=', $cutoff)
            ->get();

        $count = 0;

        foreach ($tasks as $task) {
            $description = "Task '{$task->title}' stuck in QA since {$task->updated_at}.";
            $count += $this->storeAlert("task_qa_bottleneck:{$task->id}", 'high', $description, $task->client_id);
        }

        return $count;
    }

    public function checkNamingViolations(): int
    {
        $today = Carbon::today();

        $tasks = FreedcampTask::query()
            ->where('naming_convention_valid', false)
            ->whereDate('created_at', $today)
            ->get();

        $count = 0;

        foreach ($tasks as $task) {
            $description = "Task '{$task->title}' created today violates naming convention.";
            $count += $this->storeAlert("task_naming_violation:{$task->id}", 'medium', $description, $task->client_id);
        }

        return $count;
    }

    public function checkTasksDoneNoTime(): int
    {
        $tasks = FreedcampTask::query()
            ->where('status', 'done')
            ->where('time_logged_minutes', 0)
            ->get();

        $count = 0;

        foreach ($tasks as $task) {
            $description = "Task '{$task->title}' marked done with zero time logged.";
            $count += $this->storeAlert("task_done_no_time:{$task->id}", 'low', $description, $task->client_id);
        }

        return $count;
    }

    public function checkSOPCompliance(): int
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $members = TeamMember::query()->where('is_active', true)->get();
        $count = 0;

        foreach ($members as $member) {
            $total = TimeEntry::query()
                ->where('member_id', $member->id)
                ->whereBetween('logged_at', [$start, $end])
                ->count();

            if ($total === 0) {
                continue;
            }

            $compliant = TimeEntry::query()
                ->where('member_id', $member->id)
                ->whereBetween('logged_at', [$start, $end])
                ->where('sop_compliant', true)
                ->count();

            $rate = $compliant / $total;

            if ($rate >= 0.8) {
                continue;
            }

            $description = "{$member->name} SOP compliance is ".round($rate * 100, 1)."% this month.";
            $count += $this->storeAlert('time_sop_compliance', 'high', $description, null, $member->id);
        }

        return $count;
    }

    public function checkZeroTimeLogged(): int
    {
        $start = Carbon::today()->startOfDay();
        $end = Carbon::today()->endOfDay();

        $members = TeamMember::query()->where('is_active', true)->get();
        $count = 0;

        foreach ($members as $member) {
            $hasEntry = TimeEntry::query()
                ->where('member_id', $member->id)
                ->whereBetween('logged_at', [$start, $end])
                ->exists();

            if ($hasEntry) {
                continue;
            }

            $description = "No time entries logged today for {$member->name}.";
            $count += $this->storeAlert('time_zero_logged', 'medium', $description, null, $member->id);
        }

        return $count;
    }

    public function checkContractUtilization(): int
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $clients = Client::query()->where('is_active', true)->get();
        $count = 0;

        foreach ($clients as $client) {
            $minutes = (int) TimeEntry::query()
                ->where('client_id', $client->id)
                ->whereBetween('logged_at', [$start, $end])
                ->sum('duration_minutes');

            $hours = $minutes / 60;
            $threshold = (float) $client->contract_hours * 1.2;

            if ($hours <= $threshold) {
                continue;
            }

            $description = "Delivered {$hours}h vs contracted {$client->contract_hours}h (over 120%).";
            $count += $this->storeAlert('contract_utilization', 'medium', $description, $client->id);
        }

        return $count;
    }

    private function storeAlert(string $type, string $severity, string $description, ?string $clientId = null, ?string $memberId = null): int
    {
        $key = [
            'type' => $type,
            'client_id' => $clientId,
            'member_id' => $memberId,
        ];

        $existing = Alert::query()->where($key)->first();

        $values = [
            'severity' => $existing && $existing->is_active ? $existing->severity : $severity,
            'description' => $existing && $existing->is_active ? $existing->description : $description,
            'triggered_at' => $existing && $existing->is_active ? $existing->triggered_at : now(),
            'dismissed_at' => $existing && $existing->is_active ? $existing->dismissed_at : null,
            'is_active' => true,
        ];

        Alert::query()->updateOrCreate($key, $values);

        if ($existing && $existing->is_active) {
            return 0;
        }

        return 1;
    }
}
