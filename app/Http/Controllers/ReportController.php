<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceReportExport;
use App\Exports\LatenessReportExport;
use App\Exports\OvertimeReportExport;
use App\Exports\PayrollReportExport;
use App\Exports\AttendanceRecapReportExport;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Overtime;
use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Models\WorkSection;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LAPORAN ABSENSI
    |--------------------------------------------------------------------------
    */


/**
 * Laporan Absensi
 */
public function attendance(Request $request)
{
    try {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $departmentId = $request->department_id;
        $employeeId = $request->employee_id;
        $shiftId = $request->shift_id;
        $workSectionId = $request->work_section_id;

        $departments = Department::orderBy('name')->get();

        $employees = Employee::with('departmentRelation')
            ->orderBy('name')
            ->get();

        $shifts = Shift::orderBy('name')->get();

        $workSections = WorkSection::where('status', 'active')
            ->orderBy('name')
            ->get();

        $attendances = Attendance::with([
            'employee',
            'employee.departmentRelation',
            'employee.location',
            'shift',
            'employeeSchedule',
            'location',
        ])
            ->whereBetween('attendance_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->when($departmentId, function ($query) use ($departmentId) {
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            })
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->when($shiftId, function ($query) use ($shiftId) {
                $query->where(function ($q) use ($shiftId) {
                    $q->where('shift_id', $shiftId)
                        ->orWhereExists(function ($sub) use ($shiftId) {
                            $sub->select(DB::raw(1))
                                ->from('employee_work_assignments as ewa')
                                ->whereColumn('ewa.employee_id', 'attendances.employee_id')
                                ->whereColumn('ewa.assignment_date', 'attendances.attendance_date')
                                ->where('ewa.shift_id', $shiftId);
                        });
                });
            })
            ->when($workSectionId, function ($query) use ($workSectionId) {
                $query->whereExists(function ($sub) use ($workSectionId) {
                    $sub->select(DB::raw(1))
                        ->from('employee_work_assignments as ewa')
                        ->whereColumn('ewa.employee_id', 'attendances.employee_id')
                        ->whereColumn('ewa.assignment_date', 'attendances.attendance_date')
                        ->where('ewa.work_section_id', $workSectionId);
                });
            })
            ->orderByDesc('attendance_date')
            ->get();

        /*
         * Ambil penugasan berdasarkan karyawan dan tanggal absensi.
         * Hasilnya disimpan sebagai atribut sementara pada setiap data absensi.
         */
        $assignmentKeys = $attendances->map(function ($attendance) {
            return $attendance->employee_id . '|' .
                Carbon::parse($attendance->attendance_date)->toDateString();
        })->unique()->values();

        $assignments = collect();

        if ($assignmentKeys->isNotEmpty()) {
            $employeeIds = $attendances->pluck('employee_id')->unique();
            $dates = $attendances->map(function ($attendance) {
                return Carbon::parse($attendance->attendance_date)->toDateString();
            })->unique();

            $assignments = \App\Models\EmployeeWorkAssignment::with([
                'workSection',
                'shift',
            ])
                ->whereIn('employee_id', $employeeIds)
                ->whereIn('assignment_date', $dates)
                ->get()
                ->keyBy(function ($assignment) {
                    return $assignment->employee_id . '|' .
                        Carbon::parse($assignment->assignment_date)->toDateString();
                });
        }

        foreach ($attendances as $attendance) {
            $key = $attendance->employee_id . '|' .
                Carbon::parse($attendance->attendance_date)->toDateString();

            $attendance->setRelation(
                'workAssignment',
                $assignments->get($key)
            );
        }

        $total = $attendances->count();
        $hadir = $attendances->where('status', 'hadir')->count();
        $terlambat = $attendances->where('status', 'terlambat')->count();
        $izin = $attendances->where('status', 'izin')->count();
        $cuti = $attendances->where('status', 'cuti')->count();
        $sakit = $attendances->where('status', 'sakit')->count();
        $alpha = $attendances->where('status', 'alpha')->count();

       $totalLateMinutes = (int) $attendances->sum(
    fn ($attendance) => max(0, (int) ($attendance->late_minutes ?? 0))
);

// Total lembur yang SUDAH DISETUJUI.
// Ini berbeda dari total lembur aktual.
$totalOvertimeMinutes = (int) $attendances->sum(
    fn ($attendance) => max(
        0,
        (int) ($attendance->approved_overtime_minutes ?? 0)
    )
);

        return view('admin.reports.attendance', compact(
            'startDate',
            'endDate',
            'departmentId',
            'employeeId',
            'shiftId',
            'workSectionId',
            'departments',
            'employees',
            'shifts',
            'workSections',
            'attendances',
            'total',
            'hadir',
            'terlambat',
            'izin',
            'cuti',
            'sakit',
            'alpha',
            'totalLateMinutes',
            'totalOvertimeMinutes'
        ));
    } catch (\Throwable $e) {
        Log::error('Attendance report error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return back()->with('error', 'Gagal memuat laporan absensi.');
    }
}

/**
 * Export Laporan Absensi ke Excel
 */
public function attendanceExcel(Request $request)
{
    $startDate = $request->filled('start_date')
        ? Carbon::parse($request->start_date)->startOfDay()
        : now()->startOfMonth();

    $endDate = $request->filled('end_date')
        ? Carbon::parse($request->end_date)->endOfDay()
        : now()->endOfMonth();

    $filename = 'laporan-absensi-' .
        $startDate->format('Y-m-d') . '-' .
        $endDate->format('Y-m-d') . '.xlsx';

    return Excel::download(
        new AttendanceReportExport(
            $startDate,
            $endDate,
            $request->department_id,
            $request->employee_id,
            $request->shift_id,
            $request->work_section_id
        ),
        $filename
    );
}

/**
 * Export Laporan Absensi ke PDF
 */
public function attendancePdf(Request $request)
{
    $startDate = $request->filled('start_date')
        ? Carbon::parse($request->start_date)->startOfDay()
        : now()->startOfMonth();

    $endDate = $request->filled('end_date')
        ? Carbon::parse($request->end_date)->endOfDay()
        : now()->endOfMonth();

    $departmentId = $request->department_id;
    $employeeId = $request->employee_id;
    $shiftId = $request->shift_id;
    $workSectionId = $request->work_section_id;

    /*
     * Gunakan query dan filter yang sama dengan laporan browser.
     */
    $query = Attendance::with([
        'employee',
        'employee.departmentRelation',
        'shift',
        'employeeSchedule',
    ])
        ->whereBetween('attendance_date', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])
        ->when($departmentId, function ($query) use ($departmentId) {
            $query->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        })
        ->when($employeeId, function ($query) use ($employeeId) {
            $query->where('employee_id', $employeeId);
        })
        ->when($shiftId, function ($query) use ($shiftId) {
            $query->where(function ($q) use ($shiftId) {
                $q->where('shift_id', $shiftId)
                    ->orWhereExists(function ($sub) use ($shiftId) {
                        $sub->select(DB::raw(1))
                            ->from('employee_work_assignments as ewa')
                            ->whereColumn('ewa.employee_id', 'attendances.employee_id')
                            ->whereColumn('ewa.assignment_date', 'attendances.attendance_date')
                            ->where('ewa.shift_id', $shiftId);
                    });
            });
        })
        ->when($workSectionId, function ($query) use ($workSectionId) {
            $query->whereExists(function ($sub) use ($workSectionId) {
                $sub->select(DB::raw(1))
                    ->from('employee_work_assignments as ewa')
                    ->whereColumn('ewa.employee_id', 'attendances.employee_id')
                    ->whereColumn('ewa.assignment_date', 'attendances.attendance_date')
                    ->where('ewa.work_section_id', $workSectionId);
            });
        })
        ->orderByDesc('attendance_date');

    $attendances = $query->get();

    $assignments = \App\Models\EmployeeWorkAssignment::with([
        'workSection',
        'shift',
    ])
        ->whereIn('employee_id', $attendances->pluck('employee_id')->unique())
        ->whereIn('assignment_date', $attendances->map(function ($attendance) {
            return Carbon::parse($attendance->attendance_date)->toDateString();
        })->unique())
        ->get()
        ->keyBy(function ($assignment) {
            return $assignment->employee_id . '|' .
                Carbon::parse($assignment->assignment_date)->toDateString();
        });

    foreach ($attendances as $attendance) {
        $key = $attendance->employee_id . '|' .
            Carbon::parse($attendance->attendance_date)->toDateString();

        $attendance->setRelation('workAssignment', $assignments->get($key));
    }

    $pdf = Pdf::loadView(
        'admin.reports.attendance-pdf',
        compact('startDate', 'endDate', 'attendances')
    );

    $pdf->setPaper('A4', 'landscape');

    return $pdf->download(
        'laporan-absensi-' .
        $startDate->format('Y-m-d') . '-' .
        $endDate->format('Y-m-d') . '.pdf'
    );
}

    /*
    |--------------------------------------------------------------------------
    | LAPORAN KETERLAMBATAN
    |--------------------------------------------------------------------------
    */

    /**
     * Laporan Keterlambatan
     */
    public function lateness(Request $request)
    {
        try {
            $startDate = $request->filled('start_date')
                ? Carbon::parse($request->start_date)->startOfDay()
                : now()->startOfMonth();

            $endDate = $request->filled('end_date')
                ? Carbon::parse($request->end_date)->endOfDay()
                : now()->endOfMonth();

            $departmentId = $request->department_id;
            $employeeId = $request->employee_id;
            $shiftId = $request->shift_id;

            $departments = Department::orderBy('name')->get();

            $employees = Employee::with([
                'departmentRelation',
            ])
                ->orderBy('name')
                ->get();

            $shifts = Shift::orderBy('name')->get();

            $attendances = Attendance::with([
                'employee',
                'employee.departmentRelation',
                'shift',
                'employeeSchedule',
            ])
                ->whereBetween(
                    'attendance_date',
                    [
                        $startDate->format('Y-m-d'),
                        $endDate->format('Y-m-d'),
                    ]
                )
                ->where(
                    'late_minutes',
                    '>',
                    0
                )
                ->when(
                    $departmentId,
                    function ($query) use ($departmentId) {
                        $query->whereHas(
                            'employee',
                            function ($q) use ($departmentId) {
                                $q->where(
                                    'department_id',
                                    $departmentId
                                );
                            }
                        );
                    }
                )
                ->when(
                    $employeeId,
                    function ($query) use ($employeeId) {
                        $query->where(
                            'employee_id',
                            $employeeId
                        );
                    }
                )
                ->when(
                    $shiftId,
                    function ($query) use ($shiftId) {
                        $query->where(
                            'shift_id',
                            $shiftId
                        );
                    }
                )
                ->orderBy(
                    'attendance_date',
                    'desc'
                )
                ->orderBy(
                    'employee_id'
                )
                ->get();

            $totalLateRecords =
                $attendances->count();

            $totalLateMinutes =
                (int) $attendances->sum(
                    'late_minutes'
                );

            $totalLateHours =
                intdiv(
                    $totalLateMinutes,
                    60
                );

            $remainingLateMinutes =
                $totalLateMinutes % 60;

            $lateEmployees =
                $attendances
                    ->groupBy('employee_id')
                    ->map(
                        function ($items) {
                            return [
                                'employee' =>
                                    $items
                                        ->first()
                                        ->employee,

                                'total_late' =>
                                    $items->count(),

                                'total_minutes' =>
                                    (int) $items
                                        ->sum(
                                            'late_minutes'
                                        ),
                            ];
                        }
                    )
                    ->values();

            return view(
                'admin.reports.lateness',
                compact(
                    'startDate',
                    'endDate',
                    'departmentId',
                    'employeeId',
                    'shiftId',
                    'departments',
                    'employees',
                    'shifts',
                    'attendances',
                    'totalLateRecords',
                    'totalLateMinutes',
                    'totalLateHours',
                    'remainingLateMinutes',
                    'lateEmployees'
                )
            );
        } catch (\Throwable $e) {
            Log::error(
                'Lateness report error',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat laporan keterlambatan.'
            );
        }
    }

    /**
     * Export Laporan Keterlambatan ke Excel
     */
    public function latenessExcel(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        $shiftId =
            $request->shift_id;

        $filename =
            'laporan-keterlambatan-'
            . $startDate->format('Y-m-d')
            . '-'
            . $endDate->format('Y-m-d')
            . '.xlsx';

        return Excel::download(
            new LatenessReportExport(
                $startDate,
                $endDate,
                $departmentId,
                $employeeId,
                $shiftId
            ),
            $filename
        );
    }

    /**
     * Export Laporan Keterlambatan ke PDF
     */
    public function latenessPdf(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        $shiftId =
            $request->shift_id;

        $attendances = Attendance::with([
            'employee',
            'employee.departmentRelation',
            'shift',
            'employeeSchedule',
        ])
            ->whereBetween(
                'attendance_date',
                [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d'),
                ]
            )
            ->where(
                'late_minutes',
                '>',
                0
            )
            ->when(
                $departmentId,
                function ($query) use ($departmentId) {
                    $query->whereHas(
                        'employee',
                        function ($q) use ($departmentId) {
                            $q->where(
                                'department_id',
                                $departmentId
                            );
                        }
                    );
                }
            )
            ->when(
                $employeeId,
                function ($query) use ($employeeId) {
                    $query->where(
                        'employee_id',
                        $employeeId
                    );
                }
            )
            ->when(
                $shiftId,
                function ($query) use ($shiftId) {
                    $query->where(
                        'shift_id',
                        $shiftId
                    );
                }
            )
            ->orderBy(
                'attendance_date',
                'desc'
            )
            ->orderBy(
                'employee_id'
            )
            ->get();

        $totalLateRecords =
            $attendances->count();

        $totalLateMinutes =
            (int) $attendances->sum(
                'late_minutes'
            );

        $totalLateHours =
            intdiv(
                $totalLateMinutes,
                60
            );

        $remainingLateMinutes =
            $totalLateMinutes % 60;

        $pdf =
            Pdf::loadView(
                'admin.reports.lateness-pdf',
                compact(
                    'startDate',
                    'endDate',
                    'attendances',
                    'totalLateRecords',
                    'totalLateMinutes',
                    'totalLateHours',
                    'remainingLateMinutes'
                )
            );

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        return $pdf->download(
            'laporan-keterlambatan-'
            . $startDate->format('Y-m-d')
            . '-'
            . $endDate->format('Y-m-d')
            . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN LEMBUR
    |--------------------------------------------------------------------------
    */

    /**
     * Laporan Lembur
     */
    public function overtime(Request $request)
    {
        try {
            $startDate = $request->filled('start_date')
                ? Carbon::parse($request->start_date)->startOfDay()
                : now()->startOfMonth();

            $endDate = $request->filled('end_date')
                ? Carbon::parse($request->end_date)->endOfDay()
                : now()->endOfMonth();

            $departmentId =
                $request->department_id;

            $employeeId =
                $request->employee_id;

            $status =
                $request->status;

            $dayType =
                $request->day_type;

            $departments =
                Department::orderBy('name')->get();

            $employees =
                Employee::with([
                    'departmentRelation',
                ])
                    ->orderBy('name')
                    ->get();

            $overtimes = Overtime::with([
                'employee',
                'employee.departmentRelation',
                'attendance',
                'attendance.shift',
                'approver',
            ])
                ->whereBetween(
                    'overtime_date',
                    [
                        $startDate->format('Y-m-d'),
                        $endDate->format('Y-m-d'),
                    ]
                )
                ->when(
                    $departmentId,
                    function ($query) use ($departmentId) {
                        $query->whereHas(
                            'employee',
                            function ($q) use ($departmentId) {
                                $q->where(
                                    'department_id',
                                    $departmentId
                                );
                            }
                        );
                    }
                )
                ->when(
                    $employeeId,
                    function ($query) use ($employeeId) {
                        $query->where(
                            'employee_id',
                            $employeeId
                        );
                    }
                )
                ->when(
                    $status,
                    function ($query) use ($status) {
                        $query->where(
                            'status',
                            $status
                        );
                    }
                )
                ->when(
                    $dayType,
                    function ($query) use ($dayType) {
                        $query->where(
                            'day_type',
                            $dayType
                        );
                    }
                )
                ->orderBy(
                    'overtime_date',
                    'desc'
                )
                ->orderBy(
                    'employee_id'
                )
                ->get();

            $totalRecords =
                $overtimes->count();

            $totalActualMinutes =
                (int) $overtimes->sum(
                    'actual_minutes'
                );

            $totalApprovedMinutes =
                (int) $overtimes->sum(
                    'approved_minutes'
                );

            $pendingCount =
                $overtimes
                    ->where('status', 'pending')
                    ->count();

            $approvedCount =
                $overtimes
                    ->where('status', 'approved')
                    ->count();

            $rejectedCount =
                $overtimes
                    ->where('status', 'rejected')
                    ->count();

            $cancelledCount =
                $overtimes
                    ->where('status', 'cancelled')
                    ->count();

            $totalActualHours =
                intdiv(
                    $totalActualMinutes,
                    60
                );

            $totalActualRemainingMinutes =
                $totalActualMinutes % 60;

            $totalApprovedHours =
                intdiv(
                    $totalApprovedMinutes,
                    60
                );

            $totalApprovedRemainingMinutes =
                $totalApprovedMinutes % 60;

            $employeeRecap =
                $overtimes
                    ->groupBy('employee_id')
                    ->map(
                        function ($items) {

                            $employee =
                                $items
                                    ->first()
                                    ->employee;

                            $actualMinutes =
                                (int) $items
                                    ->sum(
                                        'actual_minutes'
                                    );

                            $approvedMinutes =
                                (int) $items
                                    ->sum(
                                        'approved_minutes'
                                    );

                            return [
                                'employee' =>
                                    $employee,

                                'total_records' =>
                                    $items->count(),

                                'actual_minutes' =>
                                    $actualMinutes,

                                'approved_minutes' =>
                                    $approvedMinutes,

                                'approved_count' =>
                                    $items
                                        ->where(
                                            'status',
                                            'approved'
                                        )
                                        ->count(),

                                'pending_count' =>
                                    $items
                                        ->where(
                                            'status',
                                            'pending'
                                        )
                                        ->count(),

                                'rejected_count' =>
                                    $items
                                        ->where(
                                            'status',
                                            'rejected'
                                        )
                                        ->count(),
                            ];
                        }
                    )
                    ->sortBy(
                        function ($item) {
                            return $item[
                                'employee'
                            ]?->name ?? '';
                        }
                    )
                    ->values();

            return view(
                'admin.reports.overtime',
                compact(
                    'startDate',
                    'endDate',
                    'departmentId',
                    'employeeId',
                    'status',
                    'dayType',
                    'departments',
                    'employees',
                    'overtimes',
                    'totalRecords',
                    'totalActualMinutes',
                    'totalApprovedMinutes',
                    'pendingCount',
                    'approvedCount',
                    'rejectedCount',
                    'cancelledCount',
                    'totalActualHours',
                    'totalActualRemainingMinutes',
                    'totalApprovedHours',
                    'totalApprovedRemainingMinutes',
                    'employeeRecap'
                )
            );
        } catch (\Throwable $e) {
            Log::error(
                'Overtime report error',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat laporan lembur.'
            );
        }
    }

    /**
     * Export Laporan Lembur ke Excel
     */
    public function overtimeExcel(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        $status =
            $request->status;

        $dayType =
            $request->day_type;

        $filename =
            'laporan-lembur-'
            . $startDate->format('Y-m-d')
            . '-'
            . $endDate->format('Y-m-d')
            . '.xlsx';

        return Excel::download(
            new OvertimeReportExport(
                $startDate,
                $endDate,
                $departmentId,
                $employeeId,
                $status,
                $dayType
            ),
            $filename
        );
    }

    /**
     * Export Laporan Lembur ke PDF
     */
    public function overtimePdf(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        $status =
            $request->status;

        $dayType =
            $request->day_type;

        $overtimes = Overtime::with([
            'employee',
            'employee.departmentRelation',
            'attendance',
            'attendance.shift',
            'approver',
        ])
            ->whereBetween(
                'overtime_date',
                [
                    $startDate->format('Y-m-d'),
                    $endDate->format('Y-m-d'),
                ]
            )
            ->when(
                $departmentId,
                function ($query) use ($departmentId) {
                    $query->whereHas(
                        'employee',
                        function ($q) use ($departmentId) {
                            $q->where(
                                'department_id',
                                $departmentId
                            );
                        }
                    );
                }
            )
            ->when(
                $employeeId,
                function ($query) use ($employeeId) {
                    $query->where(
                        'employee_id',
                        $employeeId
                    );
                }
            )
            ->when(
                $status,
                function ($query) use ($status) {
                    $query->where(
                        'status',
                        $status
                    );
                }
            )
            ->when(
                $dayType,
                function ($query) use ($dayType) {
                    $query->where(
                        'day_type',
                        $dayType
                    );
                }
            )
            ->orderBy(
                'overtime_date',
                'desc'
            )
            ->orderBy(
                'employee_id'
            )
            ->get();

        $totalRecords =
            $overtimes->count();

        $totalActualMinutes =
            (int) $overtimes->sum(
                'actual_minutes'
            );

        $totalApprovedMinutes =
            (int) $overtimes->sum(
                'approved_minutes'
            );

        $pendingCount =
            $overtimes
                ->where('status', 'pending')
                ->count();

        $approvedCount =
            $overtimes
                ->where('status', 'approved')
                ->count();

        $rejectedCount =
            $overtimes
                ->where('status', 'rejected')
                ->count();

        $cancelledCount =
            $overtimes
                ->where('status', 'cancelled')
                ->count();

        $totalActualHours =
            intdiv(
                $totalActualMinutes,
                60
            );

        $totalActualRemainingMinutes =
            $totalActualMinutes % 60;

        $totalApprovedHours =
            intdiv(
                $totalApprovedMinutes,
                60
            );

        $totalApprovedRemainingMinutes =
            $totalApprovedMinutes % 60;

        $pdf =
            Pdf::loadView(
                'admin.reports.overtime-pdf',
                compact(
                    'startDate',
                    'endDate',
                    'overtimes',
                    'totalRecords',
                    'totalActualMinutes',
                    'totalApprovedMinutes',
                    'pendingCount',
                    'approvedCount',
                    'rejectedCount',
                    'cancelledCount',
                    'totalActualHours',
                    'totalActualRemainingMinutes',
                    'totalApprovedHours',
                    'totalApprovedRemainingMinutes'
                )
            );

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        return $pdf->download(
            'laporan-lembur-'
            . $startDate->format('Y-m-d')
            . '-'
            . $endDate->format('Y-m-d')
            . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN PAYROLL
    |--------------------------------------------------------------------------
    */

    /**
     * Laporan Payroll
     */
    public function payroll(Request $request)
    {
        try {
            $periodId =
                $request->period_id;

            $departmentId =
                $request->department_id;

            $employeeId =
                $request->employee_id;

            /*
            |--------------------------------------------------------------------------
            | FILTER
            |--------------------------------------------------------------------------
            */

            $periods =
                PayrollPeriod::orderByDesc(
                    'start_date'
                )->get();

            $departments =
                Department::orderBy(
                    'name'
                )->get();

            $employees =
                Employee::with([
                    'departmentRelation',
                ])
                    ->orderBy('name')
                    ->get();

            /*
            |--------------------------------------------------------------------------
            | DATA PAYROLL
            |--------------------------------------------------------------------------
            */

            $payrolls =
                collect();

            $selectedPeriod =
                null;

            if ($periodId) {

                $selectedPeriod =
                    PayrollPeriod::find(
                        $periodId
                    );

                if ($selectedPeriod) {

                    $payrolls =
                        Payroll::with([
                            'employee',
                            'employee.departmentRelation',
                        ])
                            ->where(
                                'payroll_period_id',
                                $periodId
                            )

                            ->when(
                                $departmentId,
                                function ($query) use (
                                    $departmentId
                                ) {
                                    $query->whereHas(
                                        'employee',
                                        function ($q) use (
                                            $departmentId
                                        ) {
                                            $q->where(
                                                'department_id',
                                                $departmentId
                                            );
                                        }
                                    );
                                }
                            )

                            ->when(
                                $employeeId,
                                function ($query) use (
                                    $employeeId
                                ) {
                                    $query->where(
                                        'employee_id',
                                        $employeeId
                                    );
                                }
                            )

                            ->orderBy(
                                Employee::select(
                                    'name'
                                )->whereColumn(
                                    'employees.id',
                                    'payrolls.employee_id'
                                )
                            )

                            ->get();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | STATISTIK PAYROLL
            |--------------------------------------------------------------------------
            */

            $totalEmployees =
                $payrolls->count();

            $totalPresentDays =
                (int) $payrolls->sum(
                    'present_days'
                );

            $totalLateDays =
                (int) $payrolls->sum(
                    'late_days'
                );

            $totalOvertimeMinutes =
                (int) $payrolls->sum(
                    'overtime_minutes'
                );

            $totalOvertimeHours =
                $totalOvertimeMinutes > 0
                    ? round(
                        $totalOvertimeMinutes / 60,
                        2
                    )
                    : 0;

            $totalBasicSalary =
                (int) $payrolls->sum(
                    'basic_salary_total'
                );

            $totalMealAllowance =
                (int) $payrolls->sum(
                    'meal_allowance_total'
                );

            $totalHealthAllowance =
                (int) $payrolls->sum(
                    'health_allowance_total'
                );

            $totalSundayMeal =
                (int) $payrolls->sum(
                    'sunday_meal_total'
                );

            $totalOvertimePay =
                (int) $payrolls->sum(
                    'overtime_pay'
                );

            $totalGross =
                (int) $payrolls->sum(
                    'gross_total'
                );

            $totalDeduction =
                (int) $payrolls->sum(
                    'deduction'
                );

            $totalReceived =
                (int) $payrolls->sum(
                    'total_received'
                );

            return view(
                'admin.reports.payroll',
                compact(
                    'periods',
                    'departments',
                    'employees',
                    'payrolls',
                    'selectedPeriod',
                    'periodId',
                    'departmentId',
                    'employeeId',
                    'totalEmployees',
                    'totalPresentDays',
                    'totalLateDays',
                    'totalOvertimeMinutes',
                    'totalOvertimeHours',
                    'totalBasicSalary',
                    'totalMealAllowance',
                    'totalHealthAllowance',
                    'totalSundayMeal',
                    'totalOvertimePay',
                    'totalGross',
                    'totalDeduction',
                    'totalReceived'
                )
            );
        } catch (\Throwable $e) {

            Log::error(
                'Payroll report error',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat laporan payroll.'
            );
        }
    }

    /**
     * Export Laporan Payroll ke Excel
     */
    public function payrollExcel(Request $request)
    {
        $periodId =
            $request->period_id;

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        if (!$periodId) {
            return back()->with(
                'error',
                'Silakan pilih periode payroll terlebih dahulu.'
            );
        }

        $period =
            PayrollPeriod::find(
                $periodId
            );

        if (!$period) {
            return back()->with(
                'error',
                'Periode payroll tidak ditemukan.'
            );
        }

        $filename =
            'laporan-payroll-'
            . str($period->name)->slug('-')
            . '.xlsx';

        return Excel::download(
            new PayrollReportExport(
                $periodId,
                $departmentId,
                $employeeId
            ),
            $filename
        );
    }

    /**
     * Export Laporan Payroll ke PDF
     */
    public function payrollPdf(Request $request)
    {
        $periodId =
            $request->period_id;

        $departmentId =
            $request->department_id;

        $employeeId =
            $request->employee_id;

        if (!$periodId) {
            return back()->with(
                'error',
                'Silakan pilih periode payroll terlebih dahulu.'
            );
        }

        $period =
            PayrollPeriod::find(
                $periodId
            );

        if (!$period) {
            return back()->with(
                'error',
                'Periode payroll tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATA PAYROLL
        |--------------------------------------------------------------------------
        */

        $payrolls =
            Payroll::with([
                'employee',
                'employee.departmentRelation',
            ])
                ->where(
                    'payroll_period_id',
                    $periodId
                )

                ->when(
                    $departmentId,
                    function ($query) use (
                        $departmentId
                    ) {
                        $query->whereHas(
                            'employee',
                            function ($q) use (
                                $departmentId
                            ) {
                                $q->where(
                                    'department_id',
                                    $departmentId
                                );
                            }
                        );
                    }
                )

                ->when(
                    $employeeId,
                    function ($query) use (
                        $employeeId
                    ) {
                        $query->where(
                            'employee_id',
                            $employeeId
                        );
                    }
                )

                ->orderBy(
                    Employee::select(
                        'name'
                    )->whereColumn(
                        'employees.id',
                        'payrolls.employee_id'
                    )
                )

                ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        $totalEmployees =
            $payrolls->count();

        $totalPresentDays =
            (int) $payrolls->sum(
                'present_days'
            );

        $totalLateDays =
            (int) $payrolls->sum(
                'late_days'
            );

        $totalOvertimeMinutes =
            (int) $payrolls->sum(
                'overtime_minutes'
            );

        $totalOvertimeHours =
            $totalOvertimeMinutes > 0
                ? round(
                    $totalOvertimeMinutes / 60,
                    2
                )
                : 0;

        $totalBasicSalary =
            (int) $payrolls->sum(
                'basic_salary_total'
            );

        $totalMealAllowance =
            (int) $payrolls->sum(
                'meal_allowance_total'
            );

        $totalHealthAllowance =
            (int) $payrolls->sum(
                'health_allowance_total'
            );

        $totalSundayMeal =
            (int) $payrolls->sum(
                'sunday_meal_total'
            );

        $totalOvertimePay =
            (int) $payrolls->sum(
                'overtime_pay'
            );

        $totalGross =
            (int) $payrolls->sum(
                'gross_total'
            );

        $totalDeduction =
            (int) $payrolls->sum(
                'deduction'
            );

        $totalReceived =
            (int) $payrolls->sum(
                'total_received'
            );

        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            Pdf::loadView(
                'admin.reports.payroll-pdf',
                compact(
                    'period',
                    'payrolls',
                    'totalEmployees',
                    'totalPresentDays',
                    'totalLateDays',
                    'totalOvertimeMinutes',
                    'totalOvertimeHours',
                    'totalBasicSalary',
                    'totalMealAllowance',
                    'totalHealthAllowance',
                    'totalSundayMeal',
                    'totalOvertimePay',
                    'totalGross',
                    'totalDeduction',
                    'totalReceived'
                )
            );

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        return $pdf->download(
            'laporan-payroll-'
            . str($period->name)->slug('-')
            . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REKAP KEHADIRAN
    |--------------------------------------------------------------------------
    */

    /**
     * Rekap Kehadiran
     */
    public function attendanceRecap(Request $request)
    {
        $startDate = $request->input(
            'start_date',
            now()->startOfMonth()->format('Y-m-d')
        );

        $endDate = $request->input(
            'end_date',
            now()->endOfMonth()->format('Y-m-d')
        );

        $departmentId =
            $request->input('department_id');

        $employeeId =
            $request->input('employee_id');

        /*
        |--------------------------------------------------------------------------
        | DATA FILTER
        |--------------------------------------------------------------------------
        */

        $departments =
            Department::orderBy('name')->get();

        $employees =
            Employee::with('departmentRelation')
                ->orderBy('name')
                ->get();

        /*
        |--------------------------------------------------------------------------
        | FILTER EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $employeeQuery =
            Employee::with('departmentRelation')
                ->orderBy('name');

        if ($departmentId) {
            $employeeQuery->where(
                'department_id',
                $departmentId
            );
        }

        if ($employeeId) {
            $employeeQuery->where(
                'id',
                $employeeId
            );
        }

        $employeeList =
            $employeeQuery->get();

        /*
        |--------------------------------------------------------------------------
        | AMBIL ABSENSI DALAM PERIODE
        |
        | PENTING:
        | Kolom tanggal pada tabel attendances adalah
        | attendance_date, BUKAN tanggal.
        |--------------------------------------------------------------------------
        */

        $attendanceQuery =
            Attendance::query()
                ->whereBetween(
                    'attendance_date',
                    [
                        $startDate,
                        $endDate,
                    ]
                );

        if ($departmentId) {
            $attendanceQuery->whereHas(
                'employee',
                function ($query) use (
                    $departmentId
                ) {
                    $query->where(
                        'department_id',
                        $departmentId
                    );
                }
            );
        }

        if ($employeeId) {
            $attendanceQuery->where(
                'employee_id',
                $employeeId
            );
        }

        $attendances =
            $attendanceQuery
                ->orderBy(
                    'attendance_date'
                )
                ->get()
                ->groupBy('employee_id');

        /*
        |--------------------------------------------------------------------------
        | BENTUK DATA REKAP
        |--------------------------------------------------------------------------
        */

        $recaps =
            $employeeList->map(
                function ($employee) use (
                    $attendances
                ) {

                    $employeeAttendances =
                        $attendances->get(
                            $employee->id,
                            collect()
                        );

                    $hadir = 0;
                    $terlambat = 0;
                    $izin = 0;
                    $sakit = 0;
                    $cuti = 0;
                    $alpha = 0;

                    $lateMinutes = 0;
                    $overtimeMinutes = 0;

                    foreach (
                        $employeeAttendances
                        as $attendance
                    ) {

                        $status =
                            strtolower(
                                trim(
                                    (string)
                                    $attendance->status
                                )
                            );

                        switch ($status) {

                            case 'hadir':
                                $hadir++;
                                break;

                            case 'terlambat':
                                $terlambat++;
                                break;

                            case 'izin':
                                $izin++;
                                break;

                            case 'sakit':
                                $sakit++;
                                break;

                            case 'cuti':
                                $cuti++;
                                break;

                            case 'alpha':
                                $alpha++;
                                break;
                        }

                        $lateMinutes +=
                            (int) (
                                $attendance->late_minutes
                                ?? 0
                            );

                        $overtimeMinutes +=
                            (int) (
                                $attendance
                                    ->approved_overtime_minutes
                                ?? 0
                            );
                    }

                    $totalDays =
                        $employeeAttendances->count();

                    return (object) [

                        'employee_id' =>
                            $employee->id,

                        'nik' =>
                            $employee->nik ?? '-',

                        'name' =>
                            $employee->name ?? '-',

                        'department' =>
                            optional(
                                $employee
                                    ->departmentRelation
                            )->name ?? '-',

                        'total_days' =>
                            $totalDays,

                        'hadir' =>
                            $hadir,

                        'terlambat' =>
                            $terlambat,

                        'izin' =>
                            $izin,

                        'sakit' =>
                            $sakit,

                        'cuti' =>
                            $cuti,

                        'alpha' =>
                            $alpha,

                        'late_minutes' =>
                            $lateMinutes,

                        'overtime_minutes' =>
                            $overtimeMinutes,
                    ];
                }
            );

        /*
        |--------------------------------------------------------------------------
        | STATISTIK
        |--------------------------------------------------------------------------
        */

        $summary = [

            'employees' =>
                $recaps->count(),

            'total_days' =>
                $recaps->sum(
                    'total_days'
                ),

            'hadir' =>
                $recaps->sum(
                    'hadir'
                ),

            'terlambat' =>
                $recaps->sum(
                    'terlambat'
                ),

            'izin' =>
                $recaps->sum(
                    'izin'
                ),

            'sakit' =>
                $recaps->sum(
                    'sakit'
                ),

            'cuti' =>
                $recaps->sum(
                    'cuti'
                ),

            'alpha' =>
                $recaps->sum(
                    'alpha'
                ),

            'late_minutes' =>
                $recaps->sum(
                    'late_minutes'
                ),

            'overtime_minutes' =>
                $recaps->sum(
                    'overtime_minutes'
                ),
        ];

        return view(
            'admin.reports.attendance-recap',
            compact(
                'startDate',
                'endDate',
                'departmentId',
                'employeeId',
                'departments',
                'employees',
                'recaps',
                'summary'
            )
        );
    }

    /**
     * Export Rekap Kehadiran ke Excel
     */
    public function attendanceRecapExcel(
        Request $request
    ) {
        $startDate =
            $request->input(
                'start_date',
                now()
                    ->startOfMonth()
                    ->format('Y-m-d')
            );

        $endDate =
            $request->input(
                'end_date',
                now()
                    ->endOfMonth()
                    ->format('Y-m-d')
            );

        $departmentId =
            $request->input(
                'department_id'
            );

        $employeeId =
            $request->input(
                'employee_id'
            );

        return Excel::download(
            new AttendanceRecapReportExport(
                $startDate,
                $endDate,
                $departmentId,
                $employeeId
            ),
            'rekap-kehadiran-'
                . $startDate
                . '-sampai-'
                . $endDate
                . '.xlsx'
        );
    }

    /**
     * Export Rekap Kehadiran ke PDF
     */
    public function attendanceRecapPdf(
        Request $request
    ) {
        $startDate =
            $request->input(
                'start_date',
                now()
                    ->startOfMonth()
                    ->format('Y-m-d')
            );

        $endDate =
            $request->input(
                'end_date',
                now()
                    ->endOfMonth()
                    ->format('Y-m-d')
            );

        $departmentId =
            $request->input(
                'department_id'
            );

        $employeeId =
            $request->input(
                'employee_id'
            );

        /*
        |--------------------------------------------------------------------------
        | DATA FILTER
        |--------------------------------------------------------------------------
        */

        $departments =
            Department::orderBy(
                'name'
            )->get();

        $employees =
            Employee::with(
                'departmentRelation'
            )
                ->orderBy('name')
                ->get();

        /*
        |--------------------------------------------------------------------------
        | FILTER EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $employeeQuery =
            Employee::with(
                'departmentRelation'
            )
                ->orderBy('name');

        if ($departmentId) {
            $employeeQuery->where(
                'department_id',
                $departmentId
            );
        }

        if ($employeeId) {
            $employeeQuery->where(
                'id',
                $employeeId
            );
        }

        $employeeList =
            $employeeQuery->get();

        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |
        | Gunakan attendance_date,
        | bukan tanggal.
        |--------------------------------------------------------------------------
        */

        $attendanceQuery =
            Attendance::query()
                ->whereBetween(
                    'attendance_date',
                    [
                        $startDate,
                        $endDate,
                    ]
                );

        if ($departmentId) {
            $attendanceQuery->whereHas(
                'employee',
                function ($query) use (
                    $departmentId
                ) {
                    $query->where(
                        'department_id',
                        $departmentId
                    );
                }
            );
        }

        if ($employeeId) {
            $attendanceQuery->where(
                'employee_id',
                $employeeId
            );
        }

        $attendances =
            $attendanceQuery
                ->orderBy(
                    'attendance_date'
                )
                ->get()
                ->groupBy(
                    'employee_id'
                );

        /*
        |--------------------------------------------------------------------------
        | REKAP
        |--------------------------------------------------------------------------
        */

        $recaps =
            $employeeList->map(
                function ($employee) use (
                    $attendances
                ) {

                    $employeeAttendances =
                        $attendances->get(
                            $employee->id,
                            collect()
                        );

                    $hadir = 0;
                    $terlambat = 0;
                    $izin = 0;
                    $sakit = 0;
                    $cuti = 0;
                    $alpha = 0;

                    $lateMinutes = 0;
                    $overtimeMinutes = 0;

                    foreach (
                        $employeeAttendances
                        as $attendance
                    ) {

                        $status =
                            strtolower(
                                trim(
                                    (string)
                                    $attendance->status
                                )
                            );

                        switch ($status) {

                            case 'hadir':
                                $hadir++;
                                break;

                            case 'terlambat':
                                $terlambat++;
                                break;

                            case 'izin':
                                $izin++;
                                break;

                            case 'sakit':
                                $sakit++;
                                break;

                            case 'cuti':
                                $cuti++;
                                break;

                            case 'alpha':
                                $alpha++;
                                break;
                        }

                        $lateMinutes +=
                            (int) (
                                $attendance
                                    ->late_minutes
                                ?? 0
                            );

                        $overtimeMinutes +=
                            (int) (
                                $attendance
                                    ->approved_overtime_minutes
                                ?? 0
                            );
                    }

                    return (object) [

                        'employee_id' =>
                            $employee->id,

                        'nik' =>
                            $employee->nik ?? '-',

                        'name' =>
                            $employee->name ?? '-',

                        'department' =>
                            optional(
                                $employee
                                    ->departmentRelation
                            )->name ?? '-',

                        'total_days' =>
                            $employeeAttendances
                                ->count(),

                        'hadir' =>
                            $hadir,

                        'terlambat' =>
                            $terlambat,

                        'izin' =>
                            $izin,

                        'sakit' =>
                            $sakit,

                        'cuti' =>
                            $cuti,

                        'alpha' =>
                            $alpha,

                        'late_minutes' =>
                            $lateMinutes,

                        'overtime_minutes' =>
                            $overtimeMinutes,
                    ];
                }
            );

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        $summary = [

            'employees' =>
                $recaps->count(),

            'total_days' =>
                $recaps->sum(
                    'total_days'
                ),

            'hadir' =>
                $recaps->sum(
                    'hadir'
                ),

            'terlambat' =>
                $recaps->sum(
                    'terlambat'
                ),

            'izin' =>
                $recaps->sum(
                    'izin'
                ),

            'sakit' =>
                $recaps->sum(
                    'sakit'
                ),

            'cuti' =>
                $recaps->sum(
                    'cuti'
                ),

            'alpha' =>
                $recaps->sum(
                    'alpha'
                ),

            'late_minutes' =>
                $recaps->sum(
                    'late_minutes'
                ),

            'overtime_minutes' =>
                $recaps->sum(
                    'overtime_minutes'
                ),
        ];

        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            Pdf::loadView(
                'admin.reports.attendance-recap-pdf',
                compact(
                    'startDate',
                    'endDate',
                    'departmentId',
                    'employeeId',
                    'departments',
                    'employees',
                    'recaps',
                    'summary'
                )
            );

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        return $pdf->download(
            'rekap-kehadiran-'
                . $startDate
                . '-sampai-'
                . $endDate
                . '.pdf'
        );
    }
}
