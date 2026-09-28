@extends('layouts.admin')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Dashboard Manager / GM
            </h1>

            <p class="text-sm text-slate-500">
                Monitoring kondisi operasional dan sumber daya manusia
                seluruh departemen.
            </p>
        </div>

        <div class="text-sm text-slate-500">
            {{ $today->translatedFormat('l, d F Y') }}
        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i data-lucide="users" class="h-6 w-6"></i>
                </div>

            </div>

        </div>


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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i data-lucide="user-check" class="h-6 w-6"></i>
                </div>

            </div>

        </div>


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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <i data-lucide="building-2" class="h-6 w-6"></i>
                </div>

            </div>

        </div>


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

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i data-lucide="calendar-clock" class="h-6 w-6"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- MONITORING KEHADIRAN --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Monitoring Kehadiran Hari Ini
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Kondisi kehadiran seluruh karyawan yang terjadwal.
                </p>
            </div>

            <div class="text-left sm:text-right">

                <p class="text-3xl font-bold text-indigo-600">
                    {{ $attendancePercentage }}%
                </p>

                <p class="text-xs text-slate-500">
                    Persentase kehadiran
                </p>

            </div>

        </div>


        <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100">

            <div
                class="h-full rounded-full bg-indigo-500 transition-all"
                style="width: {{ min(100, max(0, $attendancePercentage)) }}%"
            ></div>

        </div>


        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-5">

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs text-slate-500">
                    Terjadwal
                </p>

                <p class="mt-1 text-xl font-bold text-slate-800">
                    {{ $totalScheduledToday }}
                </p>
            </div>

            <div class="rounded-xl bg-emerald-50 p-4">
                <p class="text-xs text-emerald-700">
                    Hadir
                </p>

                <p class="mt-1 text-xl font-bold text-emerald-700">
                    {{ $presentToday }}
                </p>
            </div>

            <div class="rounded-xl bg-amber-50 p-4">
                <p class="text-xs text-amber-700">
                    Terlambat
                </p>

                <p class="mt-1 text-xl font-bold text-amber-700">
                    {{ $lateToday }}
                </p>
            </div>

            <div class="rounded-xl bg-blue-50 p-4">
                <p class="text-xs text-blue-700">
                    Izin / Sakit
                </p>

                <p class="mt-1 text-xl font-bold text-blue-700">
                    {{ $izinToday + $sakitToday }}
                </p>
            </div>

            <div class="rounded-xl bg-red-50 p-4">
                <p class="text-xs text-red-700">
                    Belum Absen
                </p>

                <p class="mt-1 text-xl font-bold text-red-700">
                    {{ $notYetAttendanceToday }}
                </p>
            </div>

        </div>

    </div>


    {{-- MONITORING DEPARTEMEN --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

        <div class="border-b border-slate-100 p-5">

            <h2 class="font-semibold text-slate-800">
                Monitoring per Departemen
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Ringkasan jumlah karyawan dan kehadiran hari ini.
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
                            Hadir
                        </th>

                        <th class="px-5 py-3 text-center">
                            Terlambat
                        </th>

                        <th class="px-5 py-3 text-center">
                            Kehadiran
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($departmentSummary as $department)

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $department->name }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-600">
                                {{ $department->total }}
                            </td>

                            <td class="px-5 py-4 text-center text-emerald-600">
                                {{ $department->active }}
                            </td>

                            <td class="px-5 py-4 text-center font-medium text-emerald-600">
                                {{ $department->present }}
                            </td>

                            <td class="px-5 py-4 text-center font-medium text-amber-600">
                                {{ $department->late }}
                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">

                                        <div
                                            class="h-full rounded-full bg-indigo-500"
                                            style="width: {{ min(100, max(0, $department->percentage)) }}%"
                                        ></div>

                                    </div>

                                    <span class="w-12 text-right text-xs font-medium text-slate-600">
                                        {{ $department->percentage }}%
                                    </span>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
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


    {{-- GRID BAWAH --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">


        {{-- KETERLAMBATAN --}}
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Keterlambatan Hari Ini
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Karyawan yang tercatat terlambat.
                    </p>

                </div>

                @if(Route::has('admin.attendance.index'))

                    <a
                        href="{{ route('admin.attendance.index') }}"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
                    >
                        Monitoring
                    </a>

                @endif

            </div>


            <div class="divide-y divide-slate-100">

                @forelse($lateAttendances as $attendance)

                    <div class="flex items-center justify-between gap-4 p-4">

                        <div class="min-w-0">

                            <p class="truncate font-medium text-slate-700">
                                {{ $attendance->employee?->name ?? 'Karyawan' }}
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                {{ $attendance->employee?->departmentRelation?->name ?? 'Tanpa departemen' }}
                            </p>

                        </div>


                        <div class="shrink-0 text-right">

                            <p class="font-semibold text-amber-600">
                                {{ $attendance->late_minutes ?? 0 }} menit
                            </p>

                            @if($attendance->check_in)

                                <p class="text-xs text-slate-400">
                                    {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }}
                                </p>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="p-8 text-center text-slate-400">
                        Tidak ada keterlambatan hari ini.
                    </div>

                @endforelse

            </div>

        </div>


        {{-- PENDING CUTI --}}
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">

                <div>

                    <h2 class="font-semibold text-slate-800">
                        Persetujuan Cuti
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Pengajuan cuti yang membutuhkan perhatian.
                    </p>

                </div>

                @if(Route::has('admin.leave.index'))

                    <a
                        href="{{ route('admin.leave.index') }}"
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

                        <span class="shrink-0 rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                            Menunggu
                        </span>

                    </div>

                @empty

                    <div class="p-8 text-center text-slate-400">
                        Tidak ada pengajuan cuti.
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- QUICK ACTION --}}
    <div>

        <h2 class="mb-3 font-semibold text-slate-800">
            Akses Cepat
        </h2>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

            @if(Route::has('admin.attendance.index'))

                <a
                    href="{{ route('admin.attendance.index') }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="clipboard-check"
                        class="mx-auto h-6 w-6 text-emerald-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Monitoring Absensi
                    </span>

                </a>

            @endif


            @if(Route::has('admin.leave.index'))

                <a
                    href="{{ route('admin.leave.index') }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="calendar-check"
                        class="mx-auto h-6 w-6 text-amber-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Approval Cuti
                    </span>

                </a>

            @endif


            @if(Route::has('admin.overtime.index'))

                <a
                    href="{{ route('admin.overtime.index') }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="clock-3"
                        class="mx-auto h-6 w-6 text-blue-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Approval Lembur
                    </span>

                </a>

            @endif


            @if(Route::has('admin.payroll.index'))

                <a
                    href="{{ route('admin.payroll.index') }}"
                    class="rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md"
                >

                    <i
                        data-lucide="wallet-cards"
                        class="mx-auto h-6 w-6 text-indigo-600"
                    ></i>

                    <span class="mt-2 block text-sm font-medium text-slate-700">
                        Payroll
                    </span>

                </a>

            @endif

        </div>

    </div>

</div>

@endsection
