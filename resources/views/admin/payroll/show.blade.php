@extends('layouts.admin')

@section('title', 'Detail Payroll')

@section('content')

<div class="space-y-6">

{{-- =========================================================
    HEADER
========================================================== --}}
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    {{-- Judul --}}
    <div>
        <div class="flex items-center gap-3">

            <a
                href="{{ route('admin.payroll.index', ['period_id' => $payroll->payroll_period_id]) }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition hover:bg-gray-50"
                title="Kembali"
            >
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Payroll
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $payroll->period->name }}
                </p>
            </div>

        </div>
    </div>

    {{-- Tombol + Status --}}
    <div class="flex flex-wrap items-center gap-2">

        {{-- Cetak Slip Gaji --}}
        <a
            href="{{ route('admin.payroll.slip', $payroll->id) }}"
            target="_blank"
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            <i data-lucide="file-text" class="h-4 w-4"></i>
            Cetak Slip Gaji
        </a>

        {{-- Status Payroll --}}
        <span class="inline-flex w-fit rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
            {{ $payroll->period->status_label }}
        </span>

    </div>

</div>


{{-- =========================================================
    INFORMASI KARYAWAN
========================================================== --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-6 py-4">
        <h2 class="font-semibold text-gray-800">
            Informasi Karyawan
        </h2>
    </div>

    <div class="grid grid-cols-1 gap-5 px-6 py-5 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Nama --}}
        <div>
            <p class="text-xs text-gray-500">
                Nama
            </p>

            <p class="mt-1 font-semibold text-gray-800">
                {{ $payroll->employee->name ?? '-' }}
            </p>
        </div>

        {{-- NIK --}}
        <div>
            <p class="text-xs text-gray-500">
                NIK
            </p>

            <p class="mt-1 font-semibold text-gray-800">
                {{ $payroll->employee->nik ?? '-' }}
            </p>
        </div>

        {{-- Periode --}}
        <div>
            <p class="text-xs text-gray-500">
                Periode
            </p>

            <p class="mt-1 font-semibold text-gray-800">
                {{ $payroll->period->start_date->format('d/m/Y') }}
                -
                {{ $payroll->period->end_date->format('d/m/Y') }}
            </p>
        </div>

        {{-- Status --}}
        <div>
            <p class="text-xs text-gray-500">
                Status Payroll
            </p>

            <p class="mt-1 font-semibold text-gray-800">
                {{ $payroll->period->status_label }}
            </p>
        </div>

    </div>

</div>


{{-- =========================================================
    REKAP KEHADIRAN
========================================================== --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-6 py-4">
        <h2 class="font-semibold text-gray-800">
            Rekap Kehadiran
        </h2>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-3">

        {{-- Hari Kerja --}}
        <div class="rounded-xl bg-gray-50 p-4">
            <p class="text-sm text-gray-500">
                Hari Kerja
            </p>

            <p class="mt-1 text-2xl font-bold text-gray-800">
                {{ $payroll->working_days }}
            </p>
        </div>

        {{-- Hadir --}}
        <div class="rounded-xl bg-gray-50 p-4">
            <p class="text-sm text-gray-500">
                Hadir
            </p>

            <p class="mt-1 text-2xl font-bold text-gray-800">
                {{ $payroll->present_days }}
            </p>
        </div>

        {{-- Terlambat --}}
        <div class="rounded-xl bg-gray-50 p-4">
            <p class="text-sm text-gray-500">
                Terlambat
            </p>

            <p class="mt-1 text-2xl font-bold text-gray-800">
                {{ $payroll->late_days }}
            </p>
        </div>

    </div>


    {{-- Tabel Kehadiran --}}
    <div class="overflow-x-auto border-t border-gray-100">

        <table class="min-w-full text-sm">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left font-semibold text-gray-600">
                        Tanggal
                    </th>

                    <th class="px-6 py-3 text-left font-semibold text-gray-600">
                        Check In
                    </th>

                    <th class="px-6 py-3 text-left font-semibold text-gray-600">
                        Check Out
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Status
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Terlambat
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Lembur
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($attendances as $attendance)

                    <tr class="transition hover:bg-gray-50">

                        {{-- Tanggal --}}
                        <td class="px-6 py-4">
                            {{ $attendance->attendance_date->format('d/m/Y') }}
                        </td>

                        {{-- Check In --}}
                        <td class="px-6 py-4">
                            {{ $attendance->check_in
                                ? $attendance->check_in->format('H:i')
                                : '-' }}
                        </td>

                        {{-- Check Out --}}
                        <td class="px-6 py-4">
                            {{ $attendance->check_out
                                ? $attendance->check_out->format('d/m/Y H:i')
                                : '-' }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 text-center">

                            @php
                                $attendanceStatusClass = match ($attendance->status) {
                                    'hadir' => 'bg-emerald-100 text-emerald-700',
                                    'terlambat' => 'bg-yellow-100 text-yellow-700',
                                    'izin' => 'bg-blue-100 text-blue-700',
                                    'sakit' => 'bg-purple-100 text-purple-700',
                                    'alpha' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-700',
                                };
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $attendanceStatusClass }}">
                                {{ ucfirst($attendance->status) }}
                            </span>

                        </td>

                        {{-- Terlambat --}}
                        <td class="px-6 py-4 text-center">
                            {{ $attendance->late_minutes }} menit
                        </td>

                        {{-- Lembur --}}
                        <td class="px-6 py-4 text-center">

                            {{ number_format(
                                $attendance->approved_overtime_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}

                            jam

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="px-6 py-10 text-center text-sm text-gray-500"
                        >
                            Tidak ada attendance dalam periode ini.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- =========================================================
    DETAIL LEMBUR
========================================================== --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-6 py-4">
        <h2 class="font-semibold text-gray-800">
            Detail Lembur
        </h2>
    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full text-sm">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-6 py-3 text-left font-semibold text-gray-600">
                        Tanggal
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Aktual
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Disetujui
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Hari
                    </th>

                    <th class="px-6 py-3 text-center font-semibold text-gray-600">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($overtimes as $overtime)

                    <tr class="transition hover:bg-gray-50">

                        {{-- Tanggal --}}
                        <td class="px-6 py-4">
                            {{ $overtime->overtime_date->format('d/m/Y') }}
                        </td>

                        {{-- Aktual --}}
                        <td class="px-6 py-4 text-center">
                            {{ number_format(
                                $overtime->actual_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}
                            jam
                        </td>

                        {{-- Disetujui --}}
                        <td class="px-6 py-4 text-center font-semibold">
                            {{ number_format(
                                $overtime->approved_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}
                            jam
                        </td>

                        {{-- Hari --}}
                        <td class="px-6 py-4 text-center">
                            {{ ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $overtime->day_type
                                )
                            ) }}
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 text-center">

                            @php
                                $statusClass = match ($overtime->status) {
                                    'approved' => 'bg-emerald-100 text-emerald-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    default => 'bg-gray-100 text-gray-700',
                                };
                            @endphp

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($overtime->status) }}
                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="px-6 py-10 text-center text-sm text-gray-500"
                        >
                            Tidak ada data lembur.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- =========================================================
    RINCIAN GAJI
========================================================== --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-6 py-4">
        <h2 class="font-semibold text-gray-800">
            Rincian Gaji
        </h2>
    </div>

    <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">

        {{-- =================================================
            PENDAPATAN
        ================================================== --}}
        <div>

            <h3 class="mb-4 font-semibold text-gray-700">
                Pendapatan
            </h3>

            <div class="space-y-3 text-sm">

                {{-- Gaji Pokok --}}
                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Gaji Pokok
                    </span>

                    <span class="font-medium text-gray-800">
                        Rp {{ number_format(
                            $payroll->basic_salary_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Uang Makan --}}
                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Uang Makan
                    </span>

                    <span class="font-medium text-gray-800">
                        Rp {{ number_format(
                            $payroll->meal_allowance_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Tunjangan Kesehatan --}}
                <div class="flex justify-between gap-4">

                    <div>

                        <span class="text-gray-500">
                            Tunjangan Kesehatan
                        </span>

                        <p class="mt-0.5 text-xs text-gray-400">
                            Rp {{ number_format(
                                $payroll->health_allowance,
                                0,
                                ',',
                                '.'
                            ) }}
                            / hari
                        </p>

                    </div>

                    <span class="font-medium text-gray-800">
                        Rp {{ number_format(
                            $payroll->health_allowance_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Uang Makan Hari Minggu --}}
                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Uang Makan Hari Minggu
                    </span>

                    <span class="font-medium text-gray-800">
                        Rp {{ number_format(
                            $payroll->sunday_meal_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Uang Lembur --}}
                <div class="flex justify-between gap-4">

                    <div>

                        <span class="text-gray-500">
                            Uang Lembur
                        </span>

                        <p class="mt-0.5 text-xs text-gray-400">
                            {{ number_format(
                                $payroll->overtime_hours,
                                2,
                                ',',
                                '.'
                            ) }}
                            jam
                        </p>

                    </div>

                    <span class="font-medium text-gray-800">
                        Rp {{ number_format(
                            $payroll->overtime_pay,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>

            </div>

        </div>


        {{-- =================================================
            POTONGAN + TOTAL
        ================================================== --}}
        <div>

            <h3 class="mb-4 font-semibold text-gray-700">
                Potongan & Total
            </h3>

            <div class="space-y-3 text-sm">

                {{-- Total Pendapatan --}}
                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Total Pendapatan
                    </span>

                    <span class="font-semibold text-gray-800">
                        Rp {{ number_format(
                            $payroll->gross_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Potongan --}}
                <div class="flex justify-between gap-4">

                    <span class="text-gray-500">
                        Potongan
                    </span>

                    <span class="font-medium text-red-600">
                        Rp {{ number_format(
                            $payroll->deduction,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- Keterangan Potongan --}}
                @if($payroll->deduction_note)

                    <div class="rounded-lg bg-red-50 p-3 text-xs text-red-700">
                        {{ $payroll->deduction_note }}
                    </div>

                @endif

            </div>


            {{-- =================================================
                FORM POTONGAN
            ================================================== --}}
            <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-5">

                <h4 class="font-semibold text-gray-800">
                    Potongan Kelalaian Kerja
                </h4>

                <p class="mt-1 text-xs text-gray-500">
                    Masukkan potongan jika terdapat kelalaian kerja.
                </p>

                <form
                    action="{{ route(
                        'admin.payroll.deduction.update',
                        $payroll->id
                    ) }}"
                    method="POST"
                    class="mt-4 space-y-4"
                >

                    @csrf

                    @method('PUT')


                    {{-- Jumlah Potongan --}}
                    <div>

                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            Jumlah Potongan
                        </label>

                        <div class="relative">

                            <span class="absolute left-3 top-2.5 text-sm text-gray-500">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="deduction"
                                min="0"
                                value="{{ old(
                                    'deduction',
                                    $payroll->deduction
                                ) }}"
                                class="w-full rounded-lg border-gray-300 pl-10 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="0"
                                required
                            >

                        </div>

                    </div>


                    {{-- Keterangan --}}
                    <div>

                        <label class="mb-1 block text-sm font-medium text-gray-700">
                            Keterangan
                        </label>

                        <textarea
                            name="deduction_note"
                            rows="3"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Contoh: Potongan akibat kelalaian kerja..."
                        >{{ old(
                            'deduction_note',
                            $payroll->deduction_note
                        ) }}</textarea>

                    </div>


                    {{-- Simpan --}}
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >

                        <i
                            data-lucide="save"
                            class="h-4 w-4"
                        ></i>

                        Simpan Potongan

                    </button>

                </form>

            </div>


            {{-- =================================================
                TOTAL GAJI DITERIMA
            ================================================== --}}
            <div class="mt-6 rounded-xl bg-indigo-50 p-5">

                <p class="text-sm text-indigo-700">
                    Total Gaji Diterima
                </p>

                <p class="mt-1 text-3xl font-bold text-indigo-800">
                    Rp {{ number_format(
                        $payroll->total_received,
                        0,
                        ',',
                        '.'
                    ) }}
                </p>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
    INFORMASI REKENING
========================================================== --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-6 py-4">

        <h2 class="font-semibold text-gray-800">
            Informasi Rekening
        </h2>

    </div>

    <div class="grid grid-cols-1 gap-5 px-6 py-5 sm:grid-cols-3">

        {{-- Bank --}}
        <div>

            <p class="text-xs text-gray-500">
                Bank
            </p>

            <p class="mt-1 font-medium text-gray-800">
                {{ $payroll->bank_name ?: '-' }}
            </p>

        </div>

        {{-- Nomor Rekening --}}
        <div>

            <p class="text-xs text-gray-500">
                Nomor Rekening
            </p>

            <p class="mt-1 font-medium text-gray-800">
                {{ $payroll->bank_account ?: '-' }}
            </p>

        </div>

        {{-- Atas Nama --}}
        <div>

            <p class="text-xs text-gray-500">
                Atas Nama
            </p>

            <p class="mt-1 font-medium text-gray-800">
                {{ $payroll->account_holder ?: '-' }}
            </p>

        </div>

    </div>

</div>


</div>
@endsection
