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
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            // Komponen gaji
            $table->unsignedBigInteger('basic_salary_daily')->default(0);
            $table->unsignedBigInteger('meal_allowance_daily')->default(0);
            $table->unsignedBigInteger('health_allowance')->default(0);
            $table->unsignedBigInteger('incentive')->default(0);

            // Uang makan khusus masuk hari Minggu
            $table->unsignedBigInteger('sunday_meal_allowance')->default(0);

            // Informasi rekening
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account', 50)->nullable();
            $table->string('account_holder', 150)->nullable();

            // Berlaku mulai tanggal berapa
            $table->date('effective_date');

            // active / inactive
            $table->string('status', 20)->default('active');

            $table->text('note')->nullable();

            $table->timestamps();

            $table->index([
                'employee_id',
                'effective_date'
            ]);

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salaries');
    }
};
