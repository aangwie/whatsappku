<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Support\Facades\Route;

// API routes with API key authentication
Route::middleware(ApiKeyMiddleware::class)->group(function () {
    Route::post('/send', [ApiController::class, 'send']);
    Route::get('/status', [ApiController::class, 'status']);
});

// Device Logging (Internal/Gateway)
Route::post('/device/log', [App\Http\Controllers\Api\DeviceLogController::class, 'store']);

// Deepseek Proxy (Internal/Gateway - for shared hosting firewall bypass)
Route::post('/deepseek/generate', [App\Http\Controllers\Api\DeepseekController::class, 'generate']);

// Unified AI Proxy (Internal/Gateway - for all AI providers)
Route::post('/ai/generate', [App\Http\Controllers\Api\AiController::class, 'generate']);

