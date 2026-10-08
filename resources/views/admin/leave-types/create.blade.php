@extends('layouts.admin')

@section('title', 'Tambah Jenis Cuti')

@section('content')

@php
    $currentRole = auth()->user()->role ?? null;

    $routePrefix = $currentRole === 'hr'
        ? 'hr.leave-types'
        : 'admin.leave-types';
@endphp

<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a
            href="{{ route($routePrefix . '.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-700"
        >
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Kembali ke Jenis Cuti
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-800">
            Tambah Jenis Cuti
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Tambahkan jenis cuti baru yang dapat digunakan karyawan.
        </p>
    </div>


    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <form
        method="POST"
        action="{{ route($routePrefix . '.store') }}"
        class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
    >

        @csrf

        <div class="space-y-6">

            {{-- CODE --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kode Jenis Cuti
                </label>

                <input
                    type="text"
                    name="code"
                    value="{{ old('code') }}"
                    maxlength="50"
                    required
                    placeholder="Contoh: CT"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm uppercase outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                <p class="mt-1.5 text-xs text-slate-500">
                    Gunakan kode singkat dan unik.
                </p>

            </div>


            {{-- NAME --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Jenis Cuti
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Cuti Tahunan"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

            </div>


            {{-- QUOTA --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kuota Default per Tahun
                </label>

                <div class="relative">

                    <input
                        type="number"
                        name="default_quota"
                        value="{{ old('default_quota', 0) }}"
                        min="0"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 pr-16
                               text-sm outline-none transition
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm text-slate-400">
                        hari
                    </span>

                </div>

            </div>


            {{-- PAID --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Pembayaran
                </label>

                <select
                    name="is_paid"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                    <option value="1" @selected(old('is_paid', '1') == '1')>
                        Dibayar
                    </option>

                    <option value="0" @selected(old('is_paid') === '0')>
                        Tidak Dibayar
                    </option>

                </select>

            </div>


            {{-- STATUS --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Status
                </label>

                <select
                    name="status"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                    <option
                        value="active"
                        @selected(old('status', 'active') === 'active')
                    >
                        Aktif
                    </option>

                    <option
                        value="inactive"
                        @selected(old('status') === 'inactive')
                    >
                        Tidak Aktif
                    </option>

                </select>

            </div>


            {{-- DESCRIPTION --}}
            <div>

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Keterangan
                    <span class="font-normal text-slate-400">
                        (Opsional)
                    </span>
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Tambahkan keterangan mengenai jenis cuti..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3
                           text-sm outline-none transition
                           focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >{{ old('description') }}</textarea>

            </div>


            {{-- BUTTON --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                <a
                    href="{{ route($routePrefix . '.index') }}"
                    class="inline-flex items-center justify-center rounded-xl
                           border border-slate-200 bg-white px-5 py-3
                           text-sm font-semibold text-slate-700
                           hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2
                           rounded-xl bg-indigo-600 px-5 py-3
                           text-sm font-semibold text-white
                           hover:bg-indigo-700"
                >
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Simpan Jenis Cuti
                </button>

            </div>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
@endpush
