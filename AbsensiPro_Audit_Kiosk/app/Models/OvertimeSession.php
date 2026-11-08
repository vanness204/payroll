<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OvertimeSession extends Model
{
    use HasFactory;

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    public const SOURCE_SCHEDULED = 'scheduled';
    public const SOURCE_AD_HOC = 'ad_hoc';

    protected $table = 'overtime_sessions';

    protected $fillable = [
        'employee_id',
        'overtime_schedule_employee_id',
        'started_at',
        'ended_at',
        'actual_minutes',
        'approved_minutes',
        'source',
        'status',
        'day_type',
        'check_in_photo',
        'check_out_photo',
        'check_in_latitude',
        'check_in_longitude',
        'check_in_distance',
        'check_out_latitude',
        'check_out_longitude',
        'check_out_distance',
        'check_in_face_verified',
        'check_out_face_verified',
        'reason',
        'correction_reason',
        'note',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'approved_at' => 'datetime',
        'actual_minutes' => 'integer',
        'approved_minutes' => 'integer',
        'check_in_latitude' => 'decimal:7',
        'check_in_longitude' => 'decimal:7',
        'check_out_latitude' => 'decimal:7',
        'check_out_longitude' => 'decimal:7',
        'check_in_distance' => 'integer',
        'check_out_distance' => 'integer',
        'check_in_face_verified' => 'boolean',
        'check_out_face_verified' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function scheduleEmployee(): BelongsTo
    {
        return $this->belongsTo(
            OvertimeScheduleEmployee::class,
            'overtime_schedule_employee_id'
        );
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
