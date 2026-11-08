<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_schedule_days', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | JADWAL KERJA
            |--------------------------------------------------------------------------
            */

            $table->foreignId('work_schedule_id')
                ->constrained('work_schedules')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | HARI
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('day_of_week')
                ->comment('1=Senin, 2=Selasa, ..., 7=Minggu');

            /*
            |--------------------------------------------------------------------------
            | TIPE HARI
            |--------------------------------------------------------------------------
            */

            $table->enum('day_type', [
                'work',
                'off',
            ])->default('work');

            /*
            |--------------------------------------------------------------------------
            | SHIFT
            |--------------------------------------------------------------------------
            |
            | Diisi jika jadwal menggunakan shift.
            |
            */

            $table->foreignId('shift_id')
                ->nullable()
                ->constrained('shifts')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | JAM KERJA REGULER
            |--------------------------------------------------------------------------
            |
            | Digunakan untuk karyawan kantor/non-shift.
            |
            */

            $table->time('start_time')
                ->nullable();

            $table->time('end_time')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ISTIRAHAT
            |--------------------------------------------------------------------------
            */

            $table->time('break_start')
                ->nullable();

            $table->time('break_end')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | TOLERANSI KETERLAMBATAN
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('late_tolerance')
                ->nullable()
                ->comment('Toleransi keterlambatan dalam menit');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | UNIQUE
            |--------------------------------------------------------------------------
            |
            | Satu jadwal hanya boleh memiliki satu konfigurasi
            | untuk setiap hari.
            |
            */

            $table->unique([
                'work_schedule_id',
                'day_of_week',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_schedule_days');
    }
};
