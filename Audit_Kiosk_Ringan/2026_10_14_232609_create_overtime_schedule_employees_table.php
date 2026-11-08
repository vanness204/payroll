
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_schedule_employees', function (Blueprint $table) {
            $table->id();

            $table->foreignId('overtime_schedule_id')
                ->constrained('overtime_schedules')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            // assigned, started, completed, cancelled
            $table->string('status', 20)->default('assigned');

            $table->timestamps();

            // Satu karyawan hanya boleh terdaftar sekali pada jadwal yang sama.
            $table->unique(
                ['overtime_schedule_id', 'employee_id'],
                'overtime_schedule_employee_unique'
            );

            $table->index(['employee_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_schedule_employees');
    }
};
