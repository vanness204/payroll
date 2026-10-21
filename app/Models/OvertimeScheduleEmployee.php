<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
            'overtime_schedule_id',
            'id'
        );
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id',
            'id'
        );
    }
}
