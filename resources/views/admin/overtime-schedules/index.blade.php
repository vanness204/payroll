
@extends('layouts.admin')

@section('title', 'Jadwal Lembur')

@section('content')
<div class="p-6 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Jadwal Lembur</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola jadwal dan penugasan lembur karyawan.
            </p>
        </div>

        <a href="{{ route('admin.overtime-schedules.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            + Buat Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Mulai</th>
                    <th class="px-4 py-3">Selesai</th>
                    <th class="px-4 py-3">Karyawan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-semibold text-gray-800">
                                {{ $schedule->title }}
                            </div>
                            <div class="mt-1 text-xs text-gray-500">
                                {{ $schedule->creator?->name ?? '—' }}
                            </div>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            {{ \Carbon\Carbon::parse($schedule->start_date)->format('d/m/Y') }}
                            <br>
                            {{ substr((string) $schedule->start_time, 0, 5) }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            {{ \Carbon\Carbon::parse($schedule->end_date)->format('d/m/Y') }}
                            <br>
                            {{ substr((string) $schedule->end_time, 0, 5) }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $schedule->assignedEmployees->count() }} karyawan
                        </td>

                        <td class="px-4 py-3">
                            @php
                                $statusClass = match($schedule->status) {
                                    'published' => 'bg-green-100 text-green-700',
                                    'cancelled' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-700',
                                };
                            @endphp

                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">
                                {{ ucfirst($schedule->status) }}
                            </span>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('admin.overtime-schedules.show', $schedule) }}"
                               class="font-medium text-indigo-600 hover:text-indigo-800">
                                Detail
                            </a>

                            @if($schedule->status === 'draft')
                                <form method="POST"
                                      action="{{ route('admin.overtime-schedules.publish', $schedule) }}"
                                      class="mt-2">
                                    @csrf
                                    <button type="submit"
                                            onclick="return confirm('Publikasikan jadwal lembur ini?')"
                                            class="font-medium text-green-600 hover:text-green-800">
                                        Publikasikan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            Belum ada jadwal lembur.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $schedules->links() }}
    </div>
</div>
@endsection
