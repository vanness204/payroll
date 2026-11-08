<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtimes', function (Blueprint $table) {
            $table->id();

            // Relasi utama
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('attendance_id')
                ->constrained('attendances')
                ->cascadeOnDelete();

            // Data lembur
            $table->date('overtime_date');

            $table->unsignedInteger('actual_minutes')->default(0);
            $table->unsignedInteger('approved_minutes')->default(0);

            // Jenis hari
            $table->string('day_type', 30)->default('normal');

            // Status approval
            $table->string('status', 20)->default('pending');

            // Approval
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            // Koreksi / catatan
            $table->text('correction_reason')->nullable();
            $table->text('note')->nullable();

            $table->timestamps();

            // Index untuk pencarian/filter
            $table->index(['overtime_date', 'status']);
            $table->index(['employee_id', 'overtime_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtimes');
    }
};
