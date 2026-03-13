<?php

use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BusinessHealthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\KpiController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\TeamMemberController;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);
Route::get('/health/verbose', [HealthController::class, 'verbose']);

Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/auth/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

Route::prefix('v1')
	->middleware('auth:sanctum')
	->group(function (): void {
		// ── Read-only routes (all authenticated users) ──
		Route::get('/clients', [ClientController::class, 'index']);
		Route::get('/clients/{id}', [ClientController::class, 'show']);

		Route::get('/team-members', [TeamMemberController::class, 'index']);
		Route::get('/team-members/{id}', [TeamMemberController::class, 'show']);

		Route::get('/alerts', [AlertController::class, 'index']);
		Route::get('/alerts/history', [AlertController::class, 'history']);

		Route::get('/kpi/client/{id}', [KpiController::class, 'client']);
		Route::get('/kpi/team/{id}', [KpiController::class, 'team']);
		Route::get('/kpi/health-scores', [KpiController::class, 'healthScores']);

		Route::get('/sync/status', [SyncController::class, 'status']);
		Route::get('/sync/history', [SyncController::class, 'history']);

		Route::get('/business-health/summary', [BusinessHealthController::class, 'summary']);
		Route::get('/business-health/profitability', [BusinessHealthController::class, 'profitability']);

		Route::get('/settings/thresholds', [SettingsController::class, 'thresholds']);

		// ── Admin-only routes (writes, syncs, sensitive operations) ──
		Route::middleware('role.admin')->group(function (): void {
			Route::put('/clients/{id}', [ClientController::class, 'update']);
			Route::put('/team-members/{id}', [TeamMemberController::class, 'update']);
			Route::put('/alerts/{id}/dismiss', [AlertController::class, 'dismiss']);

			Route::post('/sync/run', [SyncController::class, 'run']);

			Route::post('/reports/generate', [ReportController::class, 'generate']);

			Route::post('/settings/thresholds', [SettingsController::class, 'saveThresholds']);
			Route::get('/settings/test-graph', [SettingsController::class, 'testGraph']);
			Route::get('/settings/test-freedcamp', [SettingsController::class, 'testFreedcamp']);
			Route::get('/settings/test-airtable', [SettingsController::class, 'testAirtable']);
			Route::get('/settings/test-claude', [SettingsController::class, 'testClaude']);
		});
	});
