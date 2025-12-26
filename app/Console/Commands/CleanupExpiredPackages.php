<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupExpiredPackages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    /**
     * The console command description.
     *
     * @var string
     */
    protected $signature = 'packages:cleanup-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup users with expired packages and delete their devices';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredUsers = \App\Models\User::whereNotNull('package_expired_at')
            ->where('package_expired_at', '<', now())
            ->get();

        $count = $expiredUsers->count();

        foreach ($expiredUsers as $user) {
            $this->info("Cleaning up user: {$user->email}");

            // Delete all devices
            $user->devices()->each(function ($device) {
                $device->delete();
            });

            // Reset user package state
            $user->package_id = null;
            $user->package_expired_at = null;
            $user->is_device_active = false;
            $user->save();
        }

        $this->info("Successfully cleaned up {$count} expired users.");
    }
}
