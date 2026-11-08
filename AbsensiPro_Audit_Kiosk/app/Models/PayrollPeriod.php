<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollPeriod extends Model
{
    use HasFactory;

    protected $table = 'payroll_periods';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'status',
        'calculated_at',
        'approved_by',
        'approved_at',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'start_date'    => 'date',
        'end_date'      => 'date',
        'calculated_at' => 'datetime',
        'approved_at'   => 'datetime',
        'paid_at'       => 'datetime',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_PAID = 'paid';

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class, 'payroll_period_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_REVIEWED => 'Ditinjau',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_PAID => 'Dibayar',
            default => ucfirst($this->status),
        };
    }
}
