<?php

namespace App\Notifications;

use App\Models\Attendance;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AttendanceNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Attendance $attendance
    ) {}

    /**
     * Notification disimpan ke database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data notification.
     *
     * Jangan menyimpan:
     * - foto wajah
     * - face encoding
     * - password
     * - rekening
     * - token
     * - data sensitif lainnya
     */
    public function toArray(object $notifiable): array
    {
        $attendance = $this->attendance->loadMissing([
            'employee',
            'employee.departmentRelation',
            'shift',
        ]);

        $employeeName =
            $attendance->employee?->name
            ?? 'Karyawan';

        $date = $attendance->attendance_date
            ? $attendance->attendance_date->format('d/m/Y')
            : '-';

        $lateMinutes =
            max(
                0,
                (int) $attendance->late_minutes
            );

        $shiftName =
            $attendance->shift?->name
            ?? 'Shift';

        return [
            'type' => 'attendance_late',

            'title' =>
                'Keterlambatan Absensi',

            'message' =>
                "{$employeeName} terlambat {$lateMinutes} menit pada {$date}.",

            'attendance_id' =>
                $attendance->id,

            'employee_id' =>
                $attendance->employee_id,

            'date' =>
                $date,

            'late_minutes' =>
                $lateMinutes,

            'shift' =>
                $shiftName,

            /*
             * Link menuju monitoring absensi admin.
             *
             * Tidak menggunakan URL employee karena
             * notification ini dikirim ke Admin / HR / Owner.
             */
            'url' =>
                route(
                    'admin.attendance.index',
                    [
                        'date' =>
                            $attendance->attendance_date
                                ->format('Y-m-d'),
                    ]
                ),
        ];
    }
}
