<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    use HasFactory;

    protected $table = 'leave_types';

    protected $fillable = [
        'code',
        'name',
        'default_quota',
        'is_paid',
        'status',
        'description',
    ];

    protected $casts = [
        'default_quota' => 'integer',
        'is_paid'       => 'boolean',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public function balances(): HasMany
    {
        return $this->hasMany(
            LeaveBalance::class,
            'leave_type_id'
        );
    }

    public function requests(): HasMany
    {
        return $this->hasMany(
            LeaveRequest::class,
            'leave_type_id'
        );
    }

    public function scopeActive($query)
    {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
