<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('support_tickets', 'spark_ticket_id')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->string('spark_ticket_id', 128)->nullable()->unique();
            });
        }

        if (!Schema::hasColumn('support_tickets', 'spark_ticket_url')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->string('spark_ticket_url', 2048)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('support_tickets', 'spark_ticket_url')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->dropColumn('spark_ticket_url');
            });
        }

        if (Schema::hasColumn('support_tickets', 'spark_ticket_id')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                $table->dropUnique(['spark_ticket_id']);
                $table->dropColumn('spark_ticket_id');
            });
        }
    }
};