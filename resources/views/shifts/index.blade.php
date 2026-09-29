@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Route Context
    |--------------------------------------------------------------------------
    | Menentukan apakah halaman sedang digunakan oleh Admin atau HR.
    */
    $routePrefix = request()->routeIs('hr.shifts.*')
        ? 'hr.shifts'
        : 'admin.shifts';
@endphp


<div class="max-w-7xl mx-auto">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Shift
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola konfigurasi jam kerja dan shift karyawan.
            </p>
        </div>

        <a
            href="{{ route($routePrefix . '.create') }}"
            class="inline-flex items-center justify-center gap-2
                   px-4 py-2.5
                   bg-blue-600 hover:bg-blue-700
                   text-white text-sm font-semibold
                   rounded-xl transition shadow-sm"
        >
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Shift
        </a>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))

        <div
            class="mb-6 flex items-center gap-3
                   px-4 py-3
                   bg-emerald-50
                   border border-emerald-200
                   text-emerald-700
                   rounded-xl"
        >
            <i data-lucide="circle-check" class="w-5 h-5"></i>

            <span class="text-sm font-medium">
                {{ session('success') }}
            </span>
        </div>

    @endif


    {{-- ERROR MESSAGE --}}
    @if(session('error'))

        <div
            class="mb-6 flex items-center gap-3
                   px-4 py-3
                   bg-red-50
                   border border-red-200
                   text-red-700
                   rounded-xl"
        >
            <i data-lucide="circle-alert" class="w-5 h-5"></i>

            <span class="text-sm font-medium">
                {{ session('error') }}
            </span>
        </div>

    @endif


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
                        Terjadi kesalahan
                    </p>

                    <ul class="text-sm list-disc list-inside space-y-0.5">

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


    {{-- CARD --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        {{-- TOOLBAR --}}
        <div class="p-5 border-b border-slate-200">

            <form
                method="GET"
                action="{{ route($routePrefix . '.index') }}"
                class="flex flex-col lg:flex-row gap-3"
            >

                {{-- SEARCH --}}
                <div class="relative flex-1">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode atau nama shift..."
                        class="w-full pl-10 pr-4 py-2.5
                               text-sm
                               border border-slate-200
                               rounded-xl
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                    >

                </div>


                {{-- STATUS --}}
                <div class="relative">

                    <select
                        name="status"
                        onchange="this.form.submit()"
                        class="appearance-none
                               w-full lg:w-44
                               pl-4 pr-10 py-2.5
                               text-sm
                               border border-slate-200
                               rounded-xl
                               bg-white
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="active"
                            {{ request('status') === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            {{ request('status') === 'inactive' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>

                    </select>

                </div>


                {{-- SEARCH BUTTON --}}
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2
                           px-4 py-2.5
                           bg-slate-900 hover:bg-slate-800
                           text-white text-sm font-semibold
                           rounded-xl transition"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Cari
                </button>

            </form>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-50 border-b border-slate-200">

                    <tr>

                        <th class="px-5 py-4 text-left font-semibold text-slate-600">
                            Shift
                        </th>

                        <th class="px-5 py-4 text-left font-semibold text-slate-600">
                            Jam Kerja
                        </th>

                        <th class="px-5 py-4 text-left font-semibold text-slate-600">
                            Istirahat
                        </th>

                        <th class="px-5 py-4 text-left font-semibold text-slate-600">
                            Toleransi
                        </th>

                        <th class="px-5 py-4 text-left font-semibold text-slate-600">
                            Status
                        </th>

                        <th class="px-5 py-4 text-right font-semibold text-slate-600">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($shifts as $shift)

                        <tr class="hover:bg-slate-50/70 transition">

                            {{-- SHIFT --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-10 h-10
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

                                        <div class="font-semibold text-slate-800">
                                            {{ $shift->name }}
                                        </div>

                                        <div class="text-xs text-slate-500 mt-0.5">
                                            {{ $shift->code }}
                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- JAM KERJA --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-2">

                                    <span class="font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}
                                    </span>

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                    <span class="font-semibold text-slate-800">
                                        {{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}
                                    </span>

                                </div>

                                @if($shift->is_overnight)

                                    <span
                                        class="inline-flex items-center gap-1
                                               mt-1
                                               text-xs text-violet-600"
                                    >
                                        <i
                                            data-lucide="moon"
                                            class="w-3 h-3"
                                        ></i>

                                        Shift malam
                                    </span>

                                @endif

                            </td>


                            {{-- ISTIRAHAT --}}
                            <td class="px-5 py-4 text-slate-600">

                                @if($shift->break_start && $shift->break_end)

                                    {{ \Carbon\Carbon::parse($shift->break_start)->format('H:i') }}

                                    <span class="text-slate-400">
                                        -
                                    </span>

                                    {{ \Carbon\Carbon::parse($shift->break_end)->format('H:i') }}

                                @else

                                    <span class="text-slate-400">
                                        Tidak ada
                                    </span>

                                @endif

                            </td>


                            {{-- TOLERANSI --}}
                            <td class="px-5 py-4">

                                <span class="text-slate-700">
                                    {{ $shift->late_tolerance }} menit
                                </span>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-5 py-4">

                                @if($shift->status === 'active')

                                    <span
                                        class="inline-flex items-center gap-1.5
                                               px-2.5 py-1
                                               rounded-full
                                               bg-emerald-50
                                               text-emerald-700
                                               text-xs font-semibold"
                                    >

                                        <span
                                            class="w-1.5 h-1.5
                                                   bg-emerald-500
                                                   rounded-full"
                                        ></span>

                                        Aktif

                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center gap-1.5
                                               px-2.5 py-1
                                               rounded-full
                                               bg-slate-100
                                               text-slate-600
                                               text-xs font-semibold"
                                    >

                                        <span
                                            class="w-1.5 h-1.5
                                                   bg-slate-400
                                                   rounded-full"
                                        ></span>

                                        Nonaktif

                                    </span>

                                @endif

                            </td>


                            {{-- ACTION --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route($routePrefix . '.edit', $shift) }}"
                                        title="Edit"
                                        class="p-2
                                               text-slate-500
                                               hover:text-blue-600
                                               hover:bg-blue-50
                                               rounded-lg
                                               transition"
                                    >

                                        <i
                                            data-lucide="pencil"
                                            class="w-4 h-4"
                                        ></i>

                                    </a>


                                    {{-- TOGGLE STATUS --}}
                                    <form
                                        action="{{ route($routePrefix . '.toggle-status', $shift) }}"
                                        method="POST"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            title="{{ $shift->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            class="p-2
                                                   text-slate-500
                                                   hover:text-amber-600
                                                   hover:bg-amber-50
                                                   rounded-lg
                                                   transition"
                                        >

                                            <i
                                                data-lucide="{{ $shift->status === 'active' ? 'pause-circle' : 'play-circle' }}"
                                                class="w-4 h-4"
                                            ></i>

                                        </button>

                                    </form>


                                    {{-- DELETE --}}
                                    <form
                                        action="{{ route($routePrefix . '.destroy', $shift) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus shift ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus"
                                            class="p-2
                                                   text-slate-500
                                                   hover:text-red-600
                                                   hover:bg-red-50
                                                   rounded-lg
                                                   transition"
                                        >

                                            <i
                                                data-lucide="trash-2"
                                                class="w-4 h-4"
                                            ></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        {{-- EMPTY STATE --}}
                        <tr>

                            <td
                                colspan="6"
                                class="px-5 py-16 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <div
                                        class="w-14 h-14
                                               rounded-2xl
                                               bg-slate-100
                                               flex items-center justify-center
                                               mb-4"
                                    >

                                        <i
                                            data-lucide="clock-3"
                                            class="w-7 h-7 text-slate-400"
                                        ></i>

                                    </div>


                                    <h3 class="font-semibold text-slate-800">
                                        Belum ada shift
                                    </h3>


                                    <p class="text-sm text-slate-500 mt-1">
                                        Tambahkan shift kerja pertama untuk perusahaan.
                                    </p>


                                    {{-- TAMBAH SHIFT --}}
                                    <a
                                        href="{{ route($routePrefix . '.create') }}"
                                        class="mt-4 inline-flex items-center gap-2
                                               px-4 py-2.5
                                               bg-blue-600 hover:bg-blue-700
                                               text-white text-sm font-semibold
                                               rounded-xl transition"
                                    >

                                        <i
                                            data-lucide="plus"
                                            class="w-4 h-4"
                                        ></i>

                                        Tambah Shift

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($shifts->hasPages())

            <div class="px-5 py-4 border-t border-slate-200">

                {{ $shifts->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
