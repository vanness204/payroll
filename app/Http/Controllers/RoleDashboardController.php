<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoleDashboardController extends Controller
{
    /**
     * =========================================================
     * DASHBOARD HR
     * =========================================================
     */
    public function hr()
    {
        $today = Carbon::today();

        /*
         * =====================================================
         * DATA KARYAWAN
         * =====================================================
         */

        $totalEmployees = Employee::count();

        $activeEmployees = Employee::where(
            'status',
            'active'
        )->count();

        $inactiveEmployees = Employee::where(
            'status',
            'inactive'
        )->count();


        /*
         * =====================================================
         * ABSENSI HARI INI
         * =====================================================
         */

        $todayAttendances = Attendance::whereDate(
            'attendance_date',
            $today
        )->get();

        $hadirHariIni = $todayAttendances
            ->where(
                'status',
                'hadir'
            )
            ->count();

        $terlambatHariIni = $todayAttendances
            ->where(
                'status',
                'terlambat'
            )
            ->count();


        $sudahAbsenHariIni =
            $todayAttendances->count();


        $belumAbsenHariIni = max(
            0,
            $activeEmployees - $sudahAbsenHariIni
        );


        /*
         * =====================================================
         * PENGAJUAN CUTI
         * =====================================================
         *
         * Kita cek hanya jika tabel/model tersedia.
         */

        $pendingLeave = 0;

        try {

            $pendingLeave = EmployeeLeave::where(
                'status',
                'pending'
            )->count();

        } catch (\Throwable $e) {

            $pendingLeave = 0;

        }


        /*
         * =====================================================
         * RINGKASAN DEPARTEMEN
         * =====================================================
         */

        $departmentSummary = Department::withCount([
            'employees as employees_count'
        ])
            ->where(
                'status',
                'active'
            )
            ->orderBy(
                'name'
            )
            ->get();


        /*
         * =====================================================
         * ABSENSI TERBARU
         * =====================================================
         */

        $recentAttendances = Attendance::with([
            'employee',
            'employee.departmentRelation',
        ])
            ->whereDate(
                'attendance_date',
                $today
            )
            ->latest('id')
            ->limit(10)
            ->get();


        /*
         * =====================================================
         * DATA VIEW
         * =====================================================
         */

        return view(
            'hr.dashboard',
            compact(
                'today',
                'totalEmployees',
                'activeEmployees',
                'inactiveEmployees',
                'hadirHariIni',
                'terlambatHariIni',
                'belumAbsenHariIni',
                'pendingLeave',
                'departmentSummary',
                'recentAttendances'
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
        $today = Carbon::today();


        /*
         * =====================================================
         * KARYAWAN
         * =====================================================
         */

        $totalEmployees = Employee::count();

        $activeEmployees = Employee::where(
            'status',
            'active'
        )->count();


        /*
         * =====================================================
         * ABSENSI
         * =====================================================
         */

        $todayAttendances = Attendance::whereDate(
            'attendance_date',
            $today
        )->get();


        $hadirHariIni = $todayAttendances
            ->where(
                'status',
                'hadir'
            )
            ->count();


        $terlambatHariIni = $todayAttendances
            ->where(
                'status',
                'terlambat'
            )
            ->count();


        $tidakHadirHariIni = max(
            0,
            $activeEmployees
            - $todayAttendances->count()
        );


        /*
         * =====================================================
         * PERSENTASE KEHADIRAN
         * =====================================================
         */

        $attendancePercentage = $activeEmployees > 0
            ? round(
                (
                    $hadirHariIni
                    + $terlambatHariIni
                )
                / $activeEmployees
                * 100,
                1
            )
            : 0;


        /*
         * =====================================================
         * RINGKASAN DEPARTEMEN
         * =====================================================
         */

        $departmentSummary = Department::withCount([
            'employees as employees_count'
        ])
            ->where(
                'status',
                'active'
            )
            ->orderBy(
                'name'
            )
            ->get();


        /*
         * =====================================================
         * ABSENSI TERBARU
         * =====================================================
         */

        $recentAttendances = Attendance::with([
            'employee',
            'employee.departmentRelation',
        ])
            ->whereDate(
                'attendance_date',
                $today
            )
            ->latest('id')
            ->limit(10)
            ->get();


        /*
         * =====================================================
         * PENGAJUAN CUTI
         * =====================================================
         */

        $pendingLeave = 0;

        try {

            $pendingLeave = EmployeeLeave::where(
                'status',
                'pending'
            )->count();

        } catch (\Throwable $e) {

            $pendingLeave = 0;

        }


        /*
         * =====================================================
         * DATA VIEW
         * =====================================================
         */

        return view(
            'manager.dashboard',
            compact(
                'today',
                'totalEmployees',
                'activeEmployees',
                'hadirHariIni',
                'terlambatHariIni',
                'tidakHadirHariIni',
                'attendancePercentage',
                'pendingLeave',
                'departmentSummary',
                'recentAttendances'
            )
        );
    }
}
