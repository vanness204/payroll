<?php

namespace App\Notifications;

use App\Models\EmployeeSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class AlphaNotification extends Notification
{
    use Queueable;

    /**
     * Jadwal karyawan yang dianggap Alpha.
     */
    public function __construct(
        public EmployeeSchedule $schedule
    ) {
    }

    /**
     * Channel notifikasi.
     */
    public function via(object $notifiable): array
    {
        return [
            'database',
        ];
    }

    /**
     * Data notifikasi yang disimpan ke database.
     */
    public function toDatabase(
        object $notifiable
    ): DatabaseMessage {

        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */

        $employee = $this->schedule->employee;

        /*
        |--------------------------------------------------------------------------
        | Shift
        |--------------------------------------------------------------------------
        */

        $shift = $this->schedule->shift;

        /*
        |--------------------------------------------------------------------------
        | Tanggal jadwal
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Kolom database employee_schedules = date
        |
        */

        $scheduleDate = $this->schedule->date;

        /*
        |--------------------------------------------------------------------------
        | Format tanggal
        |--------------------------------------------------------------------------
        */

        $date = $scheduleDate
            ? $scheduleDate->format('d/m/Y')
            : '-';

        /*
        |--------------------------------------------------------------------------
        | Nama shift
        |--------------------------------------------------------------------------
        */

        $shiftName = $shift?->name ?? '-';

        /*
        |--------------------------------------------------------------------------
        | Jam mulai
        |--------------------------------------------------------------------------
        */

        $start = $shift?->start_time
            ? substr(
                $shift->start_time,
                0,
                5
            )
            : '-';

        /*
        |--------------------------------------------------------------------------
        | Jam selesai
        |--------------------------------------------------------------------------
        */

        $end = $shift?->end_time
            ? substr(
                $shift->end_time,
                0,
                5
            )
            : '-';

        /*
        |--------------------------------------------------------------------------
        | Tanggal URL
        |--------------------------------------------------------------------------
        */

        $attendanceDate = $scheduleDate
            ? $scheduleDate->format('Y-m-d')
            : now()->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | Nama employee fallback
        |--------------------------------------------------------------------------
        */

        $employeeName = $employee?->name
            ?? 'Karyawan';

        /*
        |--------------------------------------------------------------------------
        | Employee ID fallback
        |--------------------------------------------------------------------------
        */

        $employeeId = $employee?->id
            ?? $this->schedule->employee_id;

        /*
        |--------------------------------------------------------------------------
        | Data notifikasi
        |--------------------------------------------------------------------------
        */

        return new DatabaseMessage([
            'type' => 'attendance_alpha',

            'title' => 'Ketidakhadiran (Alpha)',

            'message' =>
                "{$employeeName} tidak melakukan absensi pada {$date}.",

            'employee_id' =>
                $employeeId,

            'employee_schedule_id' =>
                $this->schedule->id,

            'date' =>
                $attendanceDate,

            'shift' =>
                $shiftName,

            'shift_start' =>
                $start,

            'shift_end' =>
                $end,

            'url' =>
                route(
                    'admin.attendance.index',
                    [
                        'date' => $attendanceDate,
                    ]
                ),
        ]);
    }
}
