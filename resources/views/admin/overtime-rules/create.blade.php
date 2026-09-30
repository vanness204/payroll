resources\views\admin\overtime-rules\index.blade.php
@extends('layouts.admin')

@php
    /*
    |--------------------------------------------------------------------------
    | Route Aturan Lembur Berdasarkan Role
    |--------------------------------------------------------------------------
    | HR    -> hr.overtime-rules
    | Admin -> admin.overtime-rules
    */
    $overtimeRuleRoutePrefix = auth()->user()->role === 'hr'
        ? 'hr.overtime-rules'
        : 'admin.overtime-rules';
@endphp

@section('title', 'Tambah Aturan Lembur')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Tambah Aturan Lembur
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Tambahkan aturan perhitungan lembur berdasarkan jenis hari.
            </p>
        </div>

        {{-- Kembali --}}
        <a
            href="{{ route($overtimeRuleRoutePrefix . '.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
        >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali
        </a>

    </div>


    {{-- Error Validation --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4">

            <div class="flex gap-3">

                <i
                    data-lucide="alert-circle"
                    class="h-5 w-5 shrink-0 text-red-600"
                ></i>

                <div>

                    <p class="font-semibold text-red-800">
                        Periksa kembali data berikut:
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>

        </div>
    @endif


    {{-- Form --}}
    <form
        action="{{ route($overtimeRuleRoutePrefix . '.store') }}"
        method="POST"
        class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
    >
        @csrf


        {{-- Form Content --}}
        <div class="p-6">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- =====================================================
                     NAMA ATURAN
                ====================================================== --}}
                <div class="md:col-span-2">

                    <label
                        for="name"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Nama Aturan
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Lembur Hari Biasa"
                        maxlength="255"
                        required
                        class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Berikan nama yang mudah dikenali oleh admin.
                    </p>

                    @error('name')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     JENIS HARI
                ====================================================== --}}
                <div>

                    <label
                        for="day_type"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Jenis Hari
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="day_type"
                        name="day_type"
                        required
                        class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">
                            -- Pilih Jenis Hari --
                        </option>

                        <option
                            value="normal"
                            {{ old('day_type') === 'normal' ? 'selected' : '' }}
                        >
                            Hari Biasa
                        </option>

                        <option
                            value="sunday"
                            {{ old('day_type') === 'sunday' ? 'selected' : '' }}
                        >
                            Hari Minggu
                        </option>

                        <option
                            value="holiday"
                            {{ old('day_type') === 'holiday' ? 'selected' : '' }}
                        >
                            Hari Libur
                        </option>

                        <option
                            value="major_holiday"
                            {{ old('day_type') === 'major_holiday' ? 'selected' : '' }}
                        >
                            Hari Libur Besar
                        </option>

                    </select>

                    @error('day_type')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     TANGGAL BERLAKU
                ====================================================== --}}
                <div>

                    <label
                        for="effective_date"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Berlaku Mulai
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="effective_date"
                        name="effective_date"
                        value="{{ old('effective_date', now()->format('Y-m-d')) }}"
                        required
                        class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('effective_date')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     PENGALI JAM PERTAMA
                ====================================================== --}}
                <div>

                    <label
                        for="first_hour_multiplier"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Pengali Jam Pertama
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative mt-2">

                        <input
                            type="number"
                            id="first_hour_multiplier"
                            name="first_hour_multiplier"
                            value="{{ old('first_hour_multiplier') }}"
                            min="0"
                            max="10"
                            step="0.01"
                            placeholder="Contoh: 1.50"
                            required
                            class="block w-full rounded-lg border-gray-300 pr-12 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        <span
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-sm font-semibold text-gray-500"
                        >
                            x
                        </span>

                    </div>

                    <p class="mt-1 text-xs text-gray-500">
                        Contoh: 1.50 berarti 1,5 kali tarif lembur per jam.
                    </p>

                    @error('first_hour_multiplier')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     PENGALI JAM BERIKUTNYA
                ====================================================== --}}
                <div>

                    <label
                        for="next_hour_multiplier"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Pengali Jam Berikutnya
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative mt-2">

                        <input
                            type="number"
                            id="next_hour_multiplier"
                            name="next_hour_multiplier"
                            value="{{ old('next_hour_multiplier') }}"
                            min="0"
                            max="10"
                            step="0.01"
                            placeholder="Contoh: 2.00"
                            required
                            class="block w-full rounded-lg border-gray-300 pr-12 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >

                        <span
                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-sm font-semibold text-gray-500"
                        >
                            x
                        </span>

                    </div>

                    <p class="mt-1 text-xs text-gray-500">
                        Digunakan untuk jam lembur setelah jam pertama.
                    </p>

                    @error('next_hour_multiplier')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     STATUS
                ====================================================== --}}
                <div>

                    <label
                        for="status"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Status
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option
                            value="active"
                            {{ old('status', 'active') === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            {{ old('status') === 'inactive' ? 'selected' : '' }}
                        >
                            Tidak Aktif
                        </option>

                    </select>

                    @error('status')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- =====================================================
                     DESKRIPSI
                ====================================================== --}}
                <div class="md:col-span-2">

                    <label
                        for="description"
                        class="block text-sm font-semibold text-gray-700"
                    >
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="2000"
                        placeholder="Keterangan tambahan mengenai aturan lembur..."
                        class="mt-2 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>

        </div>


        {{-- =============================================================
             FOOTER / ACTION
        ============================================================== --}}
        <div
            class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4 sm:flex-row sm:justify-end"
        >

            {{-- Batal --}}
            <a
                href="{{ route($overtimeRuleRoutePrefix . '.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            >
                Batal
            </a>

            {{-- Simpan --}}
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
            >
                <i data-lucide="save" class="h-4 w-4"></i>
                Simpan Aturan
            </button>

        </div>

    </form>

</div>
@endsection


{{-- ================================================================
     LUCIDE ICON
================================================================= --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush
