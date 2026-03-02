<?php

use App\Http\Controllers\Api\V1\CampaignController;
use App\Http\Controllers\Api\V1\LocationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ReportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::apiResource('campaigns', CampaignController::class);
    Route::apiResource('locations', LocationController::class);
    Route::get('campaigns/{campaign}/locations', [CampaignController::class, 'locations']);
    Route::post('campaigns/{campaign}/locations', [CampaignController::class, 'attachLocations']);
    Route::delete('campaigns/{campaign}/locations/{location}', [CampaignController::class, 'detachLocation']);
    Route::patch('campaigns/{campaign}/locations/{location}', [CampaignController::class, 'updateLocationPivot']);
    Route::get('reports/campaigns', [ReportController::class, 'campaigns']);
    });
