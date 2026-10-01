@extends('layouts.admin')

@section('title', 'Laporan Keterlambatan')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | REPORT ROUTE
    |--------------------------------------------------------------------------
    | Admin   → admin.reports
    | HR      → hr.reports
    | Manager → manager.reports
    | Owner   → owner.reports
    */
    $reportRoute = match (auth()->user()->role) {
        'hr'      => 'hr.reports',
        'manager' => 'manager.reports',
        'owner'   => 'owner.reports',
        default   => 'admin.reports',
    };
@endphp

<div class="min-h-screen bg-slate-50 p-4 sm:p-6 lg:p-8">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="mb-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

            {{-- TITLE --}}
            <div>
                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100">
                        <i
                            data-lucide="clock-alert"
                            class="h-6 w-6 text-amber-600"
                        ></i>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-800">
                            Laporan Keterlambatan
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Rekap dan detail keterlambatan karyawan berdasarkan periode absensi.
                        </p>
                    </div>

                </div>
            </div>


            {{-- ACTION BUTTON --}}
            <div class="flex flex-wrap items-center gap-2">

                {{-- LAPORAN ABSENSI --}}
                <a
                    href="{{ route($reportRoute . '.attendance', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                >
                    <i
                        data-lucide="calendar-check"
                        class="h-4 w-4"
                    ></i>

                    <span>
                        Laporan Absensi
                    </span>
                </a>


                {{-- EXPORT EXCEL --}}
                <a
                    href="{{ route($reportRoute . '.lateness.excel', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30"
                >
                    <i
                        data-lucide="file-spreadsheet"
                        class="h-4 w-4"
                    ></i>

                    <span>
                        Export Excel
                    </span>
                </a>


                {{-- EXPORT PDF --}}
                <a
                    href="{{ route($reportRoute . '.lateness.pdf', request()->query()) }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/30"
                >
                    <i
                        data-lucide="file-text"
                        class="h-4 w-4"
                    ></i>

                    <span>
                        Export PDF
                    </span>
                </a>

            </div>

        </div>
    </div>


    {{-- =========================================================
        FILTER LAPORAN
    ========================================================== --}}
    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- FILTER HEADER --}}
        <div class="border-b border-slate-100 px-5 py-4">

            <div class="flex items-center gap-2">

                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100">
                    <i
                        data-lucide="filter"
                        class="h-4.5 w-4.5 text-slate-600"
                    ></i>
                </div>

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Filter Laporan
                    </h2>

                    <p class="text-xs text-slate-400">
                        Tentukan periode dan data yang ingin ditampilkan.
                    </p>
                </div>

            </div>

        </div>


        {{-- FILTER FORM --}}
        <form
            method="GET"
            action="{{ route($reportRoute . '.lateness') }}"
            class="p-5"
        >

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">

                {{-- TANGGAL MULAI --}}
                <div>

                    <label
                        for="start_date"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"
                    >

                </div>


                {{-- TANGGAL AKHIR --}}
                <div>

                    <label
                        for="end_date"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"
                    >

                </div>


                {{-- DEPARTEMEN --}}
                <div>

                    <label
                        for="department_id"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Departemen
                    </label>

                    <select
                        id="department_id"
                        name="department_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"
                    >

                        <option value="">
                            Semua Departemen
                        </option>

                        @foreach($departments as $department)

                            <option
                                value="{{ $department->id }}"
                                @selected((string) $departmentId === (string) $department->id)
                            >
                                {{ $department->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- KARYAWAN --}}
                <div>

                    <label
                        for="employee_id"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Karyawan
                    </label>

                    <select
                        id="employee_id"
                        name="employee_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"
                    >

                        <option value="">
                            Semua Karyawan
                        </option>

                        @foreach($employees as $employee)

                            <option
                                value="{{ $employee->id }}"
                                @selected((string) $employeeId === (string) $employee->id)
                            >
                                {{ $employee->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- SHIFT --}}
                <div>

                    <label
                        for="shift_id"
                        class="mb-1.5 block text-sm font-medium text-slate-700"
                    >
                        Shift
                    </label>

                    <select
                        id="shift_id"
                        name="shift_id"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"
                    >

                        <option value="">
                            Semua Shift
                        </option>

                        @foreach($shifts as $shift)

                            <option
                                value="{{ $shift->id }}"
                                @selected((string) $shiftId === (string) $shift->id)
                            >
                                {{ $shift->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- FILTER BUTTON --}}
            <div class="mt-5 flex flex-wrap items-center gap-2">

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/30"
                >
                    <i
                        data-lucide="search"
                        class="h-4 w-4"
                    ></i>

                    Tampilkan
                </button>


                <a
                    href="{{ route($reportRoute . '.lateness') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    <i
                        data-lucide="rotate-ccw"
                        class="h-4 w-4"
                    ></i>

                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- =========================================================
        SUMMARY
    ========================================================== --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL KEJADIAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Keterlambatan
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ number_format($totalLateRecords, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Kejadian terlambat
                    </p>

                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100">
                    <i
                        data-lucide="clock-alert"
                        class="h-5 w-5 text-amber-600"
                    ></i>
                </div>

            </div>

        </div>


        {{-- TOTAL MENIT --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Menit Terlambat
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ number_format($totalLateMinutes, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Menit
                    </p>

                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100">
                    <i
                        data-lucide="timer"
                        class="h-5 w-5 text-orange-600"
                    ></i>
                </div>

            </div>

        </div>


        {{-- TOTAL WAKTU --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Waktu Terlambat
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">

                        {{ $totalLateHours }}

                        <span class="text-lg font-semibold text-slate-500">
                            jam
                        </span>

                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $remainingLateMinutes }} menit
                    </p>

                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-100">
                    <i
                        data-lucide="hourglass"
                        class="h-5 w-5 text-red-600"
                    ></i>
                </div>

            </div>

        </div>


        {{-- JUMLAH KARYAWAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Terlambat
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ number_format($lateEmployees->count(), 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Karyawan
                    </p>

                </div>

                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100">
                    <i
                        data-lucide="users"
                        class="h-5 w-5 text-blue-600"
                    ></i>
                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        REKAP PER KARYAWAN
    ========================================================== --}}
    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER --}}
        <div class="border-b border-slate-100 px-5 py-4">

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Rekap Keterlambatan per Karyawan
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Jumlah kejadian dan total waktu keterlambatan setiap karyawan.
                    </p>

                </div>

                <span class="inline-flex w-fit items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                    {{ $lateEmployees->count() }} karyawan
                </span>

            </div>

        </div>


        {{-- DATA --}}
        @if($lateEmployees->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">

                        <tr>

                            <th class="px-5 py-3 font-semibold">
                                No
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Karyawan
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Departemen
                            </th>

                            <th class="px-5 py-3 text-center font-semibold">
                                Jumlah Terlambat
                            </th>

                            <th class="px-5 py-3 text-right font-semibold">
                                Total Keterlambatan
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach($lateEmployees as $index => $item)

                            @php
                                $employee = $item['employee'];
                                $minutes = (int) $item['total_minutes'];
                                $hours = intdiv($minutes, 60);
                                $remaining = $minutes % 60;
                            @endphp

                            <tr class="transition hover:bg-slate-50">

                                {{-- NO --}}
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $index + 1 }}
                                </td>


                                {{-- KARYAWAN --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100">
                                            <i
                                                data-lucide="user"
                                                class="h-4 w-4 text-slate-500"
                                            ></i>
                                        </div>

                                        <div>

                                            <p class="font-semibold text-slate-800">
                                                {{ $employee?->name ?? '-' }}
                                            </p>

                                            @if(!empty($employee?->nik))

                                                <p class="mt-0.5 text-xs text-slate-400">
                                                    NIK: {{ $employee->nik }}
                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- DEPARTEMEN --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $employee?->departmentRelation?->name ?? '-' }}
                                </td>


                                {{-- JUMLAH --}}
                                <td class="px-5 py-4 text-center">

                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        {{ $item['total_late'] }} kali
                                    </span>

                                </td>


                                {{-- TOTAL WAKTU --}}
                                <td class="px-5 py-4 text-right">

                                    <span class="font-semibold text-red-600">

                                        @if($hours > 0)
                                            {{ $hours }} jam
                                        @endif

                                        @if($hours > 0 && $remaining > 0)
                                            {{ ' ' }}
                                        @endif

                                        @if($remaining > 0)
                                            {{ $remaining }} menit
                                        @endif

                                        @if($hours === 0 && $remaining === 0)
                                            0 menit
                                        @endif

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="px-5 py-14 text-center">

                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100">

                    <i
                        data-lucide="check-circle-2"
                        class="h-7 w-7 text-emerald-600"
                    ></i>

                </div>

                <h3 class="mt-4 font-semibold text-slate-800">
                    Tidak Ada Keterlambatan
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Tidak ditemukan data keterlambatan pada periode dan filter yang dipilih.
                </p>

            </div>

        @endif

    </div>


    {{-- =========================================================
        DETAIL KETERLAMBATAN
    ========================================================== --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER --}}
        <div class="border-b border-slate-100 px-5 py-4">

            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Detail Keterlambatan
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Data absensi yang memiliki waktu keterlambatan lebih dari 0 menit.
                    </p>

                </div>

                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">

                    <i
                        data-lucide="clock-3"
                        class="h-3.5 w-3.5"
                    ></i>

                    {{ $totalLateRecords }} data

                </span>

            </div>

        </div>


        {{-- TABLE --}}
        @if($attendances->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-[1100px] w-full text-sm">

                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">

                        <tr>

                            <th class="px-5 py-3 font-semibold">
                                No
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Tanggal
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Karyawan
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Departemen
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Shift
                            </th>

                            <th class="px-5 py-3 font-semibold">
                                Jam Masuk
                            </th>

                            <th class="px-5 py-3 text-center font-semibold">
                                Terlambat
                            </th>

                            <th class="px-5 py-3 text-center font-semibold">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach($attendances as $index => $attendance)

                            @php
                                $lateMinutes = (int) $attendance->late_minutes;
                                $lateHours = intdiv($lateMinutes, 60);
                                $lateRemaining = $lateMinutes % 60;
                            @endphp

                            <tr class="transition hover:bg-slate-50">

                                {{-- NO --}}
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $index + 1 }}
                                </td>


                                {{-- TANGGAL --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($attendance->attendance_date)

                                        <span class="font-medium text-slate-700">
                                            {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                                        </span>

                                    @else

                                        <span class="text-slate-400">
                                            -
                                        </span>

                                    @endif

                                </td>


                                {{-- KARYAWAN --}}
                                <td class="px-5 py-4">

                                    <div class="font-semibold text-slate-800">
                                        {{ $attendance->employee?->name ?? '-' }}
                                    </div>

                                    @if(!empty($attendance->employee?->nik))

                                        <div class="mt-0.5 text-xs text-slate-400">
                                            NIK: {{ $attendance->employee->nik }}
                                        </div>

                                    @endif

                                </td>


                                {{-- DEPARTEMEN --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $attendance->employee?->departmentRelation?->name ?? '-' }}
                                </td>


                                {{-- SHIFT --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($attendance->shift)

                                        <div class="font-medium text-slate-700">
                                            {{ $attendance->shift->name }}
                                        </div>

                                        @if(
                                            $attendance->shift->start_time &&
                                            $attendance->shift->end_time
                                        )

                                            <div class="mt-0.5 text-xs text-slate-400">

                                                {{ \Carbon\Carbon::parse($attendance->shift->start_time)->format('H:i') }}

                                                -

                                                {{ \Carbon\Carbon::parse($attendance->shift->end_time)->format('H:i') }}

                                            </div>

                                        @endif

                                    @else

                                        <span class="text-slate-400">
                                            -
                                        </span>

                                    @endif

                                </td>


                                {{-- JAM MASUK --}}
                                <td class="whitespace-nowrap px-5 py-4">

                                    @if($attendance->check_in)

                                        <span class="font-medium text-slate-700">
                                            {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i:s') }}
                                        </span>

                                    @else

                                        <span class="text-slate-400">
                                            -
                                        </span>

                                    @endif

                                </td>


                                {{-- TERLAMBAT --}}
                                <td class="whitespace-nowrap px-5 py-4 text-center">

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600">

                                        <i
                                            data-lucide="clock-alert"
                                            class="h-3.5 w-3.5"
                                        ></i>

                                        @if($lateHours > 0)
                                            {{ $lateHours }} jam
                                        @endif

                                        @if($lateHours > 0 && $lateRemaining > 0)
                                            {{ ' ' }}
                                        @endif

                                        @if($lateRemaining > 0)
                                            {{ $lateRemaining }} menit
                                        @endif

                                        @if($lateHours === 0 && $lateRemaining === 0)
                                            0 menit
                                        @endif

                                    </span>

                                </td>


                                {{-- STATUS --}}
                                <td class="px-5 py-4 text-center">

                                    @if($attendance->status === 'terlambat')

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">

                                            <i
                                                data-lucide="alert-circle"
                                                class="h-3.5 w-3.5"
                                            ></i>

                                            Terlambat

                                        </span>

                                    @else

                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                            {{ ucfirst($attendance->status ?? '-') }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            {{-- EMPTY STATE --}}
            <div class="px-5 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">

                    <i
                        data-lucide="check-circle"
                        class="h-8 w-8 text-emerald-600"
                    ></i>

                </div>

                <h3 class="mt-4 text-lg font-semibold text-slate-800">
                    Tidak Ada Data Keterlambatan
                </h3>

                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Tidak terdapat karyawan yang terlambat pada periode dan filter yang dipilih.
                </p>

            </div>

        @endif

    </div>

</div>
@endsection


{{-- =========================================================
    LUCIDE ICONS
========================================================= --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
