<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Overtime extends Model
{
    use HasFactory;

    protected $table = 'overtimes';

    protected $fillable = [
        'employee_id',
        'attendance_id',
        'overtime_date',
        'actual_minutes',
        'approved_minutes',
        'day_type',
        'status',
        'approved_by',
        'approved_at',
        'correction_reason',
        'note',
    ];

    protected $casts = [
        'overtime_date' => 'date',
        'approved_at' => 'datetime',

        'actual_minutes' => 'integer',
        'approved_minutes' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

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

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(
            Attendance::class,
            'attendance_id'
        );
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY HELPERS
    |--------------------------------------------------------------------------
    */

    public function getActualHoursAttribute(): float
    {
        return round(
            $this->actual_minutes / 60,
            2
        );
    }

    public function getApprovedHoursAttribute(): float
    {
        return round(
            $this->approved_minutes / 60,
            2
        );
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getDayTypeLabelAttribute(): string
    {
        return match ($this->day_type) {
            'normal' => 'Hari Biasa',
            'sunday' => 'Hari Minggu',
            'holiday' => 'Hari Libur',
            default => ucfirst($this->day_type),
        };
    }
}
