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
        Schema::table('devices', function (Blueprint $table) {
            $table->string('gemini_api_key')->nullable()->after('deepseek_api_key');
            $table->string('zepai_api_key')->nullable()->after('gemini_api_key');
            $table->string('chatgpt_api_key')->nullable()->after('zepai_api_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn(['gemini_api_key', 'zepai_api_key', 'chatgpt_api_key']);
        });
    }
};
