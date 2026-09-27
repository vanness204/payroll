<?php

namespace App\Notifications;

use App\Models\Payroll;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class PayrollNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Payroll $payroll,
        public string $action
    ) {
    }


    /**
     * =========================================================
     * CHANNEL
     * =========================================================
     */
    public function via(object $notifiable): array
    {
        return [
            'database',
        ];
    }


    /**
     * =========================================================
     * DATABASE NOTIFICATION
     * =========================================================
     */
    public function toDatabase(object $notifiable): DatabaseMessage
    {
        /*
         * Load relasi yang dibutuhkan.
         */
        $this->payroll->loadMissing([
            'employee',
            'period',
        ]);


        $employee = $this->payroll->employee;
        $period   = $this->payroll->period;


        /*
         * =====================================================
         * PERIODE
         * =====================================================
         */
        $periodStart = '-';
        $periodEnd   = '-';

        if ($period) {

            if ($period->start_date) {
                $periodStart =
                    $period->start_date->format('d/m/Y');
            }

            if ($period->end_date) {
                $periodEnd =
                    $period->end_date->format('d/m/Y');
            }
        }


        /*
         * =====================================================
         * NAMA EMPLOYEE
         * =====================================================
         */
        $employeeName =
            $employee?->name
            ??
            'Karyawan';


        /*
         * =====================================================
         * STATUS NOTIFICATION
         * =====================================================
         */
        if ($this->action === 'approved') {

            $title =
                'Payroll Disetujui';


            /*
             * Employee
             */
            if (
                isset($notifiable->employee_id)
                &&
                (int) $notifiable->employee_id
                ===
                (int) $this->payroll->employee_id
            ) {

                $message =
                    "Payroll periode {$periodStart} - {$periodEnd} telah disetujui.";

                $type =
                    'payroll_approved';

            } else {

                /*
                 * Admin / HR / Owner
                 */
                $message =
                    "Payroll {$employeeName} periode {$periodStart} - {$periodEnd} telah disetujui.";

                $type =
                    'payroll_approved';
            }

        } else {

            $title =
                'Payroll Dibayar';


            /*
             * Employee
             */
            if (
                isset($notifiable->employee_id)
                &&
                (int) $notifiable->employee_id
                ===
                (int) $this->payroll->employee_id
            ) {

                $message =
                    "Payroll periode {$periodStart} - {$periodEnd} telah dibayar.";

                $type =
                    'payroll_paid';

            } else {

                /*
                 * Admin / HR / Owner
                 */
                $message =
                    "Payroll {$employeeName} periode {$periodStart} - {$periodEnd} telah ditandai sebagai dibayar.";

                $type =
                    'payroll_paid';
            }
        }


        /*
         * =====================================================
         * URL NOTIFICATION
         * =====================================================
         *
         * INI BAGIAN PENTING.
         *
         * Employee diarahkan ke:
         *
         * /employee/payroll/{payroll_id}
         *
         * Admin / HR / Owner diarahkan ke:
         *
         * /admin/payroll/{payroll_id}
         */
        $url = null;


        /*
         * EMPLOYEE
         */
        if (
            isset($notifiable->employee_id)
            &&
            (int) $notifiable->employee_id
            ===
            (int) $this->payroll->employee_id
        ) {

            $url =
                route(
                    'employee.payroll.show',
                    $this->payroll->id
                );
        }


        /*
         * ADMIN / HR / OWNER
         */
        elseif (
            isset($notifiable->role)
            &&
            in_array(
                $notifiable->role,
                [
                    'admin',
                    'hr',
                    'owner',
                ],
                true
            )
        ) {

            $url =
                route(
                    'admin.payroll.show',
                    $this->payroll->id
                );
        }


        /*
         * =====================================================
         * PAYLOAD
         * =====================================================
         *
         * Jangan masukkan nominal gaji,
         * nomor rekening, atau data sensitif
         * ke notification.
         */
        return new DatabaseMessage([

            'type' =>
                $type,

            'title' =>
                $title,

            'message' =>
                $message,

            'payroll_id' =>
                $this->payroll->id,

            'payroll_period_id' =>
                $this->payroll->payroll_period_id,

            'employee_id' =>
                $this->payroll->employee_id,

            'status' =>
                $period?->status,

            /*
             * URL tujuan ketika notification diklik.
             */
            'url' =>
                $url,
        ]);
    }
}
