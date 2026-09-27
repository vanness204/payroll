<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payroll_period_id')
                ->constrained('payroll_periods')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            /*
             * Snapshot data gaji karyawan
             */
            $table->unsignedBigInteger('basic_salary_daily')->default(0);
            $table->unsignedBigInteger('meal_allowance_daily')->default(0);
            $table->unsignedBigInteger('health_allowance')->default(0);
            $table->unsignedBigInteger('incentive')->default(0);
            $table->unsignedBigInteger('sunday_meal_allowance')->default(0);

            /*
             * Rekap kehadiran
             */
            $table->unsignedInteger('working_days')->default(0);
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('late_days')->default(0);

            /*
             * Lembur
             */
            $table->unsignedInteger('overtime_minutes')->default(0);

            $table->decimal('overtime_hours', 8, 2)->default(0);

            $table->unsignedBigInteger('overtime_hourly_rate')->default(0);

            $table->unsignedBigInteger('overtime_pay')->default(0);

            /*
             * Komponen penghasilan
             */
            $table->unsignedBigInteger('basic_salary_total')->default(0);
            $table->unsignedBigInteger('meal_allowance_total')->default(0);
            $table->unsignedBigInteger('health_allowance_total')->default(0);
            $table->unsignedBigInteger('incentive_total')->default(0);
            $table->unsignedBigInteger('sunday_meal_total')->default(0);

            /*
             * Potongan
             */
            $table->unsignedBigInteger('deduction')->default(0);
            $table->text('deduction_note')->nullable();

            /*
             * Total
             */
            $table->unsignedBigInteger('gross_total')->default(0);

            $table->unsignedBigInteger('total_received')->default(0);

            /*
             * Data rekening snapshot
             */
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account', 50)->nullable();
            $table->string('account_holder', 150)->nullable();

            $table->text('note')->nullable();

            $table->timestamps();

            $table->unique(
                ['payroll_period_id', 'employee_id'],
                'payroll_period_employee_unique'
            );

            $table->index('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
