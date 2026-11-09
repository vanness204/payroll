<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $table = 'locations';

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'radius',
        'status',
        'description',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'radius' => 'integer',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public function kioskDevices(): HasMany
{
    return $this->hasMany(
        KioskDevice::class,
        'location_id',
        'id'
    );
}

    /**
     * Karyawan yang menggunakan lokasi ini.
     *
     * employees.location_id -> locations.id
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'location_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    public function getCoordinateAttribute(): string
    {
        return $this->latitude . ', ' . $this->longitude;
    }

    public function getGeofenceDataAttribute(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'radius' => (int) $this->radius,
            'status' => $this->status,
        ];
    }
}
