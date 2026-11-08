
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('overtime_schedule_employee_id')
                ->nullable()
                ->constrained('overtime_schedule_employees')
                ->nullOnDelete();

            // Waktu aktual dicatat terpisah dari jadwal.
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();

            $table->unsignedInteger('actual_minutes')->default(0);
            $table->unsignedInteger('approved_minutes')->default(0);

            // scheduled atau ad_hoc
            $table->string('source', 20);

            // pending, approved, rejected, cancelled
           $table->string('status',20)->default('in_progress');

            // Jenis hari untuk aturan perhitungan lembur.
            $table->string('day_type', 30)->default('normal');

            // Bukti absensi lembur tersendiri.
            $table->string('check_in_photo', 255)->nullable();
            $table->string('check_out_photo', 255)->nullable();

            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->unsignedInteger('check_in_distance')->nullable();

            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->unsignedInteger('check_out_distance')->nullable();

            $table->boolean('check_in_face_verified')->default(false);
            $table->boolean('check_out_face_verified')->default(false);

            $table->text('reason')->nullable();
            $table->text('correction_reason')->nullable();
            $table->text('note')->nullable();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index(['employee_id', 'started_at']);
            $table->index(['started_at', 'status']);
            $table->index(['status', 'ended_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_sessions');
    }
};
