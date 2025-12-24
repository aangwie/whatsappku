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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'client'])->default('client')->after('email');
            $table->string('api_key', 64)->unique()->nullable()->after('role');
            $table->string('phone_number', 20)->nullable()->after('api_key');
            $table->integer('device_limit')->default(1)->after('phone_number');
            $table->boolean('is_active')->default(true)->after('device_limit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'api_key', 'phone_number', 'device_limit', 'is_active']);
        });
    }
};
