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

// Gemini Proxy (Internal/Gateway - for shared hosting firewall bypass)
Route::post('/gemini/generate', [App\Http\Controllers\Api\GeminiController::class, 'generate']);
