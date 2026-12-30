<?php

use App\Http\Controllers\Api\AiReportController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GitHubController;
use App\Http\Controllers\Api\LearningRecordController;
use App\Http\Controllers\Api\MilestoneController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'app' => 'DevYear']));
Route::middleware(['throttle:60,1', 'devyear.token'])->group(function () {
    Route::get('/dashboard', DashboardController::class);
    Route::post('/github/sync', [GitHubController::class, 'sync']);
    Route::get('/repositories', [GitHubController::class, 'repositories']);
    Route::get('/commits', [GitHubController::class, 'commits']);
    Route::apiResource('/milestones', MilestoneController::class)->only(['index', 'store', 'destroy']);
    Route::apiResource('/learning-records', LearningRecordController::class)->only(['index', 'store', 'destroy']);
    Route::get('/ai/review', [AiReportController::class, 'show']);
    Route::post('/ai/generate-review', [AiReportController::class, 'generate']);
});
