<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropForeign(['recorded_by']);
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->unsignedBigInteger('recorded_by')->nullable()->change();
            $table->foreign('recorded_by')->references('id')->on('assistants')->nullOnDelete();
        });

        // Clear old values that point to an assistant of a different teacher (they were teacher ids)
        foreach (['attendances', 'grades'] as $table) {
            DB::statement("
                UPDATE {$table} t
                JOIN `groups` g ON g.id = t.group_id
                LEFT JOIN assistants a ON a.id = t.recorded_by
                SET t.recorded_by = NULL
                WHERE t.recorded_by IS NOT NULL
                  AND (a.id IS NULL OR a.teacher_id IS NULL OR a.teacher_id <> g.teacher_id)
            ");
        }
    }

    public function down(): void
    {
        // Not reversible: NULL values cannot go back to NOT NULL.
    }
};