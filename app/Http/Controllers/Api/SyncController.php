<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SyncLogResource;
use App\Jobs\RunFullSyncJob;
use App\Models\SyncLog;
use Illuminate\Http\Resources\Json\JsonResource;

class SyncController extends Controller
{
    public function run(): JsonResource
    {
        $job = new RunFullSyncJob();
        dispatch($job);

        return JsonResource::make([
            'job_id' => $job->jobId,
        ]);
    }

    public function status(): JsonResource
    {
        $logs = SyncLog::query()
            ->orderByDesc('started_at')
            ->get()
            ->unique('service_name')
            ->values();

        return SyncLogResource::collection($logs);
    }

    public function history(): JsonResource
    {
        $logs = SyncLog::query()
            ->orderByDesc('started_at')
            ->limit(50)
            ->get();

        return SyncLogResource::collection($logs);
    }
}
