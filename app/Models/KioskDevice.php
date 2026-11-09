<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KioskDevice extends Model
{
    use HasFactory;

    protected $table = 'kiosk_devices';

    protected $fillable = [
        'location_id',
        'name',
        'device_code',
        'device_token',
        'description',
        'is_active',
        'last_seen_at',
    ];

    protected $hidden = [
        'device_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_seen_at' => 'datetime',
        ];
    }

    /**
     * Lokasi tempat perangkat kiosk terdaftar.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(
            Location::class,
            'location_id'
        );
    }

    /**
 * Riwayat absensi yang menggunakan perangkat kiosk ini.
 */
public function attendances(): HasMany
{
    return $this->hasMany(
        Attendance::class,
        'kiosk_device_id'
    );
}

    /**
     * Scope perangkat yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Periksa status perangkat.
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }
}
