<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\RiskController;
use App\Http\Controllers\Api\MaintenanceController;
use App\Http\Controllers\Api\RiskAssessmentController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    Route::post('/register', [AuthController::class, 'register'])->middleware('auth:sanctum');
    Route::get('/users', [AuthController::class, 'getUsers'])->middleware('auth:sanctum');
    Route::put('/users/{id}/status', [AuthController::class, 'updateUserStatus'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Dashboard Routes
Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/asset-performance', [DashboardController::class, 'assetPerformance']);
    Route::get('/risk-analysis', [DashboardController::class, 'riskAnalysis']);
});

// Asset Routes (protected)
Route::middleware('auth:sanctum')->prefix('assets')->group(function () {
    Route::get('/', [AssetController::class, 'index']);
    Route::post('/', [AssetController::class, 'store']);
    Route::get('/statistics', [AssetController::class, 'statistics']);
    Route::get('/category/{category}', [AssetController::class, 'byCategory']);
    Route::get('/{asset}', [AssetController::class, 'show']);
    Route::put('/{asset}', [AssetController::class, 'update']);
    Route::delete('/{asset}', [AssetController::class, 'destroy']);
});

// Risk Routes (protected)
Route::middleware('auth:sanctum')->prefix('risks')->group(function () {
    Route::get('/', [RiskController::class, 'index']);
    Route::post('/', [RiskController::class, 'store']);
    Route::get('/statistics', [RiskController::class, 'statistics']);
    Route::get('/high-priority', [RiskController::class, 'highPriority']);
    Route::get('/asset/{asset_id}', [RiskController::class, 'byAsset']);
    Route::get('/{risk}', [RiskController::class, 'show']);
    Route::put('/{risk}', [RiskController::class, 'update']);
    Route::delete('/{risk}', [RiskController::class, 'destroy']);
});

// Maintenance Routes (protected)
Route::middleware('auth:sanctum')->prefix('maintenance')->group(function () {
    Route::get('/', [MaintenanceController::class, 'index']);
    Route::post('/', [MaintenanceController::class, 'store']);
    Route::get('/statistics', [MaintenanceController::class, 'statistics']);
    Route::get('/upcoming', [MaintenanceController::class, 'upcoming']);
    Route::get('/asset/{asset_id}', [MaintenanceController::class, 'byAsset']);
    Route::get('/{maintenanceRecord}', [MaintenanceController::class, 'show']);
    Route::put('/{maintenanceRecord}', [MaintenanceController::class, 'update']);
    Route::delete('/{maintenanceRecord}', [MaintenanceController::class, 'destroy']);
});

// Risk Assessment Routes (protected)
Route::middleware('auth:sanctum')->prefix('risk-assessments')->group(function () {
    Route::get('/', [RiskAssessmentController::class, 'index']);
    Route::post('/', [RiskAssessmentController::class, 'store']);
    Route::get('/statistics', [RiskAssessmentController::class, 'statistics']);
    Route::get('/recent', [RiskAssessmentController::class, 'recent']);
    Route::get('/risk/{risk_id}', [RiskAssessmentController::class, 'byRisk']);
    Route::get('/{riskAssessment}', [RiskAssessmentController::class, 'show']);
    Route::put('/{riskAssessment}', [RiskAssessmentController::class, 'update']);
    Route::delete('/{riskAssessment}', [RiskAssessmentController::class, 'destroy']);
});
