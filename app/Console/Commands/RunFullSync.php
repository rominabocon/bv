<?php

namespace App\Console\Commands;

use App\Services\SyncOrchestratorService;
use Illuminate\Console\Command;

class RunFullSync extends Command
{
    protected $signature = 'tip:sync';

    protected $description = 'Run the full Bright Vessel data sync pipeline.';

    public function __construct(private readonly SyncOrchestratorService $orchestrator)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->line('Starting TIP sync with progress output.');

        $results = $this->orchestrator->runFullSync(
            true,
            false,
            function (int $percent, string $service, string $detail = ''): void {
            $message = 'Progress: '.$percent.'% - '.$service;
            if ($detail !== '') {
                $message .= ' ('.$detail.')';
            }

            $this->line($message);
            }
        );

        $rows = collect($results)->map(function (array $result): array {
            return [
                $result['service'] ?? 'unknown',
                $result['status'] ?? 'unknown',
                $result['records_processed'] ?? 0,
                isset($result['duration_ms']) ? $result['duration_ms'].' ms' : 'n/a',
            ];
        })->all();

        $this->table(['Service', 'Status', 'Records', 'Duration'], $rows);

        $failed = collect($results)->filter(fn (array $result) => ($result['status'] ?? '') === 'failed');
        if ($failed->isNotEmpty()) {
            $this->error('Some sync steps failed.');
            foreach ($failed as $result) {
                $this->line(($result['service'] ?? 'unknown').': '.($result['error_message'] ?? 'Unknown error'));
            }
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
