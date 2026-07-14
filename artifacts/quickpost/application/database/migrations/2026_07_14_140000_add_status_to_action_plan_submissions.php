<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('action_plan_submissions', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('email_sent');
        });
    }

    public function down(): void
    {
        Schema::table('action_plan_submissions', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
