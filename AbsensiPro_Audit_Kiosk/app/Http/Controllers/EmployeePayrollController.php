<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeePayrollController extends Controller
{
    /**
     * =========================================================
     * HALAMAN PAYROLL SAYA
     * =========================================================
     *
     * Karyawan hanya dapat melihat payroll miliknya sendiri.
     *
     * Payroll yang ditampilkan hanya:
     *
     * - Disetujui
     * - Dibayar
     */
    public function index()
    {
        try {

            $user = auth()->user();

            if (!$user) {
                return redirect()->route('login');
            }

            $employee = $this->findEmployeeFromUser($user);

            if (!$employee) {

                Log::warning(
                    'EMPLOYEE PAYROLL - EMPLOYEE TIDAK DITEMUKAN',
                    [
                        'user_id' => $user->id,
                        'user_email' => $user->email ?? null,
                    ]
                );

                return view(
                    'employee.payroll.index',
                    [
                        'employee' => null,
                        'payrolls' => collect(),
                        'selectedPayroll' => null,
                        'totalPayroll' => 0,
                        'totalPaid' => 0,
                        'totalApproved' => 0,
                    ]
                );
            }

            /*
             * =====================================================
             * AMBIL PAYROLL KARYAWAN
             * =====================================================
             */

            $payrolls = Payroll::with([
                'employee.departmentRelation',
                'period',
            ])
                ->where(
                    'employee_id',
                    $employee->id
                )
                ->whereHas(
                    'period',
                    function ($query) {

                        $query->whereIn(
                            'status',
                            [
                                PayrollPeriod::STATUS_APPROVED,
                                PayrollPeriod::STATUS_PAID,
                            ]
                        );
                    }
                )
                ->orderByDesc('id')
                ->get();

            /*
             * =====================================================
             * STATISTIK
             * =====================================================
             */

            $totalPayroll = $payrolls->count();

            $totalPaid = $payrolls
                ->filter(
                    fn ($payroll) =>
                        $payroll->period?->status
                        === PayrollPeriod::STATUS_PAID
                )
                ->count();

            $totalApproved = $payrolls
                ->filter(
                    fn ($payroll) =>
                        $payroll->period?->status
                        === PayrollPeriod::STATUS_APPROVED
                )
                ->count();

            /*
             * =====================================================
             * RETURN VIEW
             * =====================================================
             */

            return view(
                'employee.payroll.index',
                [
                    'employee' => $employee,
                    'payrolls' => $payrolls,
                    'selectedPayroll' => null,
                    'totalPayroll' => $totalPayroll,
                    'totalPaid' => $totalPaid,
                    'totalApproved' => $totalApproved,
                ]
            );

        } catch (\Throwable $e) {

            Log::error(
                'EMPLOYEE PAYROLL INDEX ERROR',
                [
                    'user_id' => auth()->id(),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat Payroll Saya.'
            );
        }
    }

    /**
     * =========================================================
     * DETAIL PAYROLL SAYA
     * =========================================================
     *
     * Route:
     *
     * /employee/payroll/{payroll}
     */
    public function show(Payroll $payroll)
    {
        try {

            $user = auth()->user();

            if (!$user) {
                return redirect()->route('login');
            }

            $employee = $this->findEmployeeFromUser($user);

            if (!$employee) {
                abort(
                    403,
                    'Data karyawan tidak ditemukan.'
                );
            }

            /*
             * =====================================================
             * SECURITY CHECK
             * =====================================================
             *
             * Payroll harus milik employee yang sedang login.
             */

            if (
                (int) $payroll->employee_id
                !==
                (int) $employee->id
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses ke payroll ini.'
                );
            }

            /*
             * =====================================================
             * LOAD RELASI
             * =====================================================
             */

            $payroll->load([
                'employee.departmentRelation',
                'period',
            ]);

            /*
             * =====================================================
             * VALIDASI STATUS
             * =====================================================
             */

            if (
                !$payroll->period
                ||
                !in_array(
                    $payroll->period->status,
                    [
                        PayrollPeriod::STATUS_APPROVED,
                        PayrollPeriod::STATUS_PAID,
                    ],
                    true
                )
            ) {
                abort(
                    404,
                    'Payroll belum tersedia untuk karyawan.'
                );
            }

            /*
             * =====================================================
             * RETURN VIEW
             * =====================================================
             */

            return view(
                'employee.payroll.index',
                [
                    'employee' => $employee,

                    /*
                     * Daftar payroll tidak perlu dimuat ulang
                     * ketika membuka detail dari notification.
                     */
                    'payrolls' => collect(),

                    'selectedPayroll' => $payroll,

                    'totalPayroll' => 1,

                    'totalPaid' =>
                        $payroll->period->status
                        === PayrollPeriod::STATUS_PAID
                        ? 1
                        : 0,

                    'totalApproved' =>
                        $payroll->period->status
                        === PayrollPeriod::STATUS_APPROVED
                        ? 1
                        : 0,
                ]
            );

        } catch (
            \Symfony\Component\HttpKernel\Exception\HttpException $e
        ) {

            throw $e;

        } catch (\Throwable $e) {

            Log::error(
                'EMPLOYEE PAYROLL SHOW ERROR',
                [
                    'user_id' => auth()->id(),
                    'payroll_id' => $payroll->id,
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]
            );

            return back()->with(
                'error',
                'Gagal membuka detail payroll.'
            );
        }
    }

    /**
     * =========================================================
     * DOWNLOAD SLIP GAJI
     * =========================================================
     *
     * Route:
     *
     * /employee/payroll/{payroll}/slip
     *
     * Karyawan hanya dapat mengunduh slip payroll miliknya.
     */
    public function slip(Payroll $payroll)
    {
        try {

            /*
             * =====================================================
             * USER LOGIN
             * =====================================================
             */

            $user = auth()->user();

            if (!$user) {
                return redirect()->route('login');
            }

            /*
             * =====================================================
             * CARI EMPLOYEE
             * =====================================================
             */

            $employee = $this->findEmployeeFromUser($user);

            if (!$employee) {

                abort(
                    403,
                    'Data karyawan tidak ditemukan.'
                );
            }

            /*
             * =====================================================
             * SECURITY CHECK
             * =====================================================
             *
             * Jangan sampai employee A:
             *
             * /employee/payroll/25/slip
             *
             * bisa mengunduh payroll employee B.
             */

            if (
                (int) $payroll->employee_id
                !==
                (int) $employee->id
            ) {
                abort(
                    403,
                    'Anda tidak memiliki akses ke slip payroll ini.'
                );
            }

            /*
             * =====================================================
             * LOAD RELASI
             * =====================================================
             */

            $payroll->load([
                'employee.departmentRelation',
                'period',
            ]);

            /*
             * =====================================================
             * VALIDASI PERIODE
             * =====================================================
             *
             * Slip hanya tersedia untuk:
             *
             * APPROVED
             * PAID
             */

            if (
                !$payroll->period
                ||
                !in_array(
                    $payroll->period->status,
                    [
                        PayrollPeriod::STATUS_APPROVED,
                        PayrollPeriod::STATUS_PAID,
                    ],
                    true
                )
            ) {
                abort(
                    404,
                    'Slip gaji belum tersedia.'
                );
            }

            /*
             * =====================================================
             * GENERATE PDF
             * =====================================================
             */

            $pdf = Pdf::loadView(
                'employee.payroll.slip',
                [
                    'employee' => $employee,
                    'payroll' => $payroll,
                ]
            );

            /*
             * =====================================================
             * PAPER
             * =====================================================
             */

            $pdf->setPaper(
                'A4',
                'portrait'
            );

            /*
             * =====================================================
             * NAMA FILE
             * =====================================================
             */

            $employeeName = preg_replace(
                '/[^A-Za-z0-9\-]/',
                '-',
                $employee->name ?? 'Karyawan'
            );

            $filename =
                'Slip-Gaji-' .
                $employeeName .
                '-' .
                $payroll->id .
                '.pdf';

            /*
             * =====================================================
             * DOWNLOAD
             * =====================================================
             */

            return $pdf->download($filename);

        } catch (
            \Symfony\Component\HttpKernel\Exception\HttpException $e
        ) {

            throw $e;

        } catch (\Throwable $e) {

            Log::error(
                'EMPLOYEE PAYROLL SLIP ERROR',
                [
                    'user_id' => auth()->id(),
                    'payroll_id' => $payroll->id,
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]
            );

            return back()->with(
                'error',
                'Gagal membuat slip gaji.'
            );
        }
    }

    /**
     * =========================================================
     * CARI EMPLOYEE BERDASARKAN USER LOGIN
     * =========================================================
     *
     * Prioritas:
     *
     * 1. users.employee_id
     * 2. employees.email
     * 3. employees.id == users.id
     */
    private function findEmployeeFromUser($user): ?Employee
    {
        /*
         * =====================================================
         * 1. users.employee_id
         * =====================================================
         */

        if (!empty($user->employee_id)) {

            $employee = Employee::with([
                'departmentRelation',
            ])
                ->find(
                    $user->employee_id
                );

            if ($employee) {
                return $employee;
            }
        }

        /*
         * =====================================================
         * 2. EMAIL
         * =====================================================
         */

        if (!empty($user->email)) {

            $employee = Employee::with([
                'departmentRelation',
            ])
                ->where(
                    'email',
                    $user->email
                )
                ->first();

            if ($employee) {
                return $employee;
            }
        }

        /*
         * =====================================================
         * 3. FALLBACK ID
         * =====================================================
         */

        $employee = Employee::with([
            'departmentRelation',
        ])
            ->find(
                $user->id
            );

        if ($employee) {
            return $employee;
        }

        return null;
    }
}
