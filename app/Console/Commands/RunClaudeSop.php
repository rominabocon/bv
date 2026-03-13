<?php

namespace App\Console\Commands;

use App\Services\Claude\SOPComplianceService;
use Illuminate\Console\Command;

class RunClaudeSop extends Command
{
    protected $signature = 'claude:sop
        {--limit= : Max entries per batch (overrides CLAUDE_SOP_LIMIT)}
        {--max-batches= : Max batches per run (overrides CLAUDE_SOP_MAX_BATCHES)}
        {--projects= : Comma-separated project names (overrides CLAUDE_SOP_PROJECTS)}';

    protected $description = 'Run Claude SOP compliance analysis on demand.';

    public function __construct(private readonly SOPComplianceService $sopComplianceService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->applyOverrides();

        $this->line('Starting Claude SOP analysis.');

        $this->sopComplianceService->setProgressCallback(function (string $stage, array $context): void {
            $remaining = $context['remaining'] ?? null;
            $remainingText = $remaining !== null ? ' ('.$remaining.' remaining)' : '';

            $message = match ($stage) {
                'batch_start' => 'Starting batch of '.$context['batch_count'].' entries'.$remainingText,
                'batch_complete' => 'Processed '.$context['processed_total'].' entries total'.$remainingText,
                'complete' => 'Completed '.$context['processed_total'].' entries'.$remainingText,
                default => 'Processing',
            };

            $this->line($message);
        });

        $processed = $this->sopComplianceService->reviewAllPendingEntries();

        $this->line('Claude SOP run finished. Total processed: '.$processed);

        return Command::SUCCESS;
    }

    private function applyOverrides(): void
    {
        $limit = $this->option('limit');
        if ($limit !== null && $limit !== '') {
            config(['services.claude_sop.limit' => (int) $limit]);
        }

        $maxBatches = $this->option('max-batches');
        if ($maxBatches !== null && $maxBatches !== '') {
            config(['services.claude_sop.max_batches' => (int) $maxBatches]);
        }

        $projects = $this->option('projects');
        if ($projects !== null && $projects !== '') {
            config(['services.claude_sop.projects' => (string) $projects]);
        }
    }
}
