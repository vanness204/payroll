@extends('layouts.employee')

@section('title', 'Riwayat Absensi')

@section('page_title', 'Riwayat Absensi')

@section('page_subtitle', 'Pantau riwayat kehadiran dan jam kerja Anda')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA DARI CONTROLLER
    |--------------------------------------------------------------------------
    */

    $selectedMonth = $selectedMonth ?? request('month', now()->format('Y-m'));

    $selectedStatus = $selectedStatus ?? request('status');

    $attendances = $attendances ?? collect();

    $totalHadir = $totalHadir ?? 0;

    $totalTerlambat = $totalTerlambat ?? 0;

    $totalTidakHadir = $totalTidakHadir ?? 0;

    $totalWorkMinutes = $totalWorkMinutes ?? 0;

    $totalWorkHours = $totalWorkHours ?? 0;

    $remainingWorkMinutes = $remainingWorkMinutes ?? 0;


    /*
    |--------------------------------------------------------------------------
    | FORMAT TOTAL KERJA
    |--------------------------------------------------------------------------
    */

    $formatWorkDuration = function ($minutes) {

        $minutes = (int) ($minutes ?? 0);

        if ($minutes <= 0) {
            return '-';
        }

        $hours = intdiv($minutes, 60);

        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            return $hours . ' jam ' . $remainingMinutes . ' menit';
        }

        if ($hours > 0) {
            return $hours . ' jam';
        }

        return $remainingMinutes . ' menit';
    };


    /*
    |--------------------------------------------------------------------------
    | FORMAT BULAN
    |--------------------------------------------------------------------------
    */

    try {

        $displayMonth = \Carbon\Carbon::createFromFormat(
            'Y-m',
            $selectedMonth
        )->translatedFormat('F Y');

    } catch (\Exception $e) {

        $displayMonth = now()->translatedFormat('F Y');

    }

@endphp


<div class="p-4 sm:p-6 lg:p-8">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="mb-6">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                    Riwayat Absensi
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Pantau riwayat kehadiran dan jam kerja Anda
                </p>

            </div>


            <div class="text-sm text-slate-500">

                Periode:

                <span class="font-semibold text-slate-700">
                    {{ $displayMonth }}
                </span>

            </div>

        </div>

    </div>



    {{-- =========================================================
         SUMMARY CARDS
    ========================================================== --}}

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">


        {{-- HADIR --}}

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <p class="text-sm text-slate-500">
                        Hadir
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $totalHadir }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Hari
                    </p>

                </div>


                <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">

                    <svg
                        class="w-5 h-5 text-emerald-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />

                    </svg>

                </div>

            </div>

        </div>



        {{-- TERLAMBAT --}}

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <p class="text-sm text-slate-500">
                        Terlambat
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $totalTerlambat }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Hari
                    </p>

                </div>


                <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">

                    <svg
                        class="w-5 h-5 text-amber-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        />

                    </svg>

                </div>

            </div>

        </div>



        {{-- TIDAK HADIR --}}

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <p class="text-sm text-slate-500">
                        Tidak Hadir
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $totalTidakHadir }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Hari
                    </p>

                </div>


                <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center shrink-0">

                    <svg
                        class="w-5 h-5 text-red-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </div>

            </div>

        </div>



        {{-- TOTAL KERJA --}}

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Kerja
                    </p>

                    <p class="mt-1 text-2xl font-bold text-slate-800">

                        {{ $totalWorkHours }} jam

                    </p>

                    <p class="text-xs text-slate-400">

                        @if($remainingWorkMinutes > 0)

                            + {{ $remainingWorkMinutes }} menit

                        @else

                            Bulan ini

                        @endif

                    </p>

                </div>


                <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">

                    <svg
                        class="w-5 h-5 text-blue-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"
                        />

                    </svg>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         FILTER
    ========================================================== --}}

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6">

        <form
            method="GET"
            action="{{ route('employee.history') }}"
            class="flex flex-col sm:flex-row gap-3"
        >


            {{-- BULAN --}}

            <div class="flex-1">

                <label
                    for="month"
                    class="block text-xs font-medium text-slate-500 mb-1"
                >
                    Bulan
                </label>

                <input
                    id="month"
                    type="month"
                    name="month"
                    value="{{ $selectedMonth }}"
                    class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                >

            </div>



            {{-- STATUS --}}

            <div class="flex-1">

                <label
                    for="status"
                    class="block text-xs font-medium text-slate-500 mb-1"
                >
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="hadir"
                        {{ $selectedStatus === 'hadir' ? 'selected' : '' }}
                    >
                        Hadir
                    </option>

                    <option
                        value="terlambat"
                        {{ $selectedStatus === 'terlambat' ? 'selected' : '' }}
                    >
                        Terlambat
                    </option>

                    <option
                        value="alpha"
                        {{ $selectedStatus === 'alpha' ? 'selected' : '' }}
                    >
                        Tidak Hadir
                    </option>

                </select>

            </div>



            {{-- BUTTON --}}

            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition"
                >
                    Terapkan
                </button>

                <a
                    href="{{ route('employee.history') }}"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition text-center"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>



    {{-- =========================================================
         RIWAYAT KEHADIRAN
    ========================================================== --}}

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">


        {{-- HEADER TABLE --}}

        <div class="px-5 py-4 border-b border-slate-200">

            <div class="flex items-center justify-between gap-3">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Riwayat Kehadiran
                    </h2>

                    <p class="text-xs text-slate-400 mt-1">

                        {{ $attendances->count() }} data ditemukan

                    </p>

                </div>

            </div>

        </div>



        @if($attendances->count() > 0)


            {{-- =================================================
                 DESKTOP TABLE
            ================================================== --}}

            <div class="hidden md:block overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-50 text-slate-500">

                        <tr>

                            <th class="px-5 py-3 text-left font-medium">
                                Tanggal
                            </th>

                            <th class="px-5 py-3 text-left font-medium">
                                Shift
                            </th>

                            <th class="px-5 py-3 text-left font-medium">
                                Masuk
                            </th>

                            <th class="px-5 py-3 text-left font-medium">
                                Pulang
                            </th>

                            <th class="px-5 py-3 text-left font-medium">
                                Total Kerja
                            </th>

                            <th class="px-5 py-3 text-left font-medium">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach($attendances as $attendance)

                            <tr class="hover:bg-slate-50 transition">


                                {{-- TANGGAL --}}

                                <td class="px-5 py-4">

                                    <p class="font-medium text-slate-800">

                                        {{ $attendance->attendance_date?->format('d M Y') ?? '-' }}

                                    </p>

                                </td>



                                {{-- SHIFT --}}

                                <td class="px-5 py-4 text-slate-600">

                                    {{ $attendance->shift?->name ?? '-' }}

                                </td>



                                {{-- JAM MASUK --}}

                                <td class="px-5 py-4">

                                    @if($attendance->check_in)

                                        <span class="font-medium text-slate-800">

                                            {{ $attendance->check_in->format('H:i') }}

                                        </span>

                                    @else

                                        <span class="text-slate-400">
                                            -
                                        </span>

                                    @endif

                                </td>



                                {{-- JAM PULANG --}}

                                <td class="px-5 py-4">

                                    @if($attendance->check_out)

                                        <span class="font-medium text-slate-800">

                                            {{ $attendance->check_out->format('H:i') }}

                                        </span>

                                    @else

                                        <span class="text-slate-400">
                                            Belum pulang
                                        </span>

                                    @endif

                                </td>



                                {{-- TOTAL KERJA --}}

                                <td class="px-5 py-4 text-slate-600">

                                    {{ $formatWorkDuration($attendance->work_minutes) }}

                                </td>



                                {{-- STATUS --}}

                                <td class="px-5 py-4">

                                    @if($attendance->status === 'terlambat')

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">

                                            Terlambat

                                        </span>

                                    @elseif(in_array($attendance->status, ['hadir', 'present']))

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">

                                            Hadir

                                        </span>

                                    @elseif(in_array($attendance->status, ['alpha', 'tidak_hadir']))

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">

                                            Tidak Hadir

                                        </span>

                                    @else

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">

                                            {{ ucfirst($attendance->status ?? '-') }}

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>



            {{-- =================================================
                 MOBILE
            ================================================== --}}

            <div class="md:hidden divide-y divide-slate-100">

                @foreach($attendances as $attendance)

                    <div class="p-5">


                        {{-- HEADER CARD --}}

                        <div class="flex items-start justify-between gap-3 mb-4">

                            <div>

                                <p class="font-semibold text-slate-800">

                                    {{ $attendance->attendance_date?->format('d M Y') ?? '-' }}

                                </p>

                                <p class="text-xs text-slate-400 mt-1">

                                    {{ $attendance->shift?->name ?? 'Shift -' }}

                                </p>

                            </div>


                            {{-- STATUS --}}

                            @if($attendance->status === 'terlambat')

                                <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">

                                    Terlambat

                                </span>

                            @elseif(in_array($attendance->status, ['hadir', 'present']))

                                <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">

                                    Hadir

                                </span>

                            @elseif(in_array($attendance->status, ['alpha', 'tidak_hadir']))

                                <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">

                                    Tidak Hadir

                                </span>

                            @else

                                <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">

                                    {{ ucfirst($attendance->status ?? '-') }}

                                </span>

                            @endif

                        </div>



                        {{-- JAM --}}

                        <div class="grid grid-cols-2 gap-3">


                            <div class="bg-slate-50 rounded-xl p-3">

                                <p class="text-xs text-slate-400">
                                    Jam Masuk
                                </p>

                                <p class="mt-1 font-semibold text-slate-800">

                                    {{ $attendance->check_in?->format('H:i') ?? '-' }}

                                </p>

                            </div>


                            <div class="bg-slate-50 rounded-xl p-3">

                                <p class="text-xs text-slate-400">
                                    Jam Pulang
                                </p>

                                <p class="mt-1 font-semibold text-slate-800">

                                    {{ $attendance->check_out?->format('H:i') ?? 'Belum pulang' }}

                                </p>

                            </div>

                        </div>



                        {{-- TOTAL KERJA --}}

                        <div class="mt-3 flex items-center justify-between">

                            <span class="text-sm text-slate-500">
                                Total kerja
                            </span>

                            <span class="font-semibold text-slate-800">

                                {{ $formatWorkDuration($attendance->work_minutes) }}

                            </span>

                        </div>



                        {{-- TERLAMBAT --}}

                        @if(($attendance->late_minutes ?? 0) > 0)

                            <div class="mt-2 flex items-center justify-between">

                                <span class="text-sm text-slate-500">
                                    Keterlambatan
                                </span>

                                <span class="text-sm font-medium text-amber-600">

                                    {{ $attendance->late_minutes }} menit

                                </span>

                            </div>

                        @endif



                        {{-- LEMBUR --}}

                        @if(($attendance->overtime_minutes ?? 0) > 0)

                            <div class="mt-2 flex items-center justify-between">

                                <span class="text-sm text-slate-500">
                                    Lembur
                                </span>

                                <span class="text-sm font-medium text-blue-600">

                                    {{ $attendance->overtime_minutes }} menit

                                </span>

                            </div>

                        @endif

                    </div>

                @endforeach

            </div>


        @else


            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="px-6 py-16 text-center">

                <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center">

                    <svg
                        class="w-7 h-7 text-slate-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M8 7V3m8 4V3M5 11h14M5 19h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2V5z"
                        />

                    </svg>

                </div>


                <h3 class="mt-4 font-semibold text-slate-700">

                    Belum ada riwayat absensi

                </h3>


                <p class="mt-1 text-sm text-slate-400">

                    Tidak ada data absensi untuk

                    <span class="font-medium">

                        {{ $displayMonth }}

                    </span>.

                </p>

            </div>

        @endif

    </div>

</div>

@endsection
