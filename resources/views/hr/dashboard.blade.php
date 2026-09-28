@extends('layouts.admin')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | ROUTE HR
    |--------------------------------------------------------------------------
    | Karyawan sudah memiliki route khusus HR.
    |
    | Untuk modul lain, sementara gunakan route admin jika
    | route HR belum dibuat.
    |
    */

    $employeeRoute = Route::has('hr.employees.index')
        ? 'hr.employees.index'
        : 'admin.employees.index';

    $attendanceRoute = Route::has('hr.attendance.index')
        ? 'hr.attendance.index'
        : 'admin.attendance.index';

    $leaveRoute = Route::has('hr.leave.index')
        ? 'hr.leave.index'
        : 'admin.leave.index';

    $payrollRoute = Route::has('hr.payroll.index')
        ? 'hr.payroll.index'
        : 'admin.payroll.index';

@endphp


<div class="space-y-6">


    {{-- ================================================================== --}}
    {{-- HEADER --}}
    {{-- ================================================================== --}}

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Dashboard HR
            </h1>

            <p class="text-sm text-slate-500">
                Ringkasan administrasi dan kondisi sumber daya manusia
                perusahaan.
            </p>

        </div>


        <div class="text-sm text-slate-500">

            {{ $today->translatedFormat('l, d F Y') }}

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- STATISTIK UTAMA --}}
    {{-- ================================================================== --}}

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">


        {{-- TOTAL KARYAWAN --}}

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Karyawan
                    </p>

                    <p class="mt-2 text-3xl font-bold text-slate-800">
                        {{ number_format($totalEmployees) }}
                    </p>

                </div>


                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600"
                >

                    <i
                        data-lucide="users"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>

        </div>



        {{-- KARYAWAN AKTIF --}}

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Aktif
                    </p>

                    <p class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ number_format($activeEmployees) }}
                    </p>

                </div>


                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"
                >

                    <i
                        data-lucide="user-check"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>

        </div>



        {{-- DEPARTEMEN --}}

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Departemen
                    </p>

                    <p class="mt-2 text-3xl font-bold text-blue-600">
                        {{ number_format($totalDepartments) }}
                    </p>

                </div>


                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600"
                >

                    <i
                        data-lucide="building-2"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>

        </div>



        {{-- PENDING CUTI --}}

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Pengajuan Cuti
                    </p>

                    <p class="mt-2 text-3xl font-bold text-amber-600">
                        {{ number_format($pendingLeaveCount) }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Menunggu persetujuan
                    </p>

                </div>


                <div
                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600"
                >

                    <i
                        data-lucide="calendar-clock"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- ABSENSI HARI INI --}}
    {{-- ================================================================== --}}

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">


        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <p class="text-sm text-slate-500">
                Terjadwal
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-800">
                {{ $totalScheduledToday }}
            </p>

        </div>


        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <p class="text-sm text-slate-500">
                Hadir
            </p>

            <p class="mt-2 text-2xl font-bold text-emerald-600">
                {{ $presentToday }}
            </p>

        </div>


        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <p class="text-sm text-slate-500">
                Terlambat
            </p>

            <p class="mt-2 text-2xl font-bold text-amber-600">
                {{ $lateToday }}
            </p>

        </div>


        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <p class="text-sm text-slate-500">
                Izin / Sakit
            </p>

            <p class="mt-2 text-2xl font-bold text-blue-600">
                {{ $izinToday + $sakitToday }}
            </p>

        </div>


        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">

            <p class="text-sm text-slate-500">
                Belum Absen
            </p>

            <p class="mt-2 text-2xl font-bold text-red-600">
                {{ $notYetAttendanceToday }}
            </p>

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- KEHADIRAN --}}
    {{-- ================================================================== --}}

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-slate-800">
                    Kehadiran Hari Ini
                </h2>

                <p class="text-sm text-slate-500">
                    Persentase karyawan terjadwal yang sudah hadir.
                </p>

            </div>


            <span class="text-2xl font-bold text-indigo-600">
                {{ $attendancePercentage }}%
            </span>

        </div>


        <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">

            <div
                class="h-full rounded-full bg-indigo-500 transition-all"
                style="width: {{ min(100, max(0, $attendancePercentage)) }}%"
            ></div>

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- GRID --}}
    {{-- ================================================================== --}}

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">


        {{-- ================================================================== --}}
        {{-- DEPARTEMEN --}}
        {{-- ================================================================== --}}

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

            <div class="border-b border-slate-100 p-5">

                <h2 class="font-semibold text-slate-800">
                    Karyawan per Departemen
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Ringkasan kondisi karyawan berdasarkan departemen.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">

                        <tr>

                            <th class="px-5 py-3">
                                Departemen
                            </th>

                            <th class="px-5 py-3 text-center">
                                Total
                            </th>

                            <th class="px-5 py-3 text-center">
                                Aktif
                            </th>

                            <th class="px-5 py-3 text-center">
                                Nonaktif
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($departmentSummary as $department)

                            <tr class="hover:bg-slate-50">

                                <td class="px-5 py-3 font-medium text-slate-700">
                                    {{ $department->name }}
                                </td>

                                <td class="px-5 py-3 text-center text-slate-600">
                                    {{ $department->total }}
                                </td>

                                <td class="px-5 py-3 text-center font-medium text-emerald-600">
                                    {{ $department->active }}
                                </td>

                                <td class="px-5 py-3 text-center text-red-500">
                                    {{ $department->inactive }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="px-5 py-8 text-center text-slate-400"
                                >
                                    Belum ada data departemen.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        {{-- ================================================================== --}}
        {{-- PENDING CUTI --}}
        {{-- ================================================================== --}}

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

            <div
                class="flex items-center justify-between border-b border-slate-100 p-5"
            >

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Pengajuan Cuti
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pengajuan yang masih menunggu proses.
                    </p>

                </div>


                @if(Route::has($leaveRoute))

                    <a
                        href="{{ route($leaveRoute) }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        Lihat semua
                    </a>

                @endif

            </div>


            <div class="divide-y divide-slate-100">

                @forelse($pendingLeaves as $leave)

                    <div class="flex items-center justify-between gap-4 p-4">

                        <div class="min-w-0">

                            <p class="truncate font-medium text-slate-700">
                                {{ $leave->employee?->name ?? 'Karyawan' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $leave->employee?->departmentRelation?->name ?? 'Tanpa departemen' }}
                            </p>

                        </div>


                        <span
                            class="shrink-0 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700"
                        >
                            Menunggu
                        </span>

                    </div>

                @empty

                    <div class="p-8 text-center text-slate-400">
                        Tidak ada pengajuan cuti yang menunggu.
                    </div>

                @endforelse

            </div>

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- KARYAWAN TERBARU --}}
    {{-- ================================================================== --}}

    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

        <div
            class="flex items-center justify-between border-b border-slate-100 p-5"
        >

            <div>

                <h2 class="font-semibold text-slate-800">
                    Karyawan Terbaru
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Data karyawan yang baru ditambahkan.
                </p>

            </div>


            {{-- SUDAH MENGGUNAKAN ROUTE HR --}}

            @if(Route::has($employeeRoute))

                <a
                    href="{{ route($employeeRoute) }}"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                >
                    Kelola Karyawan
                </a>

            @endif

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead
                    class="bg-slate-50 text-left text-xs uppercase text-slate-500"
                >

                    <tr>

                        <th class="px-5 py-3">
                            NIK
                        </th>

                        <th class="px-5 py-3">
                            Nama
                        </th>

                        <th class="px-5 py-3">
                            Departemen
                        </th>

                        <th class="px-5 py-3">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($recentEmployees as $employee)

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-3 text-slate-600">
                                {{ $employee->nik ?? '-' }}
                            </td>


                            <td class="px-5 py-3 font-medium text-slate-700">
                                {{ $employee->name }}
                            </td>


                            <td class="px-5 py-3 text-slate-600">
                                {{ $employee->departmentRelation?->name ?? '-' }}
                            </td>


                            <td class="px-5 py-3">

                                @if($employee->status === 'active')

                                    <span
                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700"
                                    >
                                        Aktif
                                    </span>

                                @else

                                    <span
                                        class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700"
                                    >
                                        {{ ucfirst($employee->status ?? 'Nonaktif') }}
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                class="px-5 py-8 text-center text-slate-400"
                            >
                                Belum ada data karyawan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>



    {{-- ================================================================== --}}
    {{-- QUICK ACTION --}}
    {{-- ================================================================== --}}

    <div>

        <h2 class="mb-3 font-semibold text-slate-800">
            Akses Cepat
        </h2>


        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">


            {{-- KARYAWAN --}}

            @if(Route::has($employeeRoute))

                <a
                    href="{{ route($employeeRoute) }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="users"
                        class="mx-auto h-6 w-6 text-indigo-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Karyawan
                    </span>

                </a>

            @endif



            {{-- ABSENSI --}}

            @if(Route::has($attendanceRoute))

                <a
                    href="{{ route($attendanceRoute) }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="clipboard-check"
                        class="mx-auto h-6 w-6 text-emerald-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Absensi
                    </span>

                </a>

            @endif



            {{-- CUTI --}}

            @if(Route::has($leaveRoute))

                <a
                    href="{{ route($leaveRoute) }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="calendar-days"
                        class="mx-auto h-6 w-6 text-amber-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Cuti
                    </span>

                </a>

            @endif



            {{-- PAYROLL --}}

            @if(Route::has($payrollRoute))

                <a
                    href="{{ route($payrollRoute) }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="wallet-cards"
                        class="mx-auto h-6 w-6 text-blue-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Payroll
                    </span>

                </a>

            @endif

        </div>

    </div>


</div>


{{-- ====================================================================== --}}
{{-- LUCIDE --}}
{{-- ====================================================================== --}}

@push('scripts')

<script>

    document.addEventListener('DOMContentLoaded', function () {

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

    });

</script>

@endpush

@endsection
