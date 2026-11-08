<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'shifts';

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'code',
        'name',
        'start_time',
        'end_time',
        'break_start',
        'break_end',
        'late_tolerance',
        'is_overnight',
        'status',
        'description',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'late_tolerance' => 'integer',
        'is_overnight'   => 'boolean',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | CONSTANT
    |--------------------------------------------------------------------------
    */

    /**
     * Status aktif
     */
    public const STATUS_ACTIVE = 'active';

    /**
     * Status tidak aktif
     */
    public const STATUS_INACTIVE = 'inactive';

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Relasi ke WorkScheduleDay.
     *
     * Satu shift dapat digunakan
     * oleh banyak konfigurasi hari kerja.
     */
    public function workScheduleDays(): HasMany
    {
        return $this->hasMany(
            WorkScheduleDay::class,
            'shift_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Hanya shift aktif.
     *
     * Contoh:
     *
     * Shift::active()->get();
     */
    public function scopeActive($query)
    {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }

    /**
     * Hanya shift tidak aktif.
     */
    public function scopeInactive($query)
    {
        return $query->where(
            'status',
            self::STATUS_INACTIVE
        );
    }

    /**
     * Cari berdasarkan kode shift.
     *
     * Contoh:
     *
     * Shift::code('S1')->first();
     */
    public function scopeCode($query, string $code)
    {
        return $query->where('code', $code);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Mengecek apakah shift aktif.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Mengecek apakah shift tidak aktif.
     */
    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }

    /**
     * Mengecek apakah shift melewati tengah malam.
     *
     * Contoh:
     *
     * Shift malam:
     * 22:00 - 06:00
     *
     * is_overnight = true
     */
    public function isOvernight(): bool
{
    if (!$this->start_time || !$this->end_time) {
        return (bool) $this->is_overnight;
    }

    $start = strtotime($this->start_time);
    $end = strtotime($this->end_time);

    // Shift melewati tengah malam jika jam selesai
    // lebih awal daripada jam mulai.
    return (bool) $this->is_overnight || $end < $start;
}

    /**
     * Mengecek apakah shift mempunyai waktu istirahat.
     */
    public function hasBreak(): bool
    {
        return !empty($this->break_start)
            && !empty($this->break_end);
    }

    /**
     * Mendapatkan nama shift beserta kode.
     *
     * Contoh:
     *
     * S1 - Shift Pagi
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->code . ' - ' . $this->name;
    }

    /**
     * Mendapatkan durasi kerja dalam menit.
     *
     * Tidak termasuk waktu istirahat.
     *
     * Contoh:
     *
     * 08:00 - 16:00
     * break 12:00 - 13:00
     *
     * hasil = 420 menit
     */
    public function getWorkDurationMinutes(): int
    {
        if (!$this->start_time || !$this->end_time) {
            return 0;
        }

        $start = strtotime($this->start_time);
        $end   = strtotime($this->end_time);

        /*
        |--------------------------------------------------------------------------
        | SHIFT OVERNIGHT
        |--------------------------------------------------------------------------
        |
        | Jika shift melewati tengah malam,
        | waktu selesai dianggap hari berikutnya.
        |
        */

        if ($this->isOvernight() || $end <= $start) {
            $end += 24 * 60 * 60;
        }

        $duration = (int) (($end - $start) / 60);

        /*
        |--------------------------------------------------------------------------
        | KURANGI WAKTU ISTIRAHAT
        |--------------------------------------------------------------------------
        */

        if ($this->hasBreak()) {
            $breakStart = strtotime($this->break_start);
            $breakEnd   = strtotime($this->break_end);

            if ($breakEnd <= $breakStart) {
                $breakEnd += 24 * 60 * 60;
            }

            $breakDuration = (int) (($breakEnd - $breakStart) / 60);

            $duration -= $breakDuration;
        }

        return max(0, $duration);
    }

    /**
     * Mendapatkan durasi kerja dalam jam.
     *
     * Contoh:
     *
     * 420 menit = 7 jam
     */
    public function getWorkDurationHours(): float
    {
        return round(
            $this->getWorkDurationMinutes() / 60,
            2
        );
    }

    /**
     * Mendapatkan toleransi keterlambatan dalam menit.
     */
    public function getLateTolerance(): int
    {
        return (int) $this->late_tolerance;
    }

    /**
     * Mendapatkan informasi shift
     * dalam bentuk array.
     *
     * Berguna untuk API / debugging.
     */
    public function toScheduleArray(): array
    {
        return [
            'id' => $this->id,

            'code' => $this->code,

            'name' => $this->name,

            'display_name' => $this->display_name,

            'start_time' => $this->start_time,

            'end_time' => $this->end_time,

            'break_start' => $this->break_start,

            'break_end' => $this->break_end,

            'late_tolerance' => $this->late_tolerance,

            'is_overnight' => $this->is_overnight,

            'status' => $this->status,

            'work_duration_minutes' =>
                $this->getWorkDurationMinutes(),

            'work_duration_hours' =>
                $this->getWorkDurationHours(),
        ];
    }
}
