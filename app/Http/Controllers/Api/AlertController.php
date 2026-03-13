<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlertResource;
use App\Models\Alert;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlertController extends Controller
{
    public function index(Request $request): JsonResource
    {
        $query = Alert::query()->where('is_active', true);

        if ($request->filled('severity')) {
            $query->where('severity', $request->string('severity')->toString());
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->string('client_id')->toString());
        }

        $alerts = $query
            ->orderByRaw("CASE severity WHEN 'critical' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 ELSE 5 END")
            ->orderByDesc('triggered_at')
            ->get();

        return AlertResource::collection($alerts);
    }

    public function dismiss(string $id): JsonResource
    {
        $alert = Alert::query()->findOrFail($id);

        $alert->update([
            'dismissed_at' => now(),
            'is_active' => false,
        ]);

        return new AlertResource($alert);
    }

    public function history(): JsonResource
    {
        $cutoff = Carbon::now()->subDays(30);

        $alerts = Alert::query()
            ->where('is_active', false)
            ->where('dismissed_at', '>=', $cutoff)
            ->orderByDesc('dismissed_at')
            ->get();

        return AlertResource::collection($alerts);
    }
}
