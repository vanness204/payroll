@extends('layouts.admin')

@php
    use App\Models\Attendance;
    use App\Models\Employee;
    use App\Models\EmployeeSchedule;
    use App\Models\LeaveRequest;
    use App\Models\Department;
    use Carbon\Carbon;

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD OWNER
    |--------------------------------------------------------------------------
    | Dashboard ini mengambil data langsung dari database.
    |
    | Fokus Owner:
    | - Kondisi karyawan
    | - Kehadiran hari ini
    | - Keterlambatan
    | - Karyawan belum absen
    | - Pengajuan cuti
    | - Statistik departemen
    | - Aktivitas terbaru
    |--------------------------------------------------------------------------
    */

    $today = now()->startOfDay();

    /*
    |--------------------------------------------------------------------------
    | KARYAWAN
    |--------------------------------------------------------------------------
    */

    $totalEmployees = Employee::count();

    $activeEmployees = Employee::where(
        'status',
        'active'
    )->count();

    $inactiveEmployees = max(
        0,
        $totalEmployees - $activeEmployees
    );


    /*
    |--------------------------------------------------------------------------
    | ABSENSI HARI INI
    |--------------------------------------------------------------------------
    */

    $todayAttendances = Attendance::with([
        'employee.departmentRelation',
        'shift',
        'employeeSchedule.shift',
    ])
        ->whereDate(
            'attendance_date',
            $today
        )
        ->orderBy('check_in')
        ->get();


    /*
    |--------------------------------------------------------------------------
    | STATUS ABSEN
    |--------------------------------------------------------------------------
    */

    $presentStatuses = [
        'hadir',
        'terlambat',
    ];


    /*
    |--------------------------------------------------------------------------
    | HADIR
    |--------------------------------------------------------------------------
    */

    $hadirToday = $todayAttendances
        ->where(
            'status',
            'hadir'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    /*
    |--------------------------------------------------------------------------
    | TERLAMBAT
    |--------------------------------------------------------------------------
    */

    $lateToday = $todayAttendances
        ->where(
            'status',
            'terlambat'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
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
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    /*
    |--------------------------------------------------------------------------
    | IZIN
    |--------------------------------------------------------------------------
    */

    $izinToday = $todayAttendances
        ->where(
            'status',
            'izin'
        )
        ->pluck('employee_id')
        ->filter()
        ->unique()
        ->count();


    /*
    |--------------------------------------------------------------------------
    | SAKIT
    |--------------------------------------------------------------------------
    */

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

    $scheduledEmployeeIds = EmployeeSchedule::query()
        ->whereDate(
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


    $totalWorkToday = $scheduledEmployeeIds->count();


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

    $belumAbsenToday = $scheduledEmployeeIds
        ->diff(
            $attendedEmployeeIds
        )
        ->count();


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
    | STATISTIK DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $departmentSummary = Employee::with([
        'departmentRelation',
    ])
        ->get()
        ->groupBy(function ($employee) {

            return $employee->departmentRelation?->name
                ?? 'Belum Ada Departemen';

        })
        ->map(function ($employees, $departmentName) use (
            $todayAttendances,
            $presentStatuses
        ) {

            $employeeIds = $employees
                ->pluck('id')
                ->filter()
                ->unique();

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

            $percentage = $employees->count() > 0
                ? round(
                    (
                        $present
                        /
                        $employees->count()
                    ) * 100,
                    1
                )
                : 0;

            return (object) [
                'name'       => $departmentName,
                'total'      => $employees->count(),
                'active'     => $employees
                    ->where('status', 'active')
                    ->count(),
                'present'    => $present,
                'late'       => $late,
                'percentage' => $percentage,
            ];
        })
        ->sortByDesc('total')
        ->values();


    /*
    |--------------------------------------------------------------------------
    | ABSENSI TERBARU
    |--------------------------------------------------------------------------
    */

    $recentAttendances = $todayAttendances
        ->sortByDesc('check_in')
        ->take(8);


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN TERBARU DIUPDATE
    |--------------------------------------------------------------------------
    */

    $recentEmployees = Employee::with([
        'departmentRelation',
    ])
        ->latest('updated_at')
        ->limit(6)
        ->get();


    /*
    |--------------------------------------------------------------------------
    | KARYAWAN TERLAMBAT
    |--------------------------------------------------------------------------
    */

    $lateEmployees = $todayAttendances
        ->where(
            'status',
            'terlambat'
        )
        ->sortByDesc(
            'late_minutes'
        )
        ->take(6);


    /*
    |--------------------------------------------------------------------------
    | FORMAT RUPIAH
    |--------------------------------------------------------------------------
    */

    $rupiah = function ($value) {
        return 'Rp ' . number_format(
            (float) $value,
            0,
            ',',
            '.'
        );
    };
@endphp


@section('title', 'Dashboard Owner')


@section('content')

<div class="min-h-screen bg-slate-50">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div class="mb-6">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            <div>

                <div class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-2xl
                               bg-blue-600
                               flex items-center justify-center
                               shadow-lg shadow-blue-600/20"
                    >

                        <i
                            data-lucide="layout-dashboard"
                            class="w-6 h-6 text-white"
                        ></i>

                    </div>

                    <div>

                        <h1 class="text-2xl font-bold text-slate-900">
                            Dashboard Owner
                        </h1>

                        <p class="text-sm text-slate-500 mt-1">
                            Ringkasan kondisi perusahaan hari ini.
                        </p>

                    </div>

                </div>

            </div>


            {{-- TANGGAL --}}

            <div
                class="inline-flex items-center gap-3
                       bg-white
                       border border-slate-200
                       rounded-2xl
                       px-4 py-3
                       shadow-sm"
            >

                <div
                    class="w-9 h-9 rounded-xl
                           bg-slate-100
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="calendar-days"
                        class="w-5 h-5 text-slate-600"
                    ></i>

                </div>

                <div>

                    <p class="text-[11px] uppercase tracking-wide text-slate-400">
                        Hari ini
                    </p>

                    <p class="text-sm font-semibold text-slate-800">
                        {{ $today->translatedFormat('d F Y') }}
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- STAT CARDS --}}
    {{-- ========================================================= --}}

    <div
        class="grid grid-cols-1
               sm:grid-cols-2
               xl:grid-cols-5
               gap-4 mb-6"
    >


        {{-- TOTAL KARYAWAN --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm
                   p-5"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Karyawan
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ number_format($totalEmployees) }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        {{ number_format($activeEmployees) }}
                        karyawan aktif
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-xl
                           bg-blue-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="users"
                        class="w-5 h-5 text-blue-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- HADIR --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm
                   p-5"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Hadir Hari Ini
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ number_format($totalPresentToday) }}
                    </p>

                    <p class="text-xs text-emerald-600 mt-2">
                        {{ $attendancePercentage }}%
                        dari karyawan terjadwal
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-xl
                           bg-emerald-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="circle-check"
                        class="w-5 h-5 text-emerald-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- BELUM ABSEN --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm
                   p-5"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Belum Absen
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ number_format($belumAbsenToday) }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        dari {{ number_format($totalWorkToday) }}
                        terjadwal
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-xl
                           bg-amber-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="clock-3"
                        class="w-5 h-5 text-amber-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- TERLAMBAT --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm
                   p-5"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Terlambat
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ number_format($lateToday) }}
                    </p>

                    <p class="text-xs text-red-500 mt-2">
                        Hari ini
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-xl
                           bg-red-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="timer"
                        class="w-5 h-5 text-red-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- CUTI --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm
                   p-5"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Pengajuan Cuti
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ number_format($pendingLeaveCount) }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        Menunggu proses
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-xl
                           bg-purple-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="calendar-off"
                        class="w-5 h-5 text-purple-600"
                    ></i>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MAIN GRID --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">


        {{-- ===================================================== --}}
        {{-- KEHADIRAN HARI INI --}}
        {{-- ===================================================== --}}

        <div
            class="xl:col-span-2
                   bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm"
        >

            <div
                class="px-6 py-5
                       border-b border-slate-200
                       flex items-center justify-between"
            >

                <div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Kehadiran Hari Ini
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan absensi karyawan.
                    </p>

                </div>

                @if(Route::has('admin.attendance.index'))

                    <a
                        href="{{ route('admin.attendance.index') }}"
                        class="text-sm font-medium
                               text-blue-600
                               hover:text-blue-700"
                    >
                        Lihat detail
                    </a>

                @endif

            </div>


            <div class="p-6">

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">


                    {{-- HADIR --}}

                    <div
                        class="rounded-2xl
                               bg-emerald-50
                               border border-emerald-100
                               p-4"
                    >

                        <div class="flex items-center gap-2">

                            <i
                                data-lucide="circle-check"
                                class="w-4 h-4 text-emerald-600"
                            ></i>

                            <span class="text-xs font-medium text-emerald-700">
                                Hadir
                            </span>

                        </div>

                        <p class="text-2xl font-bold text-emerald-800 mt-2">
                            {{ $hadirToday }}
                        </p>

                    </div>


                    {{-- TERLAMBAT --}}

                    <div
                        class="rounded-2xl
                               bg-red-50
                               border border-red-100
                               p-4"
                    >

                        <div class="flex items-center gap-2">

                            <i
                                data-lucide="clock-alert"
                                class="w-4 h-4 text-red-600"
                            ></i>

                            <span class="text-xs font-medium text-red-700">
                                Terlambat
                            </span>

                        </div>

                        <p class="text-2xl font-bold text-red-800 mt-2">
                            {{ $lateToday }}
                        </p>

                    </div>


                    {{-- IZIN --}}

                    <div
                        class="rounded-2xl
                               bg-blue-50
                               border border-blue-100
                               p-4"
                    >

                        <div class="flex items-center gap-2">

                            <i
                                data-lucide="file-check-2"
                                class="w-4 h-4 text-blue-600"
                            ></i>

                            <span class="text-xs font-medium text-blue-700">
                                Izin
                            </span>

                        </div>

                        <p class="text-2xl font-bold text-blue-800 mt-2">
                            {{ $izinToday }}
                        </p>

                    </div>


                    {{-- SAKIT --}}

                    <div
                        class="rounded-2xl
                               bg-amber-50
                               border border-amber-100
                               p-4"
                    >

                        <div class="flex items-center gap-2">

                            <i
                                data-lucide="heart-pulse"
                                class="w-4 h-4 text-amber-600"
                            ></i>

                            <span class="text-xs font-medium text-amber-700">
                                Sakit
                            </span>

                        </div>

                        <p class="text-2xl font-bold text-amber-800 mt-2">
                            {{ $sakitToday }}
                        </p>

                    </div>

                </div>


                {{-- PROGRESS KEHADIRAN --}}

                <div class="mt-6">

                    <div class="flex items-center justify-between mb-2">

                        <span class="text-sm font-medium text-slate-700">
                            Persentase Kehadiran
                        </span>

                        <span class="text-sm font-semibold text-slate-900">
                            {{ $attendancePercentage }}%
                        </span>

                    </div>

                    <div
                        class="w-full h-3
                               rounded-full
                               bg-slate-100
                               overflow-hidden"
                    >

                        <div
                            class="h-full
                                   rounded-full
                                   bg-blue-600"
                            style="width: {{ min(100, max(0, $attendancePercentage)) }}%"
                        ></div>

                    </div>

                </div>


                {{-- TABLE ABSENSI --}}

                <div class="mt-6 overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead>

                            <tr
                                class="border-b border-slate-200
                                       text-left"
                            >

                                <th class="py-3 px-2 font-medium text-slate-500">
                                    Karyawan
                                </th>

                                <th class="py-3 px-2 font-medium text-slate-500">
                                    Departemen
                                </th>

                                <th class="py-3 px-2 font-medium text-slate-500">
                                    Jam Masuk
                                </th>

                                <th class="py-3 px-2 font-medium text-slate-500">
                                    Status
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($recentAttendances as $attendance)

                                <tr
                                    class="border-b border-slate-100
                                           last:border-0"
                                >

                                    <td class="py-3 px-2">

                                        <div class="font-medium text-slate-800">
                                            {{ $attendance->employee?->name ?? '-' }}
                                        </div>

                                    </td>

                                    <td class="py-3 px-2 text-slate-500">

                                        {{ $attendance->employee?->departmentRelation?->name ?? '-' }}

                                    </td>

                                    <td class="py-3 px-2 text-slate-600">

                                        {{ $attendance->check_in
                                            ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i')
                                            : '-' }}

                                    </td>

                                    <td class="py-3 px-2">

                                        @php
                                            $status = strtolower(
                                                trim(
                                                    $attendance->status ?? ''
                                                )
                                            );
                                        @endphp

                                        @if($status === 'hadir')

                                            <span
                                                class="inline-flex items-center
                                                       rounded-full
                                                       bg-emerald-50
                                                       text-emerald-700
                                                       px-2.5 py-1
                                                       text-xs font-medium"
                                            >
                                                Hadir
                                            </span>

                                        @elseif($status === 'terlambat')

                                            <span
                                                class="inline-flex items-center
                                                       rounded-full
                                                       bg-red-50
                                                       text-red-700
                                                       px-2.5 py-1
                                                       text-xs font-medium"
                                            >
                                                Terlambat
                                            </span>

                                        @elseif($status === 'izin')

                                            <span
                                                class="inline-flex items-center
                                                       rounded-full
                                                       bg-blue-50
                                                       text-blue-700
                                                       px-2.5 py-1
                                                       text-xs font-medium"
                                            >
                                                Izin
                                            </span>

                                        @elseif($status === 'sakit')

                                            <span
                                                class="inline-flex items-center
                                                       rounded-full
                                                       bg-amber-50
                                                       text-amber-700
                                                       px-2.5 py-1
                                                       text-xs font-medium"
                                            >
                                                Sakit
                                            </span>

                                        @else

                                            <span
                                                class="inline-flex items-center
                                                       rounded-full
                                                       bg-slate-100
                                                       text-slate-600
                                                       px-2.5 py-1
                                                       text-xs font-medium"
                                            >
                                                {{ $attendance->status ?? '-' }}
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="py-10 text-center
                                               text-sm text-slate-400"
                                    >

                                        Belum ada data absensi hari ini.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- RINGKASAN PERUSAHAAN --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm"
        >

            <div
                class="px-6 py-5
                       border-b border-slate-200"
            >

                <h2 class="text-lg font-semibold text-slate-900">
                    Ringkasan Perusahaan
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Kondisi sumber daya manusia.
                </p>

            </div>


            <div class="p-6 space-y-5">


                {{-- KARYAWAN AKTIF --}}

                <div>

                    <div class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-xl
                                       bg-emerald-50
                                       flex items-center justify-center"
                            >

                                <i
                                    data-lucide="user-check"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>

                            </div>

                            <span class="text-sm text-slate-600">
                                Karyawan Aktif
                            </span>

                        </div>

                        <span class="font-semibold text-slate-900">
                            {{ number_format($activeEmployees) }}
                        </span>

                    </div>

                </div>


                {{-- KARYAWAN NONAKTIF --}}

                <div>

                    <div class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-xl
                                       bg-slate-100
                                       flex items-center justify-center"
                            >

                                <i
                                    data-lucide="user-x"
                                    class="w-4 h-4 text-slate-500"
                                ></i>

                            </div>

                            <span class="text-sm text-slate-600">
                                Karyawan Nonaktif
                            </span>

                        </div>

                        <span class="font-semibold text-slate-900">
                            {{ number_format($inactiveEmployees) }}
                        </span>

                    </div>

                </div>


                {{-- TERJADWAL --}}

                <div>

                    <div class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-xl
                                       bg-blue-50
                                       flex items-center justify-center"
                            >

                                <i
                                    data-lucide="calendar-check"
                                    class="w-4 h-4 text-blue-600"
                                ></i>

                            </div>

                            <span class="text-sm text-slate-600">
                                Terjadwal Hari Ini
                            </span>

                        </div>

                        <span class="font-semibold text-slate-900">
                            {{ number_format($totalWorkToday) }}
                        </span>

                    </div>

                </div>


                {{-- BELUM ABSEN --}}

                <div>

                    <div class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-xl
                                       bg-amber-50
                                       flex items-center justify-center"
                            >

                                <i
                                    data-lucide="user-round-x"
                                    class="w-4 h-4 text-amber-600"
                                ></i>

                            </div>

                            <span class="text-sm text-slate-600">
                                Belum Absen
                            </span>

                        </div>

                        <span class="font-semibold text-slate-900">
                            {{ number_format($belumAbsenToday) }}
                        </span>

                    </div>

                </div>


                {{-- PENGAJUAN CUTI --}}

                <div>

                    <div class="flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-xl
                                       bg-purple-50
                                       flex items-center justify-center"
                            >

                                <i
                                    data-lucide="calendar-clock"
                                    class="w-4 h-4 text-purple-600"
                                ></i>

                            </div>

                            <span class="text-sm text-slate-600">
                                Pengajuan Cuti
                            </span>

                        </div>

                        <span class="font-semibold text-slate-900">
                            {{ number_format($pendingLeaveCount) }}
                        </span>

                    </div>

                </div>


            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- DEPARTEMEN --}}
    {{-- ========================================================= --}}

    <div
        class="bg-white
               rounded-2xl
               border border-slate-200
               shadow-sm
               mb-6"
    >

        <div
            class="px-6 py-5
                   border-b border-slate-200
                   flex items-center justify-between"
        >

            <div>

                <h2 class="text-lg font-semibold text-slate-900">
                    Kehadiran Per Departemen
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan kehadiran karyawan berdasarkan departemen.
                </p>

            </div>

            <div
                class="w-10 h-10 rounded-xl
                       bg-blue-50
                       flex items-center justify-center"
            >

                <i
                    data-lucide="building-2"
                    class="w-5 h-5 text-blue-600"
                ></i>

            </div>

        </div>


        <div class="p-6">

            @if($departmentSummary->count())

                <div class="space-y-5">

                    @foreach($departmentSummary as $department)

                        <div>

                            <div
                                class="flex flex-col
                                       sm:flex-row
                                       sm:items-center
                                       sm:justify-between
                                       gap-2 mb-2"
                            >

                                <div>

                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $department->name }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-0.5">
                                        {{ $department->present }}
                                        hadir dari
                                        {{ $department->total }}
                                        karyawan
                                        @if($department->late > 0)
                                            · {{ $department->late }} terlambat
                                        @endif
                                    </p>

                                </div>

                                <span
                                    class="text-sm font-semibold text-slate-700"
                                >
                                    {{ $department->percentage }}%
                                </span>

                            </div>


                            <div
                                class="w-full
                                       h-2.5
                                       rounded-full
                                       bg-slate-100
                                       overflow-hidden"
                            >

                                <div
                                    class="h-full
                                           rounded-full
                                           bg-blue-600"
                                    style="
                                        width:
                                        {{ min(100, max(0, $department->percentage)) }}%
                                    "
                                ></div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="py-10 text-center">

                    <i
                        data-lucide="building-2"
                        class="w-10 h-10 mx-auto text-slate-300"
                    ></i>

                    <p class="mt-3 text-sm text-slate-500">
                        Belum ada data departemen.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- BOTTOM GRID --}}
    {{-- ========================================================= --}}

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">


        {{-- ===================================================== --}}
        {{-- KARYAWAN TERLAMBAT --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm"
        >

            <div
                class="px-6 py-5
                       border-b border-slate-200
                       flex items-center justify-between"
            >

                <div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Karyawan Terlambat
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Data keterlambatan hari ini.
                    </p>

                </div>

                <div
                    class="w-10 h-10 rounded-xl
                           bg-red-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="clock-alert"
                        class="w-5 h-5 text-red-600"
                    ></i>

                </div>

            </div>


            <div class="p-6">

                @forelse($lateEmployees as $attendance)

                    <div
                        class="flex items-center
                               justify-between
                               gap-4
                               py-3
                               border-b border-slate-100
                               last:border-0"
                    >

                        <div class="flex items-center gap-3 min-w-0">

                            <div
                                class="w-10 h-10 rounded-full
                                       bg-slate-100
                                       flex items-center justify-center
                                       shrink-0"
                            >

                                <i
                                    data-lucide="user"
                                    class="w-4 h-4 text-slate-500"
                                ></i>

                            </div>

                            <div class="min-w-0">

                                <p
                                    class="text-sm font-medium
                                           text-slate-800
                                           truncate"
                                >
                                    {{ $attendance->employee?->name ?? '-' }}
                                </p>

                                <p class="text-xs text-slate-400 mt-0.5">

                                    {{ $attendance->employee?->departmentRelation?->name ?? 'Tanpa departemen' }}

                                </p>

                            </div>

                        </div>


                        <div class="text-right shrink-0">

                            <p class="text-sm font-semibold text-red-600">

                                {{ $attendance->late_minutes ?? 0 }}
                                menit

                            </p>

                            <p class="text-xs text-slate-400">
                                terlambat
                            </p>

                        </div>

                    </div>

                @empty

                    <div class="py-8 text-center">

                        <div
                            class="w-12 h-12 rounded-2xl
                                   bg-emerald-50
                                   flex items-center justify-center
                                   mx-auto"
                        >

                            <i
                                data-lucide="circle-check"
                                class="w-6 h-6 text-emerald-600"
                            ></i>

                        </div>

                        <p class="mt-3 text-sm font-medium text-slate-700">
                            Tidak ada keterlambatan
                        </p>

                        <p class="text-xs text-slate-400 mt-1">
                            Semua data terlihat normal hari ini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- AKTIVITAS TERBARU --}}
        {{-- ===================================================== --}}

        <div
            class="bg-white
                   rounded-2xl
                   border border-slate-200
                   shadow-sm"
        >

            <div
                class="px-6 py-5
                       border-b border-slate-200
                       flex items-center justify-between"
            >

                <div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Karyawan Terbaru
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Aktivitas perubahan data karyawan.
                    </p>

                </div>

                <div
                    class="w-10 h-10 rounded-xl
                           bg-blue-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="activity"
                        class="w-5 h-5 text-blue-600"
                    ></i>

                </div>

            </div>


            <div class="p-6">

                @forelse($recentEmployees as $employee)

                    <div
                        class="flex items-center
                               gap-3
                               py-3
                               border-b border-slate-100
                               last:border-0"
                    >

                        <div
                            class="w-10 h-10 rounded-full
                                   bg-blue-50
                                   flex items-center justify-center
                                   shrink-0"
                        >

                            <i
                                data-lucide="user-round"
                                class="w-4 h-4 text-blue-600"
                            ></i>

                        </div>


                        <div class="min-w-0 flex-1">

                            <p
                                class="text-sm font-medium
                                       text-slate-800
                                       truncate"
                            >
                                {{ $employee->name }}
                            </p>

                            <p class="text-xs text-slate-400 mt-0.5">

                                {{ $employee->departmentRelation?->name ?? 'Belum ada departemen' }}

                            </p>

                        </div>


                        <div class="text-right shrink-0">

                            <p class="text-xs text-slate-400">

                                {{ $employee->updated_at
                                    ? $employee->updated_at->format('d/m/Y')
                                    : '-' }}

                            </p>

                        </div>

                    </div>

                @empty

                    <div class="py-8 text-center">

                        <i
                            data-lucide="users"
                            class="w-10 h-10 mx-auto text-slate-300"
                        ></i>

                        <p class="mt-3 text-sm text-slate-500">
                            Belum ada data karyawan.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- FOOTER INFORMATION --}}
    {{-- ========================================================= --}}

    <div
        class="mt-6
               rounded-2xl
               border border-blue-100
               bg-blue-50
               px-5 py-4"
    >

        <div class="flex items-start gap-3">

            <div
                class="w-9 h-9 rounded-xl
                       bg-white
                       flex items-center justify-center
                       shrink-0"
            >

                <i
                    data-lucide="info"
                    class="w-4 h-4 text-blue-600"
                ></i>

            </div>

            <div>

                <p class="text-sm font-semibold text-blue-900">
                    Informasi Dashboard
                </p>

                <p class="text-xs text-blue-700 mt-1 leading-relaxed">
                    Data pada dashboard ini diperbarui berdasarkan
                    data karyawan, jadwal kerja, dan absensi yang
                    tersimpan di sistem.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
