@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Route Context
    |--------------------------------------------------------------------------
    */
    $routePrefix = $routePrefix
        ?? (
            request()->routeIs('hr.shifts.*')
                ? 'hr.shifts'
                : 'admin.shifts'
        );

    $isEdit = $shift->exists;
@endphp


<div class="max-w-4xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-6">

        <a
            href="{{ route($routePrefix . '.index') }}"
            class="inline-flex items-center gap-2
                   text-sm text-slate-500
                   hover:text-slate-800
                   transition mb-4"
        >
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Shift
        </a>

        <h1 class="text-2xl font-bold text-slate-900">
            {{ $title }}
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            {{ $description }}
        </p>

    </div>


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div
            class="mb-6
                   px-4 py-3
                   bg-red-50
                   border border-red-200
                   text-red-700
                   rounded-xl"
        >

            <div class="flex items-start gap-3">

                <i
                    data-lucide="circle-alert"
                    class="w-5 h-5 mt-0.5 flex-shrink-0"
                ></i>

                <div>

                    <p class="text-sm font-semibold mb-1">
                        Terdapat kesalahan pada form
                    </p>

                    <ul class="text-sm list-disc list-inside space-y-1">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- FORM CARD --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <form
            method="POST"
            action="{{ $isEdit
                ? route($routePrefix . '.update', $shift)
                : route($routePrefix . '.store') }}"
        >

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif


            {{-- FORM CONTENT --}}
            <div class="p-6 space-y-6">


                {{-- INFORMASI SHIFT --}}
                <div>

                    <div class="flex items-center gap-3 mb-4">

                        <div
                            class="w-9 h-9
                                   rounded-xl
                                   bg-blue-50
                                   text-blue-600
                                   flex items-center justify-center"
                        >
                            <i
                                data-lucide="clock-3"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="text-sm font-semibold text-slate-800">
                                Informasi Shift
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Tentukan identitas dan nama shift.
                            </p>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        {{-- KODE --}}
                        <div>

                            <label
                                for="code"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Kode Shift
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="code"
                                name="code"
                                value="{{ old('code', $shift->code) }}"
                                placeholder="Contoh: P1"
                                maxlength="20"
                                required
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                            <p class="text-xs text-slate-400 mt-1.5">
                                Kode unik untuk shift.
                            </p>

                        </div>


                        {{-- NAMA --}}
                        <div>

                            <label
                                for="name"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Nama Shift
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $shift->name) }}"
                                placeholder="Contoh: Shift Pagi"
                                maxlength="100"
                                required
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                        </div>

                    </div>

                </div>


                {{-- JAM KERJA --}}
                <div class="pt-6 border-t border-slate-100">

                    <div class="flex items-center gap-3 mb-4">

                        <div
                            class="w-9 h-9
                                   rounded-xl
                                   bg-violet-50
                                   text-violet-600
                                   flex items-center justify-center"
                        >
                            <i
                                data-lucide="timer"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="text-sm font-semibold text-slate-800">
                                Jam Kerja
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Atur waktu mulai dan selesai shift.
                            </p>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        {{-- JAM MULAI --}}
                        <div>

                            <label
                                for="start_time"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Jam Mulai
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="time"
                                id="start_time"
                                name="start_time"
                                value="{{ old('start_time', $shift->start_time ? \Carbon\Carbon::parse($shift->start_time)->format('H:i') : '') }}"
                                required
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                        </div>


                        {{-- JAM SELESAI --}}
                        <div>

                            <label
                                for="end_time"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Jam Selesai
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="time"
                                id="end_time"
                                name="end_time"
                                value="{{ old('end_time', $shift->end_time ? \Carbon\Carbon::parse($shift->end_time)->format('H:i') : '') }}"
                                required
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                        </div>


                        {{-- OVERNIGHT --}}
                        <div class="md:col-span-2">

                            <label
                                class="flex items-start gap-3
                                       p-4
                                       bg-slate-50
                                       border border-slate-200
                                       rounded-xl
                                       cursor-pointer
                                       hover:bg-slate-100
                                       transition"
                            >

                                <input
                                    type="checkbox"
                                    name="is_overnight"
                                    value="1"
                                    {{ old('is_overnight', $shift->is_overnight) ? 'checked' : '' }}
                                    class="mt-0.5
                                           w-4 h-4
                                           text-blue-600
                                           border-slate-300
                                           rounded
                                           focus:ring-blue-500"
                                >

                                <div>

                                    <div class="text-sm font-medium text-slate-800">
                                        Shift melewati tengah malam
                                    </div>

                                    <div class="text-xs text-slate-500 mt-1">
                                        Aktifkan untuk shift seperti 21:00 - 05:00.
                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>

                </div>


                {{-- ISTIRAHAT --}}
                <div class="pt-6 border-t border-slate-100">

                    <div class="flex items-center gap-3 mb-4">

                        <div
                            class="w-9 h-9
                                   rounded-xl
                                   bg-amber-50
                                   text-amber-600
                                   flex items-center justify-center"
                        >
                            <i
                                data-lucide="coffee"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="text-sm font-semibold text-slate-800">
                                Waktu Istirahat
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Opsional. Kosongkan jika tidak ada waktu istirahat.
                            </p>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        {{-- ISTIRAHAT MULAI --}}
                        <div>

                            <label
                                for="break_start"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Mulai Istirahat
                            </label>

                            <input
                                type="time"
                                id="break_start"
                                name="break_start"
                                value="{{ old('break_start', $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i') : '') }}"
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                        </div>


                        {{-- ISTIRAHAT SELESAI --}}
                        <div>

                            <label
                                for="break_end"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Selesai Istirahat
                            </label>

                            <input
                                type="time"
                                id="break_end"
                                name="break_end"
                                value="{{ old('break_end', $shift->break_end ? \Carbon\Carbon::parse($shift->break_end)->format('H:i') : '') }}"
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                        </div>

                    </div>

                </div>


                {{-- ATURAN ABSENSI --}}
                <div class="pt-6 border-t border-slate-100">

                    <div class="flex items-center gap-3 mb-4">

                        <div
                            class="w-9 h-9
                                   rounded-xl
                                   bg-emerald-50
                                   text-emerald-600
                                   flex items-center justify-center"
                        >
                            <i
                                data-lucide="shield-check"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="text-sm font-semibold text-slate-800">
                                Aturan Absensi
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Tentukan toleransi keterlambatan dan status shift.
                            </p>

                        </div>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        {{-- TOLERANSI --}}
                        <div>

                            <label
                                for="late_tolerance"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Toleransi Keterlambatan
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    id="late_tolerance"
                                    name="late_tolerance"
                                    value="{{ old('late_tolerance', $shift->late_tolerance ?? 15) }}"
                                    min="0"
                                    max="180"
                                    required
                                    class="w-full px-4 py-2.5 pr-16
                                           text-sm
                                           border border-slate-200
                                           rounded-xl
                                           focus:outline-none
                                           focus:ring-2 focus:ring-blue-500/20
                                           focus:border-blue-500"
                                >

                                <span
                                    class="absolute right-4 top-1/2
                                           -translate-y-1/2
                                           text-sm text-slate-400"
                                >
                                    menit
                                </span>

                            </div>

                        </div>


                        {{-- STATUS --}}
                        <div>

                            <label
                                for="status"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Status
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="status"
                                name="status"
                                required
                                class="w-full px-4 py-2.5
                                       text-sm
                                       border border-slate-200
                                       rounded-xl
                                       bg-white
                                       focus:outline-none
                                       focus:ring-2 focus:ring-blue-500/20
                                       focus:border-blue-500"
                            >

                                <option
                                    value="active"
                                    {{ old('status', $shift->status ?? 'active') === 'active' ? 'selected' : '' }}
                                >
                                    Aktif
                                </option>

                                <option
                                    value="inactive"
                                    {{ old('status', $shift->status) === 'inactive' ? 'selected' : '' }}
                                >
                                    Nonaktif
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                {{-- DESKRIPSI --}}
                <div class="pt-6 border-t border-slate-100">

                    <label
                        for="description"
                        class="block text-sm font-medium text-slate-700 mb-2"
                    >
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="500"
                        placeholder="Contoh: Shift kerja untuk karyawan bagian operasional."
                        class="w-full px-4 py-3
                               text-sm
                               border border-slate-200
                               rounded-xl
                               resize-none
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                    >{{ old('description', $shift->description) }}</textarea>

                    <p class="text-xs text-slate-400 mt-1.5">
                        Maksimal 500 karakter.
                    </p>

                </div>

            </div>


            {{-- FOOTER --}}
            <div
                class="px-6 py-4
                       bg-slate-50
                       border-t border-slate-200
                       flex flex-col-reverse sm:flex-row
                       sm:items-center
                       sm:justify-end
                       gap-3"
            >

                {{-- BATAL --}}
                <a
                    href="{{ route($routePrefix . '.index') }}"
                    class="inline-flex items-center justify-center
                           px-4 py-2.5
                           text-sm font-semibold
                           text-slate-600
                           bg-white
                           border border-slate-200
                           hover:bg-slate-100
                           rounded-xl
                           transition"
                >
                    Batal
                </a>


                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2
                           px-5 py-2.5
                           bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-semibold
                           rounded-xl
                           transition
                           shadow-sm"
                >

                    <i
                        data-lucide="{{ $isEdit ? 'save' : 'plus' }}"
                        class="w-4 h-4"
                    ></i>

                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Shift' }}

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
