<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OvertimeScheduleEmployee extends Model
{
    use HasFactory;

    protected $table = 'overtime_schedule_employees';

    protected $fillable = [
        'overtime_schedule_id',
        'employee_id',
        'status',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            OvertimeSchedule::class,
            'overtime_schedule_id'
        );
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(
            OvertimeSession::class,
            'overtime_schedule_employee_id'
        );
    }
}
