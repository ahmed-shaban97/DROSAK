<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['attendances', 'grades'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropForeign(['recorded_by']);
            });

            // assistant id -> that assistant's user id (no matching assistant -> NULL)
            DB::statement("
                UPDATE {$table} t
                LEFT JOIN assistants a ON a.id = t.recorded_by
                SET t.recorded_by = a.user_id
                WHERE t.recorded_by IS NOT NULL
            ");

            Schema::table($table, function (Blueprint $t) {
                $t->foreign('recorded_by')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['attendances', 'grades'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropForeign(['recorded_by']);
            });

            // user id -> assistant id (users who are not assistants -> NULL)
            DB::statement("
                UPDATE {$table} t
                LEFT JOIN assistants a ON a.user_id = t.recorded_by
                SET t.recorded_by = a.id
                WHERE t.recorded_by IS NOT NULL
            ");

            Schema::table($table, function (Blueprint $t) {
                $t->foreign('recorded_by')->references('id')->on('assistants')->nullOnDelete();
            });
        }
    }
};
