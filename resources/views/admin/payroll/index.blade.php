@extends('layouts.admin')
@php
    /*
    |--------------------------------------------------------------------------
    | Route Payroll Berdasarkan Role
    |--------------------------------------------------------------------------
    */
    $payrollRoutePrefix = match (auth()->user()->role) {
        'hr'      => 'hr.payroll',
        'manager' => 'manager.payroll',
        'owner'   => 'owner.payroll',
        default   => 'admin.payroll',
    };
@endphp

@php
    /*
    |--------------------------------------------------------------------------
    | Hak Akses Payroll
    |--------------------------------------------------------------------------
    */
    $role = auth()->user()->role;

    $canManagePayroll = in_array(
        $role,
        ['admin', 'hr'],
        true
    );

    $canApprovePayroll = in_array(
        $role,
        ['admin', 'hr', 'manager'],
        true
    );

    $canMarkAsPaid = $role === 'admin';
@endphp

@section('title', 'Dashboard Payroll')

@section('page_title', 'Dashboard Payroll')

@section('page_subtitle', 'Kelola penggajian, lembur, potongan, persetujuan, dan pembayaran karyawan')

@section('content')

@php

/*
|--------------------------------------------------------------------------
| DATA DASAR
|--------------------------------------------------------------------------
*/

$payrolls = $payrolls ?? collect();
$periods = $periods ?? collect();


/*
|--------------------------------------------------------------------------
| MINGGU TERPILIH
|--------------------------------------------------------------------------
|
| Parameter:
| ?week_start=2026-08-31
|
| Minggu selalu dihitung Senin - Minggu.
|--------------------------------------------------------------------------
*/

$weekStartInput = request('week_start');

try {

    $selectedWeekStart = $weekStartInput
        ? \Carbon\Carbon::parse($weekStartInput)
            ->startOfWeek(\Carbon\Carbon::MONDAY)
        : now()->startOfWeek(\Carbon\Carbon::MONDAY);

} catch (\Throwable $e) {

    $selectedWeekStart =
        now()->startOfWeek(\Carbon\Carbon::MONDAY);

}

$selectedWeekEnd =
    $selectedWeekStart->copy()->addDays(6);


/*
|--------------------------------------------------------------------------
| PERIODE PAYROLL YANG SESUAI DENGAN MINGGU TERPILIH
|--------------------------------------------------------------------------
|
| Kalau periode payroll sudah dibuat untuk minggu tersebut,
| kalender akan otomatis membawa period_id.
|--------------------------------------------------------------------------
*/

$weekPeriod = $periods->first(function ($period) use ($selectedWeekStart, $selectedWeekEnd) {

    if (!$period->start_date || !$period->end_date) {
        return false;
    }

    return
        $period->start_date->format('Y-m-d')
        ===
        $selectedWeekStart->format('Y-m-d')
        &&
        $period->end_date->format('Y-m-d')
        ===
        $selectedWeekEnd->format('Y-m-d');

});


/*
|--------------------------------------------------------------------------
| DATA ABSENSI MINGGU TERPILIH
|--------------------------------------------------------------------------
*/

$weeklyAttendances =
    \App\Models\Attendance::with([
        'employee.departmentRelation',
    ])
    ->whereBetween('attendance_date', [
        $selectedWeekStart->format('Y-m-d'),
        $selectedWeekEnd->format('Y-m-d'),
    ])
    ->orderBy('attendance_date')
    ->orderBy('check_in')
    ->get();


/*
|--------------------------------------------------------------------------
| RINGKASAN ABSENSI
|--------------------------------------------------------------------------
*/

$weeklyPresentDays =
    $weeklyAttendances
        ->filter(function ($attendance) {

            return in_array(
                strtolower((string) $attendance->status),
                ['hadir', 'terlambat'],
                true
            );

        })
        ->count();


$weeklyLateDays =
    $weeklyAttendances
        ->filter(function ($attendance) {

            return strtolower(
                (string) $attendance->status
            ) === 'terlambat';

        })
        ->count();


$weeklyOvertimeMinutes =
    $weeklyAttendances
        ->sum(function ($attendance) {

            return (int) (
                $attendance->approved_overtime_minutes
                ?? $attendance->overtime_minutes
                ?? 0
            );

        });


$weeklyOvertimeHours =
    round(
        $weeklyOvertimeMinutes / 60,
        2
    );


/*
|--------------------------------------------------------------------------
| KALENDER 1 BULAN
|--------------------------------------------------------------------------
*/

$calendarMonthInput =
    request('calendar_month');

try {

    $calendarMonth = $calendarMonthInput
        ? \Carbon\Carbon::createFromFormat(
            'Y-m',
            $calendarMonthInput
        )->startOfMonth()
        : $selectedWeekStart->copy()->startOfMonth();

} catch (\Throwable $e) {

    $calendarMonth =
        $selectedWeekStart->copy()->startOfMonth();

}


/*
|--------------------------------------------------------------------------
| GRID KALENDER
|--------------------------------------------------------------------------
|
| Senin -> Minggu
|--------------------------------------------------------------------------
*/

$calendarStart =
    $calendarMonth
        ->copy()
        ->startOfWeek(\Carbon\Carbon::MONDAY);


$calendarEnd =
    $calendarMonth
        ->copy()
        ->endOfMonth()
        ->endOfWeek(\Carbon\Carbon::SUNDAY);


$calendarDays = [];

$calendarCursor =
    $calendarStart->copy();


while ($calendarCursor->lte($calendarEnd)) {

    $calendarDays[] =
        $calendarCursor->copy();

    $calendarCursor->addDay();

}


/*
|--------------------------------------------------------------------------
| STATISTIK UTAMA
|--------------------------------------------------------------------------
*/

$viewTotalEmployees =
    $totalEmployees
    ?? \App\Models\Employee::count();


$viewTotalPeriods =
    $totalPeriods
    ?? \App\Models\PayrollPeriod::count();


$viewTotalPayroll =
    $totalPayroll
    ?? (
        ($selectedPeriod ?? null)
            ? ($selectedPeriod->payrolls->sum('total_received') ?? 0)
            : $payrolls->sum('total_received')
    );


$viewTotalOvertimePay =
    $totalOvertimePay
    ?? (
        ($selectedPeriod ?? null)
            ? ($selectedPeriod->payrolls->sum('overtime_pay') ?? 0)
            : $payrolls->sum('overtime_pay')
    );


$viewTotalActiveSalaries =
    $totalActiveSalaries
    ?? \App\Models\Employee::whereHas(
        'activeSalary'
    )->count();


$viewTotalDraftPeriods =
    $totalDraftPeriods
    ?? \App\Models\PayrollPeriod::where(
        'status',
        \App\Models\PayrollPeriod::STATUS_DRAFT
    )->count();


$viewTotalReviewedPeriods =
    $totalReviewedPeriods
    ?? \App\Models\PayrollPeriod::where(
        'status',
        \App\Models\PayrollPeriod::STATUS_REVIEWED
    )->count();


$viewTotalApprovedPeriods =
    $totalApprovedPeriods
    ?? \App\Models\PayrollPeriod::where(
        'status',
        \App\Models\PayrollPeriod::STATUS_APPROVED
    )->count();


$viewTotalPaidPeriods =
    $totalPaidPeriods
    ?? \App\Models\PayrollPeriod::where(
        'status',
        \App\Models\PayrollPeriod::STATUS_PAID
    )->count();


$viewTotalPayrollEmployees =
    $totalPayrollEmployees
    ?? $payrolls->count();


$viewTotalDeduction =
    $totalDeduction
    ?? $payrolls->sum('deduction');


$viewTotalOvertimeHours =
    $totalOvertimeHours
    ?? $payrolls->sum('overtime_hours');


$viewTotalPresentDays =
    $totalPresentDays
    ?? $payrolls->sum('present_days');


$viewTotalLateDays =
    $totalLateDays
    ?? $payrolls->sum('late_days');

@endphp


<div
    x-data="{
        calendarOpen: false
    }"
    class="space-y-6"
>


{{-- =========================================================
     FLASH MESSAGE
========================================================== --}}

@if(session('success'))

    <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">

        <i
            data-lucide="check-circle"
            class="mt-0.5 h-5 w-5"
        ></i>

        <div class="text-sm font-medium">
            {{ session('success') }}
        </div>

    </div>

@endif


@if(session('error'))

    <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">

        <i
            data-lucide="alert-circle"
            class="mt-0.5 h-5 w-5"
        ></i>

        <div class="text-sm font-medium">
            {{ session('error') }}
        </div>

    </div>

@endif


@if($errors->any())

    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">

        <div class="flex items-center gap-2 font-semibold">

            <i
                data-lucide="alert-triangle"
                class="h-5 w-5"
            ></i>

            Terdapat kesalahan

        </div>

        <ul class="mt-2 list-disc space-y-1 pl-6 text-sm">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif



{{-- =========================================================
     HEADER
========================================================== --}}

<div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

    <div>

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 shadow-lg shadow-blue-600/20">

                <i
                    data-lucide="wallet-cards"
                    class="h-5 w-5 text-white"
                ></i>

            </div>

            <div>

                <h1 class="text-2xl font-bold text-slate-900">
                    Dashboard Payroll
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Monitoring absensi mingguan dan proses penggajian karyawan.
                </p>

            </div>

        </div>

    </div>


    <a
        href="{{ route($payrollRoutePrefix . '.index') }}"
        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700"
    >

        <i
            data-lucide="refresh-cw"
            class="h-4 w-4"
        ></i>

        Refresh

    </a>

</div>



{{-- =========================================================
     STATISTIK UTAMA
========================================================== --}}

<div class="grid grid-cols-2 gap-4 xl:grid-cols-4">


    {{-- TOTAL KARYAWAN --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs font-medium text-slate-500">
                    Total Karyawan
                </p>

                <p class="mt-1 text-2xl font-bold text-slate-900">
                    {{ number_format($viewTotalEmployees, 0, ',', '.') }}
                </p>

            </div>

            <div class="rounded-xl bg-blue-50 p-2.5 text-blue-600">

                <i
                    data-lucide="users"
                    class="h-5 w-5"
                ></i>

            </div>

        </div>

        <p class="mt-2 text-xs text-slate-400">
            {{ number_format($viewTotalActiveSalaries, 0, ',', '.') }}
            memiliki data gaji aktif.
        </p>

    </div>


    {{-- PERIODE PAYROLL --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs font-medium text-slate-500">
                    Periode Payroll
                </p>

                <p class="mt-1 text-2xl font-bold text-slate-900">
                    {{ number_format($viewTotalPeriods, 0, ',', '.') }}
                </p>

            </div>

            <div class="rounded-xl bg-indigo-50 p-2.5 text-indigo-600">

                <i
                    data-lucide="calendar-days"
                    class="h-5 w-5"
                ></i>

            </div>

        </div>

        <p class="mt-2 text-xs text-slate-400">
            Periode penggajian yang telah dibuat.
        </p>

    </div>


    {{-- TOTAL GAJI --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs font-medium text-slate-500">
                    Total Gaji Diterima
                </p>

                <p class="mt-1 text-xl font-bold text-slate-900">
                    Rp {{ number_format($viewTotalPayroll, 0, ',', '.') }}
                </p>

            </div>

            <div class="rounded-xl bg-emerald-50 p-2.5 text-emerald-600">

                <i
                    data-lucide="wallet"
                    class="h-5 w-5"
                ></i>

            </div>

        </div>

        <p class="mt-2 text-xs text-slate-400">
            Berdasarkan payroll yang dipilih.
        </p>

    </div>


    {{-- UANG LEMBUR --}}

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <div class="flex items-center justify-between">

            <div>

                <p class="text-xs font-medium text-slate-500">
                    Uang Lembur
                </p>

                <p class="mt-1 text-xl font-bold text-slate-900">
                    Rp {{ number_format($viewTotalOvertimePay, 0, ',', '.') }}
                </p>

            </div>

            <div class="rounded-xl bg-orange-50 p-2.5 text-orange-600">

                <i
                    data-lucide="clock-3"
                    class="h-5 w-5"
                ></i>

            </div>

        </div>

        <p class="mt-2 text-xs text-slate-400">
            Total uang lembur payroll.
        </p>

    </div>

</div>



{{-- =========================================================
     MONITORING MINGGUAN
========================================================== --}}

<div class="rounded-2xl border border-slate-200 bg-white shadow-sm">


    {{-- HEADER MINGGU --}}

    <div class="flex flex-col gap-4 border-b border-slate-200 p-5 md:flex-row md:items-center md:justify-between">

        <div>

            <div class="flex items-center gap-3">

                <div class="rounded-xl bg-blue-50 p-3 text-blue-600">

                    <i
                        data-lucide="calendar-range"
                        class="h-5 w-5"
                    ></i>

                </div>

                <div>

                    <h2 class="text-lg font-bold text-slate-900">
                        Riwayat Absensi Mingguan
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pilih tanggal untuk melihat minggu Senin sampai Minggu.
                    </p>

                </div>

            </div>

        </div>


        {{-- =================================================
             DATE RANGE PICKER
        ================================================== --}}

        <div class="relative">


            <button
                type="button"
                @click="calendarOpen = !calendarOpen"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-400 hover:bg-blue-50 hover:text-blue-700"
            >

                <i
                    data-lucide="calendar"
                    class="h-4 w-4"
                ></i>

                {{ $selectedWeekStart->format('d/m/Y') }}

                <span class="text-slate-400">
                    -
                </span>

                {{ $selectedWeekEnd->format('d/m/Y') }}

                <i
                    data-lucide="chevron-down"
                    class="h-4 w-4"
                ></i>

            </button>


            {{-- =================================================
                 POPUP KALENDER 1 BULAN
            ================================================== --}}

            <div
                x-show="calendarOpen"
                x-transition
                @click.outside="calendarOpen = false"
                class="absolute right-0 z-50 mt-2 w-[330px] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
                style="display: none;"
            >


                {{-- MONTH HEADER --}}

                <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-3 py-3">


                    {{-- PREVIOUS MONTH --}}

                    <a
                        href="{{ route($payrollRoutePrefix . '.index', [
                            'week_start' => $calendarMonth
                                ->copy()
                                ->subMonth()
                                ->startOfMonth()
                                ->startOfWeek(\Carbon\Carbon::MONDAY)
                                ->format('Y-m-d'),

                            'calendar_month' => $calendarMonth
                                ->copy()
                                ->subMonth()
                                ->format('Y-m')
                        ]) }}"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-white hover:text-blue-600"
                    >

                        <i
                            data-lucide="chevron-left"
                            class="h-4 w-4"
                        ></i>

                    </a>


                    {{-- MONTH --}}

                    <div class="text-sm font-bold text-slate-800">

                        {{ $calendarMonth->translatedFormat('F Y') }}

                    </div>


                    {{-- NEXT MONTH --}}

                    <a
                        href="{{ route($payrollRoutePrefix . '.index', [
                            'week_start' => $calendarMonth
                                ->copy()
                                ->addMonth()
                                ->startOfMonth()
                                ->startOfWeek(\Carbon\Carbon::MONDAY)
                                ->format('Y-m-d'),

                            'calendar_month' => $calendarMonth
                                ->copy()
                                ->addMonth()
                                ->format('Y-m')
                        ]) }}"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-white hover:text-blue-600"
                    >

                        <i
                            data-lucide="chevron-right"
                            class="h-4 w-4"
                        ></i>

                    </a>

                </div>


                {{-- RANGE TERPILIH --}}

                <div class="border-b border-slate-100 px-4 py-3">

                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                        Minggu terpilih
                    </p>

                    <div class="mt-1 flex items-center gap-2">

                        <span class="text-sm font-bold text-blue-700">

                            {{ $selectedWeekStart->format('d/m/Y') }}

                        </span>

                        <span class="text-slate-400">
                            -
                        </span>

                        <span class="text-sm font-bold text-blue-700">

                            {{ $selectedWeekEnd->format('d/m/Y') }}

                        </span>

                    </div>

                </div>


                {{-- NAMA HARI --}}

                <div class="grid grid-cols-7 gap-1 px-3 pt-3">

                    <div class="py-1 text-center text-[11px] font-bold text-red-500">
                        Sen
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-slate-500">
                        Sel
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-slate-500">
                        Rab
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-slate-500">
                        Kam
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-slate-500">
                        Jum
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-slate-500">
                        Sab
                    </div>

                    <div class="py-1 text-center text-[11px] font-bold text-red-500">
                        Min
                    </div>

                </div>


                {{-- =================================================
                     GRID TANGGAL
                ================================================== --}}

                <div class="grid grid-cols-7 gap-1 px-3 pb-3">


                    @foreach($calendarDays as $day)

                        @php

                            $dayWeekStart =
                                $day
                                    ->copy()
                                    ->startOfWeek(
                                        \Carbon\Carbon::MONDAY
                                    );

                            $dayWeekEnd =
                                $dayWeekStart
                                    ->copy()
                                    ->addDays(6);


                            $isSelectedWeek =
                                $dayWeekStart->format('Y-m-d')
                                ===
                                $selectedWeekStart->format('Y-m-d');


                            $isCurrentMonth =
                                $day->month === $calendarMonth->month;


                            $isToday =
                                $day->isToday();


                            /*
                             * Cari periode payroll yang sama dengan
                             * minggu tanggal tersebut.
                             */

                            $dayPeriod =
                                $periods->first(function ($period) use (
                                    $dayWeekStart,
                                    $dayWeekEnd
                                ) {

                                    if (
                                        !$period->start_date
                                        ||
                                        !$period->end_date
                                    ) {
                                        return false;
                                    }

                                    return
                                        $period->start_date->format('Y-m-d')
                                        ===
                                        $dayWeekStart->format('Y-m-d')
                                        &&
                                        $period->end_date->format('Y-m-d')
                                        ===
                                        $dayWeekEnd->format('Y-m-d');

                                });

                        @endphp


                        <a
                            href="{{ route($payrollRoutePrefix . '.index', array_filter([
                                'week_start' =>
                                    $dayWeekStart->format('Y-m-d'),

                                'calendar_month' =>
                                    $calendarMonth->format('Y-m'),

                                'period_id' =>
                                    $dayPeriod?->id,
                            ])) }}"
                            class="
                                relative
                                flex
                                h-9
                                items-center
                                justify-center
                                rounded-lg
                                text-xs
                                font-semibold
                                transition

                                {{ $isSelectedWeek
                                    ? 'bg-blue-600 text-white shadow-sm'
                                    : ($isCurrentMonth
                                        ? 'text-slate-700 hover:bg-blue-50 hover:text-blue-700'
                                        : 'text-slate-300 hover:bg-slate-50')
                                }}
                            "
                        >

                            {{ $day->day }}


                            @if($isToday && !$isSelectedWeek)

                                <span
                                    class="absolute bottom-1 h-1 w-1 rounded-full bg-blue-600"
                                ></span>

                            @endif


                            @if($dayPeriod && !$isSelectedWeek)

                                <span
                                    class="absolute right-1 top-1 h-1.5 w-1.5 rounded-full bg-emerald-500"
                                ></span>

                            @endif

                        </a>

                    @endforeach

                </div>


                {{-- INFO --}}

                <div class="border-t border-slate-200 bg-slate-50 px-4 py-3">

                    <div class="flex items-start gap-2">

                        <i
                            data-lucide="info"
                            class="mt-0.5 h-4 w-4 shrink-0 text-blue-500"
                        ></i>

                        <p class="text-[11px] leading-relaxed text-slate-500">

                            Klik salah satu tanggal.
                            Sistem otomatis mengambil periode
                            <strong>Senin sampai Minggu</strong>.

                        </p>

                    </div>

                </div>


                {{-- MINGGU SEKARANG --}}

                <div class="border-t border-slate-200 p-3">

                    <a
                        href="{{ route($payrollRoutePrefix . '.index', [
                            'week_start' => now()
                                ->startOfWeek(\Carbon\Carbon::MONDAY)
                                ->format('Y-m-d'),

                            'calendar_month' => now()
                                ->format('Y-m')
                        ]) }}"
                        class="flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700"
                    >

                        <i
                            data-lucide="calendar-check"
                            class="h-4 w-4"
                        ></i>

                        Minggu Sekarang

                    </a>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
         INFO PERIODE MINGGU
    ====================================================== --}}

    <div class="border-b border-slate-200 bg-slate-50/50 px-5 py-4">

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                    Periode Minggu Terpilih
                </p>

                <p class="mt-1 text-base font-bold text-slate-800">

                    {{ $selectedWeekStart->translatedFormat('d F Y') }}

                    <span class="mx-1 text-slate-400">
                        -
                    </span>

                    {{ $selectedWeekEnd->translatedFormat('d F Y') }}

                </p>

            </div>


            @if($weekPeriod)

                <div class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                    <i
                        data-lucide="check-circle"
                        class="h-4 w-4"
                    ></i>

                    Periode payroll tersedia

                </div>

            @else

                <div class="inline-flex items-center gap-2 rounded-full bg-orange-100 px-3 py-1.5 text-xs font-semibold text-orange-700">

                    <i
                        data-lucide="alert-circle"
                        class="h-4 w-4"
                    ></i>

                    Belum dibuat sebagai periode payroll

                </div>

            @endif

        </div>

    </div>



    {{-- =====================================================
         WEEK SUMMARY
    ====================================================== --}}

    <div class="grid grid-cols-2 gap-3 border-b border-slate-200 p-5 md:grid-cols-4">


        <div class="rounded-xl bg-white p-3 shadow-sm ring-1 ring-slate-200">

            <p class="text-xs text-slate-500">
                Periode
            </p>

            <p class="mt-1 text-sm font-bold text-slate-800">

                {{ $selectedWeekStart->format('d M') }}

                -

                {{ $selectedWeekEnd->format('d M Y') }}

            </p>

        </div>


        <div class="rounded-xl bg-emerald-50 p-3">

            <p class="text-xs text-emerald-600">
                Hari Hadir
            </p>

            <p class="mt-1 text-xl font-bold text-emerald-700">
                {{ $weeklyPresentDays }}
            </p>

        </div>


        <div class="rounded-xl bg-orange-50 p-3">

            <p class="text-xs text-orange-600">
                Hari Terlambat
            </p>

            <p class="mt-1 text-xl font-bold text-orange-700">
                {{ $weeklyLateDays }}
            </p>

        </div>


        <div class="rounded-xl bg-blue-50 p-3">

            <p class="text-xs text-blue-600">
                Total Lembur
            </p>

            <p class="mt-1 text-xl font-bold text-blue-700">

                {{ number_format(
                    $weeklyOvertimeHours,
                    2,
                    ',',
                    '.'
                ) }}

                jam

            </p>

        </div>

    </div>



    {{-- =====================================================
         TABEL ABSENSI
    ====================================================== --}}

    <div>

        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">

            <div>

                <h3 class="text-base font-bold text-slate-900">
                    Riwayat Absensi
                </h3>

                <p class="mt-1 text-xs text-slate-500">
                    Data diambil langsung dari database absensi.
                </p>

            </div>


            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">

                {{ $weeklyAttendances->count() }}

                data

            </span>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-[1000px] w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Tanggal
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Karyawan
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Departemen
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Masuk
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Keluar
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Kerja
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Lembur
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($weeklyAttendances as $attendance)

                        @php

                            $status =
                                strtolower(
                                    (string) $attendance->status
                                );


                            $workMinutes =
                                (int) (
                                    $attendance->work_minutes
                                    ?? 0
                                );


                            $workHours =
                                intdiv(
                                    $workMinutes,
                                    60
                                );


                            $workRemainingMinutes =
                                $workMinutes % 60;


                            $attendanceOvertimeMinutes =
                                (int) (
                                    $attendance->approved_overtime_minutes
                                    ?? $attendance->overtime_minutes
                                    ?? 0
                                );

                        @endphp


                        <tr class="transition hover:bg-slate-50">


                            {{-- TANGGAL --}}

                            <td class="whitespace-nowrap px-5 py-4">

                                <div class="font-semibold text-slate-800">

                                    {{ \Carbon\Carbon::parse(
                                        $attendance->attendance_date
                                    )->translatedFormat('D, d M Y') }}

                                </div>

                            </td>


                            {{-- KARYAWAN --}}

                            <td class="px-5 py-4">

                                <div class="font-semibold text-slate-800">

                                    {{ $attendance->employee->name ?? '-' }}

                                </div>

                                <div class="mt-1 text-xs text-slate-400">

                                    {{ $attendance->employee->employee_code
                                        ?? $attendance->employee->nik
                                        ?? '-' }}

                                </div>

                            </td>


                            {{-- DEPARTEMEN --}}

                            <td class="px-5 py-4 text-sm text-slate-600">

                                {{ $attendance->employee->departmentRelation->name ?? '-' }}

                            </td>


                            {{-- STATUS --}}

                            <td class="px-5 py-4">

                                @if($status === 'hadir')

                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Hadir
                                    </span>

                                @elseif($status === 'terlambat')

                                    <span class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                        Terlambat
                                    </span>

                                @elseif($status === 'alpha')

                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Alpha
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">

                                        {{ ucfirst(
                                            $attendance->status ?? '-'
                                        ) }}

                                    </span>

                                @endif

                            </td>


                            {{-- MASUK --}}

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                {{ $attendance->check_in
                                    ? \Carbon\Carbon::parse(
                                        $attendance->check_in
                                    )->format('H:i')
                                    : '-' }}

                            </td>


                            {{-- KELUAR --}}

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                {{ $attendance->check_out
                                    ? \Carbon\Carbon::parse(
                                        $attendance->check_out
                                    )->format('H:i')
                                    : '-' }}

                            </td>


                            {{-- KERJA --}}

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                @if($workMinutes > 0)

                                    {{ $workHours }}j
                                    {{ $workRemainingMinutes }}m

                                @else

                                    -

                                @endif

                            </td>


                            {{-- LEMBUR --}}

                            <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                @if($attendanceOvertimeMinutes > 0)

                                    {{ number_format(
                                        $attendanceOvertimeMinutes / 60,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                    jam

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="px-5 py-12 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <div class="rounded-2xl bg-slate-100 p-4">

                                        <i
                                            data-lucide="calendar-x"
                                            class="h-8 w-8 text-slate-400"
                                        ></i>

                                    </div>

                                    <p class="mt-3 font-semibold text-slate-600">
                                        Belum ada absensi
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">

                                        Tidak ada data absensi pada minggu

                                        {{ $selectedWeekStart->format('d M') }}

                                        -

                                        {{ $selectedWeekEnd->format('d M Y') }}.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>



@if($canManagePayroll)

{{-- =========================================================
     BUAT PERIODE PAYROLL
========================================================== --}}

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

    <div class="mb-5 flex items-center gap-3">

        <div class="rounded-xl bg-blue-50 p-3 text-blue-600">

            <i
                data-lucide="calendar-plus"
                class="h-5 w-5"
            ></i>

        </div>

        <div>

            <h2 class="text-lg font-bold text-slate-900">
                Buat Periode Payroll
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Buat periode penggajian sebelum melakukan perhitungan.
            </p>

        </div>

    </div>


    <form
        action="{{ route($payrollRoutePrefix . '.period.store') }}"
        method="POST"
        class="grid grid-cols-1 gap-4 md:grid-cols-2"
    >

        @csrf


        {{-- NAMA --}}

        <div>

            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Nama Periode
            </label>

            <input
                type="text"
                name="name"
                value="{{ old(
                    'name',
                    'Gaji ' .
                    $selectedWeekStart->translatedFormat('d F') .
                    ' - ' .
                    $selectedWeekEnd->translatedFormat('d F Y')
                ) }}"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>


        {{-- CATATAN --}}

        <div>

            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Catatan
            </label>

            <input
                type="text"
                name="note"
                value="{{ old('note') }}"
                placeholder="Catatan periode (opsional)"
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>


        {{-- MULAI --}}

        <div>

            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Tanggal Mulai
            </label>

            <input
                type="date"
                name="start_date"
                value="{{ old(
                    'start_date',
                    $selectedWeekStart->format('Y-m-d')
                ) }}"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>


        {{-- SELESAI --}}

        <div>

            <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                Tanggal Selesai
            </label>

            <input
                type="date"
                name="end_date"
                value="{{ old(
                    'end_date',
                    $selectedWeekEnd->format('Y-m-d')
                ) }}"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            >

        </div>


        {{-- BUTTON --}}

        <div class="md:col-span-2">

            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700"
            >

                <i
                    data-lucide="plus-circle"
                    class="h-4 w-4"
                ></i>

                Buat Periode

            </button>

        </div>

    </form>

</div>

@endif


{{-- =========================================================
     DAFTAR PERIODE PAYROLL
========================================================== --}}

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-200 p-5">

        <div class="flex items-center gap-3">

            <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">

                <i
                    data-lucide="calendar-range"
                    class="h-5 w-5"
                ></i>

            </div>

            <div>

                <h2 class="text-lg font-bold text-slate-900">
                    Daftar Periode Payroll
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Pilih periode untuk melakukan perhitungan dan proses payroll.
                </p>

            </div>

        </div>

    </div>


    <div class="overflow-x-auto">

        <table class="min-w-[850px] w-full">

            <thead class="bg-slate-50">

                <tr>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Periode
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Tanggal
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Payroll
                    </th>

                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Status
                    </th>

                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-slate-100">

                @forelse($periods as $period)

                    <tr class="transition hover:bg-slate-50">


                        {{-- NAMA --}}

                        <td class="px-5 py-4">

                            <div class="font-semibold text-slate-800">
                                {{ $period->name }}
                            </div>

                            @if($period->note)

                                <div class="mt-1 text-xs text-slate-400">
                                    {{ $period->note }}
                                </div>

                            @endif

                        </td>


                        {{-- TANGGAL --}}

                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                            {{ $period->start_date->format('d M Y') }}

                            <span class="mx-1 text-slate-400">
                                -
                            </span>

                            {{ $period->end_date->format('d M Y') }}

                        </td>


                        {{-- JUMLAH KARYAWAN --}}

                        <td class="px-5 py-4 text-sm text-slate-600">

                            {{ number_format(
                                $period->payrolls_count
                                ?? $period->payrolls->count(),
                                0,
                                ',',
                                '.'
                            ) }}

                            karyawan

                        </td>


                        {{-- STATUS --}}

                        <td class="px-5 py-4">

                            @if(
                                $period->status
                                === \App\Models\PayrollPeriod::STATUS_DRAFT
                            )

                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    Draft
                                </span>

                            @elseif(
                                $period->status
                                === \App\Models\PayrollPeriod::STATUS_REVIEWED
                            )

                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                    Ditinjau
                                </span>

                            @elseif(
                                $period->status
                                === \App\Models\PayrollPeriod::STATUS_APPROVED
                            )

                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                    Disetujui
                                </span>

                            @elseif(
                                $period->status
                                === \App\Models\PayrollPeriod::STATUS_PAID
                            )

                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Dibayar
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ ucfirst($period->status) }}
                                </span>

                            @endif

                        </td>


                        {{-- AKSI --}}

                        <td class="px-5 py-4 text-right">

                            <a
                                href="{{ route($payrollRoutePrefix . '.index', array_filter([
                                    'period_id' =>
                                        $period->id,

                                    'week_start' =>
                                        $period->start_date
                                            ->format('Y-m-d'),

                                    'calendar_month' =>
                                        $period->start_date
                                            ->format('Y-m'),
                                ])) }}"
                                class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                            >

                                <i
                                    data-lucide="eye"
                                    class="h-4 w-4"
                                ></i>

                                Lihat

                            </a>

                            @if(
    $canManagePayroll
    &&
    $period->status
        === \App\Models\PayrollPeriod::STATUS_DRAFT
    &&
    (int) (
        $period->payrolls_count
        ?? 0
    ) === 0
)

    <form
        action="{{ route(
            $payrollRoutePrefix . '.period.destroy',
            $period->id
        ) }}"
        method="POST"
        class="inline"
        onsubmit="return confirm(
            'Hapus periode payroll ini?\\n\\nPeriode Draft yang belum memiliki data payroll akan dihapus secara permanen.'
        )"
    >

        @csrf

        @method('DELETE')

        <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
        >

            <i
                data-lucide="trash-2"
                class="h-4 w-4"
            ></i>

            Hapus

        </button>

    </form>

@endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="px-5 py-12 text-center"
                        >

                            <i
                                data-lucide="calendar-x"
                                class="mx-auto h-10 w-10 text-slate-300"
                            ></i>

                            <p class="mt-3 font-semibold text-slate-600">
                                Belum ada periode payroll
                            </p>

                            <p class="mt-1 text-sm text-slate-400">
                                Silakan buat periode payroll terlebih dahulu.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>



{{-- =========================================================
     PERHITUNGAN PAYROLL
========================================================== --}}

@if($selectedPeriod)

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">


        {{-- =================================================
             HEADER
        ================================================== --}}

        <div class="border-b border-slate-200 p-5">

            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <div class="flex items-center gap-3">

                        <div class="rounded-xl bg-blue-50 p-3 text-blue-600">

                            <i
                                data-lucide="calculator"
                                class="h-5 w-5"
                            ></i>

                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-slate-900">
                                Perhitungan Payroll
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">

                                {{ $selectedPeriod->name }}

                                <span class="mx-1">
                                    •
                                </span>

                                {{ $selectedPeriod->start_date->format('d M Y') }}

                                -

                                {{ $selectedPeriod->end_date->format('d M Y') }}

                            </p>

                        </div>

                    </div>

                </div>


                {{-- STATUS --}}

                <div>

                    @if(
                        $selectedPeriod->status
                        === \App\Models\PayrollPeriod::STATUS_DRAFT
                    )

                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                            Draft
                        </span>

                    @elseif(
                        $selectedPeriod->status
                        === \App\Models\PayrollPeriod::STATUS_REVIEWED
                    )

                        <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1.5 text-xs font-semibold text-yellow-700">
                            Ditinjau
                        </span>

                    @elseif(
                        $selectedPeriod->status
                        === \App\Models\PayrollPeriod::STATUS_APPROVED
                    )

                        <span class="inline-flex rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700">
                            Disetujui
                        </span>

                    @elseif(
                        $selectedPeriod->status
                        === \App\Models\PayrollPeriod::STATUS_PAID
                    )

                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            Dibayar
                        </span>

                    @endif

                </div>

            </div>

        </div>



        {{-- =================================================
             TOMBOL PROSES PAYROLL
        ================================================== --}}

        <div class="flex flex-wrap gap-3 border-b border-slate-200 bg-slate-50/50 p-5">


            @if($canManagePayroll)

{{-- HITUNG --}}

            @if(
                in_array(
                    $selectedPeriod->status,
                    [
                        \App\Models\PayrollPeriod::STATUS_DRAFT,
                        \App\Models\PayrollPeriod::STATUS_REVIEWED,
                    ],
                    true
                )
            )

                <form
                    action="{{ route($payrollRoutePrefix . '.calculate') }}"
                    method="POST"
                    onsubmit="return confirm('Perhitungan payroll sebelumnya akan diganti. Lanjutkan?')"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="period_id"
                        value="{{ $selectedPeriod->id }}"
                    >

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                    >

                        <i
                            data-lucide="calculator"
                            class="h-4 w-4"
                        ></i>

                        Hitung Payroll

                    </button>

                </form>

            @endif

@endif


@if($canApprovePayroll)

{{-- APPROVE --}}

            @if(
                $selectedPeriod->status
                === \App\Models\PayrollPeriod::STATUS_REVIEWED
            )

                <form
                    action="{{ route($payrollRoutePrefix . '.approve') }}"
                    method="POST"
                    onsubmit="return confirm('Setujui payroll periode ini? Setelah disetujui payroll tidak dapat diedit.')"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="period_id"
                        value="{{ $selectedPeriod->id }}"
                    >

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
                    >

                        <i
                            data-lucide="badge-check"
                            class="h-4 w-4"
                        ></i>

                        Setujui Payroll

                    </button>

                </form>

            @endif

@endif


@if($canMarkAsPaid)

{{-- BAYAR --}}

            @if(
                $selectedPeriod->status
                === \App\Models\PayrollPeriod::STATUS_APPROVED
            )

                <form
                    action="{{ route('admin.payroll.paid') }}"
                    method="POST"
                    onsubmit="return confirm('Tandai payroll periode ini sebagai sudah dibayar?')"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="period_id"
                        value="{{ $selectedPeriod->id }}"
                    >

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-purple-700"
                    >

                        <i
                            data-lucide="banknote"
                            class="h-4 w-4"
                        ></i>

                        Tandai Sudah Dibayar

                    </button>

                </form>

            @endif

@endif


{{-- LOCKED --}}

            @if(
                $selectedPeriod->status
                === \App\Models\PayrollPeriod::STATUS_PAID
            )

                <div class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-700">

                    <i
                        data-lucide="lock"
                        class="h-4 w-4"
                    ></i>

                    Payroll sudah dibayar dan terkunci

                </div>

            @endif

        </div>



        {{-- =================================================
             RINGKASAN PAYROLL
        ================================================== --}}

        <div class="grid grid-cols-2 gap-4 p-5 md:grid-cols-4">


            {{-- KARYAWAN --}}

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                <p class="text-xs font-medium text-slate-500">
                    Karyawan
                </p>

                <p class="mt-1 text-2xl font-bold text-slate-800">

                    {{ number_format(
                        $viewTotalPayrollEmployees,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>


            {{-- TOTAL DITERIMA --}}

            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">

                <p class="text-xs font-medium text-emerald-600">
                    Total Diterima
                </p>

                <p class="mt-1 text-lg font-bold text-emerald-700">

                    Rp {{ number_format(
                        $viewTotalPayroll,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>


            {{-- LEMBUR --}}

            <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">

                <p class="text-xs font-medium text-orange-600">
                    Uang Lembur
                </p>

                <p class="mt-1 text-lg font-bold text-orange-700">

                    Rp {{ number_format(
                        $viewTotalOvertimePay,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>


            {{-- POTONGAN --}}

            <div class="rounded-xl border border-red-200 bg-red-50 p-4">

                <p class="text-xs font-medium text-red-600">
                    Total Potongan
                </p>

                <p class="mt-1 text-lg font-bold text-red-700">

                    Rp {{ number_format(
                        $viewTotalDeduction,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>

        </div>



        {{-- =================================================
             RINGKASAN DETAIL
        ================================================== --}}

        <div class="grid grid-cols-1 gap-4 px-5 pb-5 md:grid-cols-3">


            {{-- LEMBUR --}}

            <div class="rounded-xl border border-slate-200 p-4">

                <div class="flex items-center gap-2 text-slate-500">

                    <i
                        data-lucide="clock"
                        class="h-4 w-4"
                    ></i>

                    <span class="text-sm">
                        Total Jam Lembur
                    </span>

                </div>

                <p class="mt-2 text-xl font-bold text-slate-800">

                    {{ number_format(
                        $viewTotalOvertimeHours,
                        2,
                        ',',
                        '.'
                    ) }}

                    jam

                </p>

            </div>


            {{-- HADIR --}}

            <div class="rounded-xl border border-slate-200 p-4">

                <div class="flex items-center gap-2 text-slate-500">

                    <i
                        data-lucide="calendar-check"
                        class="h-4 w-4"
                    ></i>

                    <span class="text-sm">
                        Total Hari Hadir
                    </span>

                </div>

                <p class="mt-2 text-xl font-bold text-slate-800">

                    {{ number_format(
                        $viewTotalPresentDays,
                        0,
                        ',',
                        '.'
                    ) }}

                    hari

                </p>

            </div>


            {{-- TERLAMBAT --}}

            <div class="rounded-xl border border-slate-200 p-4">

                <div class="flex items-center gap-2 text-slate-500">

                    <i
                        data-lucide="clock-alert"
                        class="h-4 w-4"
                    ></i>

                    <span class="text-sm">
                        Total Hari Terlambat
                    </span>

                </div>

                <p class="mt-2 text-xl font-bold text-slate-800">

                    {{ number_format(
                        $viewTotalLateDays,
                        0,
                        ',',
                        '.'
                    ) }}

                    hari

                </p>

            </div>

        </div>



        {{-- =================================================
             HASIL PERHITUNGAN PAYROLL
        ================================================== --}}

        <div class="border-t border-slate-200">


            <div class="p-5">

                <h3 class="text-lg font-bold text-slate-900">
                    Hasil Perhitungan Payroll
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Perhitungan berdasarkan data absensi, gaji aktif, dan lembur yang telah disetujui.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="min-w-[1550px] w-full">

                    <thead class="bg-slate-50">

                        <tr>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Karyawan
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                HK
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Gaji/Hari
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Gaji Pokok
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Uang Makan
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Tunjangan Kesehatan
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Lembur
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Uang Lembur
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Potongan
                            </th>

                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Total Diterima
                            </th>

                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($payrolls as $payroll)

                            <tr class="transition hover:bg-slate-50">


                                {{-- KARYAWAN --}}

                                <td class="px-5 py-4">

                                    <div class="font-semibold text-slate-800">

                                        {{ $payroll->employee->name ?? '-' }}

                                    </div>

                                    <div class="mt-1 text-xs text-slate-400">

                                        {{ $payroll->employee->employee_code
                                            ?? $payroll->employee->nik
                                            ?? '-' }}

                                    </div>

                                </td>


                                {{-- HK --}}

                                <td class="px-5 py-4 text-sm text-slate-600">

                                    {{ $payroll->present_days }}

                                </td>


                                {{-- GAJI/HARI --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    Rp {{ number_format(
                                        $payroll->basic_salary_daily
                                        + $payroll->meal_allowance_daily
                                        + $payroll->health_allowance,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- GAJI POKOK --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    Rp {{ number_format(
                                        $payroll->basic_salary_total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- UANG MAKAN --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    Rp {{ number_format(
                                        $payroll->meal_allowance_total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- KESEHATAN --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    Rp {{ number_format(
                                        $payroll->health_allowance_total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- LEMBUR --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    {{ number_format(
                                        $payroll->overtime_hours,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                    jam

                                </td>


                                {{-- UANG LEMBUR --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">

                                    Rp {{ number_format(
                                        $payroll->overtime_pay,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- POTONGAN --}}

                                <td class="whitespace-nowrap px-5 py-4 text-sm text-red-600">

                                    Rp {{ number_format(
                                        $payroll->deduction,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>


                                {{-- TOTAL --}}

                                <td class="whitespace-nowrap px-5 py-4">

                                    <span class="font-bold text-emerald-600">

                                        Rp {{ number_format(
                                            $payroll->total_received,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </span>

                                </td>


                                {{-- AKSI --}}

                                <td class="px-5 py-4">

                                    <div class="flex justify-end gap-2">


                                        {{-- DETAIL --}}

                                        <a
                                            href="{{ route(
                                                $payrollRoutePrefix . '.show',
                                                $payroll->id
                                            ) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                                        >

                                            <i
                                                data-lucide="eye"
                                                class="h-4 w-4"
                                            ></i>

                                            Detail

                                        </a>


                                        {{-- SLIP --}}

                                        <a
                                            href="{{ route(
                                                $payrollRoutePrefix . '.slip',
                                                $payroll->id
                                            ) }}"
                                            target="_blank"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100"
                                        >

                                            <i
                                                data-lucide="file-text"
                                                class="h-4 w-4"
                                            ></i>

                                            Slip

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="11"
                                    class="px-5 py-14 text-center"
                                >

                                    <div class="flex flex-col items-center">

                                        <div class="rounded-2xl bg-slate-100 p-4">

                                            <i
                                                data-lucide="calculator"
                                                class="h-8 w-8 text-slate-400"
                                            ></i>

                                        </div>

                                        <p class="mt-3 font-semibold text-slate-600">
                                            Belum ada hasil payroll
                                        </p>

                                        <p class="mt-1 text-sm text-slate-400">

                                            Klik tombol
                                            <strong>Hitung Payroll</strong>
                                            untuk menghitung gaji berdasarkan periode.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


@else


    {{-- =====================================================
         BELUM PILIH PERIODE
    ====================================================== --}}

    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center">

        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-sm">

            <i
                data-lucide="calculator"
                class="h-7 w-7 text-slate-400"
            ></i>

        </div>

        <h3 class="mt-4 font-bold text-slate-700">
            Belum Ada Periode Payroll
        </h3>

        <p class="mt-1 text-sm text-slate-500">
            Pilih minggu pada kalender lalu buat periode payroll untuk minggu tersebut.
        </p>

        <div class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700">

            <i
                data-lucide="calendar"
                class="h-4 w-4"
            ></i>

            {{ $selectedWeekStart->format('d/m/Y') }}
            -
            {{ $selectedWeekEnd->format('d/m/Y') }}

        </div>

    </div>

@endif



{{-- =========================================================
     STATUS PERIODE
========================================================== --}}

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

    <div class="mb-4">

        <h2 class="text-lg font-bold text-slate-900">
            Status Periode Payroll
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Monitoring tahapan proses payroll.
        </p>

    </div>


    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">


        {{-- DRAFT --}}

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-slate-500">
                    Draft
                </span>

                <i
                    data-lucide="file-edit"
                    class="h-4 w-4 text-slate-400"
                ></i>

            </div>

            <p class="mt-2 text-2xl font-bold text-slate-800">
                {{ $viewTotalDraftPeriods }}
            </p>

        </div>


        {{-- REVIEWED --}}

        <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-yellow-700">
                    Ditinjau
                </span>

                <i
                    data-lucide="search-check"
                    class="h-4 w-4 text-yellow-600"
                ></i>

            </div>

            <p class="mt-2 text-2xl font-bold text-yellow-800">
                {{ $viewTotalReviewedPeriods }}
            </p>

        </div>


        {{-- APPROVED --}}

        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-blue-700">
                    Disetujui
                </span>

                <i
                    data-lucide="badge-check"
                    class="h-4 w-4 text-blue-600"
                ></i>

            </div>

            <p class="mt-2 text-2xl font-bold text-blue-800">
                {{ $viewTotalApprovedPeriods }}
            </p>

        </div>


        {{-- PAID --}}

        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">

            <div class="flex items-center justify-between">

                <span class="text-sm font-medium text-emerald-700">
                    Dibayar
                </span>

                <i
                    data-lucide="banknote"
                    class="h-4 w-4 text-emerald-600"
                ></i>

            </div>

            <p class="mt-2 text-2xl font-bold text-emerald-800">
                {{ $viewTotalPaidPeriods }}
            </p>

        </div>

    </div>

</div>

</div>


{{-- =========================================================
     LUCIDE
========================================================== --}}

@push('scripts')

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            if (
                typeof lucide !== 'undefined'
            ) {

                lucide.createIcons();

            }

        }
    );

</script>

@endpush

@endsection
