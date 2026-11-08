<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            // Karyawan yang mengajukan
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Jenis cuti
            $table->foreignId('leave_type_id')
                ->constrained('leave_types')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            // Total hari cuti
            $table->unsignedInteger('total_days');

            $table->text('reason');

            // Nama/path file lampiran
            $table->string('attachment')->nullable();

            /*
             * pending   = menunggu approval
             * approved  = disetujui
             * rejected  = ditolak
             * cancelled = dibatalkan karyawan
             */
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending');

            // User yang melakukan approval
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            // Alasan jika pengajuan ditolak
            $table->text('rejected_reason')->nullable();

            $table->timestamps();

            $table->index([
                'employee_id',
                'status',
            ]);

            $table->index([
                'start_date',
                'end_date',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
