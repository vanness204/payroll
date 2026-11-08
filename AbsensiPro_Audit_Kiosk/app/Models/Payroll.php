<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    use HasFactory;

    protected $table = 'payrolls';

    protected $fillable = [
        'payroll_period_id',
        'employee_id',

        'basic_salary_daily',
        'meal_allowance_daily',
        'health_allowance',
        'sunday_meal_allowance',

        'working_days',
        'present_days',
        'late_days',

        'overtime_minutes',
        'overtime_hours',
        'overtime_hourly_rate',
        'overtime_pay',

        'basic_salary_total',
        'meal_allowance_total',
        'health_allowance_total',
        'sunday_meal_total',

        'deduction',
        'deduction_note',

        'gross_total',
        'total_received',

        'bank_name',
        'bank_account',
        'account_holder',

        'note',
    ];

    protected $casts = [
        'payroll_period_id' => 'integer',
        'employee_id' => 'integer',

        'basic_salary_daily' => 'integer',
        'meal_allowance_daily' => 'integer',
        'health_allowance' => 'integer',
        'sunday_meal_allowance' => 'integer',

        'working_days' => 'integer',
        'present_days' => 'integer',
        'late_days' => 'integer',

        'overtime_minutes' => 'integer',
        'overtime_hours' => 'decimal:2',
        'overtime_hourly_rate' => 'integer',
        'overtime_pay' => 'integer',

        'basic_salary_total' => 'integer',
        'meal_allowance_total' => 'integer',
        'health_allowance_total' => 'integer',
        'sunday_meal_total' => 'integer',

        'deduction' => 'integer',

        'gross_total' => 'integer',
        'total_received' => 'integer',
    ];

    /**
     * Relasi ke periode payroll.
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(
            PayrollPeriod::class,
            'payroll_period_id'
        );
    }

    /**
     * Relasi ke karyawan.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    /**
     * Total pendapatan sebelum potongan.
     *
     * Rumus:
     * Gaji Pokok
     * + Uang Makan
     * + Tunjangan Kesehatan
     * + Uang Makan Hari Minggu
     * + Uang Lembur
     */
    public function getTotalIncomeAttribute(): int
    {
        return
            $this->basic_salary_total
            + $this->meal_allowance_total
            + $this->health_allowance_total
            + $this->sunday_meal_total
            + $this->overtime_pay;
    }
}
