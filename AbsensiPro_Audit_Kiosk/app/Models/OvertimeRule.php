<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OvertimeRule extends Model
{
    use HasFactory;

    protected $table = 'overtime_rules';

    protected $fillable = [
        'name',
        'day_type',
        'first_hour_multiplier',
        'next_hour_multiplier',
        'status',
        'effective_date',
        'description',
    ];

    protected $casts = [
        'first_hour_multiplier' => 'decimal:2',
        'next_hour_multiplier' => 'decimal:2',
        'effective_date' => 'date',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public const DAY_NORMAL = 'normal';
    public const DAY_SUNDAY = 'sunday';
    public const DAY_HOLIDAY = 'holiday';
    public const DAY_MAJOR_HOLIDAY = 'major_holiday';

    public function getDayTypeLabelAttribute(): string
    {
        return match ($this->day_type) {
            self::DAY_NORMAL => 'Hari Biasa',
            self::DAY_SUNDAY => 'Hari Minggu',
            self::DAY_HOLIDAY => 'Hari Libur',
            self::DAY_MAJOR_HOLIDAY => 'Hari Libur Besar',
            default => ucfirst($this->day_type),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Aktif',
            self::STATUS_INACTIVE => 'Tidak Aktif',
            default => ucfirst($this->status),
        };
    }
}
