<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_series', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('topic');
            $table->string('content_style')->default('educational');
            $table->string('voice_tone')->default('calm');
            $table->string('visual_style')->default('cinematic');
            $table->string('caption_style')->default('elegant');
            $table->text('effects')->nullable();      // JSON
            $table->text('platforms')->nullable();    // JSON
            $table->string('video_duration')->default('30-60s');
            $table->string('publish_time')->default('12:00');
            $table->tinyInteger('status')->default(1); // 1=active, 0=paused, 2=cancelled
            $table->timestamps();
        });

        Schema::create('video_series_episodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('series_id');
            $table->unsignedInteger('episode_number')->default(1);
            $table->text('script')->nullable();
            $table->string('audio_url')->nullable();
            $table->text('image_urls')->nullable();   // JSON
            $table->string('video_url')->nullable();
            $table->string('shotstack_render_id')->nullable();
            $table->tinyInteger('status')->default(0); // 0=pending,1=generating,2=ready,3=published,4=failed
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_series_episodes');
        Schema::dropIfExists('video_series');
    }
};
