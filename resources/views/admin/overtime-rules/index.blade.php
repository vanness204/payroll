@extends('layouts.admin')
@php
    $overtimeRuleRoutePrefix = auth()->user()->role === 'hr'
        ? 'hr.overtime-rules'
        : 'admin.overtime-rules';
@endphp

@section('title', 'Aturan Lembur')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Aturan Lembur
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola aturan perhitungan uang lembur berdasarkan jenis hari.
            </p>
        </div>

        <a href="{{ route($overtimeRuleRoutePrefix . '.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Tambah Aturan
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i data-lucide="check-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>

            <div>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>

            <div>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Info --}}
    <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4">
        <div class="flex gap-3">
            <i data-lucide="info" class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600"></i>

            <div class="text-sm text-indigo-900">
                <p class="font-semibold">
                    Informasi Perhitungan
                </p>

                <p class="mt-1 leading-6">
                    Tarif lembur dihitung berdasarkan gaji pokok harian
                    menggunakan rumus:
                    <strong>Gaji Pokok × 25 ÷  173</strong>.
                    Pengali lembur di bawah digunakan oleh sistem
                    berdasarkan jenis hari dan jumlah jam lembur.
                </p>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aturan
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Jenis Hari
                        </th>

                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Jam Pertama
                        </th>

                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Jam Berikutnya
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Berlaku Mulai
                        </th>

                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">

                    @forelse($rules as $rule)

                        <tr class="hover:bg-gray-50">

                            {{-- Nama --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $rule->name }}
                                </div>

                                @if($rule->description)
                                    <div class="mt-1 max-w-xs truncate text-xs text-gray-500">
                                        {{ $rule->description }}
                                    </div>
                                @endif
                            </td>

                            {{-- Jenis Hari --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                {{ $rule->day_type_label }}
                            </td>

                            {{-- Jam Pertama --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <span class="inline-flex rounded-lg bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-800">
                                    × {{ number_format((float) $rule->first_hour_multiplier, 2) }}
                                </span>
                            </td>

                            {{-- Jam Berikutnya --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">
                                <span class="inline-flex rounded-lg bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-800">
                                    × {{ number_format((float) $rule->next_hour_multiplier, 2) }}
                                </span>
                            </td>

                            {{-- Effective Date --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-700">
                                {{ $rule->effective_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                @if($rule->status === \App\Models\OvertimeRule::STATUS_ACTIVE)

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                        Tidak Aktif
                                    </span>

                                @endif

                            </td>

                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right">

                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route($overtimeRuleRoutePrefix . '.edit', $rule) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route($overtimeRuleRoutePrefix . '.destroy', $rule) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus aturan lembur ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">

                                <div class="flex flex-col items-center justify-center">

                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                                        <i data-lucide="clock-3" class="h-6 w-6 text-gray-400"></i>
                                    </div>

                                    <p class="mt-4 font-semibold text-gray-900">
                                        Belum ada aturan lembur
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Silakan tambahkan aturan lembur terlebih dahulu.
                                    </p>

                                    <a href="{{ route($overtimeRuleRoutePrefix . '.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                        Tambah Aturan
                                    </a>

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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush

