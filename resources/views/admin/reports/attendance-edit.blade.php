
@extends('layouts.admin')

@section('title', 'Edit Laporan Absensi')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Laporan Absensi</h1>
            <p class="mt-1 text-sm text-gray-500">
                Koreksi tanggal dan waktu absensi karyawan.
            </p>
        </div>

        <a href="{{ route('admin.reports.attendance') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Kembali ke Laporan
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-semibold text-gray-800">Informasi Absensi</h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nama Karyawan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $attendance->employee->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">ID Absensi</p>
                <p class="mt-1 font-semibold text-gray-800">#{{ $attendance->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Saat Ini</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ ucfirst($attendance->status) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Tersimpan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $attendance->attendance_date
                        ? $attendance->attendance_date->format('d-m-Y')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    <form method="POST"
          action="{{ route('admin.attendance.update-details', $attendance->id) }}"
          class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold text-gray-800">Tanggal dan Waktu Kerja</h2>

        <div>
            <label for="attendance_date" class="mb-2 block text-sm font-medium text-gray-700">
                Tanggal Absensi <span class="text-red-500">*</span>
            </label>
            <input type="date"
                   id="attendance_date"
                   name="attendance_date"
                   required
                   value="{{ old('attendance_date', $attendance->attendance_date ? $attendance->attendance_date->format('Y-m-d') : '') }}"
                   class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            @error('attendance_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="check_in" class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal dan Jam Masuk <span class="text-red-500">*</span>
                </label>
                <input type="datetime-local"
                       id="check_in"
                       name="check_in"
                       required
                       value="{{ old('check_in', $attendance->check_in ? $attendance->check_in->format('Y-m-d\TH:i') : '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                @error('check_in')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="check_out" class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal dan Jam Pulang
                </label>
                <input type="datetime-local"
                       id="check_out"
                       name="check_out"
                       value="{{ old('check_out', $attendance->check_out ? $attendance->check_out->format('Y-m-d\TH:i') : '') }}"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <p class="mt-1 text-xs text-gray-500">
                    Kosongkan jika karyawan belum memiliki jam pulang.
                    Untuk shift malam, pilih tanggal pulang yang benar.
                </p>
                @error('check_out')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="note" class="mb-2 block text-sm font-medium text-gray-700">
                Catatan Koreksi
            </label>
            <textarea id="note"
                      name="note"
                      rows="4"
                      maxlength="2000"
                      placeholder="Contoh: Koreksi berdasarkan konfirmasi HR."
                      class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('note', $attendance->note) }}</textarea>
            @error('note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
            <p class="text-sm font-semibold text-amber-800">Perhatian</p>
            <p class="mt-1 text-sm text-amber-700">
                Perubahan tanggal atau waktu dapat memengaruhi keterlambatan,
                durasi kerja, dan lembur. Periksa kembali data sebelum menyimpan.
            </p>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.reports.attendance') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Batal
            </a>

            <button type="submit"
                    onclick="return confirm('Simpan koreksi tanggal dan waktu absensi ini?')"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
