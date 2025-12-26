<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First add the new column
        Schema::table('packages', function (Blueprint $table) {
            $table->json('payment_methods')->nullable()->after('payment_type');
        });

        // Migrate existing data
        $packages = DB::table('packages')->get();
        foreach ($packages as $package) {
            $methods = $package->payment_type ? [$package->payment_type] : [];
            DB::table('packages')
                ->where('id', $package->id)
                ->update(['payment_methods' => json_encode($methods)]);
        }

        // Drop the old column
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->string('payment_type')->nullable()->after('payment_methods');
        });

        $packages = DB::table('packages')->get();
        foreach ($packages as $package) {
            $methods = json_decode($package->payment_methods, true);
            $type = (!empty($methods) && is_array($methods)) ? $methods[0] : 'link';
            DB::table('packages')
                ->where('id', $package->id)
                ->update(['payment_type' => $type]);
        }

        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('payment_methods');
        });
    }
};
