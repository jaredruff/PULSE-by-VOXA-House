<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_feature_values', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('feature_row_id');
            $table->enum('value_type', ['check', 'cross', 'text'])->default('cross');
            $table->string('text_value')->nullable();
            $table->timestamps();

            $table->unique(['plan_id', 'feature_row_id']);
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');
            $table->foreign('feature_row_id')->references('id')->on('plan_feature_rows')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_feature_values');
    }
};
