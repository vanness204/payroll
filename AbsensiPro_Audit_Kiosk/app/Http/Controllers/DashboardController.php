<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    /**
 * =========================================================
 * DASHBOARD HR
 * =========================================================
 */
public function hr()
{
    $today = now()->startOfDay();

    /*
    |--------------------------------------------------------------------------
    | TOTAL KARYAWAN
    |--------------------------------------------------------------------------
    */

    $totalEmployees = Employee::count();

    $activeEmployees = Employee::where(
        'status',
        'active'
    )->count();

    $inactiveEmployees = Employee::where(
        'status',
        '!=',
        'active'
    )->count();


    /*
    |--------------------------------------------------------------------------
    | TOTAL DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $totalDepartments = Department::count();


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN TANPA DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $employeesWithoutDepartment = Employee::whereNull(
        'department_id'
    )->count();


    /*
    |--------------------------------------------------------------------------
    | DATA ABSENSI HARI INI
    |--------------------------------------------------------------------------
    */

    $todayAttendances = Attendance::whereDate(
        'attendance_date',
        $today
    )->get();


    $presentStatuses = [
        'hadir',
        'terlambat',
    ];


    $presentToday = $todayAttendances
        ->whereIn(
            'status',
            $presentStatuses
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $lateToday = $todayAttendances
        ->where(
            'status',
            'terlambat'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $izinToday = $todayAttendances
        ->where(
            'status',
            'izin'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $sakitToday = $todayAttendances
        ->where(
            'status',
            'sakit'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    /*
    |--------------------------------------------------------------------------
    | JADWAL KERJA HARI INI
    |--------------------------------------------------------------------------
    */

    $scheduledEmployeeIds = EmployeeSchedule::whereDate(
        'date',
        $today
    )
        ->where(function ($query) {

            $query
                ->whereNull('status')
                ->orWhere(
                    'status',
                    '!=',
                    'off'
                );

        })
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->values();


    $totalScheduledToday =
        $scheduledEmployeeIds->count();


    /*
    |--------------------------------------------------------------------------
    | BELUM ABSEN
    |--------------------------------------------------------------------------
    */

    $attendedEmployeeIds = $todayAttendances
        ->whereIn(
            'status',
            $presentStatuses
        )
        ->pluck('employee_id')
        ->filter()
        ->unique();


    $notYetAttendanceToday = $scheduledEmployeeIds
        ->diff($attendedEmployeeIds)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | PERSENTASE KEHADIRAN
    |--------------------------------------------------------------------------
    */

    $attendancePercentage =
        $totalScheduledToday > 0
            ? round(
                (
                    $presentToday
                    /
                    $totalScheduledToday
                ) * 100,
                1
            )
            : 0;


    /*
    |--------------------------------------------------------------------------
    | PENDING CUTI
    |--------------------------------------------------------------------------
    */

    $pendingStatus = defined(
        LeaveRequest::class . '::STATUS_PENDING'
    )
        ? constant(
            LeaveRequest::class . '::STATUS_PENDING'
        )
        : 'pending';


    $pendingLeaveCount = LeaveRequest::where(
        'status',
        $pendingStatus
    )->count();


    $pendingLeaves = LeaveRequest::with([
        'employee.departmentRelation',
        'leaveType',
    ])
        ->where(
            'status',
            $pendingStatus
        )
        ->latest()
        ->limit(8)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy(
        'name'
    )->get();


    /*
    |--------------------------------------------------------------------------
    | RINGKASAN KARYAWAN PER DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $departmentSummary = $departments
        ->map(function ($department) {

            $employees = Employee::where(
                'department_id',
                $department->id
            )->get([
                'id',
                'status',
            ]);


            $total = $employees->count();

            $active = $employees
                ->where(
                    'status',
                    'active'
                )
                ->count();

            $inactive = $employees
                ->where(
                    'status',
                    '!=',
                    'active'
                )
                ->count();


            return (object) [
                'id'       => $department->id,
                'name'     => $department->name,
                'total'    => $total,
                'active'   => $active,
                'inactive' => $inactive,
            ];

        });


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN TERBARU
    |--------------------------------------------------------------------------
    */

    $recentEmployees = Employee::with([
        'departmentRelation',
    ])
        ->latest('created_at')
        ->limit(8)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | RETURN
    |--------------------------------------------------------------------------
    */

    return view(
        'hr.dashboard',
        compact(
            'today',

            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',

            'totalDepartments',
            'employeesWithoutDepartment',

            'presentToday',
            'lateToday',
            'izinToday',
            'sakitToday',

            'totalScheduledToday',
            'notYetAttendanceToday',
            'attendancePercentage',

            'pendingLeaveCount',
            'pendingLeaves',

            'departmentSummary',
            'recentEmployees'
        )
    );
}


/**
 * =========================================================
 * DASHBOARD MANAGER / GM
 * =========================================================
 */
public function manager()
{
    $today = now()->startOfDay();


    /*
    |--------------------------------------------------------------------------
    | TOTAL KARYAWAN
    |--------------------------------------------------------------------------
    */

    $totalEmployees = Employee::count();

    $activeEmployees = Employee::where(
        'status',
        'active'
    )->count();

    $inactiveEmployees = Employee::where(
        'status',
        '!=',
        'active'
    )->count();


    /*
    |--------------------------------------------------------------------------
    | TOTAL DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $totalDepartments = Department::count();


    /*
    |--------------------------------------------------------------------------
    | ABSENSI HARI INI
    |--------------------------------------------------------------------------
    */

    $todayAttendances = Attendance::with([
        'employee.departmentRelation',
    ])
        ->whereDate(
            'attendance_date',
            $today
        )
        ->get();


    $presentStatuses = [
        'hadir',
        'terlambat',
    ];


    $presentToday = $todayAttendances
        ->whereIn(
            'status',
            $presentStatuses
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $lateToday = $todayAttendances
        ->where(
            'status',
            'terlambat'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $izinToday = $todayAttendances
        ->where(
            'status',
            'izin'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    $sakitToday = $todayAttendances
        ->where(
            'status',
            'sakit'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    /*
    |--------------------------------------------------------------------------
    | JADWAL HARI INI
    |--------------------------------------------------------------------------
    */

    $scheduledEmployeeIds = EmployeeSchedule::whereDate(
        'date',
        $today
    )
        ->where(function ($query) {

            $query
                ->whereNull('status')
                ->orWhere(
                    'status',
                    '!=',
                    'off'
                );

        })
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->values();


    $totalScheduledToday =
        $scheduledEmployeeIds->count();


    /*
    |--------------------------------------------------------------------------
    | BELUM ABSEN
    |--------------------------------------------------------------------------
    */

    $attendedEmployeeIds = $todayAttendances
        ->whereIn(
            'status',
            $presentStatuses
        )
        ->pluck('employee_id')
        ->filter()
        ->unique();


    $notYetAttendanceToday = $scheduledEmployeeIds
        ->diff($attendedEmployeeIds)
        ->count();


    /*
    |--------------------------------------------------------------------------
    | PERSENTASE KEHADIRAN
    |--------------------------------------------------------------------------
    */

    $attendancePercentage =
        $totalScheduledToday > 0
            ? round(
                (
                    $presentToday
                    /
                    $totalScheduledToday
                ) * 100,
                1
            )
            : 0;


    /*
    |--------------------------------------------------------------------------
    | PENDING CUTI
    |--------------------------------------------------------------------------
    */

    $pendingStatus = defined(
        LeaveRequest::class . '::STATUS_PENDING'
    )
        ? constant(
            LeaveRequest::class . '::STATUS_PENDING'
        )
        : 'pending';


    $pendingLeaveCount = LeaveRequest::where(
        'status',
        $pendingStatus
    )->count();


    $pendingLeaves = LeaveRequest::with([
        'employee.departmentRelation',
        'leaveType',
    ])
        ->where(
            'status',
            $pendingStatus
        )
        ->latest()
        ->limit(8)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | RINGKASAN PER DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $departments = Department::orderBy(
        'name'
    )->get();


    $departmentSummary = $departments
        ->map(function ($department) use (
            $todayAttendances,
            $presentStatuses
        ) {

            $employees = Employee::where(
                'department_id',
                $department->id
            )->get([
                'id',
                'status',
            ]);


            $employeeIds = $employees
                ->pluck('id');


            $total = $employees->count();

            $active = $employees
                ->where(
                    'status',
                    'active'
                )
                ->count();


            $present = $todayAttendances
                ->whereIn(
                    'employee_id',
                    $employeeIds
                )
                ->whereIn(
                    'status',
                    $presentStatuses
                )
                ->pluck('employee_id')
                ->filter()
                ->unique()
                ->count();


            $late = $todayAttendances
                ->whereIn(
                    'employee_id',
                    $employeeIds
                )
                ->where(
                    'status',
                    'terlambat'
                )
                ->pluck('employee_id')
                ->filter()
                ->unique()
                ->count();


            $percentage = $total > 0
                ? round(
                    (
                        $present
                        /
                        $total
                    ) * 100,
                    1
                )
                : 0;


            return (object) [
                'id'         => $department->id,
                'name'       => $department->name,
                'total'      => $total,
                'active'     => $active,
                'present'    => $present,
                'late'       => $late,
                'percentage' => $percentage,
            ];

        });


    /*
    |--------------------------------------------------------------------------
    | KETERLAMBATAN TERBARU
    |--------------------------------------------------------------------------
    */

    $lateAttendances = $todayAttendances
        ->where(
            'status',
            'terlambat'
        )
        ->sortByDesc(
            'late_minutes'
        )
        ->values()
        ->take(8);


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN TERBARU
    |--------------------------------------------------------------------------
    */

    $recentEmployees = Employee::with([
        'departmentRelation',
    ])
        ->latest('created_at')
        ->limit(8)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | RETURN
    |--------------------------------------------------------------------------
    */

    return view(
        'manager.dashboard',
        compact(
            'today',

            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',

            'totalDepartments',

            'presentToday',
            'lateToday',
            'izinToday',
            'sakitToday',

            'totalScheduledToday',
            'notYetAttendanceToday',
            'attendancePercentage',

            'pendingLeaveCount',
            'pendingLeaves',

            'departmentSummary',

            'lateAttendances',

            'recentEmployees'
        )
    );
}
    /**
     * =========================================================
     * DASHBOARD ADMIN
     * =========================================================
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | TANGGAL HARI INI
        |--------------------------------------------------------------------------
        */

        $today = now()->startOfDay();


        /*
        |--------------------------------------------------------------------------
        | TANGGAL DASHBOARD YANG DIPILIH
        |--------------------------------------------------------------------------
        */

        $selectedDate = $today->copy();

        if ($request->filled('date')) {
            try {
                $selectedDate = Carbon::createFromFormat(
                    'Y-m-d',
                    $request->input('date')
                )->startOfDay();
            } catch (\Throwable $e) {
                $selectedDate = $today->copy();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | JANGAN IZINKAN MEMILIH TANGGAL MASA DEPAN
        |--------------------------------------------------------------------------
        */

        if ($selectedDate->greaterThan($today)) {
            $selectedDate = $today->copy();
        }


        /*
        |--------------------------------------------------------------------------
        | BULAN KALENDER
        |--------------------------------------------------------------------------
        */

        $calendarMonth = $selectedDate
            ->copy()
            ->startOfMonth();

        if ($request->filled('month')) {
            try {
                $requestedMonth = Carbon::createFromFormat(
                    'Y-m',
                    $request->input('month')
                )->startOfMonth();

                if (
                    $requestedMonth->lessThanOrEqualTo(
                        $today->copy()->startOfMonth()
                    )
                ) {
                    $calendarMonth = $requestedMonth;
                }
            } catch (\Throwable $e) {
                $calendarMonth = $selectedDate
                    ->copy()
                    ->startOfMonth();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | NAVIGASI BULAN
        |--------------------------------------------------------------------------
        */

        $previousMonth = $calendarMonth
            ->copy()
            ->subMonth()
            ->startOfMonth();

        $nextMonth = $calendarMonth
            ->copy()
            ->addMonth()
            ->startOfMonth();


        /*
        |--------------------------------------------------------------------------
        | TOTAL KARYAWAN
        |--------------------------------------------------------------------------
        */

        $totalEmployees = Employee::count();

        $activeEmployees = Employee::where(
            'status',
            'active'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | DATA KARYAWAN
        |--------------------------------------------------------------------------
        */

        $employees = Employee::with([
            'departmentRelation',
        ])
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | JADWAL KERJA TANGGAL TERPILIH
        |--------------------------------------------------------------------------
        |
        | Kolom database employee_schedules:
        | - id
        | - employee_id
        | - shift_id
        | - date
        | - status
        | - note
        |
        */

        $selectedSchedules = EmployeeSchedule::with([
            'employee.departmentRelation',
            'shift',
        ])
            ->whereDate(
                'date',
                $selectedDate
            )
            ->where(function ($query) {
                $query
                    ->whereNull('status')
                    ->orWhere('status', '!=', 'off');
            })
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ABSENSI TANGGAL TERPILIH
        |--------------------------------------------------------------------------
        */

        $todayAttendances = Attendance::with([
            'employee.departmentRelation',
            'shift',
            'employeeSchedule.shift',
        ])
            ->whereDate(
                'attendance_date',
                $selectedDate
            )
            ->orderBy('check_in')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | STATUS HADIR
        |--------------------------------------------------------------------------
        |
        | Hadir dan terlambat dianggap sudah hadir.
        |
        */

        $presentStatuses = [
            'hadir',
            'terlambat',
        ];


        /*
        |--------------------------------------------------------------------------
        | JUMLAH HADIR
        |--------------------------------------------------------------------------
        */

        $hadirToday = $todayAttendances
            ->where('status', 'hadir')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | JUMLAH TERLAMBAT
        |--------------------------------------------------------------------------
        */

        $lateToday = $todayAttendances
            ->where('status', 'terlambat')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL HADIR
        |--------------------------------------------------------------------------
        */

        $totalPresentToday = $todayAttendances
            ->whereIn(
                'status',
                $presentStatuses
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | IZIN
        |--------------------------------------------------------------------------
        */

        $izinToday = $todayAttendances
            ->where('status', 'izin')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | SAKIT
        |--------------------------------------------------------------------------
        */

        $sakitToday = $todayAttendances
            ->where('status', 'sakit')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL KARYAWAN TERJADWAL
        |--------------------------------------------------------------------------
        */

        $scheduledEmployeeIds = $selectedSchedules
            ->pluck('employee_id')
            ->filter()
            ->unique()
            ->values();

        $totalWorkToday = $scheduledEmployeeIds->count();


        /*
        |--------------------------------------------------------------------------
        | PERSENTASE KEHADIRAN
        |--------------------------------------------------------------------------
        */

        $attendancePercentage = $totalWorkToday > 0
            ? round(
                (
                    $totalPresentToday
                    /
                    $totalWorkToday
                ) * 100,
                1
            )
            : 0;


        /*
        |--------------------------------------------------------------------------
        | KARYAWAN YANG BELUM ABSEN
        |--------------------------------------------------------------------------
        */

        $attendedEmployeeIds = $todayAttendances
            ->whereIn(
                'status',
                $presentStatuses
            )
            ->pluck('employee_id')
            ->filter()
            ->unique();

        $belumAbsenToday = $scheduledEmployeeIds
            ->diff($attendedEmployeeIds)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | DETAIL KETERLAMBATAN
        |--------------------------------------------------------------------------
        */

        $lateAttendances = $todayAttendances
            ->where(
                'status',
                'terlambat'
            )
            ->sortByDesc(
                'late_minutes'
            )
            ->values();


        /*
        |--------------------------------------------------------------------------
        | RINGKASAN SHIFT
        |--------------------------------------------------------------------------
        |
        | Dashboard:
        |
        | - Shift 1
        | - Shift 2
        | - Shift 3
        | - Office
        |
        */

        $shiftSummary = collect([
            [
                'key'   => 'shift1',
                'label' => 'Shift 1',
            ],
            [
                'key'   => 'shift2',
                'label' => 'Shift 2',
            ],
            [
                'key'   => 'shift3',
                'label' => 'Shift 3',
            ],
            [
                'key'   => 'office',
                'label' => 'Office',
            ],
        ])->map(function ($item) use (
            $selectedSchedules,
            $todayAttendances,
            $presentStatuses
        ) {

            /*
            |--------------------------------------------------------------------------
            | JADWAL UNTUK KATEGORI SHIFT INI
            |--------------------------------------------------------------------------
            */

            $scheduleEmployees = $selectedSchedules
                ->filter(function ($schedule) use ($item) {

                    return $this->dashboardShiftKey(
                        $schedule->shift?->name
                    ) === $item['key'];

                });


            /*
            |--------------------------------------------------------------------------
            | ID KARYAWAN UNIK
            |--------------------------------------------------------------------------
            */

            $employeeIds = $scheduleEmployees
                ->pluck('employee_id')
                ->filter()
                ->unique()
                ->values();

            $total = $employeeIds->count();


            /*
            |--------------------------------------------------------------------------
            | KARYAWAN YANG HADIR
            |--------------------------------------------------------------------------
            */

            $present = $todayAttendances
                ->filter(function ($attendance) use (
                    $employeeIds,
                    $item,
                    $presentStatuses
                ) {

                    if (
                        !$employeeIds->contains(
                            $attendance->employee_id
                        )
                    ) {
                        return false;
                    }

                    $attendanceShiftKey =
                        $this->dashboardAttendanceShiftKey(
                            $attendance
                        );

                    return
                        $attendanceShiftKey === $item['key']
                        &&
                        in_array(
                            strtolower(
                                trim(
                                    $attendance->status ?? ''
                                )
                            ),
                            $presentStatuses,
                            true
                        );

                })
                ->pluck('employee_id')
                ->filter()
                ->unique()
                ->count();


            /*
            |--------------------------------------------------------------------------
            | KARYAWAN TERLAMBAT
            |--------------------------------------------------------------------------
            */

            $late = $todayAttendances
                ->filter(function ($attendance) use (
                    $employeeIds,
                    $item
                ) {

                    if (
                        !$employeeIds->contains(
                            $attendance->employee_id
                        )
                    ) {
                        return false;
                    }

                    $attendanceShiftKey =
                        $this->dashboardAttendanceShiftKey(
                            $attendance
                        );

                    return
                        $attendanceShiftKey === $item['key']
                        &&
                        strtolower(
                            trim(
                                $attendance->status ?? ''
                            )
                        ) === 'terlambat';

                })
                ->pluck('employee_id')
                ->filter()
                ->unique()
                ->count();


            /*
            |--------------------------------------------------------------------------
            | PERSENTASE
            |--------------------------------------------------------------------------
            */

            $percentage = $total > 0
                ? round(
                    (
                        $present
                        /
                        $total
                    ) * 100,
                    1
                )
                : 0;


            return (object) [
                'key'        => $item['key'],
                'label'      => $item['label'],
                'total'      => $total,
                'present'    => $present,
                'late'       => $late,
                'percentage' => $percentage,
            ];
        });


        /*
        |--------------------------------------------------------------------------
        | KALENDER
        |--------------------------------------------------------------------------
        |
        | Minggu → Sabtu
        |
        */

        $calendarStart = $calendarMonth
            ->copy()
            ->startOfWeek(Carbon::SUNDAY);

        $calendarEnd = $calendarMonth
            ->copy()
            ->endOfMonth()
            ->endOfWeek(Carbon::SATURDAY);


        /*
        |--------------------------------------------------------------------------
        | DAFTAR HARI KALENDER
        |--------------------------------------------------------------------------
        |
        | Semua item di dalam $calendarDays dipastikan Carbon object.
        |
        */

        $calendarDays = collect();

        $calendarCursor = $calendarStart->copy();

        while (
            $calendarCursor->lessThanOrEqualTo(
                $calendarEnd
            )
        ) {

            $calendarDays->push(
                $calendarCursor->copy()
            );

            $calendarCursor->addDay();
        }


        /*
        |--------------------------------------------------------------------------
        | ABSENSI UNTUK KALENDER
        |--------------------------------------------------------------------------
        */

        $calendarAttendanceRows = Attendance::query()
            ->whereBetween(
                'attendance_date',
                [
                    $calendarStart->toDateString(),
                    $calendarEnd->toDateString(),
                ]
            )
            ->get([
                'id',
                'employee_id',
                'attendance_date',
                'status',
            ]);


        /*
        |--------------------------------------------------------------------------
        | GROUP ABSENSI PER TANGGAL
        |--------------------------------------------------------------------------
        */

        $calendarAttendanceCounts =
            $calendarAttendanceRows
                ->groupBy(function ($attendance) {

                    return Carbon::parse(
                        $attendance->attendance_date
                    )->toDateString();

                })
                ->map(function ($rows) {

                    return $rows
                        ->pluck('employee_id')
                        ->filter()
                        ->unique()
                        ->count();

                });


        /*
        |--------------------------------------------------------------------------
        | JADWAL UNTUK KALENDER
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | employee_schedules menggunakan kolom `date`,
        | menggunakan kolom 'date'
        |
        */

        $calendarScheduleRows = EmployeeSchedule::query()
            ->whereBetween(
                'date',
                [
                    $calendarStart->toDateString(),
                    $calendarEnd->toDateString(),
                ]
            )
            ->where(function ($query) {

                $query
                    ->whereNull('status')
                    ->orWhere(
                        'status',
                        '!=',
                        'off'
                    );

            })
            ->get([
                'id',
                'employee_id',
                'date',
                'status',
            ]);


        /*
        |--------------------------------------------------------------------------
        | GROUP JADWAL PER TANGGAL
        |--------------------------------------------------------------------------
        */

        $calendarWorkCounts =
            $calendarScheduleRows
                ->groupBy(function ($schedule) {

                    return Carbon::parse(
                        $schedule->date
                    )->toDateString();

                })
                ->map(function ($rows) {

                    return $rows
                        ->pluck('employee_id')
                        ->filter()
                        ->unique()
                        ->count();

                });


        /*
        |--------------------------------------------------------------------------
        | PENDING PENGAJUAN
        |--------------------------------------------------------------------------
        */

        $pendingStatus = defined(
            LeaveRequest::class . '::STATUS_PENDING'
        )
            ? constant(
                LeaveRequest::class . '::STATUS_PENDING'
            )
            : 'pending';


        $pendingRequestCount = LeaveRequest::where(
            'status',
            $pendingStatus
        )->count();


        $pendingRequests = LeaveRequest::with([
            'employee.departmentRelation',
            'leaveType',
        ])
            ->where(
                'status',
                $pendingStatus
            )
            ->latest()
            ->limit(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | AKTIVITAS KARYAWAN TERBARU
        |--------------------------------------------------------------------------
        */

        $recentEmployees = Employee::with([
            'departmentRelation',
        ])
            ->latest('updated_at')
            ->limit(8)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.dashboard',
            compact(
                'today',
                'selectedDate',

                'calendarMonth',
                'previousMonth',
                'nextMonth',
                'calendarDays',
                'calendarWorkCounts',
                'calendarAttendanceCounts',

                'totalEmployees',
                'activeEmployees',
                'employees',

                'selectedSchedules',
                'todayAttendances',

                'hadirToday',
                'lateToday',
                'totalPresentToday',

                'totalWorkToday',
                'belumAbsenToday',

                'izinToday',
                'sakitToday',

                'attendancePercentage',

                'shiftSummary',

                'lateAttendances',

                'pendingRequestCount',
                'pendingRequests',

                'recentEmployees'
            )
        );
    }


    /**
     * =========================================================
     * MAPPING SHIFT DASHBOARD
     * =========================================================
     *
     * Jam Kantor / Office -> office
     * Shift 1             -> shift1
     * Shift 2             -> shift2
     * Shift 3             -> shift3
     */
    private function dashboardShiftKey(
        ?string $shiftName
    ): ?string {

        if (!$shiftName) {
            return null;
        }

        $name = strtolower(
            trim($shiftName)
        );


        /*
        |--------------------------------------------------------------------------
        | OFFICE
        |--------------------------------------------------------------------------
        */

        if (
            str_contains(
                $name,
                'office'
            )
            ||
            str_contains(
                $name,
                'kantor'
            )
        ) {
            return 'office';
        }


        /*
        |--------------------------------------------------------------------------
        | SHIFT 1
        |--------------------------------------------------------------------------
        */

        if (
            str_contains(
                $name,
                'shift 1'
            )
            ||
            str_contains(
                $name,
                'shift1'
            )
        ) {
            return 'shift1';
        }


        /*
        |--------------------------------------------------------------------------
        | SHIFT 2
        |--------------------------------------------------------------------------
        */

        if (
            str_contains(
                $name,
                'shift 2'
            )
            ||
            str_contains(
                $name,
                'shift2'
            )
        ) {
            return 'shift2';
        }


        /*
        |--------------------------------------------------------------------------
        | SHIFT 3
        |--------------------------------------------------------------------------
        */

        if (
            str_contains(
                $name,
                'shift 3'
            )
            ||
            str_contains(
                $name,
                'shift3'
            )
        ) {
            return 'shift3';
        }


        return null;
    }


    /**
     * =========================================================
     * MAPPING SHIFT DARI DATA ABSENSI
     * =========================================================
     *
     * Prioritas:
     *
     * 1. attendance.shift
     * 2. employeeSchedule.shift
     *
     * Ini penting karena beberapa data lama memiliki
     * shift_id = NULL.
     */
    private function dashboardAttendanceShiftKey(
        Attendance $attendance
    ): ?string {

        $shiftName =
            $attendance->shift?->name
            ??
            $attendance->employeeSchedule?->shift?->name;

        return $this->dashboardShiftKey(
            $shiftName
        );
    }
}
