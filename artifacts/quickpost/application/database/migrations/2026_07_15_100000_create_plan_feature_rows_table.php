<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_feature_rows', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->string('feature_key')->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
        });

        DB::table('plan_feature_rows')->insert([
            ['label' => 'Scheduled Publishing', 'feature_key' => 'scheduled_publishing', 'sort_order' => 10, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'AI Caption Generation', 'feature_key' => 'ai_captions',          'sort_order' => 20, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Analytics',             'feature_key' => 'analytics',             'sort_order' => 30, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Team Members',          'feature_key' => 'team_members',          'sort_order' => 40, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Priority Support',      'feature_key' => 'priority_support',      'sort_order' => 50, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_feature_rows');
    }
};
