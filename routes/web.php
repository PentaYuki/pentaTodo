<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\DashboardController;

// Main frontend route
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/register', [AuthController::class, 'register']);

// Authenticated API routes
Route::middleware(['auth.jwt'])->group(function () {
    Route::get('/api/me', [AuthController::class, 'me']);
    
    // Dashboard and Notifications
    Route::get('/api/stats', [DashboardController::class, 'stats']);
    Route::get('/api/notifications', [DashboardController::class, 'notifications']);
    
    // Tasks
    Route::get('/api/tasks', [TaskController::class, 'index']);
    Route::post('/api/tasks', [TaskController::class, 'store']);
    Route::put('/api/tasks/{id}/status', [TaskController::class, 'updateStatus']);
    
    // Approvals
    Route::get('/api/approvals', [ApprovalController::class, 'index']);
    Route::post('/api/approvals', [ApprovalController::class, 'store']);
    Route::post('/api/approvals/{id}/action', [ApprovalController::class, 'action']);
    
    // Activities
    Route::get('/api/activities', [ActivityController::class, 'index']);
    Route::post('/api/activities', [ActivityController::class, 'store']);
    Route::put('/api/activities/{id}', [ActivityController::class, 'update']);
    Route::delete('/api/activities/{id}', [ActivityController::class, 'destroy']);
    
    // AI Integration
    Route::get('/api/ai-memory', [DashboardController::class, 'getAiMemory']);
    Route::post('/api/ai-memory', [DashboardController::class, 'saveAiMemory']);
    Route::delete('/api/ai-memory/{id}', [DashboardController::class, 'clearAiMemory']);
    Route::get('/api/ai-logs', [DashboardController::class, 'getAiLogs']);
    Route::post('/api/ai-simulate', [DashboardController::class, 'simulateAiAgent']);
});
