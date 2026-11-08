<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkScheduleDay extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'work_schedule_days';

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'work_schedule_id',
        'day_of_week',
        'day_type',
        'shift_id',
        'start_time',
        'end_time',
        'break_start',
        'break_end',
        'late_tolerance',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'work_schedule_id' => 'integer',
        'day_of_week'      => 'integer',
        'shift_id'         => 'integer',
        'late_tolerance'   => 'integer',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONSTANT
    |--------------------------------------------------------------------------
    */

    /**
     * Daftar nama hari.
     *
     * 1 = Senin
     * 2 = Selasa
     * 3 = Rabu
     * 4 = Kamis
     * 5 = Jumat
     * 6 = Sabtu
     * 7 = Minggu
     */
    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    /**
     * Tipe hari kerja
     */
    public const DAY_TYPE_WORK = 'work';

    /**
     * Tipe hari libur/off
     */
    public const DAY_TYPE_OFF = 'off';

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke WorkSchedule.
     *
     * Satu konfigurasi hari dimiliki oleh
     * satu work schedule.
     */
    public function workSchedule(): BelongsTo
    {
        return $this->belongsTo(
            WorkSchedule::class,
            'work_schedule_id'
        );
    }

    /**
     * Relasi ke Shift.
     *
     * Jika menggunakan sistem shift,
     * konfigurasi hari dapat memiliki shift.
     */
    public function shift(): BelongsTo
    {
        return $this->belongsTo(
            Shift::class,
            'shift_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Hanya hari kerja.
     *
     * Contoh:
     * WorkScheduleDay::working()->get();
     */
    public function scopeWorking($query)
    {
        return $query->where(
            'day_type',
            self::DAY_TYPE_WORK
        );
    }

    /**
     * Hanya hari off.
     *
     * Contoh:
     * WorkScheduleDay::off()->get();
     */
    public function scopeOff($query)
    {
        return $query->where(
            'day_type',
            self::DAY_TYPE_OFF
        );
    }

    /**
     * Hanya hari Senin.
     */
    public function scopeMonday($query)
    {
        return $query->where('day_of_week', 1);
    }

    /**
     * Hanya hari Minggu.
     */
    public function scopeSunday($query)
    {
        return $query->where('day_of_week', 7);
    }

    /**
     * Hanya konfigurasi yang menggunakan shift.
     */
    public function scopeWithShift($query)
    {
        return $query->whereNotNull('shift_id');
    }

    /**
     * Hanya konfigurasi yang tidak menggunakan shift.
     */
    public function scopeWithoutShift($query)
    {
        return $query->whereNull('shift_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Mendapatkan nama hari.
     *
     * Contoh:
     * $scheduleDay->day_name
     *
     * Hasil:
     * Senin
     */
    public function getDayNameAttribute(): string
    {
        return self::DAYS[$this->day_of_week] ?? '-';
    }

    /**
     * Mengecek apakah hari ini adalah hari kerja.
     */
    public function isWorkingDay(): bool
    {
        return $this->day_type === self::DAY_TYPE_WORK;
    }

    /**
     * Mengecek apakah hari ini adalah hari off.
     */
    public function isOffDay(): bool
    {
        return $this->day_type === self::DAY_TYPE_OFF;
    }

    /**
     * Mengecek apakah hari ini adalah Minggu.
     */
    public function isSunday(): bool
    {
        return (int) $this->day_of_week === 7;
    }

    /**
     * Mengecek apakah hari ini adalah Sabtu.
     */
    public function isSaturday(): bool
    {
        return (int) $this->day_of_week === 6;
    }

    /**
     * Mengecek apakah konfigurasi menggunakan shift.
     */
    public function hasShift(): bool
    {
        return !is_null($this->shift_id);
    }

    /**
     * Mengecek apakah menggunakan jam kerja regular.
     */
    public function isRegular(): bool
    {
        return is_null($this->shift_id);
    }

    /**
     * Mendapatkan jam mulai kerja.
     *
     * Jika menggunakan shift,
     * ambil dari master shift.
     *
     * Jika tidak menggunakan shift,
     * ambil dari konfigurasi hari.
     */
    public function getEffectiveStartTime(): ?string
    {
        if ($this->shift) {
            return $this->shift->start_time;
        }

        return $this->start_time;
    }

    /**
     * Mendapatkan jam selesai kerja.
     *
     * Jika menggunakan shift,
     * ambil dari master shift.
     *
     * Jika tidak menggunakan shift,
     * ambil dari konfigurasi hari.
     */
    public function getEffectiveEndTime(): ?string
    {
        if ($this->shift) {
            return $this->shift->end_time;
        }

        return $this->end_time;
    }

    /**
     * Mendapatkan jam mulai istirahat.
     */
    public function getEffectiveBreakStart(): ?string
    {
        if ($this->shift) {
            return $this->shift->break_start;
        }

        return $this->break_start;
    }

    /**
     * Mendapatkan jam selesai istirahat.
     */
    public function getEffectiveBreakEnd(): ?string
    {
        if ($this->shift) {
            return $this->shift->break_end;
        }

        return $this->break_end;
    }

    /**
     * Mendapatkan toleransi keterlambatan.
     *
     * Prioritas:
     * 1. Toleransi pada shift
     * 2. Toleransi pada schedule day
     * 3. Default 0
     */
    public function getEffectiveLateTolerance(): int
    {
        if ($this->shift) {
            return (int) $this->shift->late_tolerance;
        }

        return (int) ($this->late_tolerance ?? 0);
    }

    /**
     * Mendapatkan informasi hari dalam bentuk array.
     *
     * Berguna untuk API atau debugging.
     */
    public function toScheduleArray(): array
    {
        return [
            'id' => $this->id,

            'work_schedule_id' => $this->work_schedule_id,

            'day_of_week' => $this->day_of_week,

            'day_name' => $this->day_name,

            'day_type' => $this->day_type,

            'is_working_day' => $this->isWorkingDay(),

            'is_off_day' => $this->isOffDay(),

            'is_sunday' => $this->isSunday(),

            'is_saturday' => $this->isSaturday(),

            'shift_id' => $this->shift_id,

            'shift_name' => $this->shift?->name,

            'start_time' => $this->getEffectiveStartTime(),

            'end_time' => $this->getEffectiveEndTime(),

            'break_start' => $this->getEffectiveBreakStart(),

            'break_end' => $this->getEffectiveBreakEnd(),

            'late_tolerance' => $this->getEffectiveLateTolerance(),
        ];
    }
}
