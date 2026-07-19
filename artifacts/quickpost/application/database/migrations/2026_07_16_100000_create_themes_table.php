<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('sample_url', 500)->nullable();
            $table->text('import_notes')->nullable();
            $table->text('preview_images')->nullable();
            $table->tinyInteger('is_system')->default(0);
            $table->timestamps();
        });

        DB::table('themes')->insert([
            'name'           => 'Default Dark',
            'slug'           => 'default',
            'sample_url'     => null,
            'import_notes'   => null,
            'preview_images' => json_encode([]),
            'is_system'      => 1,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
