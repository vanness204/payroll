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
        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('shift_id')
                ->nullable()
                ->constrained('shifts')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->date('date');

            $table->string('status')
                ->default('scheduled');

            $table->text('note')
                ->nullable();

            $table->timestamps();

            /*
             * Satu karyawan hanya memiliki satu jadwal
             * untuk satu tanggal.
             */
            $table->unique([
                'employee_id',
                'date',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_schedules');
    }
};
