<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientHealthScoreResource;
use App\Http\Resources\KpiSnapshotResource;
use App\Models\Client;
use App\Models\ClientHealthScore;
use App\Models\KpiSnapshot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KpiController extends Controller
{
    public function client(string $id, Request $request): JsonResource
    {
        [$from, $to] = $this->parseDateRange($request);

        $snapshots = KpiSnapshot::query()
            ->where('client_id', $id)
            ->whereBetween('calculated_at', [$from, $to])
            ->orderByDesc('calculated_at')
            ->get()
            ->groupBy('kpi_type')
            ->map(fn ($group) => KpiSnapshotResource::collection($group)->resolve());

        return JsonResource::make([
            'client_id' => $id,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'snapshots' => $snapshots,
        ]);
    }

    public function team(string $id): JsonResource
    {
        $snapshots = KpiSnapshot::query()
            ->where('member_id', $id)
            ->orderByDesc('calculated_at')
            ->get()
            ->groupBy('kpi_type')
            ->map(fn ($group) => KpiSnapshotResource::collection($group)->resolve());

        return JsonResource::make([
            'member_id' => $id,
            'snapshots' => $snapshots,
        ]);
    }

    public function healthScores(): JsonResource
    {
        $scores = Client::query()
            ->where('is_active', true)
            ->get()
            ->map(function (Client $client) {
                return ClientHealthScore::query()
                    ->where('client_id', $client->id)
                    ->orderByDesc('calculated_at')
                    ->first();
            })
            ->filter();

        return ClientHealthScoreResource::collection($scores);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function parseDateRange(Request $request): array
    {
        $from = $request->query('from')
            ? Carbon::parse($request->query('from'))->startOfDay()
            : Carbon::now()->subDays(30)->startOfDay();

        $to = $request->query('to')
            ? Carbon::parse($request->query('to'))->endOfDay()
            : Carbon::now()->endOfDay();

        return [$from, $to];
    }
}
