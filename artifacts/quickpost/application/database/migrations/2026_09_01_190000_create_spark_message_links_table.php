<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('spark_message_links')) {
            Schema::create('spark_message_links', function (Blueprint $table) {
                $table->id();
                $table->foreignId('support_message_id')
                    ->unique()
                    ->constrained('support_messages')
                    ->cascadeOnDelete();
                $table->string('external_message_id', 128)->unique();
                $table->string('sender_name', 120)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('spark_message_links');
    }
};