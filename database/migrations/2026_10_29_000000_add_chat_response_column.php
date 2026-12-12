<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('chat_messages', 'response')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->text('response')->nullable()->after('status');
            });
        }

        if (DB::getDriverName() === 'mysql' && Schema::hasColumn('chat_messages', 'status')) {
            DB::statement(
                "ALTER TABLE chat_messages MODIFY status ENUM('pending', 'processed', 'clarification', 'failed') NOT NULL DEFAULT 'pending'"
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && Schema::hasColumn('chat_messages', 'status')) {
            DB::statement(
                "ALTER TABLE chat_messages MODIFY status ENUM('pending', 'processed', 'failed') NOT NULL DEFAULT 'pending'"
            );
        }

        if (Schema::hasColumn('chat_messages', 'response')) {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->dropColumn('response');
            });
        }
    }
};
