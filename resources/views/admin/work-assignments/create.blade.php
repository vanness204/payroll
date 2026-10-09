@extends('layouts.admin')

@section('title', 'Tambah Penugasan Bagian Kerja')

@section('content')
@php
    $prefix = auth()->user()->role === 'hr' ? 'hr' : 'admin';
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Tambah Penugasan Bagian Kerja
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tentukan karyawan, bagian kerja, dan tanggal penugasannya.
            </p>
        </div>

        <a href="{{ route($prefix . '.work-assignments.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300
                  bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali
        </a>
    </div>

    {{-- Notifikasi error --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Data belum dapat disimpan.</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route($prefix . '.work-assignments.store') }}"
          method="POST"
          class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        @csrf

        <div class="space-y-6 p-5 sm:p-8">

            {{-- Pilih karyawan --}}
            <div>
                <label for="employee_id" class="mb-2 block text-sm font-semibold text-gray-700">
                    Karyawan <span class="text-red-500">*</span>
                </label>

                <select name="employee_id"
                        id="employee_id"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm
                               text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2
                               focus:ring-indigo-200">

                    <option value="">-- Pilih Karyawan --</option>

                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ (string) old('employee_id') === (string) $employee->id ? 'selected' : '' }}>
                            {{ $employee->nik ? $employee->nik . ' - ' : '' }}{{ $employee->name }}
                        </option>
                    @endforeach
                </select>

                @if ($employees->isEmpty())
                    <p class="mt-2 text-sm text-amber-600">
                        Belum ada data karyawan. Tambahkan data karyawan terlebih dahulu.
                    </p>
                @endif

                @error('employee_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pilih bagian kerja --}}
            <div>
                <label for="work_section_id" class="mb-2 block text-sm font-semibold text-gray-700">
                    Bagian Kerja <span class="text-red-500">*</span>
                </label>

                <select name="work_section_id"
                        id="work_section_id"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm
                               text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2
                               focus:ring-indigo-200">

                    <option value="">-- Pilih Bagian Kerja --</option>

                    @foreach ($workSections as $section)
                        <option value="{{ $section->id }}"
                            {{ (string) old('work_section_id') === (string) $section->id ? 'selected' : '' }}>
                            {{ $section->code }} - {{ $section->name }}
                        </option>
                    @endforeach
                </select>

                @if ($workSections->isEmpty())
                    <p class="mt-2 text-sm text-amber-600">
                        Belum ada bagian kerja aktif. Tambahkan atau aktifkan bagian kerja di menu Master Bagian Kerja.
                    </p>
                @endif

                @error('work_section_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal penugasan --}}
            <div>
                <label for="assignment_date" class="mb-2 block text-sm font-semibold text-gray-700">
                    Tanggal Penugasan <span class="text-red-500">*</span>
                </label>

                <input type="date"
                       name="assignment_date"
                       id="assignment_date"
                       value="{{ old('assignment_date', request('date', now()->toDateString())) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm
                              text-gray-700 focus:border-indigo-500 focus:outline-none focus:ring-2
                              focus:ring-indigo-200">

                @error('assignment_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-gray-500">
                    Penugasan berlaku untuk tanggal yang dipilih.
                </p>
            </div>

            {{-- Catatan --}}
            <div>
                <label for="note" class="mb-2 block text-sm font-semibold text-gray-700">
                    Catatan <span class="font-normal text-gray-400">(Opsional)</span>
                </label>

                <textarea name="note"
                          id="note"
                          rows="3"
                          maxlength="1000"
                          placeholder="Contoh: Penugasan shift pagi di bagian produksi."
                          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm
                                 text-gray-700 placeholder:text-gray-400 focus:border-indigo-500
                                 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('note') }}</textarea>

                @error('note')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Tombol --}}
        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 bg-gray-50 px-5 py-4
                    sm:flex-row sm:justify-end sm:px-8">

            <a href="{{ route($prefix . '.work-assignments.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300
                      bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100">
                Batal
            </a>

            <button type="submit"
                    @disabled($employees->isEmpty() || $workSections->isEmpty())
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600
                           px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700
                           disabled:cursor-not-allowed disabled:opacity-50">
                <i data-lucide="save" class="h-4 w-4"></i>
                Simpan Penugasan
            </button>
        </div>

    </form>
</div>
@endsection
