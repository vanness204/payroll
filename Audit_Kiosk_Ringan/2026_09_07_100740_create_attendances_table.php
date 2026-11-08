<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {

                /*
                |--------------------------------------------------------------------------
                | ID
                |--------------------------------------------------------------------------
                */

                $table->id();


                /*
                |--------------------------------------------------------------------------
                | RELASI
                |--------------------------------------------------------------------------
                */

                $table->foreignId('employee_id')
                    ->constrained('employees')
                    ->cascadeOnDelete();

                $table->foreignId('employee_schedule_id')
                    ->nullable()
                    ->constrained('employee_schedules')
                    ->nullOnDelete();

                $table->foreignId('shift_id')
                    ->nullable()
                    ->constrained('shifts')
                    ->nullOnDelete();

                $table->foreignId('location_id')
                    ->nullable()
                    ->constrained('locations')
                    ->nullOnDelete();


                /*
                |--------------------------------------------------------------------------
                | TANGGAL ABSENSI
                |--------------------------------------------------------------------------
                */

                $table->date('attendance_date');


                /*
                |--------------------------------------------------------------------------
                | JADWAL SHIFT
                |--------------------------------------------------------------------------
                |
                | Menyimpan jadwal saat absensi dibuat.
                | Jadi jika jadwal berubah di kemudian hari,
                | histori absensi tetap aman.
                |
                */

                $table->time('scheduled_start')
                    ->nullable();

                $table->time('scheduled_end')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | CHECK IN / CHECK OUT
                |--------------------------------------------------------------------------
                */

                $table->dateTime('check_in')
                    ->nullable();

                $table->dateTime('check_out')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                $table->enum('status', [
                    'hadir',
                    'terlambat',
                    'izin',
                    'sakit',
                    'cuti',
                    'alfa',
                    'off',
                ])->default('hadir');


                /*
                |--------------------------------------------------------------------------
                | PERHITUNGAN WAKTU
                |--------------------------------------------------------------------------
                */

                // Keterlambatan dalam menit
                $table->unsignedInteger('late_minutes')
                    ->default(0);

                // Total jam kerja dalam menit
                $table->unsignedInteger('work_minutes')
                    ->default(0);

                // Lembur aktual berdasarkan check-out
                $table->unsignedInteger('overtime_minutes')
                    ->default(0);

                // Lembur yang sudah disetujui HR
                // Payroll menggunakan nilai ini
                $table->unsignedInteger('approved_overtime_minutes')
                    ->default(0);


                /*
                |--------------------------------------------------------------------------
                | HARI MINGGU
                |--------------------------------------------------------------------------
                */

                $table->boolean('is_sunday')
                    ->default(false);

                $table->boolean('has_sunday_meal_allowance')
                    ->default(false);


                /*
                |--------------------------------------------------------------------------
                | GPS CHECK IN
                |--------------------------------------------------------------------------
                */

                $table->decimal('check_in_latitude', 10, 7)
                    ->nullable();

                $table->decimal('check_in_longitude', 10, 7)
                    ->nullable();

                $table->unsignedInteger('check_in_distance')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | GPS CHECK OUT
                |--------------------------------------------------------------------------
                */

                $table->decimal('check_out_latitude', 10, 7)
                    ->nullable();

                $table->decimal('check_out_longitude', 10, 7)
                    ->nullable();

                $table->unsignedInteger('check_out_distance')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | FOTO ABSENSI
                |--------------------------------------------------------------------------
                */

                $table->string('check_in_photo')
                    ->nullable();

                $table->string('check_out_photo')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | FACE RECOGNITION
                |--------------------------------------------------------------------------
                */

                $table->boolean('face_verified')
                    ->default(false);


                /*
                |--------------------------------------------------------------------------
                | CATATAN
                |--------------------------------------------------------------------------
                */

                $table->text('note')
                    ->nullable();


                /*
                |--------------------------------------------------------------------------
                | TIMESTAMP
                |--------------------------------------------------------------------------
                */

                $table->timestamps();


                /*
                |--------------------------------------------------------------------------
                | INDEX
                |--------------------------------------------------------------------------
                */

                // Satu karyawan hanya boleh mempunyai
                // satu data absensi per tanggal
                $table->unique([
                    'employee_id',
                    'attendance_date',
                ]);

                $table->index('attendance_date');
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
