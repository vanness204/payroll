<?php

namespace App\Notifications;

use App\Models\Overtime;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OvertimeNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Overtime $overtime,
        public string $type = 'approved'
    ) {}

    /**
     * Notification menggunakan database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke tabel notifications.
     *
     * Jangan menyimpan data sensitif seperti:
     * - gaji
     * - rekening
     * - password
     * - face encoding
     * - token
     */
    public function toArray(object $notifiable): array
    {
        $overtime = $this->overtime->loadMissing([
            'employee',
            'attendance',
        ]);

        $employeeName =
            $overtime->employee?->name ?? 'Karyawan';

        $date =
            $overtime->overtime_date
                ? $overtime->overtime_date->format('d/m/Y')
                : '-';

        return match ($this->type) {
            'approved' => [
                'type' => 'overtime_approved',

                'title' => 'Lembur disetujui',

                'message' =>
                    "Pengajuan lembur tanggal {$date} telah disetujui.",

                'overtime_id' =>
                    $overtime->id,

                'url' =>
                    route(
                        'admin.overtime.show',
                        $overtime->id
                    ),
            ],

            'rejected' => [
                'type' => 'overtime_rejected',

                'title' => 'Lembur ditolak',

                'message' =>
                    "Pengajuan lembur tanggal {$date} ditolak.",

                'overtime_id' =>
                    $overtime->id,

                'url' =>
                    route(
                        'admin.overtime.show',
                        $overtime->id
                    ),
            ],

            default => [
                'type' => 'overtime',

                'title' => 'Notifikasi lembur',

                'message' =>
                    "Ada perubahan pada pengajuan lembur tanggal {$date}.",

                'overtime_id' =>
                    $overtime->id,

                'url' =>
                    route(
                        'admin.overtime.show',
                        $overtime->id
                    ),
            ],
        };
    }
}
