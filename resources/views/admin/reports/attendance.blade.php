@extends('layouts.admin')

@section('title', 'Laporan Absensi')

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
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Laporan Absensi
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Rekap dan detail kehadiran karyawan berdasarkan periode.
            </p>
        </div>

        {{-- EXPORT BUTTON --}}
        <div class="flex flex-wrap items-center gap-2">

            {{-- EXPORT EXCEL --}}
            <a
                href="{{ route($reportRoute . '.attendance.excel', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700 transition"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <path d="M8 13l2 2 4-4"/>
                </svg>

                Export Excel
            </a>


            {{-- EXPORT PDF --}}
            <a
                href="{{ route($reportRoute . '.attendance.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>

                Export PDF
            </a>

        </div>

    </div>


    {{-- FILTER --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">

        <form
            method="GET"
            action="{{ route($reportRoute . '.attendance') }}"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4"
        >

            {{-- TANGGAL MULAI --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate->format('Y-m-d') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>


            {{-- TANGGAL AKHIR --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate->format('Y-m-d') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>


            {{-- DEPARTEMEN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Departemen
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Departemen
                    </option>

                    @foreach($departments as $department)

                        <option
                            value="{{ $department->id }}"
                            @selected($departmentId == $department->id)
                        >
                            {{ $department->name }}
                        </option>

                    @endforeach
                </select>
            </div>


            {{-- KARYAWAN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Karyawan
                </label>

                <select
                    name="employee_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Karyawan
                    </option>

                    @foreach($employees as $employee)

                        <option
                            value="{{ $employee->id }}"
                            @selected($employeeId == $employee->id)
                        >
                            {{ $employee->name }}
                        </option>

                    @endforeach
                </select>
            </div>


            {{-- SHIFT --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Shift
                </label>

                <select
                    name="shift_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Shift
                    </option>

                    @foreach($shifts as $shift)

                        <option
                            value="{{ $shift->id }}"
                            @selected($shiftId == $shift->id)
                        >
                            {{ $shift->name }}
                        </option>

                    @endforeach
                </select>
            </div>


            {{-- BUTTON --}}
            <div class="lg:col-span-5 flex justify-end gap-2">

                <a
                    href="{{ route($reportRoute . '.attendance') }}"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
                >
                    Reset
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition"
                >
                    Tampilkan Laporan
                </button>

            </div>

        </form>

    </div>


    {{-- REKAP --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">

        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Total
            </p>

            <p class="text-2xl font-bold text-gray-800 mt-1">
                {{ $total }}
            </p>
        </div>


        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Hadir
            </p>

            <p class="text-2xl font-bold text-green-600 mt-1">
                {{ $hadir }}
            </p>
        </div>


        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Terlambat
            </p>

            <p class="text-2xl font-bold text-orange-500 mt-1">
                {{ $terlambat }}
            </p>
        </div>


        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Izin
            </p>

            <p class="text-2xl font-bold text-blue-600 mt-1">
                {{ $izin }}
            </p>
        </div>


        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Cuti
            </p>

            <p class="text-2xl font-bold text-purple-600 mt-1">
                {{ $cuti }}
            </p>
        </div>


        <div class="bg-white rounded-xl border p-4">
            <p class="text-sm text-gray-500">
                Alpha
            </p>

            <p class="text-2xl font-bold text-red-600 mt-1">
                {{ $alpha }}
            </p>
        </div>

    </div>


    {{-- INFORMASI TAMBAHAN --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white rounded-xl border p-4">

            <p class="text-sm text-gray-500">
                Total Keterlambatan
            </p>

            <p class="text-xl font-bold text-gray-800 mt-1">
                {{ intdiv($totalLateMinutes, 60) }} jam
                {{ $totalLateMinutes % 60 }} menit
            </p>

        </div>


        <div class="bg-white rounded-xl border p-4">

            <p class="text-sm text-gray-500">
                Total Lembur Disetujui
            </p>

            <p class="text-xl font-bold text-gray-800 mt-1">
                {{ intdiv($totalOvertimeMinutes, 60) }} jam
                {{ $totalOvertimeMinutes % 60 }} menit
            </p>

        </div>

    </div>


    {{-- TABEL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">

            <div>
                <h2 class="font-semibold text-gray-800">
                    Detail Absensi
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    {{ $startDate->format('d/m/Y') }}
                    -
                    {{ $endDate->format('d/m/Y') }}
                </p>
            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            Tanggal
                        </th>

                        <th class="px-4 py-3 text-left">
                            Karyawan
                        </th>

                        <th class="px-4 py-3 text-left">
                            Departemen
                        </th>

                        <th class="px-4 py-3 text-left">
                            Shift
                        </th>

                        <th class="px-4 py-3 text-left">
                            Jam Masuk
                        </th>

                        <th class="px-4 py-3 text-left">
                            Jam Pulang
                        </th>

                        <th class="px-4 py-3 text-left">
                            Terlambat
                        </th>

                        <th class="px-4 py-3 text-left">
                            Lembur
                        </th>

                        <th class="px-4 py-3 text-left">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($attendances as $attendance)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                            </td>


                            <td class="px-4 py-3">

                                <div class="font-medium text-gray-800">
                                    {{ $attendance->employee->name ?? '-' }}
                                </div>

                            </td>


                            <td class="px-4 py-3">

                                {{ $attendance->employee->departmentRelation->name ?? '-' }}

                            </td>


                            <td class="px-4 py-3">

                                {{ $attendance->shift->name ?? '-' }}

                            </td>


                            <td class="px-4 py-3 whitespace-nowrap">

                                @if($attendance->check_in)
                                    {{ Carbon\Carbon::parse($attendance->check_in)->format('H:i:s') }}
                                @else
                                    -
                                @endif

                            </td>


                            <td class="px-4 py-3 whitespace-nowrap">

                                @if($attendance->check_out)
                                    {{ Carbon\Carbon::parse($attendance->check_out)->format('H:i:s') }}
                                @else
                                    -
                                @endif

                            </td>


                            <td class="px-4 py-3">

                                @php
                                    $late = (int) ($attendance->late_minutes ?? 0);
                                @endphp

                                @if($late > 0)

                                    {{ intdiv($late, 60) > 0 ? intdiv($late, 60) . ' jam ' : '' }}
                                    {{ $late % 60 }} menit

                                @else

                                    -

                                @endif

                            </td>


                            <td class="px-4 py-3">

                                @php
                                    $overtime = (int) ($attendance->approved_overtime_minutes ?? 0);
                                @endphp

                                @if($overtime > 0)

                                    {{ intdiv($overtime, 60) > 0 ? intdiv($overtime, 60) . ' jam ' : '' }}
                                    {{ $overtime % 60 }} menit

                                @else

                                    -

                                @endif

                            </td>


                            <td class="px-4 py-3">

                                @php
                                    $status = strtolower($attendance->status ?? '');
                                @endphp

                                @if($status === 'hadir')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Hadir
                                    </span>

                                @elseif($status === 'terlambat')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                        Terlambat
                                    </span>

                                @elseif($status === 'izin')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        Izin
                                    </span>

                                @elseif($status === 'cuti')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                                        Cuti
                                    </span>

                                @elseif($status === 'sakit')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                        Sakit
                                    </span>

                                @elseif($status === 'alpha')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Alpha
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ ucfirst($attendance->status ?? '-') }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                class="px-4 py-10 text-center text-gray-500"
                            >
                                Tidak ada data absensi pada periode yang dipilih.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
