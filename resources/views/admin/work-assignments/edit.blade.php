@extends('layouts.admin')

@section('title', 'Edit Penugasan Bagian Kerja')

@section('content')
@php
    $prefix = auth()->user()->role === 'hr' ? 'hr' : 'admin';
@endphp

<div class="p-4 md:p-6">
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route($prefix . '.work-assignments.index', ['date' => $workAssignment->assignment_date->toDateString()]) }}"
               class="text-sm text-indigo-600 hover:text-indigo-800">
                &larr; Kembali ke Penugasan Bagian Kerja
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Edit Penugasan Bagian Kerja
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui penempatan karyawan sesuai kebutuhan operasional.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-gray-200 bg-white p-5 md:p-6">
            <form method="POST"
                  action="{{ route($prefix . '.work-assignments.update', $workAssignment) }}"
                  class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="employee_id"
                           class="mb-1 block text-sm font-medium text-gray-700">
                        Karyawan <span class="text-red-500">*</span>
                    </label>

                    <select id="employee_id"
                            name="employee_id"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected((string) old('employee_id', $workAssignment->employee_id) === (string) $employee->id)>
                                {{ $employee->nik ? $employee->nik . ' - ' : '' }}{{ $employee->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('employee_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="work_section_id"
                           class="mb-1 block text-sm font-medium text-gray-700">
                        Bagian Kerja <span class="text-red-500">*</span>
                    </label>

                    <select id="work_section_id"
                            name="work_section_id"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">-- Pilih Bagian Kerja --</option>
                        @foreach ($workSections as $section)
                            <option value="{{ $section->id }}"
                                @selected((string) old('work_section_id', $workAssignment->work_section_id) === (string) $section->id)>
                                {{ $section->code }} - {{ $section->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('work_section_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="assignment_date"
                           class="mb-1 block text-sm font-medium text-gray-700">
                        Tanggal Penugasan <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           id="assignment_date"
                           name="assignment_date"
                           value="{{ old('assignment_date', $workAssignment->assignment_date->toDateString()) }}"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    @error('assignment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="note"
                           class="mb-1 block text-sm font-medium text-gray-700">
                        Catatan
                    </label>

                    <textarea id="note"
                              name="note"
                              rows="3"
                              maxlength="1000"
                              placeholder="Catatan tambahan (opsional)"
                              class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('note', $workAssignment->note) }}</textarea>

                    @error('note')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route($prefix . '.work-assignments.index', ['date' => $workAssignment->assignment_date->toDateString()]) }}"
                       class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection