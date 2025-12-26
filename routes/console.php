<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('messages:cleanup', function () {
    $hours = \App\Models\Setting::getValue('auto_delete_hours', 0);

    if ($hours > 0) {
        $count = \App\Models\Message::where('created_at', '<', now()->subHours($hours))->delete();
        $this->info("Bersihkan {$count} pesan yang sudah lama (lebih dari {$hours} jam).");
    } else {
        $this->info("Hapus otomatis dinonaktifkan.");
    }
})->purpose('Bersihkan pesan lama secara otomatis');

Schedule::call(function () {
    $expiredUsers = User::whereNotNull('package_expired_at')
        ->where('package_expired_at', '<', now())
        ->get();

    foreach ($expiredUsers as $user) {
        $user->devices()->each(function ($device) {
            $device->delete();
        });
        $user->package_id = null;
        $user->package_expired_at = null;
        $user->save();
    }
})->daily();
