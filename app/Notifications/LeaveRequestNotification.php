<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LeaveRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public LeaveRequest $leaveRequest,
        public string $type = 'submitted'
    ) {
    }

    /**
     * Channel notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke tabel notifications.
     */
    public function toArray(object $notifiable): array
    {
        $leaveRequest = $this->leaveRequest->loadMissing([
            'employee',
            'leaveType',
        ]);

        $employeeName = $leaveRequest->employee?->name ?? 'Karyawan';
        $leaveTypeName = $leaveRequest->leaveType?->name ?? 'Cuti';

        return match ($this->type) {
            'submitted' => [
                'type' => 'leave_submitted',
                'title' => 'Pengajuan cuti baru',
                'message' => "{$employeeName} mengajukan {$leaveTypeName}.",
                'leave_request_id' => $leaveRequest->id,
                'url' => route(
                    'admin.leave.show',
                    $leaveRequest->id
                ),
            ],

            'approved' => [
                'type' => 'leave_approved',
                'title' => 'Cuti disetujui',
                'message' => "Pengajuan {$leaveTypeName} Anda telah disetujui.",
                'leave_request_id' => $leaveRequest->id,
                'url' => route(
                    'employee.leave.show',
                    $leaveRequest->id
                ),
            ],

            'rejected' => [
                'type' => 'leave_rejected',
                'title' => 'Cuti ditolak',
                'message' => "Pengajuan {$leaveTypeName} Anda ditolak.",
                'leave_request_id' => $leaveRequest->id,
                'url' => route(
                    'employee.leave.show',
                    $leaveRequest->id
                ),
            ],

            default => [
                'type' => 'leave',
                'title' => 'Notifikasi cuti',
                'message' => 'Ada perubahan pada pengajuan cuti Anda.',
                'leave_request_id' => $leaveRequest->id,
            ],
        };
    }
}
