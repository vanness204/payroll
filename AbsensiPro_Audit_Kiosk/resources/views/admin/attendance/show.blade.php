@extends('layouts.admin')

@section('content')
@php
    $employee = $attendance->employee;
    $department = $employee?->departmentRelation;
    $date = $attendance->attendance_date;
    $status = strtolower((string) $attendance->status);

    $statusLabel = match ($status) {
        'hadir' => 'Hadir',
        'terlambat' => 'Terlambat',
        'izin' => 'Izin',
        'sakit' => 'Sakit',
        'cuti' => 'Cuti',
        'alpha' => 'Tidak Hadir',
        default => $attendance->status ?: 'Belum Ditentukan',
    };

    $statusClass = match ($status) {
        'hadir' => 'bg-emerald-100 text-emerald-700',
        'terlambat' => 'bg-amber-100 text-amber-700',
        'izin', 'sakit', 'cuti' => 'bg-blue-100 text-blue-700',
        'alpha' => 'bg-red-100 text-red-700',
        default => 'bg-gray-100 text-gray-700',
    };

    $formatTime = function ($value) {
        if (!$value) {
            return '—';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->format('H:i:s');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    $formatDate = function ($value) {
        if (!$value) {
            return '—';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)
                ->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    $formatMinutes = function ($value) {
        if ($value === null || $value === '') {
            return '—';
        }

        $minutes = max(0, (int) $value);

        return intdiv($minutes, 60) . ' jam ' . ($minutes % 60) . ' menit';
    };
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-gray-500">Monitoring Absensi / Detail</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Detail Absensi
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap catatan kehadiran karyawan.
            </p>
        </div>

        <a
            href="{{ route('admin.attendance.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
        >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali ke Monitoring
        </a>
    </div>

    {{-- Identitas karyawan --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="font-semibold text-gray-800">Informasi Karyawan</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Nama Karyawan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $employee?->name ?? 'Data karyawan tidak tersedia' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">NIK</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $employee?->nik ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 break-words font-medium text-gray-800">
                    {{ $employee?->email ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Departemen</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $department?->name ?? $employee?->department ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jabatan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $employee?->positionRelation?->name ?? $employee?->position ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">ID Absensi</p>
                <p class="mt-1 font-medium text-gray-800">
                    #{{ $attendance->id }}
                </p>
            </div>
        </div>
    </div>

    {{-- Ringkasan status --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="font-semibold text-gray-800">Ringkasan Kehadiran</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Tanggal Absensi</p>
                <p class="mt-2 font-semibold text-gray-800">
                    {{ $formatDate($date) }}
                </p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Status Kehadiran</p>
                <div class="mt-2">
                    <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Jam Masuk</p>
                <p class="mt-2 text-xl font-bold text-gray-800">
                    {{ $formatTime($attendance->check_in) }}
                </p>
            </div>

            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm text-gray-500">Jam Pulang</p>
                <p class="mt-2 text-xl font-bold text-gray-800">
                    {{ $formatTime($attendance->check_out) }}
                </p>
            </div>
        </div>
    </div>

    {{-- Detail waktu --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="font-semibold text-gray-800">Detail Waktu Kerja</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500">Shift</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $attendance->shift?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Keterlambatan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $formatMinutes($attendance->late_minutes) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Durasi Kerja</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $formatMinutes($attendance->work_minutes) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Lembur Disetujui</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $formatMinutes($attendance->approved_overtime_minutes) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Lokasi Absensi</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $attendance->location?->name ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Verifikasi Wajah</p>
                <p class="mt-1 font-medium text-gray-800">
                    @if ($attendance->face_verified)
                        <span class="text-emerald-700">Terverifikasi</span>
                    @else
                        <span class="text-gray-500">Tidak terverifikasi / tidak tersedia</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Catatan --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-6 py-5">
            <h2 class="font-semibold text-gray-800">Catatan Absensi</h2>
        </div>

        <div class="p-6">
            <p class="whitespace-pre-line text-sm leading-6 text-gray-700">{{ $attendance->note ?: 'Tidak ada catatan untuk absensi ini.' }}</p>
        </div>
    </div>

    <div class="flex justify-end">
        <a
            href="{{ route('admin.attendance.index') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-gray-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700"
        >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali
        </a>
    </div>
</div>
@endsection
