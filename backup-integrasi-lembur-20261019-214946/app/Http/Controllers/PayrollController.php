<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Overtime;
use App\Models\OvertimeRule;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Models\User;
use App\Notifications\PayrollNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollController extends Controller
{
    /**
     * Route Payroll berdasarkan role user.
     */
    private function payrollRoutePrefix(): string
    {
        return match (auth()->user()->role) {
            'hr'      => 'hr.payroll',
            'manager' => 'manager.payroll',
            'owner'   => 'owner.payroll',
            default   => 'admin.payroll',
        };
    }

    /**
     * Dashboard Payroll.
     *
     * Kalender digunakan untuk memilih
     * satu minggu dan menampilkan riwayat
     * absensi dari database.
     */
    public function index(Request $request)
    {
        /*
         * =========================================================
         * DATA PERIODE PAYROLL
         * =========================================================
         */

        $periods = PayrollPeriod::withCount('payrolls')
            ->orderByDesc('start_date')
            ->get();


        /*
         * =========================================================
         * DATA KARYAWAN
         * =========================================================
         */

        $employees = Employee::with([
            'departmentRelation',
            'activeSalary',
        ])
            ->orderBy('name')
            ->get();


        /*
         * =========================================================
         * PERIODE PAYROLL TERPILIH
         * =========================================================
         */

        $selectedPeriod = null;
        $payrolls = collect();

        if ($request->filled('period_id')) {

            $selectedPeriod = PayrollPeriod::with([
                'payrolls.employee',
            ])->find($request->period_id);

            if ($selectedPeriod) {
                $payrolls = $selectedPeriod->payrolls;
            }
        }


        /*
         * =========================================================
         * STATISTIK DASHBOARD
         * =========================================================
         */

        $totalEmployees = $employees->count();

        $totalActiveSalaries = $employees
            ->filter(fn ($employee) => $employee->activeSalary)
            ->count();

        $totalPeriods = $periods->count();

        $totalDraftPeriods = $periods
            ->where(
                'status',
                PayrollPeriod::STATUS_DRAFT
            )
            ->count();

        $totalReviewedPeriods = $periods
            ->where(
                'status',
                PayrollPeriod::STATUS_REVIEWED
            )
            ->count();

        $totalApprovedPeriods = $periods
            ->where(
                'status',
                PayrollPeriod::STATUS_APPROVED
            )
            ->count();

        $totalPaidPeriods = $periods
            ->where(
                'status',
                PayrollPeriod::STATUS_PAID
            )
            ->count();


        /*
         * =========================================================
         * STATISTIK PERIODE PAYROLL TERPILIH
         * =========================================================
         */

        $totalPayroll = (int) $payrolls->sum(
            'total_received'
        );

        $totalOvertimePay = (int) $payrolls->sum(
            'overtime_pay'
        );

        $totalPayrollEmployees = $payrolls->count();

        $totalDeduction = (int) $payrolls->sum(
            'deduction'
        );

        $totalOvertimeHours = (float) $payrolls->sum(
            'overtime_hours'
        );

        $totalPresentDays = (int) $payrolls->sum(
            'present_days'
        );

        $totalLateDays = (int) $payrolls->sum(
            'late_days'
        );


        /*
         * =========================================================
         * KALENDER MINGGUAN
         * =========================================================
         *
         * Jika week_start tidak dikirim,
         * otomatis menggunakan minggu berjalan.
         */

        try {

            $weekStart = $request->filled('week_start')
                ? Carbon::parse($request->week_start)
                    ->startOfWeek(Carbon::MONDAY)
                : now()->startOfWeek(Carbon::MONDAY);

        } catch (\Throwable $e) {

            $weekStart = now()->startOfWeek(
                Carbon::MONDAY
            );
        }


        $weekEnd = $weekStart->copy()->addDays(6);


        /*
         * =========================================================
         * BULAN KALENDER
         * =========================================================
         *
         * Digunakan untuk menampilkan kalender
         * bulan yang sedang dilihat.
         */

        try {

            $calendarMonth = $request->filled('calendar_month')
                ? Carbon::createFromFormat(
                    'Y-m',
                    $request->calendar_month
                )->startOfMonth()
                : $weekStart->copy()->startOfMonth();

        } catch (\Throwable $e) {

            $calendarMonth = $weekStart
                ->copy()
                ->startOfMonth();
        }


        /*
         * =========================================================
         * RANGE KALENDER
         * =========================================================
         *
         * Kalender dimulai dari Senin dan berakhir Minggu.
         */

        $calendarStart = $calendarMonth
            ->copy()
            ->startOfMonth()
            ->startOfWeek(Carbon::MONDAY);

        $calendarEnd = $calendarMonth
            ->copy()
            ->endOfMonth()
            ->endOfWeek(Carbon::SUNDAY);


        /*
         * =========================================================
         * DATA HARI KALENDER
         * =========================================================
         */

        $calendarDays = collect();

        $cursor = $calendarStart->copy();

        while ($cursor->lte($calendarEnd)) {

            $calendarDays->push(
                $cursor->copy()
            );

            $cursor->addDay();
        }


        /*
         * =========================================================
         * RIWAYAT ABSENSI MINGGU TERPILIH
         * =========================================================
         */

        $weeklyAttendances = Attendance::with([
            'employee.departmentRelation',
        ])
            ->whereBetween(
                'attendance_date',
                [
                    $weekStart->toDateString(),
                    $weekEnd->toDateString(),
                ]
            )
            ->orderBy('attendance_date')
            ->orderBy('employee_id')
            ->get();


        /*
         * =========================================================
         * RINGKASAN MINGGUAN
         * =========================================================
         */

        $weeklyPresentDays = $weeklyAttendances
            ->filter(
                fn ($attendance) =>
                    in_array(
                        $attendance->status,
                        [
                            'hadir',
                            'terlambat',
                        ],
                        true
                    )
            )
            ->count();


        $weeklyLateDays = $weeklyAttendances
            ->where(
                'status',
                'terlambat'
            )
            ->count();


        $weeklyOvertimeMinutes = (int) $weeklyAttendances
            ->sum(
                fn ($attendance) =>
                    (int) (
                        $attendance->approved_overtime_minutes
                        ?? $attendance->overtime_minutes
                        ?? 0
                    )
            );


        $weeklyOvertimeHours = round(
            $weeklyOvertimeMinutes / 60,
            2
        );


        /*
         * =========================================================
         * DATA UNTUK VIEW
         * =========================================================
         */

        return view(
           'admin.payroll.index',
            compact(
                'periods',
                'employees',
                'selectedPeriod',
                'payrolls',

                'totalEmployees',
                'totalActiveSalaries',
                'totalPeriods',

                'totalDraftPeriods',
                'totalReviewedPeriods',
                'totalApprovedPeriods',
                'totalPaidPeriods',

                'totalPayroll',
                'totalOvertimePay',
                'totalPayrollEmployees',
                'totalDeduction',
                'totalOvertimeHours',
                'totalPresentDays',
                'totalLateDays',

                'weekStart',
                'weekEnd',

                'calendarMonth',
                'calendarStart',
                'calendarEnd',
                'calendarDays',

                'weeklyAttendances',
                'weeklyPresentDays',
                'weeklyLateDays',
                'weeklyOvertimeMinutes',
                'weeklyOvertimeHours'
            )
        );
    }


    /**
     * Membuat periode payroll baru.
     */
    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);


        try {

            PayrollPeriod::create([
                'name' =>
                    $validated['name'],

                'start_date' =>
                    $validated['start_date'],

                'end_date' =>
                    $validated['end_date'],

                'status' =>
                    PayrollPeriod::STATUS_DRAFT,

                'note' =>
                    $validated['note'] ?? null,
            ]);


            return redirect()
                ->route($this->payrollRoutePrefix() . '.index')
                ->with(
                    'success',
                    'Periode payroll berhasil dibuat.'
                );

        } catch (\Throwable $e) {

            Log::error(
                'PAYROLL PERIOD STORE ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'trace' =>
                        $e->getTraceAsString(),
                ]
            );


            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal membuat periode payroll.'
                );
        }
    }

    /**
 * Menghapus periode payroll.
 *
 * Hanya periode DRAFT yang belum memiliki
 * data payroll yang boleh dihapus.
 */
public function destroyPeriod(PayrollPeriod $period)
{
    try {

        DB::transaction(function () use ($period) {

            /*
             * Lock periode agar tidak dapat
             * diubah/dihapus bersamaan.
             */
            $period = PayrollPeriod::where(
                'id',
                $period->id
            )
                ->lockForUpdate()
                ->firstOrFail();


            /*
             * Hanya DRAFT yang boleh dihapus.
             */
            if (
                $period->status
                !== PayrollPeriod::STATUS_DRAFT
            ) {

                throw new \RuntimeException(
                    'Hanya periode payroll dengan status Draft yang dapat dihapus.'
                );
            }


            /*
             * Jangan hapus periode yang sudah
             * memiliki hasil payroll.
             */
            if (
                $period
                    ->payrolls()
                    ->exists()
            ) {

                throw new \RuntimeException(
                    'Periode payroll tidak dapat dihapus karena sudah memiliki data payroll.'
                );
            }


            /*
             * Hapus periode.
             */
            $period->delete();
        });


        return redirect()
            ->route(
                $this->payrollRoutePrefix() . '.index'
            )
            ->with(
                'success',
                'Periode payroll Draft berhasil dihapus.'
            );

    } catch (\Throwable $e) {

        Log::error(
            'PAYROLL PERIOD DELETE ERROR',
            [
                'period_id' => $period->id,
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]
        );


        return back()->with(
            'error',
            $e->getMessage()
        );
    }
}


    /**
     * Detail payroll karyawan.
     */
    public function show(Payroll $payroll)
{
    $payroll->load([
        'employee',
        'period',
    ]);

    /*
     * Periode payroll yang sedang dibuka.
     *
     * View admin.payroll.index menggunakan variabel
     * $selectedPeriod untuk menampilkan detail/perhitungan
     * payroll.
     */
    $selectedPeriod = $payroll->period;

    $attendances = $payroll
        ->employee
        ->attendances()
        ->whereBetween(
            'attendance_date',
            [
                $payroll->period->start_date,
                $payroll->period->end_date,
            ]
        )
        ->orderBy('attendance_date')
        ->get();

    $overtimes = Overtime::where(
        'employee_id',
        $payroll->employee_id
    )
        ->whereBetween(
            'overtime_date',
            [
                $payroll->period->start_date,
                $payroll->period->end_date,
            ]
        )
        ->orderBy('overtime_date')
        ->get();

    return view(
        'admin.payroll.index',
        compact(
            'payroll',
            'attendances',
            'overtimes',
            'selectedPeriod'
        )
    );
}


    /**
     * Menghitung payroll berdasarkan periode.
     */
    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
        ]);


        $period = PayrollPeriod::findOrFail(
            $validated['period_id']
        );


        /*
         * Payroll APPROVED / PAID
         * tidak boleh dihitung ulang.
         */

        if (in_array(
            $period->status,
            [
                PayrollPeriod::STATUS_APPROVED,
                PayrollPeriod::STATUS_PAID,
            ],
            true
        )) {

            return back()->with(
                'error',
                'Payroll yang sudah disetujui atau dibayar tidak dapat dihitung ulang.'
            );
        }


        try {

            DB::transaction(
                function () use ($period) {

                    /*
                     * Hapus hasil perhitungan lama
                     * selama belum approved / paid.
                     */

                    Payroll::where(
                        'payroll_period_id',
                        $period->id
                    )->delete();


                    /*
                     * Ambil karyawan.
                     */

                    $employees = Employee::with([
                        'activeSalary',
                        'attendances',
                    ])
                        ->orderBy('name')
                        ->get();


                    foreach (
                        $employees
                        as $employee
                    ) {

                        $salary =
                            $employee->activeSalary;


                        if (!$salary) {
                            continue;
                        }


                        /*
                         * Attendance periode payroll.
                         */

                        $attendances =
                            $employee
                                ->attendances()
                                ->whereBetween(
                                    'attendance_date',
                                    [
                                        $period->start_date,
                                        $period->end_date,
                                    ]
                                )
                                ->get();


                        /*
                         * Hari hadir.
                         */

                        $presentDays =
                            $attendances
                                ->filter(
                                    fn ($attendance) =>
                                        in_array(
                                            $attendance->status,
                                            [
                                                'hadir',
                                                'terlambat',
                                            ],
                                            true
                                        )
                                )
                                ->count();


                        /*
                         * Hari terlambat.
                         */

                        $lateDays =
                            $attendances
                                ->where(
                                    'status',
                                    'terlambat'
                                )
                                ->count();


                        /*
                         * Lembur approved.
                         */

                        $overtimes =
                            Overtime::where(
                                'employee_id',
                                $employee->id
                            )
                            ->whereBetween(
                                'overtime_date',
                                [
                                    $period->start_date,
                                    $period->end_date,
                                ]
                            )
                            ->where(
                                'status',
                                Overtime::STATUS_APPROVED
                            )
                            ->get();


                        /*
                         * Total menit lembur.
                         */

                        $overtimeMinutes =
                            $overtimes->sum(
                                'approved_minutes'
                            );


                        /*
                         * Total jam lembur.
                         */

                        $overtimeHours =
                            round(
                                $overtimeMinutes / 60,
                                2
                            );


                        /*
                         * Tarif lembur:
                         *
                         * Gaji Pokok / Hari × 25 ÷ 173
                         */

                        $overtimeHourlyRate =
                            (int) round(
                                $salary
                                    ->basic_salary_daily
                                * 25
                                / 173
                            );


                        /*
                         * Uang lembur.
                         */

                        $overtimePay =
                            $this->calculateOvertimePay(
                                $overtimes,
                                $overtimeHourlyRate
                            );


                        /*
                         * Gaji pokok.
                         */

                        $basicSalaryTotal =
                            $presentDays
                            * $salary
                                ->basic_salary_daily;


                        /*
                         * Uang makan.
                         */

                        $mealAllowanceTotal =
                            $presentDays
                            * $salary
                                ->meal_allowance_daily;


                        /*
                         * Tunjangan kesehatan.
                         */

                        $healthAllowanceTotal =
                            $presentDays
                            * $salary
                                ->health_allowance;


                        /*
                         * Uang makan hari Minggu.
                         */

                        $sundayDays =
                            $attendances
                                ->filter(
                                    fn ($attendance) =>
                                        $attendance->is_sunday
                                        && $attendance->isPresent()
                                )
                                ->count();


                        $sundayMealTotal =
                            $sundayDays
                            * $salary
                                ->sunday_meal_allowance;


                        /*
                         * Potongan default.
                         */

                        $deduction = 0;


                        /*
                         * Gross.
                         */

                        $grossTotal =
                            $basicSalaryTotal
                            + $mealAllowanceTotal
                            + $healthAllowanceTotal
                            + $sundayMealTotal
                            + $overtimePay;


                        /*
                         * Total diterima.
                         */

                        $totalReceived =
                            max(
                                0,
                                $grossTotal
                                - $deduction
                            );


                        /*
                         * Simpan payroll.
                         */

                        Payroll::create([
                            'payroll_period_id' =>
                                $period->id,

                            'employee_id' =>
                                $employee->id,

                            'basic_salary_daily' =>
                                $salary
                                    ->basic_salary_daily,

                            'meal_allowance_daily' =>
                                $salary
                                    ->meal_allowance_daily,

                            'health_allowance' =>
                                $salary
                                    ->health_allowance,

                            'sunday_meal_allowance' =>
                                $salary
                                    ->sunday_meal_allowance,

                            'working_days' =>
                                $presentDays,

                            'present_days' =>
                                $presentDays,

                            'late_days' =>
                                $lateDays,

                            'overtime_minutes' =>
                                $overtimeMinutes,

                            'overtime_hours' =>
                                $overtimeHours,

                            'overtime_hourly_rate' =>
                                $overtimeHourlyRate,

                            'overtime_pay' =>
                                $overtimePay,

                            'basic_salary_total' =>
                                $basicSalaryTotal,

                            'meal_allowance_total' =>
                                $mealAllowanceTotal,

                            'health_allowance_total' =>
                                $healthAllowanceTotal,

                            'sunday_meal_total' =>
                                $sundayMealTotal,

                            'deduction' =>
                                $deduction,

                            'gross_total' =>
                                $grossTotal,

                            'total_received' =>
                                $totalReceived,

                            'bank_name' =>
                                $salary->bank_name,

                            'bank_account' =>
                                $salary->bank_account,

                            'account_holder' =>
                                $salary->account_holder,
                        ]);
                    }


                    /*
                     * Payroll selesai dihitung.
                     */

                    $period->update([
                        'status' =>
                            PayrollPeriod::STATUS_REVIEWED,

                        'calculated_at' =>
                            now(),
                    ]);
                }
            );


            return redirect()
                ->route(
                    $this->payrollRoutePrefix() . '.index',
                    [
                        'period_id' =>
                            $period->id,
                    ]
                )
                ->with(
                    'success',
                    'Payroll berhasil dihitung.'
                );

        } catch (\Throwable $e) {

            Log::error(
                'PAYROLL CALCULATION ERROR',
                [
                    'period_id' =>
                        $period->id,

                    'message' =>
                        $e->getMessage(),

                    'trace' =>
                        $e->getTraceAsString(),
                ]
            );


            return back()->with(
                'error',
                'Gagal menghitung payroll: '
                . $e->getMessage()
            );
        }
    }


    /**
     * Menghitung uang lembur berdasarkan rule.
     */
    private function calculateOvertimePay(
        $overtimes,
        int $hourlyRate
    ): int {

        $total = 0;


        foreach (
            $overtimes
            as $overtime
        ) {

            $minutes =
                (int) $overtime
                    ->approved_minutes;


            if ($minutes <= 0) {
                continue;
            }


            $rule =
                OvertimeRule::where(
                    'day_type',
                    $overtime->day_type
                )
                ->where(
                    'status',
                    OvertimeRule::STATUS_ACTIVE
                )
                ->whereDate(
                    'effective_date',
                    '<=',
                    $overtime->overtime_date
                )
                ->orderByDesc(
                    'effective_date'
                )
                ->first();


            if (!$rule) {
                continue;
            }


            $hours =
                intdiv(
                    $minutes,
                    60
                );


            $remainingMinutes =
                $minutes % 60;


            /*
             * Jam penuh.
             */

            if ($hours >= 1) {

                /*
                 * Jam pertama.
                 */

                $total += (int) round(
                    $hourlyRate
                    * (float)
                        $rule
                            ->first_hour_multiplier
                );


                /*
                 * Jam berikutnya.
                 */

                if ($hours > 1) {

                    $additionalHours =
                        $hours - 1;

                    $total += (int) round(
                        $hourlyRate
                        * (float)
                            $rule
                                ->next_hour_multiplier
                        * $additionalHours
                    );
                }
            }


            /*
             * Sisa menit.
             */

            if ($remainingMinutes > 0) {

                $multiplier =
                    $hours >= 1
                        ? (float)
                            $rule
                                ->next_hour_multiplier
                        : (float)
                            $rule
                                ->first_hour_multiplier;


                $total += (int) round(
                    $hourlyRate
                    * $multiplier
                    * (
                        $remainingMinutes / 60
                    )
                );
            }
        }


        return $total;
    }


    /**
     * Approval payroll.
     *
     * REVIEWED → APPROVED
     *
     * Setelah berhasil approve:
     *
     * 1. Karyawan menerima notifikasi.
     * 2. Admin menerima notifikasi.
     * 3. HR menerima notifikasi.
     * 4. Owner menerima notifikasi.
     */
    public function approve(Request $request)
    {
        $validated = $request->validate([
            'period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
        ]);


        try {

            /*
             * =====================================================
             * AMBIL DATA PAYROLL UNTUK NOTIFIKASI
             * =====================================================
             *
             * Diambil sebelum transaction supaya setelah status
             * berhasil diubah kita tetap mempunyai data payroll
             * beserta employee dan user karyawan.
             */

            $payrolls = Payroll::with([
                'employee.user',
                'period',
            ])
                ->where(
                    'payroll_period_id',
                    $validated['period_id']
                )
                ->get();


            if ($payrolls->isEmpty()) {

                throw new \RuntimeException(
                    'Payroll belum dihitung sehingga belum dapat disetujui.'
                );
            }


            /*
             * =====================================================
             * APPROVAL
             * =====================================================
             */

            DB::transaction(
                function () use ($validated) {

                    $period =
                        PayrollPeriod::where(
                            'id',
                            $validated['period_id']
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                    if (
                        $period->status
                        !== PayrollPeriod::STATUS_REVIEWED
                    ) {

                        throw new \RuntimeException(
                            'Hanya payroll dengan status Ditinjau yang dapat disetujui.'
                        );
                    }


                    if (
                        !$period
                            ->payrolls()
                            ->exists()
                    ) {

                        throw new \RuntimeException(
                            'Payroll belum dihitung sehingga belum dapat disetujui.'
                        );
                    }


                    $period->update([
                        'status' =>
                            PayrollPeriod::STATUS_APPROVED,

                        'approved_by' =>
                            auth()->id(),

                        'approved_at' =>
                            now(),
                    ]);
                }
            );


            /*
             * =====================================================
             * KIRIM NOTIFIKASI
             * =====================================================
             */

            $this->sendPayrollNotifications(
                $payrolls,
                'approved'
            );


            return redirect()
                ->route(
                    $this->payrollRoutePrefix() . '.index',
                    [
                        'period_id' =>
                            $validated['period_id'],
                    ]
                )
                ->with(
                    'success',
                    'Payroll berhasil disetujui dan notifikasi telah dikirim.'
                );

        } catch (\Throwable $e) {

            Log::error(
                'PAYROLL APPROVAL ERROR',
                [
                    'period_id' =>
                        $validated['period_id'],

                    'user_id' =>
                        auth()->id(),

                    'message' =>
                        $e->getMessage(),

                    'trace' =>
                        $e->getTraceAsString(),
                ]
            );


            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }


    /**
     * Menandai payroll sebagai sudah dibayar.
     *
     * APPROVED → PAID
     *
     * Setelah berhasil:
     *
     * 1. Karyawan menerima notifikasi.
     * 2. Admin menerima notifikasi.
     * 3. HR menerima notifikasi.
     * 4. Owner menerima notifikasi.
     */
    public function markAsPaid(Request $request)
    {
        $validated = $request->validate([
            'period_id' => [
                'required',
                'integer',
                'exists:payroll_periods,id',
            ],
        ]);


        try {

            /*
             * =====================================================
             * AMBIL DATA PAYROLL UNTUK NOTIFIKASI
             * =====================================================
             */

            $payrolls = Payroll::with([
                'employee.user',
                'period',
            ])
                ->where(
                    'payroll_period_id',
                    $validated['period_id']
                )
                ->get();


            if ($payrolls->isEmpty()) {

                throw new \RuntimeException(
                    'Belum ada data payroll untuk ditandai sebagai dibayar.'
                );
            }


            /*
             * =====================================================
             * MARK AS PAID
             * =====================================================
             */

            DB::transaction(
                function () use ($validated) {

                    $period =
                        PayrollPeriod::where(
                            'id',
                            $validated['period_id']
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                    if (
                        $period->status
                        !== PayrollPeriod::STATUS_APPROVED
                    ) {

                        throw new \RuntimeException(
                            'Hanya payroll yang sudah disetujui yang dapat ditandai sebagai dibayar.'
                        );
                    }


                    $period->update([
                        'status' =>
                            PayrollPeriod::STATUS_PAID,

                        'paid_at' =>
                            now(),
                    ]);
                }
            );


            /*
             * =====================================================
             * KIRIM NOTIFIKASI
             * ===================================================== */

            $this->sendPayrollNotifications(
                $payrolls,
                'paid'
            );


            return redirect()
                ->route(
                    $this->payrollRoutePrefix() . '.index',
                    [
                        'period_id' =>
                            $validated['period_id'],
                    ]
                )
                ->with(
                    'success',
                    'Payroll berhasil ditandai sebagai sudah dibayar dan notifikasi telah dikirim.'
                );

        } catch (\Throwable $e) {

            Log::error(
                'PAYROLL PAID ERROR',
                [
                    'period_id' =>
                        $validated['period_id'],

                    'user_id' =>
                        auth()->id(),

                    'message' =>
                        $e->getMessage(),

                    'trace' =>
                        $e->getTraceAsString(),
                ]
            );


            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }


    /**
     * Memperbarui potongan payroll.
     */
    public function updateDeduction(
        Request $request,
        Payroll $payroll
    ) {

        $payroll->load(
            'period'
        );


        if (
            in_array(
                $payroll
                    ->period
                    ->status,
                [
                    PayrollPeriod::STATUS_APPROVED,
                    PayrollPeriod::STATUS_PAID,
                ],
                true
            )
        ) {

            return back()->with(
                'error',
                'Payroll yang sudah disetujui atau dibayar tidak dapat diubah.'
            );
        }


        $validated = $request->validate([
            'deduction' => [
                'required',
                'integer',
                'min:0',
            ],

            'deduction_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);


        try {

            $totalReceived =
                max(
                    0,
                    (int)
                        $payroll
                            ->gross_total
                    -
                    (int)
                        $validated[
                            'deduction'
                        ]
                );


            $payroll->update([
                'deduction' =>
                    $validated[
                        'deduction'
                    ],

                'deduction_note' =>
                    $validated[
                        'deduction_note'
                    ] ?? null,

                'total_received' =>
                    $totalReceived,
            ]);


            return back()->with(
                'success',
                'Potongan payroll berhasil diperbarui.'
            );

        } catch (\Throwable $e) {

            Log::error(
                'PAYROLL DEDUCTION UPDATE ERROR',
                [
                    'payroll_id' =>
                        $payroll->id,

                    'message' =>
                        $e->getMessage(),
                ]
            );


            return back()->with(
                'error',
                'Gagal memperbarui potongan payroll.'
            );
        }
    }


    /**
     * Cetak slip gaji karyawan.
     */
    public function slip(Payroll $payroll)
    {
        $payroll->load([
            'employee.departmentRelation',
            'period',
        ]);


        $pdf =
            \Barryvdh\DomPDF\Facade\Pdf::loadView(
                $this->payrollRoutePrefix() . '.slip',
                compact('payroll')
            );


        $pdf->setPaper(
            'A4',
            'portrait'
        );


        return $pdf->stream(
            'Slip-Gaji-'
            . $payroll->employee->name
            . '.pdf'
        );
    }


    /**
     * =============================================================
     * NOTIFIKASI PAYROLL
     * =============================================================
     *
     * Mengirim notifikasi kepada:
     *
     * 1. User/karyawan yang memiliki payroll tersebut.
     * 2. Admin.
     * 3. HR.
     * 4. Owner.
     *
     * Action:
     *
     * approved = Payroll disetujui
     * paid     = Payroll dibayar
     *
     * Tidak ada nominal gaji, rekening, tunjangan,
     * atau data sensitif yang dikirim melalui payload
     * notifikasi.
     */
    private function sendPayrollNotifications(
        $payrolls,
        string $action
    ): void {

        /*
         * =========================================================
         * VALIDASI ACTION
         * =========================================================
         */

        if (!in_array(
            $action,
            [
                'approved',
                'paid',
            ],
            true
        )) {

            Log::warning(
                'INVALID PAYROLL NOTIFICATION ACTION',
                [
                    'action' => $action,
                ]
            );

            return;
        }


        /*
         * =========================================================
         * ADMIN / HR / OWNER
         * =========================================================
         */

        $administrators = User::query()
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
         * =========================================================
         * LOOP SETIAP PAYROLL
         * =========================================================
         */

        foreach (
            $payrolls
            as $payroll
        ) {

            /*
             * =====================================================
             * LOAD RELASI JIKA BELUM TERLOAD
             * =====================================================
             */

            if (!$payroll->relationLoaded('employee')) {

                $payroll->load([
                    'employee.user',
                    'period',
                ]);
            }


            /*
             * =====================================================
             * USER KARYAWAN
             * =====================================================
             */

            $employeeUser =
                $payroll
                    ->employee
                    ?->user;


            /*
             * =====================================================
             * NOTIFIKASI KARYAWAN
             * =====================================================
             */

            if ($employeeUser) {

                try {

                    $employeeUser->notify(
                        new PayrollNotification(
                            $payroll,
                            $action
                        )
                    );

                } catch (\Throwable $e) {

                    Log::error(
                        'PAYROLL EMPLOYEE NOTIFICATION ERROR',
                        [
                            'payroll_id' =>
                                $payroll->id,

                            'employee_id' =>
                                $payroll->employee_id,

                            'recipient_id' =>
                                $employeeUser->id,

                            'action' =>
                                $action,

                            'message' =>
                                $e->getMessage(),

                            'trace' =>
                                $e->getTraceAsString(),
                        ]
                    );
                }
            }


            /*
             * =====================================================
             * NOTIFIKASI ADMIN / HR / OWNER
             * =====================================================
             */

            foreach (
                $administrators
                as $administrator
            ) {

                /*
                 * Jangan kirim dua kali jika akun employee
                 * ternyata juga memiliki role admin/hr/owner.
                 */

                if (
                    $employeeUser
                    && $employeeUser->id
                        === $administrator->id
                ) {
                    continue;
                }


                try {

                    $administrator->notify(
                        new PayrollNotification(
                            $payroll,
                            $action
                        )
                    );

                } catch (\Throwable $e) {

                    Log::error(
                        'PAYROLL ADMIN NOTIFICATION ERROR',
                        [
                            'payroll_id' =>
                                $payroll->id,

                            'employee_id' =>
                                $payroll->employee_id,

                            'recipient_id' =>
                                $administrator->id,

                            'recipient_role' =>
                                $administrator->role,

                            'action' =>
                                $action,

                            'message' =>
                                $e->getMessage(),

                            'trace' =>
                                $e->getTraceAsString(),
                        ]
                    );
                }
            }
        }
    }
}
