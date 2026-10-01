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

@section('title', 'Detail Lembur')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div>

            <div class="mb-2">

                <a
                    href="{{ route($overtimeRoutePrefix . '.index') }}"
                    class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800"
                >
                    ← Kembali ke Daftar Lembur
                </a>

            </div>


            <h1 class="text-2xl font-bold text-gray-900">
                Detail Lembur
            </h1>


            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap lembur berdasarkan data absensi karyawan.
            </p>

        </div>


        {{-- Status --}}
        <div>

            @if($overtime->status === \App\Models\Overtime::STATUS_PENDING)

                <span class="inline-flex rounded-full bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-700">
                    Menunggu Persetujuan
                </span>

            @elseif($overtime->status === \App\Models\Overtime::STATUS_APPROVED)

                <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                    Disetujui
                </span>

            @elseif($overtime->status === \App\Models\Overtime::STATUS_REJECTED)

                <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">
                    Ditolak
                </span>

            @elseif($overtime->status === \App\Models\Overtime::STATUS_CANCELLED)

                <span class="inline-flex rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700">
                    Dibatalkan
                </span>

            @else

                <span class="inline-flex rounded-full bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700">
                    {{ $overtime->status_label ?? ucfirst($overtime->status) }}
                </span>

            @endif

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
        VALIDATION ERROR
    ========================================================== --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">

            <p class="text-sm font-semibold text-red-700">
                Terdapat kesalahan:
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-600">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================================================
        DATA KARYAWAN
    ========================================================== --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">

            <h2 class="font-semibold text-gray-900">
                Data Karyawan
            </h2>

        </div>


        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-3">

            {{-- Nama --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Nama Karyawan
                </p>

                <p class="mt-1 font-semibold text-gray-900">
                    {{ $overtime->employee?->name ?? '-' }}
                </p>

            </div>


            {{-- Departemen --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Departemen
                </p>

                <p class="mt-1 font-semibold text-gray-900">
                    {{ $overtime->employee?->departmentRelation?->name ?? '-' }}
                </p>

            </div>


            {{-- Tanggal --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Tanggal Lembur
                </p>

                <p class="mt-1 font-semibold text-gray-900">
                    {{ $overtime->overtime_date?->format('d F Y') ?? '-' }}
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
        SUMBER ABSENSI
    ========================================================== --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">

            <h2 class="font-semibold text-gray-900">
                Sumber Data Absensi
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Data lembur dihitung dari waktu absensi keluar.
            </p>

        </div>


        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-4">

            {{-- Jadwal Mulai --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Jadwal Mulai
                </p>

                <p class="mt-1 text-lg font-semibold text-gray-900">

                    @if($overtime->attendance?->scheduled_start)

                        {{ \Carbon\Carbon::parse($overtime->attendance->scheduled_start)->format('H:i') }}

                    @elseif($overtime->attendance?->shift?->start_time)

                        {{ \Carbon\Carbon::parse($overtime->attendance->shift->start_time)->format('H:i') }}

                    @else

                        -

                    @endif

                </p>

            </div>


            {{-- Jadwal Selesai --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Jadwal Selesai
                </p>

                <p class="mt-1 text-lg font-semibold text-gray-900">

                    @if($overtime->attendance?->scheduled_end)

                        {{ \Carbon\Carbon::parse($overtime->attendance->scheduled_end)->format('H:i') }}

                    @elseif($overtime->attendance?->shift?->end_time)

                        {{ \Carbon\Carbon::parse($overtime->attendance->shift->end_time)->format('H:i') }}

                    @else

                        -

                    @endif

                </p>

            </div>


            {{-- Check In --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Check In
                </p>

                <p class="mt-1 text-lg font-semibold text-gray-900">

                    @if($overtime->attendance?->check_in)

                        {{ $overtime->attendance->check_in->format('H:i') }}

                    @else

                        -

                    @endif

                </p>

            </div>


            {{-- Check Out --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                    Check Out
                </p>

                <p class="mt-1 text-lg font-semibold text-indigo-600">

                    @if($overtime->attendance?->check_out)

                        {{ $overtime->attendance->check_out->format('H:i') }}

                    @else

                        -

                    @endif

                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
        PERHITUNGAN WAKTU LEMBUR
    ========================================================== --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">

            <h2 class="font-semibold text-gray-900">
                Perhitungan Waktu Lembur
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Perhitungan ini hanya menampilkan durasi lembur dari absensi.
                Nilai uang lembur akan dihitung pada proses payroll.
            </p>

        </div>


        <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-3">

            {{-- Aktual --}}
            <div class="rounded-xl bg-gray-50 p-5">

                <p class="text-sm font-medium text-gray-500">
                    Lembur Aktual
                </p>

                <p class="mt-2 text-3xl font-bold text-gray-900">

                    {{ number_format($overtime->actual_minutes / 60, 2) }}

                    <span class="text-base font-medium text-gray-500">
                        jam
                    </span>

                </p>

                <p class="mt-1 text-xs text-gray-500">
                    {{ $overtime->actual_minutes }} menit
                </p>

            </div>


            {{-- Disetujui --}}
            <div class="rounded-xl bg-green-50 p-5">

                <p class="text-sm font-medium text-green-700">
                    Lembur Disetujui
                </p>

                <p class="mt-2 text-3xl font-bold text-green-800">

                    {{ number_format($overtime->approved_minutes / 60, 2) }}

                    <span class="text-base font-medium text-green-600">
                        jam
                    </span>

                </p>

                <p class="mt-1 text-xs text-green-700">
                    {{ $overtime->approved_minutes }} menit
                </p>

            </div>


            {{-- Jenis Hari --}}
            <div class="rounded-xl bg-indigo-50 p-5">

                <p class="text-sm font-medium text-indigo-700">
                    Jenis Hari
                </p>

                <p class="mt-2 text-xl font-bold text-indigo-900">

                    @if($overtime->day_type === 'sunday')

                        Hari Minggu

                    @elseif($overtime->day_type === 'holiday')

                        Hari Libur

                    @else

                        Hari Biasa

                    @endif

                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
        INFORMASI APPROVAL
    ========================================================== --}}
    @if($overtime->status !== \App\Models\Overtime::STATUS_PENDING)

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h2 class="font-semibold text-gray-900">
                    Informasi Persetujuan
                </h2>

            </div>


            <div class="grid grid-cols-1 gap-5 p-5 md:grid-cols-3">

                {{-- Diproses Oleh --}}
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Diproses Oleh
                    </p>

                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $overtime->approver?->name ?? '-' }}
                    </p>

                </div>


                {{-- Waktu Diproses --}}
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Waktu Diproses
                    </p>

                    <p class="mt-1 font-semibold text-gray-900">

                        @if($overtime->approved_at)

                            {{ $overtime->approved_at->format('d/m/Y H:i') }}

                        @else

                            -

                        @endif

                    </p>

                </div>


                {{-- Status --}}
                <div>

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Status
                    </p>

                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $overtime->status_label }}
                    </p>

                </div>

            </div>


            {{-- Alasan --}}
            @if($overtime->correction_reason)

                <div class="border-t border-gray-200 px-5 py-4">

                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                        Alasan Penolakan / Koreksi
                    </p>

                    <p class="mt-2 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                        {{ $overtime->correction_reason }}
                    </p>

                </div>

            @endif

        </div>

    @endif


    {{-- =========================================================
        ACTION APPROVAL
    ========================================================== --}}
    @if($overtime->status === \App\Models\Overtime::STATUS_PENDING)

        <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-5">

            <h2 class="font-semibold text-gray-900">
                Proses Persetujuan
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Periksa data absensi sebelum memproses lembur.
            </p>


            <div class="mt-5 flex flex-col gap-3 sm:flex-row">

                {{-- =================================================
                    APPROVE
                ================================================== --}}
                <form
                    method="POST"
                    action="{{ route($overtimeRoutePrefix . '.approve', $overtime) }}"
                >

                    @csrf

                    <button
                        type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin menyetujui lembur ini?')"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 sm:w-auto"
                    >
                        Setujui Lembur
                    </button>

                </form>


                {{-- =================================================
                    REJECT
                ================================================== --}}
                <form
                    method="POST"
                    action="{{ route($overtimeRoutePrefix . '.reject', $overtime) }}"
                    class="w-full sm:w-auto"
                >

                    @csrf

                    <div class="flex flex-col gap-2 sm:flex-row">

                        <input
                            type="text"
                            name="correction_reason"
                            value="{{ old('correction_reason') }}"
                            required
                            maxlength="1000"
                            placeholder="Alasan penolakan..."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-red-500 focus:ring-red-500 sm:w-72"
                        >


                        <button
                            type="submit"
                            onclick="return confirm('Apakah Anda yakin ingin menolak lembur ini?')"
                            class="inline-flex items-center justify-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700"
                        >
                            Tolak Lembur
                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endif


    {{-- =========================================================
        CATATAN
    ========================================================== --}}
    @if($overtime->note)

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h2 class="font-semibold text-gray-900">
                    Catatan
                </h2>

            </div>


            <div class="p-5">

                <p class="text-sm leading-6 text-gray-600">
                    {{ $overtime->note }}
                </p>

            </div>

        </div>

    @endif

</div>

@endsection
