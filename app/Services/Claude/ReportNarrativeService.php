<?php

namespace App\Services\Claude;

use App\Models\CalendarEvent;
use App\Models\Client;
use App\Models\EmailRecord;
use App\Models\FreedcampTask;
use App\Models\KpiSnapshot;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Support\Arr;

class ReportNarrativeService
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You are a Bright Vessel client reporting assistant. Write in a professional, concise agency voice.
Return STRICT JSON with keys: executive_summary, work_completed, consulting_provided, tools_provided, kpi_summary, upcoming_priorities.
No markdown, no extra text.
PROMPT;

    public function __construct(private readonly ClaudeApiClient $client)
    {
    }

    /**
     * @return array<string, mixed>
     */
    public function generateClientReport(string $clientId, Carbon $startDate, Carbon $endDate): array
    {
        $client = Client::query()->findOrFail($clientId);

        $emails = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$startDate, $endDate])
            ->get(['subject', 'sent_at', 'sentiment_label']);

        $tasks = FreedcampTask::query()
            ->where('client_id', $clientId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get(['title', 'status', 'completed_at']);

        $timeEntries = TimeEntry::query()
            ->where('client_id', $clientId)
            ->whereBetween('logged_at', [$startDate, $endDate])
            ->get(['title', 'duration_minutes', 'logged_at']);

        $meetings = CalendarEvent::query()
            ->where('client_id', $clientId)
            ->whereBetween('start_time', [$startDate, $endDate])
            ->get(['title', 'start_time', 'end_time']);

        $kpis = KpiSnapshot::query()
            ->where('client_id', $clientId)
            ->whereBetween('calculated_at', [$startDate, $endDate])
            ->get(['kpi_type', 'value', 'period']);

        $payload = [
            'client' => [
                'name' => $client->name,
                'contract_hours' => $client->contract_hours,
                'monthly_rate' => $client->monthly_rate,
            ],
            'summary' => [
                'email_count' => $emails->count(),
                'task_count' => $tasks->count(),
                'time_entries' => $timeEntries->count(),
                'meeting_count' => $meetings->count(),
                'kpi_count' => $kpis->count(),
            ],
            'emails' => $emails->map(fn ($email) => [
                'subject' => $email->subject,
                'sent_at' => $email->sent_at?->toDateTimeString(),
                'sentiment_label' => $email->sentiment_label,
            ])->values(),
            'tasks' => $tasks->map(fn ($task) => [
                'title' => $task->title,
                'status' => $task->status,
                'completed_at' => $task->completed_at?->toDateTimeString(),
            ])->values(),
            'time_entries' => $timeEntries->map(fn ($entry) => [
                'title' => $entry->title,
                'duration_minutes' => $entry->duration_minutes,
                'logged_at' => $entry->logged_at?->toDateTimeString(),
            ])->values(),
            'meetings' => $meetings->map(fn ($meeting) => [
                'title' => $meeting->title,
                'start_time' => $meeting->start_time?->toDateTimeString(),
                'end_time' => $meeting->end_time?->toDateTimeString(),
            ])->values(),
            'kpis' => $kpis->map(fn ($kpi) => [
                'kpi_type' => $kpi->kpi_type,
                'value' => $kpi->value,
                'period' => $kpi->period,
            ])->values(),
        ];

        $userMessage = json_encode($payload, JSON_THROW_ON_ERROR);

        if (strlen($userMessage) > 30000) {
            $userMessage = json_encode(Arr::only($payload, ['client', 'summary']), JSON_THROW_ON_ERROR);
        }

        $response = $this->client->sendMessageAsJson(self::SYSTEM_PROMPT, $userMessage, 2000);

        return $response ?? [];
    }
}
