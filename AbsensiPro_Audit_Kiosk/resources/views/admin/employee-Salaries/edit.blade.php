@extends('layouts.admin')

@php
    /*
    |--------------------------------------------------------------------------
    | Route Gaji Karyawan Berdasarkan Role
    |--------------------------------------------------------------------------
    */
    $salaryRoutePrefix = auth()->user()->role === 'hr'
        ? 'hr.employee-salaries'
        : 'admin.employee-salaries';
@endphp

@section('title', 'Atur Gaji Karyawan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <a
            href="{{ route($salaryRoutePrefix . '.index') }}"
            class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-indigo-600"
        >
            ← Kembali ke Gaji Karyawan
        </a>

        <div class="mt-4">
            <h1 class="text-2xl font-bold text-gray-900">
                {{ $salary ? 'Edit Gaji Karyawan' : 'Atur Gaji Karyawan' }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola komponen gaji untuk karyawan berikut.
            </p>
        </div>
    </div>


    {{-- Employee Info --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex items-center gap-4">

            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-lg font-bold text-indigo-700">
                {{ strtoupper(substr($employee->name, 0, 1)) }}
            </div>

            <div>
                <h2 class="font-semibold text-gray-900">
                    {{ $employee->name }}
                </h2>

                <p class="text-sm text-gray-500">
                    NIK: {{ $employee->nik ?? '-' }}
                </p>
            </div>

        </div>
    </div>


    {{-- Validation Error --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="font-semibold text-red-700">
                Terdapat kesalahan:
            </div>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- Success / Error Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif


    {{-- Form --}}
    <form
        method="POST"
        action="{{ route($salaryRoutePrefix . '.update', $employee) }}"
        class="space-y-6"
    >
        @csrf
        @method('PUT')


        {{-- Komponen Gaji --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h2 class="font-semibold text-gray-900">
                    Komponen Gaji
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Masukkan nominal dalam rupiah tanpa titik atau simbol Rp.
                </p>

            </div>


            <div class="grid gap-5 p-5 md:grid-cols-2">

                {{-- Gaji Pokok --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Gaji Pokok / Hari
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="basic_salary_daily"
                            min="0"
                            required
                            value="{{ old('basic_salary_daily', $salary?->basic_salary_daily ?? 0) }}"
                            class="w-full rounded-xl border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="50000"
                        >

                    </div>

                </div>


                {{-- Uang Makan --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Uang Makan / Hari
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="meal_allowance_daily"
                            min="0"
                            required
                            value="{{ old('meal_allowance_daily', $salary?->meal_allowance_daily ?? 0) }}"
                            class="w-full rounded-xl border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="15000"
                        >

                    </div>

                </div>


                {{-- Tunjangan Kesehatan --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Tunjangan Kesehatan / Hari
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="health_allowance"
                            min="0"
                            required
                            value="{{ old('health_allowance', $salary?->health_allowance ?? 0) }}"
                            class="w-full rounded-xl border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="5000"
                        >

                    </div>

                    <p class="mt-1 text-xs text-gray-500">
                        Nominal tunjangan kesehatan yang dihitung per hari kerja.
                    </p>

                </div>


                {{-- Uang Makan Minggu --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Tambahan Uang Makan Masuk Hari Minggu
                        <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="sunday_meal_allowance"
                            min="0"
                            required
                            value="{{ old('sunday_meal_allowance', $salary?->sunday_meal_allowance ?? 0) }}"
                            class="w-full rounded-xl border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="15000"
                        >

                    </div>

                    <p class="mt-1 text-xs text-gray-500">
                        Tambahan uang makan apabila karyawan masuk pada hari Minggu.
                    </p>

                </div>

            </div>

        </div>


        {{-- Rekening --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h2 class="font-semibold text-gray-900">
                    Informasi Rekening
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Digunakan untuk informasi pembayaran gaji.
                </p>

            </div>


            <div class="grid gap-5 p-5 md:grid-cols-2">

                {{-- Bank --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Nama Bank
                    </label>

                    <input
                        type="text"
                        name="bank_name"
                        maxlength="100"
                        value="{{ old('bank_name', $salary?->bank_name ?? '') }}"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Contoh: BCA"
                    >

                </div>


                {{-- No Rekening --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Nomor Rekening
                    </label>

                    <input
                        type="text"
                        name="bank_account"
                        maxlength="50"
                        value="{{ old('bank_account', $salary?->bank_account ?? '') }}"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Contoh: 1234567890"
                    >

                </div>


                {{-- Pemilik Rekening --}}
                <div class="md:col-span-2">

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Nama Pemilik Rekening
                    </label>

                    <input
                        type="text"
                        name="account_holder"
                        maxlength="150"
                        value="{{ old('account_holder', $salary?->account_holder ?? $employee->name) }}"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Nama pemilik rekening"
                    >

                </div>

            </div>

        </div>


        {{-- Pengaturan --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">

                <h2 class="font-semibold text-gray-900">
                    Pengaturan Gaji
                </h2>

            </div>


            <div class="grid gap-5 p-5 md:grid-cols-2">

                {{-- Effective Date --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Berlaku Mulai
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        name="effective_date"
                        required
                        value="{{ old('effective_date', $salary?->effective_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- Status --}}
                <div>

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Status
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="status"
                        required
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option
                            value="active"
                            @selected(old('status', $salary?->status ?? 'active') === 'active')
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            @selected(old('status', $salary?->status ?? 'active') === 'inactive')
                        >
                            Tidak Aktif
                        </option>

                    </select>

                </div>


                {{-- Catatan --}}
                <div class="md:col-span-2">

                    <label class="mb-1 block text-sm font-medium text-gray-700">
                        Catatan
                    </label>

                    <textarea
                        name="note"
                        rows="3"
                        maxlength="2000"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Catatan mengenai gaji karyawan..."
                    >{{ old('note', $salary?->note ?? '') }}</textarea>

                </div>

            </div>

        </div>


        {{-- Action --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            <a
                href="{{ route($salaryRoutePrefix . '.index') }}"
                class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
            >
                Simpan Data Gaji
            </button>

        </div>

    </form>

</div>
@endsection