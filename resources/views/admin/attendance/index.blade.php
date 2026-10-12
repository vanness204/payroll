@extends('layouts.admin')

@section('content')

@php
    if (request()->routeIs('owner.attendance.*')) {
        $attendanceRoutePrefix = 'owner.attendance';
    } elseif (request()->routeIs('manager.attendance.*')) {
        $attendanceRoutePrefix = 'manager.attendance';
    } elseif (request()->routeIs('hr.attendance.*')) {
        $attendanceRoutePrefix = 'hr.attendance';
    } else {
        $attendanceRoutePrefix = 'admin.attendance';
    }
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Absensi
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Monitoring absensi karyawan berdasarkan jadwal kerja harian.
            </p>
        </div>

    </div>


    {{-- FILTER --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">

        <form method="GET"
            action="{{ route($attendanceRoutePrefix . '.index') }}"
            class="grid grid-cols-1 md:grid-cols-4 gap-4"
        >

            {{-- TANGGAL --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Tanggal
                </label>

                <input
                    type="date"
                    name="date"
                    value="{{ $date->format('Y-m-d') }}"
                    class="w-full rounded-lg border-slate-300
                           focus:border-indigo-500
                           focus:ring-indigo-500"
                >
            </div>


            {{-- DEPARTMENT --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Departemen
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-lg border-slate-300
                           focus:border-indigo-500
                           focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Departemen
                    </option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            @selected(
                                (string) $departmentId ===
                                (string) $department->id
                            )
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- SHIFT --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Shift
                </label>

                <select
                    name="shift_id"
                    class="w-full rounded-lg border-slate-300
                           focus:border-indigo-500
                           focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Shift
                    </option>

                    @foreach($shifts as $shift)
                        <option
                            value="{{ $shift->id }}"
                            @selected(
                                (string) $shiftId ===
                                (string) $shift->id
                            )
                        >
                            {{ $shift->code }}
                            -
                            {{ $shift->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- BUTTON --}}
            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center
                           gap-2 px-4 py-2.5
                           rounded-lg bg-indigo-600
                           text-white text-sm font-semibold
                           hover:bg-indigo-700 transition"
                >
                    <i
                        data-lucide="filter"
                        class="w-4 h-4"
                    ></i>

                    Terapkan Filter
                </button>

            </div>

        </form>

    </div>


    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- HADIR --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Hadir
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $hadir }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-emerald-100
                            flex items-center justify-center">

                    <i
                        data-lucide="user-check"
                        class="w-5 h-5 text-emerald-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- TERLAMBAT --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Terlambat
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $terlambat }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-amber-100
                            flex items-center justify-center">

                    <i
                        data-lucide="clock"
                        class="w-5 h-5 text-amber-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- BELUM ABSEN --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Belum Absen
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $belumAbsen }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-rose-100
                            flex items-center justify-center">

                    <i
                        data-lucide="user-x"
                        class="w-5 h-5 text-rose-600"
                    ></i>

                </div>

            </div>

        </div>


        {{-- LEMBUR --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Ada Lembur
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $lembur }}
                    </p>
                </div>

                <div class="w-11 h-11 rounded-xl bg-indigo-100
                            flex items-center justify-center">

                    <i
                        data-lucide="timer"
                        class="w-5 h-5 text-indigo-600"
                    ></i>

                </div>

            </div>

        </div>

    </div>


    {{-- TABLE --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200">

            <div class="flex items-center justify-between">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Data Absensi
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $date->translatedFormat('l, d F Y') }}
                    </p>
                </div>

                <div class="text-sm text-slate-500">
                    {{ $totalWork }} karyawan bekerja
                </div>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-slate-50 border-b border-slate-200">

                    <tr>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Karyawan
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Departemen
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Shift
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Jadwal
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Masuk
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Pulang
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Status
                        </th>

                        <th class="px-5 py-3 text-left font-semibold text-slate-600">
                            Lembur
                        </th>

                        <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                         Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($attendanceRows as $row)

                        @php
                            $employee = $row['employee'];
                            $schedule = $row['schedule'];
                            $attendance = $row['attendance'];
                            $shift = $schedule->shift;
                        @endphp

                        <tr class="hover:bg-slate-50 transition">

                            {{-- KARYAWAN --}}
                            <td class="px-5 py-4">

                                <div class="font-semibold text-slate-800">
                                    {{ $employee->name }}
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    NIK:
                                    {{ $employee->nik ?? '-' }}
                                </div>

                            </td>


                            {{-- DEPARTEMEN --}}
                            <td class="px-5 py-4 text-slate-600">

                                {{ $employee->departmentRelation?->name ?? '-' }}

                            </td>


                            {{-- SHIFT --}}
                            <td class="px-5 py-4">

                                @if($schedule->status === 'off')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-slate-100 text-slate-600">

                                        OFF

                                    </span>

                                @elseif($shift)

                                    <div class="font-semibold text-slate-700">
                                        {{ $shift->code }}
                                    </div>

                                    <div class="text-xs text-slate-500">
                                        {{ substr($shift->start_time, 0, 5) }}
                                        -
                                        {{ substr($shift->end_time, 0, 5) }}
                                    </div>

                                @else

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- JADWAL --}}
                            <td class="px-5 py-4 text-slate-600">

                                @if($schedule->status === 'work')

                                    {{ $shift?->name ?? 'Kerja' }}

                                @else

                                    <span class="text-slate-400">
                                        Hari Libur
                                    </span>

                                @endif

                            </td>


                            {{-- MASUK --}}
                            <td class="px-5 py-4">

                                @if($attendance?->check_in)

                                    <div class="font-semibold text-slate-700">
                                        {{ $attendance->check_in->format('H:i') }}
                                    </div>

                                    @if($attendance->late_minutes > 0)

                                        <div class="text-xs text-amber-600 mt-1">
                                            Terlambat
                                            {{ $attendance->late_minutes }}
                                            menit
                                        </div>

                                    @endif

                                @else

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- PULANG --}}
                            <td class="px-5 py-4">

                                @if($attendance?->check_out)

                                    <div class="font-semibold text-slate-700">
                                        {{ $attendance->check_out->format('H:i') }}
                                    </div>

                                @else

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                @if(!$attendance)

                                    @if($schedule->status === 'off')

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-semibold
                                                     bg-slate-100 text-slate-600">
                                            OFF
                                        </span>

                                    @else

                                        <span class="inline-flex items-center
                                                     px-2.5 py-1 rounded-full
                                                     text-xs font-semibold
                                                     bg-rose-100 text-rose-700">
                                            Belum Absen
                                        </span>

                                    @endif

                                @elseif($attendance->status === 'hadir')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-emerald-100 text-emerald-700">
                                        Hadir
                                    </span>

                                @elseif($attendance->status === 'terlambat')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-amber-100 text-amber-700">
                                        Terlambat
                                    </span>

                                @elseif($attendance->status === 'izin')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-blue-100 text-blue-700">
                                        Izin
                                    </span>

                                @elseif($attendance->status === 'sakit')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-purple-100 text-purple-700">
                                        Sakit
                                    </span>

                                @elseif($attendance->status === 'cuti')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-indigo-100 text-indigo-700">
                                        Cuti
                                    </span>

                                @elseif($attendance->status === 'alfa')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-red-100 text-red-700">
                                        Alfa
                                    </span>

                                @else

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1 rounded-full
                                                 text-xs font-semibold
                                                 bg-slate-100 text-slate-600">
                                        {{ ucfirst($attendance->status) }}
                                    </span>

                                @endif

                            </td>


                            {{-- LEMBUR --}}
                            <td class="px-5 py-4">

                                @if($attendance && $attendance->approved_overtime_minutes > 0)

                                    <div class="font-semibold text-indigo-600">

                                        {{ floor($attendance->approved_overtime_minutes / 60) }}j
                                        {{ $attendance->approved_overtime_minutes % 60 }}m

                                    </div>

                                    <div class="text-xs text-slate-400">
                                        Disetujui
                                    </div>

                                @elseif($attendance && $attendance->overtime_minutes > 0)

                                    <div class="font-semibold text-amber-600">

                                        {{ floor($attendance->overtime_minutes / 60) }}j
                                        {{ $attendance->overtime_minutes % 60 }}m

                                    </div>

                                    <div class="text-xs text-slate-400">
                                        Aktual
                                    </div>

                                @else

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                @endif

                            </td>


                        {{-- AKSI --}}
                        <td class="px-5 py-4">
                            @if(
                                in_array(auth()->user()->role, ['admin', 'hr'], true)
                                && $attendance
                                && $attendance->check_in
                                && in_array($attendance->status, ['hadir', 'terlambat'], true)
                            )
                                <form
                                    method="POST"
                                    action="{{ route('admin.attendance.update-check-in', $attendance->id) }}"
                                    class="flex items-center gap-2"
                                >
                                    @csrf

                                    <input
                                        type="time"
                                        name="check_in"
                                        value="{{ $attendance->check_in->format('H:i') }}"
                                        required
                                        class="w-28 rounded-lg border border-slate-300 px-2 py-2 text-sm"
                                    >

                                    <button
                                        type="submit"
                                        onclick="return confirm('Simpan koreksi jam masuk ini?')"
                                        class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                                    >
                                        Simpan
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                class="px-5 py-12 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <div class="w-14 h-14 rounded-2xl
                                                bg-slate-100
                                                flex items-center justify-center">

                                        <i
                                            data-lucide="calendar-x"
                                            class="w-7 h-7 text-slate-400"
                                        ></i>

                                    </div>

                                    <h3 class="mt-4 font-semibold text-slate-700">
                                        Belum ada jadwal
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Tidak ada karyawan yang memiliki
                                        jadwal pada tanggal ini.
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
