<?php

namespace App\Providers;

use App\Services\AlertService;
use App\Services\Airtable\AirtablePMStaffSyncService;
use App\Services\Airtable\AirtablePMTimeSyncService;
use App\Services\Airtable\AirtableApiClient;
use App\Services\Config\ApiConfigService;
use App\Services\SyncOrchestratorService;
use App\Services\Claude\ClaudeApiClient;
use App\Services\Claude\ReportNarrativeService;
use App\Services\Claude\SentimentAnalysisService;
use App\Services\Claude\SOPComplianceService;
use App\Services\Graph\AzureAuthService;
use App\Services\Graph\CalendarSyncService;
use App\Services\Graph\ClientEmailMapper;
use App\Services\Graph\EmailSyncService;
use App\Services\Freedcamp\FreedcampApiClient;
use App\Services\Freedcamp\MeetingFollowUpChecker;
use App\Services\Freedcamp\TaskSyncService;
use App\Services\KPI\CalendarKPIService;
use App\Services\KPI\ClientHealthScoreService;
use App\Services\KPI\EmailKPIService;
use App\Services\KPI\TaskKPIService;
use App\Services\KPI\TimeKPIService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ApiConfigService::class, function ($app) {
            return new ApiConfigService($app['config']->get('services', []));
        });

        $this->app->singleton(AzureAuthService::class, function ($app) {
            return new AzureAuthService($app->make(ApiConfigService::class));
        });

        $this->app->singleton(ClientEmailMapper::class, function () {
            return new ClientEmailMapper();
        });

        $this->app->singleton(EmailSyncService::class, function ($app) {
            return new EmailSyncService(
                $app->make(AzureAuthService::class),
                $app->make(ClientEmailMapper::class)
            );
        });

        $this->app->singleton(CalendarSyncService::class, function ($app) {
            return new CalendarSyncService(
                $app->make(AzureAuthService::class),
                $app->make(ClientEmailMapper::class)
            );
        });

        $this->app->singleton(FreedcampApiClient::class, function ($app) {
            return new FreedcampApiClient($app->make(ApiConfigService::class));
        });

        $this->app->singleton(AirtableApiClient::class, function ($app) {
            return new AirtableApiClient($app->make(ApiConfigService::class));
        });

        $this->app->singleton(TaskSyncService::class, function ($app) {
            return new TaskSyncService(
                $app->make(FreedcampApiClient::class),
                $app->make(ApiConfigService::class)
            );
        });

        $this->app->singleton(AirtablePMStaffSyncService::class, function ($app) {
            return new AirtablePMStaffSyncService(
                $app->make(AirtableApiClient::class),
                $app->make(ApiConfigService::class)
            );
        });

        $this->app->singleton(AirtablePMTimeSyncService::class, function ($app) {
            return new AirtablePMTimeSyncService(
                $app->make(AirtableApiClient::class),
                $app->make(ApiConfigService::class)
            );
        });

        $this->app->singleton(MeetingFollowUpChecker::class, function () {
            return new MeetingFollowUpChecker();
        });

        $this->app->singleton(ClaudeApiClient::class, function ($app) {
            return new ClaudeApiClient($app->make(ApiConfigService::class));
        });

        $this->app->singleton(SentimentAnalysisService::class, function ($app) {
            return new SentimentAnalysisService($app->make(ClaudeApiClient::class));
        });

        $this->app->singleton(SOPComplianceService::class, function ($app) {
            return new SOPComplianceService($app->make(ClaudeApiClient::class));
        });

        $this->app->singleton(ReportNarrativeService::class, function ($app) {
            return new ReportNarrativeService($app->make(ClaudeApiClient::class));
        });

        $this->app->singleton(AlertService::class, function () {
            return new AlertService();
        });

        $this->app->singleton(SyncOrchestratorService::class);

        $this->app->singleton(EmailKPIService::class, function () {
            return new EmailKPIService();
        });

        $this->app->singleton(CalendarKPIService::class, function () {
            return new CalendarKPIService();
        });

        $this->app->singleton(TaskKPIService::class, function () {
            return new TaskKPIService();
        });

        $this->app->singleton(TimeKPIService::class, function () {
            return new TimeKPIService();
        });

        $this->app->singleton(ClientHealthScoreService::class, function () {
            return new ClientHealthScoreService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
