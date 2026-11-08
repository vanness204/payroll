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
        Schema::create('overtime_rules', function (Blueprint $table) {
            $table->id();

            // Nama aturan
            $table->string('name', 100);

            // Jenis hari:
            // normal, sunday, holiday, major_holiday
            $table->string('day_type', 30);

            // Pengali jam lembur pertama
            $table->decimal('first_hour_multiplier', 4, 2)->default(1.50);

            // Pengali jam lembur berikutnya
            $table->decimal('next_hour_multiplier', 4, 2)->default(2.00);

            // Status aturan
            $table->string('status', 20)->default('active');

            // Mulai berlaku
            $table->date('effective_date');

            // Keterangan tambahan
            $table->text('description')->nullable();

            $table->timestamps();

            // Index
            $table->index(['day_type', 'status']);
            $table->index('effective_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('overtime_rules');
    }
};
