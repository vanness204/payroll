
@extends('layouts.admin')

@section('title', 'Detail Jadwal Lembur')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-6">
    <a href="{{ route('admin.overtime-schedules.index') }}"
       class="text-sm text-indigo-600 hover:underline">
        ← Kembali ke jadwal
    </a>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $overtimeSchedule->title }}
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    {{ $overtimeSchedule->description ?: 'Tidak ada deskripsi.' }}
                </p>
            </div>

            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-700">
                {{ ucfirst($overtimeSchedule->status) }}
            </span>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Mulai</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($overtimeSchedule->start_date)->format('d/m/Y') }}
                    {{ substr((string) $overtimeSchedule->start_time, 0, 5) }}
                </p>
            </div>

            <div class="rounded-lg bg-gray-50 p-4">
                <p class="text-xs text-gray-500">Selesai</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($overtimeSchedule->end_date)->format('d/m/Y') }}
                    {{ substr((string) $overtimeSchedule->end_time, 0, 5) }}
                </p>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="font-semibold text-gray-800">
                Karyawan yang ditugaskan ({{ $overtimeSchedule->assignedEmployees->count() }})
            </h2>

            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Nama</th>
                            <th class="px-3 py-2">NIK</th>
                            <th class="px-3 py-2">Status penugasan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($overtimeSchedule->assignedEmployees as $assignment)
                            <tr>
                                <td class="px-3 py-2">
                                    {{ $assignment->employee?->name ?? 'Karyawan tidak ditemukan' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $assignment->employee?->nik ?? '—' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ ucfirst($assignment->status) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-gray-500">
                                    Belum ada karyawan yang ditugaskan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($overtimeSchedule->note)
            <div class="mt-6">
                <h2 class="font-semibold text-gray-800">Catatan</h2>
                <p class="mt-1 text-sm text-gray-600">{{ $overtimeSchedule->note }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
