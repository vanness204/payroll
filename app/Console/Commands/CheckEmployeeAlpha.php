<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\EmployeeSchedule;
use App\Models\User;
use App\Notifications\AlphaNotification;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

#[Signature('app:check-employee-alpha')]
#[Description('Mengecek karyawan yang tidak hadir setelah jadwal kerja selesai')]
class CheckEmployeeAlpha extends Command
{
    /**
     * =========================================================
     * CEK EMPLOYEE ALPHA
     * =========================================================
     *
     * Employee dianggap Alpha apabila:
     *
     * 1. Memiliki jadwal kerja dengan status "work".
     * 2. Waktu shift sudah selesai.
     * 3. Tidak memiliki attendance.
     *
     * Shift overnight juga didukung.
     *
     * Contoh:
     *
     * 23/09 20:45 - 24/09 05:00
     *
     * Maka Alpha baru diperiksa setelah:
     *
     * 24/09 05:00
     *
     * =========================================================
     */
    public function handle(): int
    {
        /*
        |--------------------------------------------------------------------------
        | Waktu sekarang
        |--------------------------------------------------------------------------
        |
        | Mode testing dapat menggunakan:
        |
        | ALPHA_TEST_MODE=true
        | ALPHA_TEST_DATETIME=2026-09-24 05:01:00
        |
        | Untuk production:
        |
        | ALPHA_TEST_MODE=false
        |
        */

        $testMode = filter_var(
            env('ALPHA_TEST_MODE', false),
            FILTER_VALIDATE_BOOLEAN
        );

        $testDateTime = env('ALPHA_TEST_DATETIME');

        if ($testMode && $testDateTime) {
            try {
                $now = Carbon::parse($testDateTime);
            } catch (\Throwable $e) {

                Log::warning(
                    'ALPHA TEST DATETIME TIDAK VALID',
                    [
                        'value' => $testDateTime,
                        'error' => $e->getMessage(),
                    ]
                );

                $now = now();
            }
        } else {
            $now = now();
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan timezone konsisten
        |--------------------------------------------------------------------------
        */

        $now = $now->copy();

        /*
        |--------------------------------------------------------------------------
        | Tampilkan waktu pemeriksaan
        |--------------------------------------------------------------------------
        */

        $this->info(
            'Pemeriksaan Alpha: ' .
            $now->format('Y-m-d H:i:s')
        );

        /*
        |--------------------------------------------------------------------------
        | Periode jadwal yang diperiksa
        |--------------------------------------------------------------------------
        |
        | Kita periksa:
        |
        | - kemarin
        | - hari ini
        |
        | Ini diperlukan untuk shift overnight.
        |
        */

        $checkFrom = $now
            ->copy()
            ->subDay()
            ->startOfDay();

        $checkTo = $now
            ->copy()
            ->startOfDay();

        /*
        |--------------------------------------------------------------------------
        | Ambil jadwal kerja
        |--------------------------------------------------------------------------
        |
        | PENTING:
        |
        | Database employee_schedules menggunakan kolom:
        |
        | date
        |
        | BUKAN:
        |
        | schedule_date
        |
        */

        $schedules = EmployeeSchedule::query()
            ->with([
                'employee',
                'shift',
            ])
            ->where('status', 'work')
            ->whereBetween(
                'date',
                [
                    $checkFrom->toDateString(),
                    $checkTo->toDateString(),
                ]
            )
            ->orderBy('date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Jika tidak ada jadwal
        |--------------------------------------------------------------------------
        */

        if ($schedules->isEmpty()) {

            $this->info(
                'Tidak ada jadwal kerja yang perlu diperiksa.'
            );

            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil penerima notifikasi
        |--------------------------------------------------------------------------
        |
        | Alpha dikirim kepada:
        |
        | - admin
        | - hr
        | - owner
        |
        */

        $recipients = User::query()
            ->whereIn(
                'role',
                [
                    'admin',
                    'hr',
                    'owner',
                ]
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Jika tidak ada penerima
        |--------------------------------------------------------------------------
        */

        if ($recipients->isEmpty()) {

            $this->warn(
                'Tidak ada user admin/hr/owner sebagai penerima notifikasi Alpha.'
            );

            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | Counter
        |--------------------------------------------------------------------------
        */

        $alphaCount = 0;

        $notificationCount = 0;

        /*
        |--------------------------------------------------------------------------
        | Periksa setiap jadwal
        |--------------------------------------------------------------------------
        */

        foreach ($schedules as $schedule) {

            try {

                /*
                |--------------------------------------------------------------------------
                | Pastikan employee tersedia
                |--------------------------------------------------------------------------
                */

                if (!$schedule->employee) {

                    Log::warning(
                        'ALPHA SKIP - EMPLOYEE TIDAK DITEMUKAN',
                        [
                            'employee_schedule_id' => $schedule->id,
                            'employee_id' => $schedule->employee_id,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Pastikan shift tersedia
                |--------------------------------------------------------------------------
                */

                if (!$schedule->shift) {

                    Log::warning(
                        'ALPHA SKIP - SHIFT TIDAK DITEMUKAN',
                        [
                            'employee_schedule_id' => $schedule->id,
                            'employee_id' => $schedule->employee_id,
                            'shift_id' => $schedule->shift_id,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Tanggal jadwal
                |--------------------------------------------------------------------------
                |
                | Kolom database = date
                |
                */

                $scheduleDate = $schedule->date instanceof Carbon
                    ? $schedule->date->copy()->startOfDay()
                    : Carbon::parse(
                        $schedule->date
                    )->startOfDay();

                /*
                |--------------------------------------------------------------------------
                | Ambil jam mulai dan selesai
                |--------------------------------------------------------------------------
                */

                $startTimeString = $schedule->shift->start_time;

                $endTimeString = $schedule->shift->end_time;

                /*
                |--------------------------------------------------------------------------
                | Validasi jam shift
                |--------------------------------------------------------------------------
                */

                if (
                    empty($startTimeString) ||
                    empty($endTimeString)
                ) {

                    Log::warning(
                        'ALPHA SKIP - JAM SHIFT TIDAK LENGKAP',
                        [
                            'employee_schedule_id' => $schedule->id,
                            'employee_id' => $schedule->employee_id,
                            'shift_id' => $schedule->shift_id,
                            'start_time' => $startTimeString,
                            'end_time' => $endTimeString,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Waktu mulai shift
                |--------------------------------------------------------------------------
                */

                $startTime = Carbon::parse(
                    $scheduleDate->format('Y-m-d') .
                    ' ' .
                    $startTimeString
                );

                /*
                |--------------------------------------------------------------------------
                | Tentukan overnight
                |--------------------------------------------------------------------------
                |
                | Shift overnight jika:
                |
                | 1. is_overnight = true
                |
                | ATAU
                |
                | 2. end_time <= start_time
                |
                | Contoh:
                |
                | 20:45 -> 05:00
                |
                */

                $isOvernight =
                    (bool) $schedule->shift->is_overnight
                    ||
                    $endTimeString <= $startTimeString;

                /*
                |--------------------------------------------------------------------------
                | Tentukan tanggal selesai
                |--------------------------------------------------------------------------
                */

                $endDate = $scheduleDate->copy();

                if ($isOvernight) {
                    $endDate->addDay();
                }

                /*
                |--------------------------------------------------------------------------
                | Waktu selesai shift
                |--------------------------------------------------------------------------
                */

                $endTime = Carbon::parse(
                    $endDate->format('Y-m-d') .
                    ' ' .
                    $endTimeString
                );

                /*
                |--------------------------------------------------------------------------
                | Jika shift belum selesai
                |--------------------------------------------------------------------------
                */

                if ($now->lessThanOrEqualTo($endTime)) {

                    $this->line(
                        'Belum selesai: ' .
                        $schedule->employee->name .
                        ' - ' .
                        $scheduleDate->format('Y-m-d') .
                        ' - ' .
                        $schedule->shift->name .
                        ' - selesai ' .
                        $endTime->format('Y-m-d H:i')
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Cari attendance
                |--------------------------------------------------------------------------
                |
                | Prioritas:
                |
                | 1. employee_schedule_id
                |
                | Fallback:
                |
                | 2. employee_id + attendance_date
                |
                */

                $attendance = Attendance::query()
                    ->where(
                        'employee_id',
                        $schedule->employee_id
                    )
                    ->where(function ($query) use (
                        $schedule,
                        $scheduleDate
                    ) {

                        /*
                        |--------------------------------------------------------------
                        | Prioritas schedule ID
                        |--------------------------------------------------------------
                        */

                        $query->where(
                            'employee_schedule_id',
                            $schedule->id
                        );

                        /*
                        |--------------------------------------------------------------
                        | Fallback tanggal attendance
                        |--------------------------------------------------------------
                        |
                        | Untuk shift normal:
                        | attendance_date = tanggal jadwal.
                        |
                        | Untuk shift overnight:
                        | attendance bisa tercatat pada tanggal
                        | jadwal atau tanggal setelahnya tergantung
                        | implementasi attendance.
                        |
                        */

                        $query->orWhereDate(
                            'attendance_date',
                            $scheduleDate->format('Y-m-d')
                        );
                    })
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | Jika sudah absen
                |--------------------------------------------------------------------------
                */

                if ($attendance) {

                    $this->line(
                        'Sudah absen: ' .
                        $schedule->employee->name .
                        ' - ' .
                        $scheduleDate->format('Y-m-d')
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Tidak ada attendance
                |--------------------------------------------------------------------------
                |
                | Maka employee dianggap Alpha.
                |
                */

                $alphaCount++;

                $this->warn(
                    'ALPHA: ' .
                    $schedule->employee->name .
                    ' - ' .
                    $scheduleDate->format('Y-m-d') .
                    ' - Shift: ' .
                    $schedule->shift->name
                );

                /*
                |--------------------------------------------------------------------------
                | Kirim notifikasi
                |--------------------------------------------------------------------------
                */

                $newNotificationSent = false;

                foreach ($recipients as $recipient) {

                    /*
                    |--------------------------------------------------------------------------
                    | Cek notifikasi yang sudah pernah dikirim
                    |--------------------------------------------------------------------------
                    */

                    $alreadyNotified = $recipient
                        ->notifications()
                        ->where(
                            'type',
                            AlphaNotification::class
                        )
                        ->where(
                            'data->type',
                            'attendance_alpha'
                        )
                        ->where(
                            'data->employee_schedule_id',
                            $schedule->id
                        )
                        ->exists();

                    /*
                    |--------------------------------------------------------------------------
                    | Jangan kirim ulang
                    |--------------------------------------------------------------------------
                    */

                    if ($alreadyNotified) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Kirim notifikasi
                    |--------------------------------------------------------------------------
                    */

                    $recipient->notify(
                        new AlphaNotification($schedule)
                    );

                    $newNotificationSent = true;

                    $notificationCount++;
                }

                /*
                |--------------------------------------------------------------------------
                | Informasi hasil
                |--------------------------------------------------------------------------
                */

                if ($newNotificationSent) {

                    $this->info(
                        'Notifikasi Alpha dikirim: ' .
                        $schedule->employee->name .
                        ' - ' .
                        $scheduleDate->format('Y-m-d')
                    );

                } else {

                    $this->line(
                        'Notifikasi sudah pernah dikirim: ' .
                        $schedule->employee->name .
                        ' - ' .
                        $scheduleDate->format('Y-m-d')
                    );
                }

            } catch (\Throwable $e) {

                /*
                |--------------------------------------------------------------------------
                | Error satu schedule tidak menghentikan schedule lain
                |--------------------------------------------------------------------------
                */

                Log::error(
                    'ALPHA CHECK ERROR',
                    [
                        'employee_id' =>
                            $schedule->employee_id,

                        'employee_schedule_id' =>
                            $schedule->id,

                        'date' =>
                            $schedule->date,

                        'shift_id' =>
                            $schedule->shift_id,

                        'error' =>
                            $e->getMessage(),

                        'file' =>
                            $e->getFile(),

                        'line' =>
                            $e->getLine(),
                    ]
                );

                $this->error(
                    'Gagal memproses Alpha untuk ' .
                    (
                        $schedule->employee?->name
                        ?? 'Employee #' . $schedule->employee_id
                    ) .
                    ' - ' .
                    (
                        $schedule->date
                        ? Carbon::parse(
                            $schedule->date
                        )->format('Y-m-d')
                        : '-'
                    )
                );

                continue;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Ringkasan
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info(
            '=========================================='
        );

        $this->info(
            'PEMERIKSAAN ALPHA SELESAI'
        );

        $this->info(
            '=========================================='
        );

        $this->info(
            'Waktu pemeriksaan: ' .
            $now->format('Y-m-d H:i:s')
        );

        $this->info(
            'Jadwal diperiksa: ' .
            $schedules->count()
        );

        $this->info(
            'Total Alpha: ' .
            $alphaCount
        );

        $this->info(
            'Total notifikasi baru: ' .
            $notificationCount
        );

        return self::SUCCESS;
    }
}
