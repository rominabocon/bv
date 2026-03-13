<?php

namespace App\Services\KPI;

use App\Models\Client;
use App\Models\EmailRecord;
use App\Models\KpiSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmailKPIService
{
    public function getAverageResponseTime(string $clientId, Carbon $from, Carbon $to): float
    {
        $avg = (float) EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, $to])
            ->whereNotNull('response_time_minutes')
            ->avg('response_time_minutes');

        $this->saveSnapshot($clientId, null, 'email_avg_response_time', $avg, $this->periodLabel($from, $to));

        return $avg;
    }

    public function getUnansweredEmailCount(string $clientId, int $olderThanHours): int
    {
        $cutoff = Carbon::now()->subHours($olderThanHours);

        $count = EmailRecord::query()
            ->where('client_id', $clientId)
            ->whereNull('first_replied_at')
            ->where('sent_at', '<=', $cutoff)
            ->count();

        $this->saveSnapshot($clientId, null, 'email_unanswered_count', $count, 'older_than_'.$olderThanHours.'h');

        return $count;
    }

    /**
     * @return array<string, float>
     */
    public function getSentimentTrend(string $clientId, int $days): array
    {
        $from = Carbon::now()->subDays($days)->startOfDay();

        $rows = EmailRecord::query()
            ->selectRaw('DATE(sent_at) as day, AVG(sentiment_score) as score')
            ->where('client_id', $clientId)
            ->whereBetween('sent_at', [$from, Carbon::now()])
            ->whereNotNull('sentiment_score')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $trend = $rows->mapWithKeys(fn ($row) => [$row->day => (float) $row->score])->all();
        $average = count($trend) > 0 ? array_sum($trend) / count($trend) : 0.0;

        $this->saveSnapshot($clientId, null, 'email_sentiment_trend_avg', $average, 'last_'.$days.'d');

        return $trend;
    }

    /**
     * @return Collection<int, string>
     */
    public function getClientsWithNoRecentContact(int $silentDays): Collection
    {
        $cutoff = Carbon::now()->subDays($silentDays);

        $clientIds = Client::query()
            ->where('is_active', true)
            ->whereDoesntHave('emailRecords', function ($query) use ($cutoff) {
                $query->where('sent_at', '>=', $cutoff);
            })
            ->pluck('id');

        $this->saveSnapshot(null, null, 'email_clients_no_contact', $clientIds->count(), 'silent_'.$silentDays.'d');

        return $clientIds;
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
