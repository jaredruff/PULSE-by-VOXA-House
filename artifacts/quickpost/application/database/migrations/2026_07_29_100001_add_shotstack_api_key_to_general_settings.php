<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->string('shotstack_api_key')->nullable()->after('api_key');
            $table->tinyInteger('video_series_status')->default(0)->after('shotstack_api_key');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn(['shotstack_api_key', 'video_series_status']);
        });
    }
};
