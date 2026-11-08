<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $table = 'employee_salaries';

    protected $fillable = [
        'employee_id',
        'basic_salary_daily',
        'meal_allowance_daily',
        'health_allowance',
        'sunday_meal_allowance',
        'bank_name',
        'bank_account',
        'account_holder',
        'effective_date',
        'status',
        'note',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'basic_salary_daily' => 'integer',
        'meal_allowance_daily' => 'integer',
        'health_allowance' => 'integer',
        'sunday_meal_allowance' => 'integer',
        'effective_date' => 'date',
    ];

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    /**
     * Relasi ke karyawan.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Total komponen gaji per hari.
     *
     * Rumus:
     * Gaji Pokok + Uang Makan + Tunjangan Kesehatan
     */
    public function getDailyTotalAttribute(): int
    {
        return
            $this->basic_salary_daily +
            $this->meal_allowance_daily +
            $this->health_allowance;
    }

    /**
     * Mengecek apakah data gaji sedang aktif.
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
