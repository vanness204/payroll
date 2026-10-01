@extends('layouts.admin')

@section('title', 'Laporan Lembur')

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

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Laporan Lembur
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Rekap dan detail lembur karyawan berdasarkan periode.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="{{ route($reportRoute . '.attendance', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-slate-100 hover:bg-slate-200 text-slate-700
                       text-sm font-semibold transition"
            >
                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                Laporan Absensi
            </a>

            <a
                href="{{ route($reportRoute . '.lateness', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-slate-100 hover:bg-slate-200 text-slate-700
                       text-sm font-semibold transition"
            >
                <i data-lucide="clock-alert" class="w-4 h-4"></i>
                Keterlambatan
            </a>

            <a
                href="{{ route($reportRoute . '.overtime.excel', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-emerald-600 hover:bg-emerald-700 text-white
                       text-sm font-semibold transition"
            >
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                Excel
            </a>

            <a
                href="{{ route($reportRoute . '.overtime.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-red-600 hover:bg-red-700 text-white
                       text-sm font-semibold transition"
            >
                <i data-lucide="file-text" class="w-4 h-4"></i>
                PDF
            </a>

        </div>

    </div>


    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

        <div class="px-6 py-5 border-b border-slate-200">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-indigo-50
                            flex items-center justify-center">

                    <i data-lucide="filter"
                       class="w-5 h-5 text-indigo-600"></i>

                </div>

                <div>

                    <h2 class="font-semibold text-slate-900">
                        Filter Laporan
                    </h2>

                    <p class="text-xs text-slate-500">
                        Gunakan filter untuk menampilkan data lembur tertentu.
                    </p>

                </div>

            </div>

        </div>


        <form
            method="GET"
            action="{{ route($reportRoute . '.overtime') }}"
            class="p-6"
        >

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">

                {{-- START DATE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- END DATE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- DEPARTMENT --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Departemen
                    </label>

                    <select
                        name="department_id"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            Semua Departemen
                        </option>

                        @foreach($departments as $department)

                            <option
                                value="{{ $department->id }}"
                                @selected((string) request('department_id') === (string) $department->id)
                            >
                                {{ $department->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- EMPLOYEE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Karyawan
                    </label>

                    <select
                        name="employee_id"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            Semua Karyawan
                        </option>

                        @foreach($employees as $employee)

                            <option
                                value="{{ $employee->id }}"
                                @selected((string) request('employee_id') === (string) $employee->id)
                            >
                                {{ $employee->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- STATUS --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option value="pending"
                            @selected(request('status') === 'pending')>
                            Menunggu
                        </option>

                        <option value="approved"
                            @selected(request('status') === 'approved')>
                            Disetujui
                        </option>

                        <option value="rejected"
                            @selected(request('status') === 'rejected')>
                            Ditolak
                        </option>

                        <option value="cancelled"
                            @selected(request('status') === 'cancelled')>
                            Dibatalkan
                        </option>

                    </select>

                </div>


                {{-- DAY TYPE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Jenis Hari
                    </label>

                    <select
                        name="day_type"
                        class="w-full rounded-xl border-slate-300
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            Semua Jenis
                        </option>

                        <option value="normal"
                            @selected(request('day_type') === 'normal')>
                            Hari Biasa
                        </option>

                        <option value="sunday"
                            @selected(request('day_type') === 'sunday')>
                            Hari Minggu
                        </option>

                        <option value="holiday"
                            @selected(request('day_type') === 'holiday')>
                            Hari Libur
                        </option>

                        <option value="major_holiday"
                            @selected(request('day_type') === 'major_holiday')>
                            Hari Raya
                        </option>

                    </select>

                </div>

            </div>


            <div class="flex flex-wrap items-center gap-3 mt-5">

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5
                           rounded-xl bg-indigo-600 hover:bg-indigo-700
                           text-white text-sm font-semibold transition"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Terapkan Filter
                </button>

                <a
                    href="{{ route($reportRoute . '.overtime') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5
                           rounded-xl bg-slate-100 hover:bg-slate-200
                           text-slate-700 text-sm font-semibold transition"
                >
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- TOTAL --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Data Lembur
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ number_format($totalRecords) }}
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl bg-indigo-50
                            flex items-center justify-center">

                    <i data-lucide="timer"
                       class="w-5 h-5 text-indigo-600"></i>

                </div>

            </div>

        </div>


        {{-- ACTUAL --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Lembur Aktual
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ $totalActualHours }} jam
                        @if($totalActualRemainingMinutes > 0)
                            {{ $totalActualRemainingMinutes }} menit
                        @endif
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl bg-orange-50
                            flex items-center justify-center">

                    <i data-lucide="clock-3"
                       class="w-5 h-5 text-orange-600"></i>

                </div>

            </div>

        </div>


        {{-- APPROVED --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Lembur Disetujui
                    </p>

                    <p class="text-2xl font-bold text-emerald-600 mt-1">
                        {{ $totalApprovedHours }} jam
                        @if($totalApprovedRemainingMinutes > 0)
                            {{ $totalApprovedRemainingMinutes }} menit
                        @endif
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl bg-emerald-50
                            flex items-center justify-center">

                    <i data-lucide="badge-check"
                       class="w-5 h-5 text-emerald-600"></i>

                </div>

            </div>

        </div>


        {{-- PENDING --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Menunggu Persetujuan
                    </p>

                    <p class="text-2xl font-bold text-amber-600 mt-1">
                        {{ number_format($pendingCount) }}
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl bg-amber-50
                            flex items-center justify-center">

                    <i data-lucide="clock-alert"
                       class="w-5 h-5 text-amber-600"></i>

                </div>

            </div>

        </div>

    </div>


    {{-- STATUS SUMMARY --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4">
            <p class="text-xs text-emerald-700">
                Disetujui
            </p>
            <p class="text-xl font-bold text-emerald-700 mt-1">
                {{ $approvedCount }}
            </p>
        </div>

        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4">
            <p class="text-xs text-amber-700">
                Menunggu
            </p>
            <p class="text-xl font-bold text-amber-700 mt-1">
                {{ $pendingCount }}
            </p>
        </div>

        <div class="bg-red-50 border border-red-100 rounded-2xl p-4">
            <p class="text-xs text-red-700">
                Ditolak
            </p>
            <p class="text-xl font-bold text-red-700 mt-1">
                {{ $rejectedCount }}
            </p>
        </div>

        <div class="bg-slate-100 border border-slate-200 rounded-2xl p-4">
            <p class="text-xs text-slate-600">
                Dibatalkan
            </p>
            <p class="text-xl font-bold text-slate-700 mt-1">
                {{ $cancelledCount }}
            </p>
        </div>

    </div>


    {{-- REKAP KARYAWAN --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

        <div class="px-6 py-5 border-b border-slate-200">

            <h2 class="font-semibold text-slate-900">
                Rekap Lembur Per Karyawan
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            No
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            NIK
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Nama Karyawan
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Departemen
                        </th>

                        <th class="px-5 py-3 text-center font-semibold text-slate-600">
                            Data
                        </th>

                        <th class="px-5 py-3 text-center font-semibold text-slate-600">
                            Aktual
                        </th>

                        <th class="px-5 py-3 text-center font-semibold text-slate-600">
                            Disetujui
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($employeeRecap as $index => $recap)

                        @php
                            $actualHours = intdiv($recap['actual_minutes'], 60);
                            $actualMinutes = $recap['actual_minutes'] % 60;

                            $approvedHours = intdiv($recap['approved_minutes'], 60);
                            $approvedMinutes = $recap['approved_minutes'] % 60;
                        @endphp

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $recap['employee']?->nik ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-900">
                                {{ $recap['employee']?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $recap['employee']?->departmentRelation?->name ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $recap['total_records'] }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                {{ $actualHours }} jam
                                @if($actualMinutes > 0)
                                    {{ $actualMinutes }} menit
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center font-semibold text-emerald-600">
                                {{ $approvedHours }} jam
                                @if($approvedMinutes > 0)
                                    {{ $approvedMinutes }} menit
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-10 text-center text-slate-500"
                            >
                                Belum ada data lembur pada periode yang dipilih.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- DETAIL --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

        <div class="px-6 py-5 border-b border-slate-200">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <h2 class="font-semibold text-slate-900">
                        Detail Lembur
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        Data lembur berdasarkan pencatatan aktual dan persetujuan admin.
                    </p>

                </div>

                <span class="px-3 py-1.5 rounded-lg bg-slate-100
                             text-xs font-semibold text-slate-600">
                    {{ $totalRecords }} data
                </span>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-[1400px] w-full text-sm">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            No
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            Tanggal
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            NIK
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            Nama
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            Departemen
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            Shift
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Jam Pulang
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Aktual
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Disetujui
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Jenis Hari
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Status
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            Catatan
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($overtimes as $index => $overtime)

                        @php

                            $actualMinutes = (int) $overtime->actual_minutes;

                            $approvedMinutes = (int) $overtime->approved_minutes;

                            $actualHours = intdiv($actualMinutes, 60);
                            $actualRemaining = $actualMinutes % 60;

                            $approvedHours = intdiv($approvedMinutes, 60);
                            $approvedRemaining = $approvedMinutes % 60;

                            $dayTypeLabels = [
                                'normal' => 'Hari Biasa',
                                'sunday' => 'Hari Minggu',
                                'holiday' => 'Hari Libur',
                                'major_holiday' => 'Hari Raya',
                            ];

                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                            ];

                        @endphp

                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-4 whitespace-nowrap">
                                {{ $overtime->overtime_date
                                    ? \Carbon\Carbon::parse($overtime->overtime_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $overtime->employee?->nik ?? '-' }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-slate-900">
                                {{ $overtime->employee?->name ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $overtime->employee?->departmentRelation?->name ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $overtime->attendance?->shift?->name ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                {{ $overtime->attendance?->check_out
                                    ? \Carbon\Carbon::parse($overtime->attendance->check_out)->format('H:i:s')
                                    : '-' }}
                            </td>

                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                {{ $actualHours }} jam
                                @if($actualRemaining > 0)
                                    {{ $actualRemaining }} menit
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center whitespace-nowrap font-semibold text-emerald-600">
                                {{ $approvedHours }} jam
                                @if($approvedRemaining > 0)
                                    {{ $approvedRemaining }} menit
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center">

                                <span class="inline-flex px-2.5 py-1 rounded-lg
                                    bg-slate-100 text-slate-700 text-xs font-semibold">

                                    {{ $dayTypeLabels[$overtime->day_type] ?? ucfirst($overtime->day_type ?? '-') }}

                                </span>

                            </td>

                            <td class="px-4 py-4 text-center">

                                @if($overtime->status === 'approved')

                                    <span class="inline-flex px-2.5 py-1 rounded-lg
                                                 bg-emerald-100 text-emerald-700
                                                 text-xs font-semibold">
                                        Disetujui
                                    </span>

                                @elseif($overtime->status === 'pending')

                                    <span class="inline-flex px-2.5 py-1 rounded-lg
                                                 bg-amber-100 text-amber-700
                                                 text-xs font-semibold">
                                        Menunggu
                                    </span>

                                @elseif($overtime->status === 'rejected')

                                    <span class="inline-flex px-2.5 py-1 rounded-lg
                                                 bg-red-100 text-red-700
                                                 text-xs font-semibold">
                                        Ditolak
                                    </span>

                                @elseif($overtime->status === 'cancelled')

                                    <span class="inline-flex px-2.5 py-1 rounded-lg
                                                 bg-slate-200 text-slate-700
                                                 text-xs font-semibold">
                                        Dibatalkan
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1 rounded-lg
                                                 bg-slate-100 text-slate-600
                                                 text-xs font-semibold">
                                        {{ ucfirst($overtime->status ?? '-') }}
                                    </span>

                                @endif

                            </td>

                            <td class="px-4 py-4 max-w-xs">

                                @if($overtime->note)

                                    <div class="text-slate-700">
                                        {{ $overtime->note }}
                                    </div>

                                @elseif($overtime->correction_reason)

                                    <div class="text-red-600">
                                        {{ $overtime->correction_reason }}
                                    </div>

                                @else

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="12"
                                class="px-5 py-12 text-center text-slate-500"
                            >

                                <div class="flex flex-col items-center">

                                    <i
                                        data-lucide="clock-off"
                                        class="w-10 h-10 text-slate-300 mb-3"
                                    ></i>

                                    <p class="font-medium">
                                        Belum ada data lembur.
                                    </p>

                                    <p class="text-xs mt-1">
                                        Coba ubah periode atau filter laporan.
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

@endsection
