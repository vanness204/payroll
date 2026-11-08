
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_work_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('work_section_id')
                ->constrained('work_sections')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('assignment_date');

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('note')->nullable();

            $table->timestamps();

            $table->unique(
                ['employee_id', 'assignment_date'],
                'employee_work_assignment_date_unique'
            );

            $table->index(
                ['assignment_date', 'work_section_id'],
                'employee_work_assignment_section_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_work_assignments');
    }
};
