<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeSchedule extends Model
{
    use HasFactory;

    protected $table = 'employee_schedules';

    protected $fillable = [
        'employee_id',
        'date',
        'shift_id',
        'status',
        'note',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'date' => 'date',
        'shift_id' => 'integer',
    ];

    /**
     * Relasi ke karyawan
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Relasi ke shift
     */
    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    /**
     * Apakah jadwal kerja
     */
    public function isWorking(): bool
    {
        return $this->status === 'work';
    }

    /**
     * Apakah OFF
     */
    public function isOff(): bool
    {
        return $this->status === 'off';
    }
}
