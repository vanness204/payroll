<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

use App\Models\OvertimeScheduleEmployee;
use App\Models\OvertimeSession;

class OvertimeSchedule extends Model
{
    use HasFactory;

    protected $table = 'overtime_schedules';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'start_time',
        'end_date',
        'end_time',
        'status',
        'created_by',
        'published_by',
        'published_at',
        'note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'published_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function assignedEmployees(): HasMany
    {
        return $this->hasMany(
            OvertimeScheduleEmployee::class,
            'overtime_schedule_id'
        );
    }

   public function sessions(): HasManyThrough
{
    return $this->hasManyThrough(
    OvertimeSession::class,
    OvertimeScheduleEmployee::class,
    'overtime_schedule_id',
    'overtime_schedule_employee_id',
    'id',
    'id'
);
}
}
