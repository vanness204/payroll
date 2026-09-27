<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkSchedule extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'work_schedules';

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'name',
        'description',
        'type',
        'status',
    ];

    /**
     * Casting
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke detail hari kerja.
     *
     * Satu work schedule memiliki banyak
     * konfigurasi hari.
     */
    public function days(): HasMany
    {
        return $this->hasMany(
            WorkScheduleDay::class,
            'work_schedule_id'
        );
    }

    /**
     * Relasi ke employee.
     *
     * Satu work schedule dapat digunakan
     * oleh banyak employee.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(
            Employee::class,
            'work_schedule_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Hanya schedule aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Hanya schedule regular.
     */
    public function scopeRegular($query)
    {
        return $query->where('type', 'regular');
    }

    /**
     * Hanya schedule shift.
     */
    public function scopeShift($query)
    {
        return $query->where('type', 'shift');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah schedule aktif.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Cek apakah schedule menggunakan sistem shift.
     */
    public function isShift(): bool
    {
        return $this->type === 'shift';
    }

    /**
     * Cek apakah schedule menggunakan jam regular.
     */
    public function isRegular(): bool
    {
        return $this->type === 'regular';
    }

    /**
     * Mengambil konfigurasi berdasarkan hari.
     *
     * 1 = Senin
     * 2 = Selasa
     * 3 = Rabu
     * 4 = Kamis
     * 5 = Jumat
     * 6 = Sabtu
     * 7 = Minggu
     */
    public function getDay(int $dayOfWeek): ?WorkScheduleDay
    {
        return $this->days()
            ->where('day_of_week', $dayOfWeek)
            ->first();
    }

    /**
     * Cek apakah hari tersebut merupakan hari kerja.
     */
    public function isWorkingDay(int $dayOfWeek): bool
    {
        $day = $this->getDay($dayOfWeek);

        return $day !== null
            && $day->day_type === 'work';
    }

    /**
     * Cek apakah hari tersebut merupakan hari off.
     */
    public function isOffDay(int $dayOfWeek): bool
    {
        $day = $this->getDay($dayOfWeek);

        return $day === null
            || $day->day_type === 'off';
    }
}
