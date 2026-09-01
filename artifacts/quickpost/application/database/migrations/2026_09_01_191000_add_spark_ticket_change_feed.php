<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('spark_message_links', 'support_ticket_id')) {
            Schema::table('spark_message_links', function (Blueprint $table) {
                $table->foreignId('support_ticket_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('support_tickets')
                    ->cascadeOnDelete();
            });
        }

        DB::table('spark_message_links')
            ->whereNull('support_ticket_id')
            ->update([
                'support_ticket_id' => DB::raw(
                    '(SELECT support_ticket_id FROM support_messages WHERE support_messages.id = spark_message_links.support_message_id)'
                ),
            ]);

        Schema::table('spark_message_links', function (Blueprint $table) {
            $table->foreignId('support_message_id')->nullable()->change();
        });

        if (!Schema::hasTable('spark_ticket_events')) {
            Schema::create('spark_ticket_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('support_ticket_id')
                    ->constrained('support_tickets')
                    ->cascadeOnDelete();
                $table->timestamps();
            });
        }

        if (DB::table('spark_ticket_events')->doesntExist()) {
            $now = now();
            DB::table('support_tickets')
                ->select('id')
                ->orderBy('id')
                ->chunkById(500, function ($tickets) use ($now) {
                    DB::table('spark_ticket_events')->insert(
                        $tickets->map(fn ($ticket) => [
                            'support_ticket_id' => $ticket->id,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ])->all()
                    );
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('spark_ticket_events');

        Schema::table('spark_message_links', function (Blueprint $table) {
            $table->dropConstrainedForeignId('support_ticket_id');
        });
    }
};