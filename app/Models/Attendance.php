<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'employee_id',
        'attendance_source',
        'kiosk_device_id',
        'employee_schedule_id',
        'shift_id',
        'location_id',
        'attendance_date',
        'scheduled_start',
        'scheduled_end',
        'check_in',
        'check_out',
        'status',
        'late_minutes',
        'work_minutes',
        'overtime_minutes',
        'approved_overtime_minutes',
        'is_sunday',
        'has_sunday_meal_allowance',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'check_in_distance',
        'check_out_distance',
        'check_in_photo',
        'check_out_photo',
        'face_verified',
        'note',
    ];

    protected $casts = [
        'attendance_date' => 'date',

        'check_in' => 'datetime',
        'check_out' => 'datetime',

        'late_minutes' => 'integer',
        'work_minutes' => 'integer',

        'overtime_minutes' => 'integer',
        'approved_overtime_minutes' => 'integer',

        'is_sunday' => 'boolean',
        'has_sunday_meal_allowance' => 'boolean',

        'check_in_latitude' => 'decimal:7',
        'check_in_longitude' => 'decimal:7',

        'check_out_latitude' => 'decimal:7',
        'check_out_longitude' => 'decimal:7',

        'check_in_distance' => 'integer',
        'check_out_distance' => 'integer',

        'face_verified' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_id'
        );
    }

    public function employeeSchedule(): BelongsTo
    {
        return $this->belongsTo(
            EmployeeSchedule::class,
            'employee_schedule_id'
        );
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(
            Shift::class,
            'shift_id'
        );
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(
            Location::class,
            'location_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OVERTIME RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function overtime(): HasOne
    {
        return $this->hasOne(
            Overtime::class,
            'attendance_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    public function isPresent(): bool
    {
        return in_array($this->status, [
            'hadir',
            'terlambat',
        ]);
    }

    public function isLate(): bool
    {
        return $this->status === 'terlambat';
    }

    public function isSunday(): bool
    {
        return (bool) $this->is_sunday;
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK IN / CHECK OUT
    |--------------------------------------------------------------------------
    */

    public function hasCheckedIn(): bool
    {
        return !is_null($this->check_in);
    }

    public function hasCheckedOut(): bool
    {
        return !is_null($this->check_out);
    }

    /*
    |--------------------------------------------------------------------------
    | OVERTIME
    |--------------------------------------------------------------------------
    */

    public function hasOvertime(): bool
    {
        return $this->overtime_minutes > 0;
    }

    public function hasApprovedOvertime(): bool
    {
        return $this->approved_overtime_minutes > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    public function getLateHoursAttribute(): float
    {
        return round(
            $this->late_minutes / 60,
            2
        );
    }

    public function getWorkHoursAttribute(): float
    {
        return round(
            $this->work_minutes / 60,
            2
        );
    }

    public function getOvertimeHoursAttribute(): float
    {
        return round(
            $this->overtime_minutes / 60,
            2
        );
    }

    public function getApprovedOvertimeHoursAttribute(): float
    {
        return round(
            $this->approved_overtime_minutes / 60,
            2
        );
    }
}
