<?php

namespace App\Services\KPI;

use App\Models\CalendarEvent;
use App\Models\Client;
use App\Models\ClientHealthScore;
use App\Models\EmailRecord;
use App\Models\FreedcampTask;
use Carbon\Carbon;

class ClientHealthScoreService
{
    public function calculateAllScores(int $days = 30): int
    {
        $count = 0;

        $clients = Client::query()
            ->where('is_active', true)
            ->pluck('id');

        foreach ($clients as $clientId) {
            $this->calculateForClient($clientId, $days);
            $count++;
        }

        return $count;
    }

    public function calculateForClient(string $clientId, int $days = 30): ClientHealthScore
    {
        $from = Carbon::now()->subDays($days)->startOfDay();
        $to = Carbon::now();

        $sentimentScore = $this->calculateSentimentScore($clientId, $from, $to);
        $responseScore = $this->calculateResponseScore($clientId, $from, $to);
        $taskScore = $this->calculateTaskScore($clientId, $from, $to);
        $issueScore = $this->calculateIssueScore($clientId, $from, $to);
        $commScore = $this->calculateCommunicationScore($clientId, $from, $to);

        $overall = ($sentimentScore + $responseScore + $taskScore + $issueScore + $commScore) / 5;
        $label = $this->labelForScore($overall);

        return ClientHealthScore::query()->create([
            'client_id' => $clientId,
            'overall_score' => round($overall, 2),
            'sentiment_score' => round($sentimentScore, 2),
            'response_score' => round($responseScore, 2),
            'task_score' => round($taskScore, 2),
            'issue_score' => round($issueScore, 2),
            'comm_score' => round($commScore, 2),
            'health_label' => $label,
            'calculated_at' => now(),
        ]);
    }

    private function calculateSentimentScore(string $clientId, Carbon $from, Carbon $to): float
    {
        $avg = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->whereNotNull('sentiment_score')
            ->avg('sentiment_score');

        if ($avg === null) {
            return 50.0;
        }

        return min(100.0, max(0.0, (float) $avg * 100));
    }

    private function calculateResponseScore(string $clientId, Carbon $from, Carbon $to): float
    {
        $avg = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->whereNotNull('response_time_minutes')
            ->avg('response_time_minutes');

        if ($avg === null) {
            return 50.0;
        }

        $minutes = (float) $avg;

        if ($minutes <= 60) {
            return 100.0;
        }

        if ($minutes <= 240) {
            return 80.0;
        }

        if ($minutes <= 480) {
            return 60.0;
        }

        if ($minutes <= 1440) {
            return 40.0;
        }

        return 20.0;
    }

    private function calculateTaskScore(string $clientId, Carbon $from, Carbon $to): float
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

        if ($total === 0) {
            return 100.0;
        }

        return min(100.0, max(0.0, ($completed / $total) * 100));
    }

    private function calculateIssueScore(string $clientId, Carbon $from, Carbon $to): float
    {
        $total = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->count();

        if ($total === 0) {
            return 100.0;
        }

        $issueCount = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->where(function ($query): void {
                $query->whereIn('sentiment_label', ['negative', 'at_risk'])
                    ->orWhereJsonContains('flags', 'urgent')
                    ->orWhereJsonContains('flags', 'billing');
            })
            ->count();

        $ratio = $issueCount / $total;

        return min(100.0, max(0.0, 100 - ($ratio * 100)));
    }

    private function calculateCommunicationScore(string $clientId, Carbon $from, Carbon $to): float
    {
        $emailCount = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->count();

        $meetingCount = CalendarEvent::query()
            ->where('client_id', $clientId)
            ->whereBetween('start_time', [$from, $to])
            ->count();

        $total = $emailCount + $meetingCount;

        if ($total >= 8) {
            return 100.0;
        }

        if ($total >= 4) {
            return 80.0;
        }

        if ($total >= 2) {
            return 60.0;
        }

        if ($total >= 1) {
            return 40.0;
        }

        return 20.0;
    }

    private function labelForScore(float $score): string
    {
        if ($score >= 80) {
            return 'healthy';
        }

        if ($score >= 60) {
            return 'monitor';
        }

        return 'at_risk';
    }
}
