<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('action_plan_submissions', function (Blueprint $table) {
            $table->string('lead_status')->default('new')->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('action_plan_submissions', function (Blueprint $table) {
            $table->dropColumn('lead_status');
        });
    }
};
