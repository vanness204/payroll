@extends('layouts.admin')

@section('title', 'Penugasan Bagian Kerja')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Penugasan Bagian Kerja
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola penempatan karyawan berdasarkan tanggal.
            </p>
        </div>

        @php
            $prefix = auth()->user()->role === 'hr' ? 'hr' : 'admin';
        @endphp

        <a href="{{ route($prefix . '.work-assignments.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Penugasan
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-4">
        <form method="GET"
              action="{{ route($prefix . '.work-assignments.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div>
                <label for="date" class="block text-sm font-medium text-slate-700 mb-1">
                    Tanggal Penugasan
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ request('date', $date) }}"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div>
                <label for="search" class="block text-sm font-medium text-slate-700 mb-1">
                    Cari Karyawan
                </label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nama atau NIK"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-xl bg-slate-800 text-white px-4 py-2.5 hover:bg-slate-700">
                    Tampilkan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">No.</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Karyawan</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Bagian Kerja</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-slate-500">Catatan</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $assignment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $assignments->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="text-sm font-semibold text-slate-800">
                                    {{ $assignment->employee->name ?? 'Karyawan tidak ditemukan' }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    NIK: {{ $assignment->employee->nik ?? '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="text-sm font-medium text-slate-800">
                                    {{ $assignment->workSection->name ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $assignment->workSection->code ?? '' }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $assignment->note ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route($prefix . '.work-assignments.edit', $assignment) }}"
                                   class="inline-flex items-center rounded-lg bg-amber-50 text-amber-700 px-3 py-2 text-sm hover:bg-amber-100">
                                    Edit
                                </a>

                                <form
                                    action="{{ route($prefix . '.work-assignments.destroy', $assignment) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Yakin ingin menghapus penugasan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-50 text-red-700 px-3 py-2 text-sm hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="text-slate-500 font-medium">
                                    Belum ada penugasan pada tanggal ini.
                                </div>
                                <p class="text-sm text-slate-400 mt-1">
                                    Pilih tanggal lain atau tambahkan penugasan baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($assignments->hasPages())
            <div class="border-t border-slate-200 p-4">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection