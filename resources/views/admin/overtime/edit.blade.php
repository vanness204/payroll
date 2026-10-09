@extends('layouts.admin')

@section('title', 'Edit Lembur')

@section('content')
@php
    $role = auth()->user()->role ?? 'employee';

    if ($role === 'manager') {
        $overtimeRoutePrefix = 'manager.overtime';
    } elseif ($role === 'hr') {
        $overtimeRoutePrefix = 'hr.overtime';
    } else {
        $overtimeRoutePrefix = 'admin.overtime';
    }

    $attendance = $overtime->attendance;
    $employee = $overtime->employee;
@endphp

<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Data Lembur
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Koreksi jam masuk, jam keluar, dan durasi lembur karyawan.
            </p>
        </div>

        <a
            href="{{ route($overtimeRoutePrefix . '.show', $overtime) }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300
                   bg-white px-4 py-2 text-sm font-semibold text-gray-700
                   transition hover:bg-gray-50"
        >
            ← Kembali ke Detail
        </a>
    </div>

    {{-- Notifikasi error --}}
    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validasi --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">
            <p class="mb-2 font-semibold text-red-800">
                Periksa kembali data yang kamu masukkan:
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi karyawan --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Informasi Karyawan
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nama Karyawan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $employee->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Absensi</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $attendance?->attendance_date?->format('d-m-Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Lembur</p>
                <p class="mt-1">
                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1
                                 text-xs font-semibold text-amber-800">
                        {{ strtoupper($overtime->status ?? '-') }}
                    </span>
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Durasi Lembur Saat Ini</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ intdiv((int) $overtime->actual_minutes, 60) }} jam
                    {{ (int) $overtime->actual_minutes % 60 }} menit
                </p>
            </div>
        </div>
    </div>

    {{-- Form edit --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="mb-2 text-lg font-semibold text-gray-800">
            Koreksi Jam Absensi
        </h2>

        <p class="mb-6 text-sm leading-6 text-gray-500">
            Setelah disimpan, sistem akan menghitung ulang durasi kerja dan
            durasi lembur berdasarkan jam absensi serta jadwal selesai kerja.
            Lembur akan tetap berstatus pending untuk diperiksa kembali.
        </p>

        @if (!$attendance)
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                Data absensi terkait tidak ditemukan. Data lembur ini tidak dapat diedit.
            </div>
        @else
            <form
                action="{{ route($overtimeRoutePrefix . '.update', $overtime) }}"
                method="POST"
                class="space-y-6"
            >
                @csrf
                @method('PUT')

                {{-- Jam masuk --}}
                <div>
                    <label
                        for="check_in"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Jam Masuk <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="check_in"
                        name="check_in"
                        value="{{ old(
                            'check_in',
                            $attendance->check_in
                                ? $attendance->check_in->format('Y-m-d\TH:i')
                                : ''
                        ) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm text-gray-800 outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >

                    @error('check_in')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jam keluar --}}
                <div>
                    <label
                        for="check_out"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Jam Keluar <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="check_out"
                        name="check_out"
                        value="{{ old(
                            'check_out',
                            $attendance->check_out
                                ? $attendance->check_out->format('Y-m-d\TH:i')
                                : ''
                        ) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm text-gray-800 outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >

                    @error('check_out')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alasan koreksi --}}
                <div>
                    <label
                        for="correction_reason"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Alasan Koreksi <span class="text-red-500">*</span>
                    </label>

                    <textarea
                        id="correction_reason"
                        name="correction_reason"
                        rows="4"
                        maxlength="1000"
                        required
                        placeholder="Contoh: Jam keluar pada absensi sebelumnya tidak sesuai dengan catatan supervisor."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               text-sm text-gray-800 outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >{{ old('correction_reason', $overtime->correction_reason) }}</textarea>

                    @error('correction_reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-gray-500">
                        Alasan ini menjadi catatan audit koreksi data lembur.
                    </p>
                </div>

                {{-- Peringatan --}}
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm leading-6 text-amber-800">
                        <strong>Perhatian:</strong> pastikan jam masuk dan jam keluar
                        benar sebelum menyimpan. Untuk saat ini, koreksi dibatasi
                        pada tanggal absensi yang sama. Jika jadwal melewati tengah
                        malam, jangan simpan sebelum aturan shift malam ditangani
                        pada controller.
                    </p>
                </div>

                {{-- Tombol --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route($overtimeRoutePrefix . '.show', $overtime) }}"
                        class="inline-flex items-center justify-center rounded-lg
                               border border-gray-300 bg-white px-5 py-3
                               text-sm font-semibold text-gray-700 transition
                               hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg
                               bg-indigo-600 px-5 py-3 text-sm font-semibold
                               text-white shadow-sm transition hover:bg-indigo-700
                               focus:outline-none focus:ring-2 focus:ring-indigo-500
                               focus:ring-offset-2"
                    >
                        Simpan Koreksi
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
