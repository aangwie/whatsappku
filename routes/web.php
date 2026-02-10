<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\UpdateController;
use App\Http\Controllers\Admin\SmtpController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\DeviceController as AdminDeviceController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Client\ClientPackageController;
use App\Http\Controllers\Client\ClientOrderController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Client\DeviceController;
use App\Http\Controllers\Client\ClientMessageController;
use App\Http\Controllers\Admin\AdminMultimediaMessageController;
use App\Http\Controllers\Client\ClientMultimediaMessageController;
use App\Http\Controllers\Client\SettingsController;
use App\Http\Controllers\ContactGroupController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

// Public API routes with API key authentication
Route::middleware(\App\Http\Middleware\ApiKeyMiddleware::class)->group(function () {
    Route::post('/send-message', [ApiController::class, 'send'])->name('api.send');
    Route::get('/check-status', [ApiController::class, 'status'])->name('api.status');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registration
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/activate/{token}', [RegisterController::class, 'activate'])->name('activate');

    // Password Reset
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Documentation - accessible to all authenticated users
    Route::get('/documentation', function () {
        return view('documentation');
    })->name('documentation');

    // Contact Management
    Route::resource('contact-groups', ContactGroupController::class)->except(['create', 'show', 'edit']);
    Route::get('contacts/template', [ContactController::class, 'downloadTemplate'])->name('contacts.template');
    Route::post('contacts/import', [ContactController::class, 'import'])->name('contacts.import');
    Route::resource('contacts', ContactController::class)->except(['create', 'show', 'edit']);

    // Admin routes
    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/gateway-status', [AdminDashboardController::class, 'gatewayStatus'])->name('gateway.status');
            Route::get('/installation-guide', function () {
                return view('admin.guide');
            })->name('guide');

            // Client management
            Route::resource('clients', ClientController::class)->except(['show']);
            Route::post('/clients/{client}/regenerate-api-key', [ClientController::class, 'regenerateApiKey'])
                ->name('clients.regenerate-api-key');

            // Package management
            Route::resource('packages', AdminPackageController::class)->except(['create', 'show', 'edit']);

            // Orders
            Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::post('orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
            Route::post('orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
            Route::post('orders/{order}/extend', [AdminOrderController::class, 'extend'])->name('orders.extend');
            Route::post('orders/{order}/revoke', [AdminOrderController::class, 'revoke'])->name('orders.revoke');
            Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

            // Messages
            Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
            Route::post('/messages/send', [AdminMessageController::class, 'send'])->name('messages.send');
            Route::delete('/messages/delete-all', [AdminMessageController::class, 'deleteAll'])->name('messages.delete-all');
            Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

            // Multimedia Messages
            Route::get('/messages/multimedia', [AdminMultimediaMessageController::class, 'index'])->name('messages.multimedia.index');
            Route::post('/messages/multimedia', [AdminMultimediaMessageController::class, 'send'])->name('messages.multimedia.send');

            // SMTP Settings
            Route::get('/smtp', [SmtpController::class, 'index'])->name('smtp.index');
            Route::put('/smtp', [SmtpController::class, 'update'])->name('smtp.update');
            Route::post('/smtp/test', [SmtpController::class, 'test'])->name('smtp.test');

            // Update System
            Route::get('/update', [UpdateController::class, 'index'])->name('update.index');
            Route::post('/update/settings', [UpdateController::class, 'updateSettings'])->name('update.settings');
            Route::post('/update/check', [UpdateController::class, 'checkUpdate'])->name('update.check');
            Route::post('/update/init', [UpdateController::class, 'initializeRepo'])->name('update.init');
            Route::post('/update/do', [UpdateController::class, 'doUpdate'])->name('update.do');
            Route::post('/update/clear-config', [UpdateController::class, 'clearConfig'])->name('update.clear-config');
            Route::post('/update/clear-cache', [UpdateController::class, 'clearCache'])->name('update.clear-cache');

            // System Settings (Gateway URL)
            Route::get('/settings', [SystemSettingsController::class, 'index'])->name('settings.index');
            Route::put('/settings', [SystemSettingsController::class, 'update'])->name('settings.update');
            Route::post('/settings/storage-link', [SystemSettingsController::class, 'linkStorage'])->name('settings.storage-link');
            Route::post('/settings/favicon', [SystemSettingsController::class, 'updateFavicon'])->name('settings.favicon');
            Route::post('/settings/https', [AdminDashboardController::class, 'updateHttpsSetting'])->name('settings.https.update');

            // Admin Perangkat Saya (Test Devices)
            Route::get('/devices', [AdminDeviceController::class, 'index'])->name('devices.index');
            Route::get('/devices/create', [AdminDeviceController::class, 'create'])->name('devices.create');
            Route::post('/devices', [AdminDeviceController::class, 'store'])->name('devices.store');
            Route::get('/devices/{device}/edit', [AdminDeviceController::class, 'edit'])->name('devices.edit');
            Route::put('/devices/{device}', [AdminDeviceController::class, 'update'])->name('devices.update');
            Route::get('/devices/{device}/connect', [AdminDeviceController::class, 'connect'])->name('devices.connect');
            Route::get('/devices/{device}/qr', [AdminDeviceController::class, 'getQrCode'])->name('devices.qr');
            Route::get('/devices/{device}/status', [AdminDeviceController::class, 'checkStatus'])->name('devices.status');
            Route::get('/devices/{device}/logs', [AdminDeviceController::class, 'getLogs'])->name('devices.logs');
            Route::post('/devices/{device}/clear-logs', [AdminDeviceController::class, 'clearLogs'])->name('devices.clear-logs');
            Route::post('/devices/{device}/test-webhook', [AdminDeviceController::class, 'testWebhook'])->name('devices.test-webhook');
            Route::post('/devices/{device}/disconnect', [AdminDeviceController::class, 'disconnect'])->name('devices.disconnect');
            Route::delete('/devices/{device}', [AdminDeviceController::class, 'destroy'])->name('devices.destroy');

            // Package management
            Route::resource('packages', AdminPackageController::class)->except(['create', 'show', 'edit']);

            // Admin Profile
            Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
            Route::put('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
            Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
        });

    // Client routes
    Route::middleware(\App\Http\Middleware\ClientMiddleware::class)
        ->prefix('client')
        ->name('client.')
        ->group(function () {
            Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

            // Device management
            Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
            Route::get('/devices/create', [DeviceController::class, 'create'])->name('devices.create');
            Route::post('/devices', [DeviceController::class, 'store'])->name('devices.store');
            Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])->name('devices.edit');
            Route::put('/devices/{device}', [DeviceController::class, 'update'])->name('devices.update');
            Route::get('/devices/{device}/connect', [DeviceController::class, 'connect'])->name('devices.connect');
            Route::get('/devices/{device}/qr', [DeviceController::class, 'getQrCode'])->name('devices.qr');
            Route::get('/devices/{device}/status', [DeviceController::class, 'checkStatus'])->name('devices.status');
            Route::get('/devices/{device}/logs', [DeviceController::class, 'getLogs'])->name('devices.logs');
            Route::post('/devices/{device}/clear-logs', [DeviceController::class, 'clearLogs'])->name('devices.clear-logs');
            Route::post('/devices/{device}/test-webhook', [DeviceController::class, 'testWebhook'])->name('devices.test-webhook');
            Route::post('/devices/{device}/disconnect', [DeviceController::class, 'disconnect'])->name('devices.disconnect');
            Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');

            // Packages
            Route::get('/packages', [ClientPackageController::class, 'index'])->name('packages.index');

            // Orders
            Route::get('orders', [ClientOrderController::class, 'index'])->name('orders.index');
            Route::post('orders', [ClientOrderController::class, 'store'])->name('orders.store');
            Route::post('orders/{order}/confirm', [ClientOrderController::class, 'confirm'])->name('orders.confirm');
            Route::delete('orders/{order}/cancel', [ClientOrderController::class, 'cancel'])->name('orders.cancel');

            // Messages
            Route::get('/messages', [ClientMessageController::class, 'index'])->name('messages.index');
            Route::post('/messages/send', [ClientMessageController::class, 'send'])->name('messages.send');
            Route::delete('/messages/delete-all', [ClientMessageController::class, 'deleteAll'])->name('messages.delete-all');

            // Multimedia Messages
            Route::get('/messages/multimedia', [ClientMultimediaMessageController::class, 'index'])->name('messages.multimedia.index');
            Route::post('/messages/multimedia', [ClientMultimediaMessageController::class, 'send'])->name('messages.multimedia.send');

            // Settings
            Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');
            Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
        });
});
