@extends('layouts.admin')

@section('title', 'Rekap Kehadiran')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Rekap Kehadiran
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Ringkasan kehadiran karyawan berdasarkan periode.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="{{ route('admin.reports.attendance.recap.excel', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-emerald-600 text-white text-sm font-semibold
                       hover:bg-emerald-700 transition"
            >
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                Excel
            </a>

            <a
                href="{{ route('admin.reports.attendance.recap.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-rose-600 text-white text-sm font-semibold
                       hover:bg-rose-700 transition"
            >
                <i data-lucide="file-text" class="w-4 h-4"></i>
                PDF
            </a>

        </div>
    </div>


    {{-- FILTER --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">

        <form
            method="GET"
            action="{{ route('admin.reports.attendance.recap') }}"
            class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4"
        >

            {{-- TANGGAL MULAI --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
                >
            </div>


            {{-- TANGGAL AKHIR --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
                >
            </div>


            {{-- DEPARTEMEN --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Departemen
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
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
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Karyawan
                </label>

                <select
                    name="employee_id"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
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


            {{-- BUTTON --}}
            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center
                           gap-2 px-4 py-2.5 rounded-xl
                           bg-blue-600 text-white text-sm font-semibold
                           hover:bg-blue-700 transition"
                >
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    Tampilkan
                </button>

            </div>

        </form>

    </div>


    {{-- INFO PERIODE --}}
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4">

        <div class="flex items-start gap-3">

            <div class="p-2 bg-blue-100 rounded-xl text-blue-600">
                <i data-lucide="calendar-days" class="w-5 h-5"></i>
            </div>

            <div>

                <p class="font-semibold text-blue-900">
                    Periode Rekap
                </p>

                <p class="text-sm text-blue-700 mt-1">
                    {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
                    -
                    {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
                </p>

            </div>

        </div>

    </div>


    {{-- SUMMARY --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">

        {{-- KARYAWAN --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Karyawan
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ $summary['employees'] }}
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>

            </div>

        </div>


        {{-- HADIR --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Hadir
                    </p>

                    <p class="text-2xl font-bold text-emerald-600 mt-1">
                        {{ $summary['hadir'] }}
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="circle-check" class="w-5 h-5"></i>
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

                    <p class="text-2xl font-bold text-amber-600 mt-1">
                        {{ $summary['terlambat'] }}
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-amber-50 text-amber-600">
                    <i data-lucide="clock-3" class="w-5 h-5"></i>
                </div>

            </div>

        </div>


        {{-- IZIN --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Izin
                    </p>

                    <p class="text-2xl font-bold text-indigo-600 mt-1">
                        {{ $summary['izin'] }}
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-indigo-50 text-indigo-600">
                    <i data-lucide="file-check-2" class="w-5 h-5"></i>
                </div>

            </div>

        </div>


        {{-- TOTAL TERLAMBAT --}}
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Total Waktu Terlambat
                    </p>

                    <p class="text-xl font-bold text-rose-600 mt-1">

                        @php
                            $lateHours = intdiv(
                                $summary['late_minutes'],
                                60
                            );

                            $lateRemaining = $summary['late_minutes'] % 60;
                        @endphp

                        @if($lateHours > 0)
                            {{ $lateHours }} jam
                            @if($lateRemaining > 0)
                                {{ $lateRemaining }} menit
                            @endif
                        @else
                            {{ $lateRemaining }} menit
                        @endif

                    </p>
                </div>

                <div class="p-3 rounded-xl bg-rose-50 text-rose-600">
                    <i data-lucide="timer" class="w-5 h-5"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- REKAP TABLE --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200">

            <div class="flex items-center justify-between">

                <div>
                    <h2 class="font-bold text-slate-900">
                        Rekap Kehadiran Karyawan
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Ringkasan berdasarkan data absensi yang tersimpan.
                    </p>
                </div>

                <div class="text-sm text-slate-500">
                    {{ $recaps->count() }} karyawan
                </div>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-[1300px] w-full text-sm">

                <thead class="bg-slate-50 border-b border-slate-200">

                    <tr>

                        <th class="px-4 py-3 text-left font-semibold text-slate-600">
                            No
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

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Total Hari
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-emerald-600">
                            Hadir
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-amber-600">
                            Terlambat
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-indigo-600">
                            Izin
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-sky-600">
                            Sakit
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-purple-600">
                            Cuti
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-rose-600">
                            Alpha
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Total Terlambat
                        </th>

                        <th class="px-4 py-3 text-center font-semibold text-slate-600">
                            Lembur Disetujui
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($recaps as $index => $row)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-4 py-3 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $row->nik }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-slate-900">
                                {{ $row->name }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $row->department }}
                            </td>

                            <td class="px-4 py-3 text-center font-semibold">
                                {{ $row->total_days }}
                            </td>

                            <td class="px-4 py-3 text-center">

                                <span class="inline-flex min-w-8 justify-center
                                             px-2 py-1 rounded-lg
                                             bg-emerald-50 text-emerald-700 font-semibold">
                                    {{ $row->hadir }}
                                </span>

                            </td>

                            <td class="px-4 py-3 text-center">

                                <span class="inline-flex min-w-8 justify-center
                                             px-2 py-1 rounded-lg
                                             bg-amber-50 text-amber-700 font-semibold">
                                    {{ $row->terlambat }}
                                </span>

                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $row->izin }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $row->sakit }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $row->cuti }}
                            </td>

                            <td class="px-4 py-3 text-center">

                                <span class="inline-flex min-w-8 justify-center
                                             px-2 py-1 rounded-lg
                                             bg-rose-50 text-rose-700 font-semibold">
                                    {{ $row->alpha }}
                                </span>

                            </td>

                            <td class="px-4 py-3 text-center">

                                @php
                                    $hours = intdiv(
                                        $row->late_minutes,
                                        60
                                    );

                                    $minutes = $row->late_minutes % 60;
                                @endphp

                                @if($row->late_minutes > 0)

                                    @if($hours > 0)
                                        {{ $hours }} jam
                                    @endif

                                    @if($minutes > 0)
                                        {{ $minutes }} menit
                                    @endif

                                @else
                                    -
                                @endif

                            </td>

                            <td class="px-4 py-3 text-center">

                                @php
                                    $otHours = intdiv(
                                        $row->overtime_minutes,
                                        60
                                    );

                                    $otMinutes = $row->overtime_minutes % 60;
                                @endphp

                                @if($row->overtime_minutes > 0)

                                    @if($otHours > 0)
                                        {{ $otHours }} jam
                                    @endif

                                    @if($otMinutes > 0)
                                        {{ $otMinutes }} menit
                                    @endif

                                @else
                                    -
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="13"
                                class="px-6 py-12 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <div class="p-4 bg-slate-100 rounded-full">
                                        <i
                                            data-lucide="clipboard-x"
                                            class="w-8 h-8 text-slate-400"
                                        ></i>
                                    </div>

                                    <h3 class="mt-4 font-semibold text-slate-800">
                                        Belum ada data
                                    </h3>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Tidak ada karyawan yang sesuai dengan filter.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>


                @if($recaps->count())

                    <tfoot class="bg-slate-50 border-t border-slate-200">

                        <tr>

                            <td
                                colspan="4"
                                class="px-4 py-3 text-right font-bold text-slate-700"
                            >
                                TOTAL
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                {{ $summary['total_days'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold text-emerald-600">
                                {{ $summary['hadir'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold text-amber-600">
                                {{ $summary['terlambat'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                {{ $summary['izin'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                {{ $summary['sakit'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                {{ $summary['cuti'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold text-rose-600">
                                {{ $summary['alpha'] }}
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                @php
                                    $h = intdiv(
                                        $summary['late_minutes'],
                                        60
                                    );

                                    $m = $summary['late_minutes'] % 60;
                                @endphp

                                @if($h > 0)
                                    {{ $h }} jam
                                @endif

                                @if($m > 0)
                                    {{ $m }} menit
                                @endif

                                @if($summary['late_minutes'] <= 0)
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center font-bold">
                                @php
                                    $h = intdiv(
                                        $summary['overtime_minutes'],
                                        60
                                    );

                                    $m = $summary['overtime_minutes'] % 60;
                                @endphp

                                @if($h > 0)
                                    {{ $h }} jam
                                @endif

                                @if($m > 0)
                                    {{ $m }} menit
                                @endif

                                @if($summary['overtime_minutes'] <= 0)
                                    -
                                @endif
                            </td>

                        </tr>

                    </tfoot>

                @endif

            </table>

        </div>

    </div>

</div>

@endsection
