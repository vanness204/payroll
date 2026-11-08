@extends('layouts.employee')

@section('title', 'Jadwal Saya')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Jadwal Saya
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Lihat jadwal kerja yang telah ditentukan oleh perusahaan.
            </p>
        </div>

    </div>


    {{-- =========================================================
         EMPLOYEE TIDAK DITEMUKAN
    ========================================================== --}}
    @if(!$employee)

        <div class="rounded-2xl border border-red-200 bg-red-50 p-6">
            <div class="flex items-start gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                    !
                </div>

                <div>
                    <h3 class="font-semibold text-red-800">
                        Data karyawan belum terhubung
                    </h3>

                    <p class="mt-1 text-sm text-red-700">
                        Akun login Anda belum terhubung dengan data karyawan.
                        Silakan hubungi administrator.
                    </p>
                </div>

            </div>
        </div>

    @else


        {{-- =====================================================
             IDENTITAS KARYAWAN
        ====================================================== --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-xl font-bold text-indigo-600">
                    {{ strtoupper(substr($employee->name ?? 'K', 0, 1)) }}
                </div>

                <div class="min-w-0">

                    <h2 class="text-lg font-bold text-slate-800">
                        {{ $employee->name }}
                    </h2>

                    <p class="text-sm text-slate-500">
                        NIK: {{ $employee->nik ?? '-' }}
                    </p>

                    <p class="text-sm text-slate-500">
                        Departemen:
                        {{ $employee->departmentRelation->name ?? '-' }}
                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             JADWAL HARI INI
        ====================================================== --}}
        <div>

            <div class="mb-3 flex items-center gap-2">
                <div class="h-8 w-1 rounded-full bg-indigo-600"></div>

                <h2 class="text-lg font-bold text-slate-800">
                    Jadwal Hari Ini
                </h2>
            </div>


            @if($todaySchedule)

                @php
                    $todayShift = $todaySchedule->shift;
                @endphp

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                        {{-- STATUS --}}
                        <div class="flex items-center gap-4">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl
                                {{ $todaySchedule->status === 'off'
                                    ? 'bg-slate-100 text-slate-500'
                                    : 'bg-indigo-100 text-indigo-600' }}">

                                @if($todaySchedule->status === 'off')
                                    <span class="text-xl">—</span>
                                @else
                                    <span class="text-xl">✓</span>
                                @endif

                            </div>

                            <div>

                                <p class="text-sm text-slate-500">
                                    {{ now()->translatedFormat('l, d F Y') }}
                                </p>

                                @if($todaySchedule->status === 'off')

                                    <h3 class="text-xl font-bold text-slate-700">
                                        HARI LIBUR
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        Anda tidak memiliki jadwal kerja hari ini.
                                    </p>

                                @else

                                    <h3 class="text-xl font-bold text-slate-800">
                                        {{ $todayShift->name ?? $todayShift->code ?? 'Shift Kerja' }}
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        {{ $todayShift->code ?? '-' }}
                                    </p>

                                @endif

                            </div>

                        </div>


                        {{-- JAM --}}
                        @if($todaySchedule->status !== 'off' && $todayShift)

                            <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center">

                                <div class="rounded-xl bg-slate-50 px-5 py-3 text-center">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                        Masuk
                                    </p>

                                    <p class="mt-1 text-lg font-bold text-slate-800">
                                        {{ $todayShift->start_time
                                            ? \Carbon\Carbon::parse($todayShift->start_time)->format('H:i')
                                            : '-' }}
                                    </p>
                                </div>

                                <div class="rounded-xl bg-slate-50 px-5 py-3 text-center">
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                        Pulang
                                    </p>

                                    <p class="mt-1 text-lg font-bold text-slate-800">
                                        {{ $todayShift->end_time
                                            ? \Carbon\Carbon::parse($todayShift->end_time)->format('H:i')
                                            : '-' }}
                                    </p>
                                </div>

                            </div>

                        @endif

                    </div>


                    {{-- BREAK --}}
                    @if(
                        $todaySchedule->status !== 'off'
                        && $todayShift
                        && $todayShift->break_start
                        && $todayShift->break_end
                    )

                        <div class="mt-5 border-t border-slate-100 pt-4">

                            <div class="flex items-center gap-2 text-sm text-slate-500">

                                <span class="font-medium text-slate-700">
                                    Waktu istirahat:
                                </span>

                                <span>
                                    {{ \Carbon\Carbon::parse($todayShift->break_start)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($todayShift->break_end)->format('H:i') }}
                                </span>

                            </div>

                        </div>

                    @endif

                </div>

            @else

                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                            !
                        </div>

                        <div>
                            <h3 class="font-semibold text-amber-800">
                                Belum Ada Jadwal
                            </h3>

                            <p class="mt-1 text-sm text-amber-700">
                                Belum ada jadwal kerja yang ditentukan untuk hari ini.
                            </p>
                        </div>

                    </div>

                </div>

            @endif

        </div>


        {{-- =====================================================
             MINGGU INI
        ====================================================== --}}
        <div>

            <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                <div class="flex items-center gap-2">

                    <div class="h-8 w-1 rounded-full bg-indigo-600"></div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Jadwal Minggu Ini
                        </h2>

                        <p class="text-sm text-slate-500">
                            {{ $startDate->translatedFormat('d F Y') }}
                            -
                            {{ $endDate->translatedFormat('d F Y') }}
                        </p>
                    </div>

                </div>


                {{-- NAVIGASI MINGGU --}}
                <div class="flex items-center gap-2">

                    <a
                        href="{{ route('employee.schedule', [
                            'start_date' => $startDate->copy()->subWeek()->format('Y-m-d')
                        ]) }}"
                        class="flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                    >
                        ←
                        <span class="ml-2 hidden sm:inline">
                            Sebelumnya
                        </span>
                    </a>


                    <a
                        href="{{ route('employee.schedule', [
                            'start_date' => now()->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d')
                        ]) }}"
                        class="flex h-10 items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 px-4 text-sm font-semibold text-indigo-600 transition hover:bg-indigo-100"
                    >
                        Minggu Ini
                    </a>


                    <a
                        href="{{ route('employee.schedule', [
                            'start_date' => $startDate->copy()->addWeek()->format('Y-m-d')
                        ]) }}"
                        class="flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
                    >
                        <span class="mr-2 hidden sm:inline">
                            Berikutnya
                        </span>
                        →
                    </a>

                </div>

            </div>


            {{-- DESKTOP --}}
            <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:block">

                <div class="grid grid-cols-7 border-b border-slate-200">

                    @foreach($dates as $date)

                        @php
                            $schedule = $schedules->get(
                                $date->format('Y-m-d')
                            );

                            $isToday = $date->isToday();
                        @endphp

                        <div class="
                            min-h-[230px]
                            border-r border-slate-200
                            p-4
                            last:border-r-0
                            {{ $isToday ? 'bg-indigo-50/60' : 'bg-white' }}
                        ">

                            {{-- DATE --}}
                            <div class="mb-4">

                                <p class="text-xs font-semibold uppercase tracking-wide
                                    {{ $isToday ? 'text-indigo-600' : 'text-slate-400' }}">
                                    {{ $date->translatedFormat('D') }}
                                </p>

                                <p class="mt-1 text-2xl font-bold
                                    {{ $isToday ? 'text-indigo-700' : 'text-slate-800' }}">
                                    {{ $date->format('d') }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    {{ $date->translatedFormat('M Y') }}
                                </p>

                            </div>


                            @if($schedule)

                                @if($schedule->status === 'off')

                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">

                                        <div class="mb-2 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-200 text-slate-500">
                                            —
                                        </div>

                                        <p class="font-bold text-slate-600">
                                            LIBUR
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Hari libur
                                        </p>

                                    </div>

                                @elseif($schedule->shift)

                                    <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4">

                                        <p class="text-xs font-semibold uppercase text-indigo-500">
                                            SHIFT
                                        </p>

                                        <p class="mt-1 font-bold text-indigo-800">
                                            {{ $schedule->shift->name ?? $schedule->shift->code ?? 'Shift' }}
                                        </p>

                                        <div class="mt-3 space-y-1 text-sm text-indigo-700">

                                            <div class="flex items-center justify-between">
                                                <span>Masuk</span>
                                                <strong>
                                                    {{ $schedule->shift->start_time
                                                        ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i')
                                                        : '-' }}
                                                </strong>
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <span>Pulang</span>
                                                <strong>
                                                    {{ $schedule->shift->end_time
                                                        ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i')
                                                        : '-' }}
                                                </strong>
                                            </div>

                                        </div>

                                    </div>

                                @else

                                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">

                                        <p class="font-semibold text-amber-700">
                                            BELUM DIATUR
                                        </p>

                                    </div>

                                @endif

                            @else

                                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4">

                                    <p class="text-sm font-medium text-slate-400">
                                        Belum ada jadwal
                                    </p>

                                </div>

                            @endif

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- MOBILE --}}
            <div class="space-y-3 lg:hidden">

                @foreach($dates as $date)

                    @php
                        $schedule = $schedules->get(
                            $date->format('Y-m-d')
                        );

                        $isToday = $date->isToday();
                    @endphp

                    <div class="
                        rounded-2xl
                        border
                        p-4
                        shadow-sm
                        {{ $isToday
                            ? 'border-indigo-200 bg-indigo-50/50'
                            : 'border-slate-200 bg-white' }}
                    ">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="
                                    flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl
                                    {{ $isToday
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-slate-100 text-slate-700' }}
                                ">

                                    <span class="text-[10px] font-semibold uppercase">
                                        {{ $date->translatedFormat('D') }}
                                    </span>

                                    <span class="text-lg font-bold">
                                        {{ $date->format('d') }}
                                    </span>

                                </div>


                                <div>

                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ $date->translatedFormat('l') }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        {{ $date->translatedFormat('d F Y') }}
                                    </p>

                                </div>

                            </div>


                            @if($isToday)

                                <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                    HARI INI
                                </span>

                            @endif

                        </div>


                        <div class="mt-4 border-t border-slate-100 pt-4">

                            @if(!$schedule)

                                <span class="text-sm text-slate-400">
                                    Belum ada jadwal
                                </span>

                            @elseif($schedule->status === 'off')

                                <div class="flex items-center justify-between">

                                    <div>
                                        <p class="font-bold text-slate-600">
                                            HARI LIBUR
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            Tidak ada jadwal kerja
                                        </p>
                                    </div>

                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        OFF
                                    </span>

                                </div>

                            @elseif($schedule->shift)

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                    <div>

                                        <p class="font-bold text-indigo-800">
                                            {{ $schedule->shift->name ?? $schedule->shift->code ?? 'Shift Kerja' }}
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            {{ $schedule->shift->code ?? '-' }}
                                        </p>

                                    </div>


                                    <div class="flex gap-2">

                                        <div class="rounded-lg bg-slate-50 px-3 py-2 text-center">

                                            <p class="text-[10px] uppercase text-slate-400">
                                                Masuk
                                            </p>

                                            <p class="font-bold text-slate-700">
                                                {{ $schedule->shift->start_time
                                                    ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i')
                                                    : '-' }}
                                            </p>

                                        </div>


                                        <div class="rounded-lg bg-slate-50 px-3 py-2 text-center">

                                            <p class="text-[10px] uppercase text-slate-400">
                                                Pulang
                                            </p>

                                            <p class="font-bold text-slate-700">
                                                {{ $schedule->shift->end_time
                                                    ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i')
                                                    : '-' }}
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- =====================================================
             RIWAYAT JADWAL
        ====================================================== --}}
        <div>

            <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

                <div>

                    <div class="flex items-center gap-2">

                        <div class="h-8 w-1 rounded-full bg-indigo-600"></div>

                        <h2 class="text-lg font-bold text-slate-800">
                            Riwayat Jadwal
                        </h2>

                    </div>

                    <p class="mt-1 text-sm text-slate-500">
                        Jadwal kerja berdasarkan bulan.
                    </p>

                </div>


                <form
                    method="GET"
                    action="{{ route('employee.schedule') }}"
                    class="flex items-center gap-2"
                >

                    <label class="text-sm font-medium text-slate-600">
                        Bulan
                    </label>

                    <input
                        type="month"
                        name="month"
                        value="{{ $selectedMonth }}"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    >

                </form>

            </div>


            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                @if($monthSchedules->count())

                    {{-- DESKTOP TABLE --}}
                    <div class="hidden overflow-x-auto md:block">

                        <table class="w-full text-left text-sm">

                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">

                                <tr>

                                    <th class="px-5 py-4">
                                        Tanggal
                                    </th>

                                    <th class="px-5 py-4">
                                        Hari
                                    </th>

                                    <th class="px-5 py-4">
                                        Shift
                                    </th>

                                    <th class="px-5 py-4">
                                        Jam Kerja
                                    </th>

                                    <th class="px-5 py-4">
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-slate-100">

                                @foreach($monthSchedules as $schedule)

                                    <tr class="hover:bg-slate-50">

                                        <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                            {{ $schedule->schedule_date ? \Carbon\Carbon::parse($schedule->schedule_date)->format('d-m-Y') : '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                            {{ $schedule->schedule_date ? \Carbon\Carbon::parse($schedule->schedule_date)->translatedFormat('l') : '-' }}
                                        </td>

                                        <td class="px-5 py-4">

                                            @if($schedule->status === 'off')

                                                <span class="font-medium text-slate-500">
                                                    —
                                                </span>

                                            @elseif($schedule->shift)

                                                <div>
                                                    <p class="font-semibold text-slate-700">
                                                        {{ $schedule->shift->name ?? $schedule->shift->code ?? 'Shift' }}
                                                    </p>

                                                    <p class="text-xs text-slate-400">
                                                        {{ $schedule->shift->code ?? '-' }}
                                                    </p>
                                                </div>

                                            @else

                                                <span class="text-slate-400">
                                                    Belum diatur
                                                </span>

                                            @endif

                                        </td>


                                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">

                                            @if(
                                                $schedule->status !== 'off'
                                                && $schedule->shift
                                            )

                                                {{ $schedule->shift->start_time
                                                    ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i')
                                                    : '-' }}

                                                -

                                                {{ $schedule->shift->end_time
                                                    ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i')
                                                    : '-' }}

                                            @else

                                                —

                                            @endif

                                        </td>


                                        <td class="px-5 py-4">

                                            @if($schedule->status === 'off')

                                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                    HARI LIBUR
                                                </span>

                                            @elseif($schedule->shift)

                                                <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                                    DIJADWALKAN
                                                </span>

                                            @else

                                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                                    BELUM DIATUR
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- MOBILE LIST --}}
                    <div class="divide-y divide-slate-100 md:hidden">

                        @foreach($monthSchedules as $schedule)

                            <div class="p-4">

                                <div class="flex items-start justify-between gap-3">

                                    <div>

                                        <p class="font-bold text-slate-800">
                                            {{ $schedule->date ? $schedule->date->translatedFormat('l') : '-' }}
                                        </p>

                                        <p class="text-sm text-slate-400">
                                            {{ $schedule->date ? $schedule->date->format('d-m-Y') : '-' }}
                                        </p>

                                    </div>


                                    @if($schedule->status === 'off')

                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            OFF
                                        </span>

                                    @else

                                        <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                            KERJA
                                        </span>

                                    @endif

                                </div>


                                @if($schedule->status === 'off')

                                    <p class="mt-3 text-sm text-slate-500">
                                        Hari libur
                                    </p>

                                @elseif($schedule->shift)

                                    <div class="mt-3 rounded-xl bg-slate-50 p-3">

                                        <p class="font-semibold text-slate-700">
                                            {{ $schedule->shift->name ?? $schedule->shift->code ?? 'Shift Kerja' }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $schedule->shift->start_time
                                                ? \Carbon\Carbon::parse($schedule->shift->start_time)->format('H:i')
                                                : '-' }}

                                            -

                                            {{ $schedule->shift->end_time
                                                ? \Carbon\Carbon::parse($schedule->shift->end_time)->format('H:i')
                                                : '-' }}
                                        </p>

                                    </div>

                                @else

                                    <p class="mt-3 text-sm text-slate-400">
                                        Jadwal belum diatur.
                                    </p>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="p-8 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            —
                        </div>

                        <h3 class="mt-4 font-semibold text-slate-700">
                            Belum Ada Riwayat Jadwal
                        </h3>

                        <p class="mt-1 text-sm text-slate-400">
                            Belum ada jadwal kerja untuk bulan
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->translatedFormat('F Y') }}.
                        </p>

                    </div>

                @endif

            </div>

        </div>


    @endif

</div>

@endsection
