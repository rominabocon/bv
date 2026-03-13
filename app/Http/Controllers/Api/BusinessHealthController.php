<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Models\TimeEntry;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BusinessHealthController extends Controller
{
    public function summary(): JsonResource
    {
        $activeClients = Client::query()->where('is_active', true)->count();

        return JsonResource::make([
            'active_clients' => $activeClients,
        ]);
    }

    public function profitability(): JsonResource
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $clients = Client::query()->where('is_active', true)->get();

        $rows = $clients->map(function (Client $client) use ($start, $end): array {
            $minutes = (int) TimeEntry::query()
                ->where('client_id', $client->id)
                ->whereBetween('logged_at', [$start, $end])
                ->sum('duration_minutes');

            $hours = round($minutes / 60, 2);
            $rate = $hours > 0 ? round(((float) $client->monthly_rate) / $hours, 2) : null;

            return [
                'client' => new ClientResource($client),
                'hours_delivered' => $hours,
                'effective_hourly_rate' => $rate,
                'monthly_rate' => $client->monthly_rate,
            ];
        })->sortByDesc(fn (array $row) => $row['effective_hourly_rate'] ?? -1)->values();

        return JsonResource::make($rows);
    }
}
