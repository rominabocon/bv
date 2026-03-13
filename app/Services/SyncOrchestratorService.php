<?php

namespace App\Services;

use App\Models\Client;
use App\Models\FreedcampTask;
use App\Models\SyncLog;
use App\Models\TeamMember;
use App\Services\Airtable\AirtablePMStaffSyncService;
use App\Services\Airtable\AirtablePMTimeSyncService;
use App\Services\Claude\SentimentAnalysisService;
use App\Services\Claude\SOPComplianceService;
use App\Services\Freedcamp\TaskSyncService;
use App\Services\Graph\CalendarSyncService;
use App\Services\Graph\EmailSyncService;
use App\Services\KPI\CalendarKPIService;
use App\Services\KPI\ClientHealthScoreService;
use App\Services\KPI\EmailKPIService;
use App\Services\KPI\TaskKPIService;
use App\Services\KPI\TimeKPIService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncOrchestratorService
{
    public function __construct(
        private readonly EmailSyncService $emailSyncService,
        private readonly CalendarSyncService $calendarSyncService,
        private readonly TaskSyncService $taskSyncService,
    private readonly AirtablePMStaffSyncService $airtablePMStaffSyncService,
    private readonly AirtablePMTimeSyncService $airtablePMTimeSyncService,
        private readonly SentimentAnalysisService $sentimentAnalysisService,
        private readonly SOPComplianceService $sopComplianceService,
        private readonly ClientHealthScoreService $clientHealthScoreService,
        private readonly EmailKPIService $emailKpiService,
        private readonly CalendarKPIService $calendarKpiService,
        private readonly TaskKPIService $taskKpiService,
        private readonly TimeKPIService $timeKpiService,
        private readonly AlertService $alertService
    ) {
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function runFullSync(bool $skipClaude = false, bool $forceClaude = false, ?callable $progressCallback = null): array
    {
        $start = microtime(true);
        $results = [];

        $emailSince = $this->graphEmailSince();
        $calendarStart = $emailSince->copy();
        $calendarEnd = Carbon::now();
        $freedcampSince = $calendarStart->copy();

        $steps = [
            ['graph_email', fn () => $this->emailSyncService->syncAllMembers($emailSince)],
            ['graph_calendar', fn () => $this->calendarSyncService->syncAllMembers($calendarStart, $calendarEnd)],
        ];

        if ($this->syncScope() !== 'graph') {
            $steps = array_merge($steps, [
                ['freedcamp_tasks', function () use ($freedcampSince): int {
                    $projects = $this->taskSyncService->syncAllProjects($freedcampSince);

                    return array_sum(array_map(fn (array $project) => (int) ($project['tasks_synced'] ?? 0), $projects));
                }],
                ['airtable_staff', fn () => $this->airtablePMStaffSyncService->sync()],
                ['airtable_time', fn () => $this->airtablePMTimeSyncService->sync()],
            ]);
        }

        if ($this->syncScope() !== 'graph') {
            $steps = array_merge($steps, [
                ['kpi_calculation', fn () => $this->calculateKpisInternal()],
                ['alert_engine', fn () => $this->alertService->checkAllAlerts()],
            ]);
        }

        $shouldRunClaude = $forceClaude || $this->claudeEnabled();
        if (!$skipClaude && $shouldRunClaude && $this->syncScope() !== 'graph') {
            array_splice($steps, 11, 0, [
                ['claude_sentiment', fn () => $this->sentimentAnalysisService->analyzeUnprocessedEmails()],
                ['claude_sop', fn () => $this->sopComplianceService->reviewAllPendingEntries()],
            ]);
        }

        $totalSteps = count($steps);
        foreach ($steps as $index => [$service, $callback]) {
            $percent = $this->percentForStep($index + 1, $totalSteps);
            if ($progressCallback) {
                $progressCallback($percent, (string) $service, 'starting');
            }

            if ($service === 'airtable_time') {
                $this->airtablePMTimeSyncService->setProgressCallback(function (string $stage, array $context) use ($progressCallback, $percent, $service): void {
                    if (!$progressCallback) {
                        return;
                    }

                    $detail = $stage === 'page'
                        ? 'processed '.$context['total'].' entries (+'.$context['page_records'].' this page)'
                        : ($context['message'] ?? 'processing');

                    $progressCallback($percent, (string) $service, $detail);
                });
            }

            if ($service === 'claude_sop') {
                $this->sopComplianceService->setProgressCallback(function (string $stage, array $context) use ($progressCallback, $percent, $service): void {
                    if (!$progressCallback) {
                        return;
                    }

                    $remaining = $context['remaining'] ?? null;
                    $remainingText = $remaining !== null ? ' ('.$remaining.' remaining)' : '';
                    $detail = match ($stage) {
                        'batch_start' => 'starting batch of '.$context['batch_count'].' entries'.$remainingText,
                        'batch_complete' => 'processed '.$context['processed_total'].' entries total'.$remainingText,
                        'complete' => 'completed '.$context['processed_total'].' entries'.$remainingText,
                        default => 'processing',
                    };

                    $progressCallback($percent, (string) $service, $detail);
                });
            }

            $results[] = $this->runWithLog((string) $service, $callback);

            if ($service === 'airtable_time') {
                $this->airtablePMTimeSyncService->setProgressCallback(null);
            }

            if ($service === 'claude_sop') {
                $this->sopComplianceService->setProgressCallback(null);
            }

            if ($progressCallback) {
                $progressCallback($percent, (string) $service, 'finished');
            }
        }

        $durationMs = (int) round((microtime(true) - $start) * 1000);
        Log::info('Full sync completed.', ['duration_ms' => $durationMs]);

        return $results;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function syncGraph(): array
    {
        $emailSince = $this->graphEmailSince();
        $calendarStart = $emailSince->copy();
        $calendarEnd = Carbon::now();

        return [
            $this->runWithLog('graph_email', fn () => $this->emailSyncService->syncAllMembers($emailSince)),
            $this->runWithLog('graph_calendar', fn () => $this->calendarSyncService->syncAllMembers($calendarStart, $calendarEnd)),
        ];
    }

    private function graphEmailSince(): Carbon
    {
        $configured = (string) config('services.microsoft_graph.email_since', '');
        if ($configured !== '') {
            return Carbon::parse($configured);
        }

        return Carbon::now()->subDays(7);
    }

    private function syncScope(): string
    {
        return strtolower((string) config('services.tip.sync_scope', 'full'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function syncFreedcamp(): array
    {
        $since = Carbon::now()->subDays(7);

        $tasksResult = $this->runWithLog('freedcamp_tasks', function () use ($since): int {
            $projects = $this->taskSyncService->syncAllProjects($since);

            return array_sum(array_map(fn (array $project) => (int) ($project['tasks_synced'] ?? 0), $projects));
        });

        return [$tasksResult];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function syncAirtablePM(): array
    {
        return [
            $this->runWithLog('airtable_staff', fn () => $this->airtablePMStaffSyncService->sync()),
            $this->runWithLog('airtable_time', fn () => $this->airtablePMTimeSyncService->sync()),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function runClaudeAnalysis(): array
    {
        return [
            $this->runWithLog('claude_sentiment', fn () => $this->sentimentAnalysisService->analyzeUnprocessedEmails()),
            $this->runWithLog('claude_sop', fn () => $this->sopComplianceService->reviewAllPendingEntries()),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function calculateKPIs(): array
    {
        return [
            $this->runWithLog('kpi_calculation', fn () => $this->calculateKpisInternal()),
        ];
    }

    private function calculateKpisInternal(): int
    {
        $processed = 0;
        $from = Carbon::now()->subDays(30);
        $to = Carbon::now();

        $processed += $this->clientHealthScoreService->calculateAllScores();

        $clients = Client::query()->where('is_active', true)->pluck('id');
        foreach ($clients as $clientId) {
            $this->emailKpiService->getAverageResponseTime($clientId, $from, $to);
            $this->emailKpiService->getUnansweredEmailCount($clientId, 24);
            $this->emailKpiService->getSentimentTrend($clientId, 30);

            $this->calendarKpiService->getMeetingHours($clientId, $from, $to);
            $this->calendarKpiService->getMeetingVsWorkRatio($clientId, $from, $to);

            $this->taskKpiService->getOverdueTasks($clientId);
            $this->taskKpiService->getCompletionRate($clientId, $from, $to);

            $this->timeKpiService->getTotalHoursForClient($clientId, $from, $to);
            $this->timeKpiService->getAverageEntryDurationForClient($clientId, $from, $to);
            $processed++;
        }

        $this->emailKpiService->getClientsWithNoRecentContact(14);
        $this->calendarKpiService->getMeetingsWithNoFollowUp($from, $to);
        $this->taskKpiService->getTasksInQAOverdue(48);
        $this->taskKpiService->getTasksSkippingQA($from, $to);
        $this->taskKpiService->getTasksDoneWithNoTime();

        $projectIds = FreedcampTask::query()->distinct()->pluck('project_id');
        foreach ($projectIds as $projectId) {
            $this->taskKpiService->getNamingComplianceRate($projectId);
        }

        $members = TeamMember::query()->where('is_active', true)->pluck('id');
        foreach ($members as $memberId) {
            $this->timeKpiService->getTotalHoursForMember($memberId, $from, $to);
            $this->timeKpiService->getSopComplianceRateForMember($memberId, $from, $to);
        }

        $this->timeKpiService->getNonCompliantEntries($from, $to);

        return $processed;
    }

    private function boolConfig(string $key, bool $default): bool
    {
        $value = config($key, $default);
        if (is_bool($value)) {
            return $value;
        }

        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        return $parsed ?? $default;
    }

    private function percentForStep(int $step, int $totalSteps): int
    {
        if ($totalSteps <= 0) {
            return 100;
        }

        return max(1, min(100, (int) round(($step / $totalSteps) * 100)));
    }

    private function claudeEnabled(): bool
    {
        return (bool) config('services.claude.enabled', true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function runAlerts(): array
    {
        return [
            $this->runWithLog('alert_engine', fn () => $this->alertService->checkAllAlerts()),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function runWithLog(string $serviceName, callable $callback): array
    {
        $startedAt = now();
        $timerStart = microtime(true);

        $log = SyncLog::query()->create([
            'service_name' => $serviceName,
            'started_at' => $startedAt,
            'status' => 'running',
            'records_processed' => 0,
        ]);

        try {
            $records = $callback();
            $processed = $this->normalizeRecordsProcessed($records);

            $log->update([
                'completed_at' => now(),
                'status' => 'succeeded',
                'records_processed' => $processed,
                'error_message' => null,
            ]);

            return [
                'service' => $serviceName,
                'status' => 'succeeded',
                'records_processed' => $processed,
                'duration_ms' => (int) round((microtime(true) - $timerStart) * 1000),
                'error_message' => null,
            ];
        } catch (Throwable $exception) {
            $log->update([
                'completed_at' => now(),
                'status' => 'failed',
                'records_processed' => 0,
                'error_message' => $exception->getMessage(),
            ]);

            return [
                'service' => $serviceName,
                'status' => 'failed',
                'records_processed' => 0,
                'duration_ms' => (int) round((microtime(true) - $timerStart) * 1000),
                'error_message' => $exception->getMessage(),
            ];
        }
    }

    private function normalizeRecordsProcessed(mixed $records): int
    {
        if (is_int($records)) {
            return $records;
        }

        if (is_array($records)) {
            return count($records);
        }

        return 0;
    }
}
