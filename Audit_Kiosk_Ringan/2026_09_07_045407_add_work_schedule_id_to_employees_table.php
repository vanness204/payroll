<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('employees', 'work_schedule_id')) {
            Schema::table('employees', function (Blueprint $table) {

                $table->foreignId('work_schedule_id')
                    ->nullable()
                    ->after('department_id')
                    ->constrained('work_schedules')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employees', 'work_schedule_id')) {
            Schema::table('employees', function (Blueprint $table) {

                $table->dropForeign(['work_schedule_id']);

                $table->dropColumn('work_schedule_id');
            });
        }
    }
};
