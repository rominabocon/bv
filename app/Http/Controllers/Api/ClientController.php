<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientHealthScoreResource;
use App\Http\Resources\ClientResource;
use App\Http\Resources\EmailRecordResource;
use App\Http\Resources\FreedcampTaskResource;
use App\Http\Resources\KpiSnapshotResource;
use App\Http\Resources\TimeEntryResource;
use App\Models\Client;
use App\Models\ClientHealthScore;
use App\Models\EmailRecord;
use App\Models\FreedcampTask;
use App\Models\KpiSnapshot;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientController extends Controller
{
    public function index(): JsonResource
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $clients = Client::query()
            ->where('is_active', true)
            ->get()
            ->map(function (Client $client) use ($start, $end): Client {
                $latestHealth = $client->healthScores()
                    ->orderByDesc('calculated_at')
                    ->first();

                $openAlerts = $client->alerts()->where('is_active', true)->count();

                $minutes = (int) $client->timeEntries()
                    ->whereBetween('logged_at', [$start, $end])
                    ->sum('duration_minutes');

                $client->setRelation('latestHealthScore', $latestHealth);
                $client->setAttribute('open_alerts_count', $openAlerts);
                $client->setAttribute('hours_this_month', round($minutes / 60, 2));

                return $client;
            });

        return ClientResource::collection($clients);
    }

    public function show(string $id): JsonResource
    {
        $client = Client::query()->findOrFail($id);

        $kpiSnapshots = KpiSnapshot::query()
            ->where('client_id', $client->id)
            ->orderByDesc('calculated_at')
            ->get()
            ->groupBy('kpi_type')
            ->map(fn ($group) => KpiSnapshotResource::collection($group)->resolve());

        $recentEmails = EmailRecordResource::collection(
            EmailRecord::query()
                ->where('client_id', $client->id)
                ->orderByDesc('sent_at')
                ->limit(10)
                ->get()
        );

        $recentTasks = FreedcampTaskResource::collection(
            FreedcampTask::query()
                ->where('client_id', $client->id)
                ->orderByDesc('updated_at')
                ->limit(10)
                ->get()
        );

        $recentTimeEntries = TimeEntryResource::collection(
            TimeEntry::query()
                ->where('client_id', $client->id)
                ->orderByDesc('logged_at')
                ->limit(10)
                ->get()
        );

        $healthHistory = ClientHealthScoreResource::collection(
            ClientHealthScore::query()
                ->where('client_id', $client->id)
                ->orderByDesc('calculated_at')
                ->limit(12)
                ->get()
        );

        return JsonResource::make([
            'client' => new ClientResource($client),
            'kpis' => $kpiSnapshots,
            'recent_emails' => $recentEmails,
            'recent_tasks' => $recentTasks,
            'recent_time_entries' => $recentTimeEntries,
            'health_score_history' => $healthHistory,
        ]);
    }

    public function update(Request $request, string $id): JsonResource
    {
        $client = Client::query()->findOrFail($id);

        $data = $request->validate([
            'name' => ['sometimes', 'string'],
            'primary_email' => ['sometimes', 'email'],
            'email_domain' => ['sometimes', 'string'],
            'contract_hours' => ['nullable', 'numeric', 'min:0'],
            'monthly_rate' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $client->update($data);

        return new ClientResource($client);
    }
}
