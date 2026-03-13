<?php

namespace App\Jobs;

use App\Services\SyncOrchestratorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class RunFullSyncJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public string $jobId;

    public function __construct()
    {
        $this->jobId = (string) Str::uuid();
    }

    public function handle(SyncOrchestratorService $orchestrator): void
    {
        $orchestrator->runFullSync();
    }
}
