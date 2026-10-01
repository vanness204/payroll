@extends('layouts.admin')

@php
    /*
    |--------------------------------------------------------------------------
    | ROLE & ROUTE PREFIX
    |--------------------------------------------------------------------------
    | Manager -> manager.overtime.*
    | HR      -> hr.overtime.*
    | Admin   -> admin.overtime.*
    |--------------------------------------------------------------------------
    */

    $role = auth()->user()->role ?? 'employee';

    if ($role === 'manager') {
        $overtimeRoutePrefix = 'manager.overtime';
    } elseif ($role === 'hr') {
        $overtimeRoutePrefix = 'hr.overtime';
    } else {
        $overtimeRoutePrefix = 'admin.overtime';
    }
@endphp

@section('title', 'Daftar Lembur')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Daftar Lembur
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola dan proses persetujuan lembur karyawan.
            </p>
        </div>

    </div>


    {{-- =========================================================
        FLASH MESSAGE
    ========================================================== --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif


    {{-- =========================================================
        FILTER
    ========================================================== --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

        <form
            method="GET"
            action="{{ route($overtimeRoutePrefix . '.index') }}"
            class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5"
        >

            {{-- Tanggal Mulai --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                    Dari Tanggal
                </label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>


            {{-- Tanggal Akhir --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                    Sampai Tanggal
                </label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>


            {{-- Departemen --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                    Departemen
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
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


            {{-- Karyawan --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                    Karyawan
                </label>

                <select
                    name="employee_id"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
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


            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="{{ \App\Models\Overtime::STATUS_PENDING }}"
                        @selected($status === \App\Models\Overtime::STATUS_PENDING)
                    >
                        Menunggu
                    </option>

                    <option
                        value="{{ \App\Models\Overtime::STATUS_APPROVED }}"
                        @selected($status === \App\Models\Overtime::STATUS_APPROVED)
                    >
                        Disetujui
                    </option>

                    <option
                        value="{{ \App\Models\Overtime::STATUS_REJECTED }}"
                        @selected($status === \App\Models\Overtime::STATUS_REJECTED)
                    >
                        Ditolak
                    </option>

                    <option
                        value="{{ \App\Models\Overtime::STATUS_CANCELLED }}"
                        @selected($status === \App\Models\Overtime::STATUS_CANCELLED)
                    >
                        Dibatalkan
                    </option>
                </select>
            </div>


            {{-- Tombol --}}
            <div class="flex items-end gap-2 lg:col-span-5">

                {{-- Filter --}}
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                >
                    Filter
                </button>


                {{-- Reset --}}
                <a
                    href="{{ route($overtimeRoutePrefix . '.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- =========================================================
        SUMMARY
    ========================================================== --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        {{-- Total --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

            <p class="text-sm font-medium text-gray-500">
                Total Lembur
            </p>

            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $overtimes->count() }}
            </p>

        </div>


        {{-- Pending --}}
        <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-5 shadow-sm">

            <p class="text-sm font-medium text-yellow-700">
                Menunggu Persetujuan
            </p>

            <p class="mt-2 text-2xl font-bold text-yellow-800">
                {{ $overtimes->where('status', \App\Models\Overtime::STATUS_PENDING)->count() }}
            </p>

        </div>


        {{-- Approved --}}
        <div class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm">

            <p class="text-sm font-medium text-green-700">
                Disetujui
            </p>

            <p class="mt-2 text-2xl font-bold text-green-800">
                {{ $overtimes->where('status', \App\Models\Overtime::STATUS_APPROVED)->count() }}
            </p>

        </div>

    </div>


    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">

            <h2 class="text-base font-semibold text-gray-900">
                Data Lembur
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Data lembur dibuat otomatis berdasarkan waktu absensi keluar.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Tanggal
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Karyawan
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Departemen
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Shift
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Checkout
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Lembur Aktual
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Disetujui
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Jenis Hari
                        </th>

                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($overtimes as $overtime)

                        <tr class="transition hover:bg-gray-50">

                            {{-- Tanggal --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-700">
                                {{ $overtime->overtime_date?->format('d/m/Y') ?? '-' }}
                            </td>


                            {{-- Karyawan --}}
                            <td class="px-5 py-4">

                                <div class="font-medium text-gray-900">
                                    {{ $overtime->employee?->name ?? '-' }}
                                </div>

                                @if($overtime->employee?->employee_code)

                                    <div class="text-xs text-gray-500">
                                        {{ $overtime->employee->employee_code }}
                                    </div>

                                @endif

                            </td>


                            {{-- Departemen --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                {{ $overtime->employee?->departmentRelation?->name ?? '-' }}
                            </td>


                            {{-- Shift --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                @if($overtime->attendance?->shift)

                                    {{ $overtime->attendance->shift->name }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- Checkout --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">

                                @if($overtime->attendance?->check_out)

                                    {{ $overtime->attendance->check_out->format('H:i') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- Aktual --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                <span class="font-semibold text-gray-900">
                                    {{ number_format($overtime->actual_minutes / 60, 2) }}
                                </span>

                                <span class="text-xs text-gray-500">
                                    jam
                                </span>

                            </td>


                            {{-- Disetujui --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                <span class="font-semibold text-gray-900">
                                    {{ number_format($overtime->approved_minutes / 60, 2) }}
                                </span>

                                <span class="text-xs text-gray-500">
                                    jam
                                </span>

                            </td>


                            {{-- Jenis Hari --}}
                            <td class="whitespace-nowrap px-5 py-4 text-sm">

                                @if($overtime->day_type === 'sunday')

                                    <span class="inline-flex rounded-full bg-purple-100 px-2.5 py-1 text-xs font-semibold text-purple-700">
                                        Hari Minggu
                                    </span>

                                @elseif($overtime->day_type === 'holiday')

                                    <span class="inline-flex rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-700">
                                        Hari Libur
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                        Hari Biasa
                                    </span>

                                @endif

                            </td>


                            {{-- Status --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                @if($overtime->status === \App\Models\Overtime::STATUS_PENDING)

                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700">
                                        Menunggu
                                    </span>

                                @elseif($overtime->status === \App\Models\Overtime::STATUS_APPROVED)

                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                        Disetujui
                                    </span>

                                @elseif($overtime->status === \App\Models\Overtime::STATUS_REJECTED)

                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                        Ditolak
                                    </span>

                                @elseif($overtime->status === \App\Models\Overtime::STATUS_CANCELLED)

                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                        Dibatalkan
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                        {{ ucfirst($overtime->status) }}
                                    </span>

                                @endif

                            </td>


                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right">

                                <a
                                    href="{{ route($overtimeRoutePrefix . '.show', $overtime) }}"
                                    class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                                >
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="10"
                                class="px-5 py-12 text-center"
                            >

                                <div class="text-sm font-medium text-gray-700">
                                    Belum ada data lembur.
                                </div>

                                <div class="mt-1 text-xs text-gray-500">
                                    Data akan muncul otomatis setelah karyawan melakukan checkout melewati jadwal kerja.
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
