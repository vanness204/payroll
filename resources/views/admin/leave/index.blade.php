@extends('layouts.admin')

@section('title', 'Manajemen Cuti')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE PREFIX
    |--------------------------------------------------------------------------
    | Manager -> manager.leave.*
    | HR      -> hr.leave.*
    | Admin   -> admin.leave.*
    */
    if (request()->routeIs('manager.leave.*')) {
        $leaveRoutePrefix = 'manager.leave';
    } elseif (request()->routeIs('hr.leave.*')) {
        $leaveRoutePrefix = 'hr.leave';
    } else {
        $leaveRoutePrefix = 'admin.leave';
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS AKTIF
    |--------------------------------------------------------------------------
    | Controller default = pending
    */
    $currentStatus = request()->input('status', 'pending');
@endphp


<div class="space-y-6">


    {{-- ================================================================
         HEADER
    ================================================================= --}}

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Manajemen Cuti
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola pengajuan cuti karyawan
            </p>

        </div>

    </div>



    {{-- ================================================================
         STATISTICS
    ================================================================= --}}

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">


        {{-- ============================================================
             SEMUA
        ============================================================= --}}

        <a
            href="{{ route(
                $leaveRoutePrefix . '.index',
                ['status' => 'all']
            ) }}"
            class="bg-white rounded-2xl border border-slate-200 p-5
                   hover:shadow-md transition
                   {{ in_array($currentStatus, ['', 'all'], true)
                       ? 'ring-2 ring-blue-500'
                       : '' }}"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Semua
                    </p>

                    <p class="text-2xl font-bold text-slate-800 mt-1">
                        {{ $counts['all'] ?? 0 }}
                    </p>

                </div>


                <div
                    class="w-11 h-11 rounded-xl bg-blue-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="files"
                        class="w-5 h-5 text-blue-600"
                    ></i>

                </div>

            </div>

        </a>



        {{-- ============================================================
             PENDING
        ============================================================= --}}

        <a
            href="{{ route(
                $leaveRoutePrefix . '.index',
                ['status' => 'pending']
            ) }}"
            class="bg-white rounded-2xl border border-slate-200 p-5
                   hover:shadow-md transition
                   {{ $currentStatus === 'pending'
                       ? 'ring-2 ring-amber-500'
                       : '' }}"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Menunggu
                    </p>

                    <p class="text-2xl font-bold text-amber-600 mt-1">
                        {{ $counts['pending'] ?? 0 }}
                    </p>

                </div>


                <div
                    class="w-11 h-11 rounded-xl bg-amber-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="clock-3"
                        class="w-5 h-5 text-amber-600"
                    ></i>

                </div>

            </div>

        </a>



        {{-- ============================================================
             APPROVED
        ============================================================= --}}

        <a
            href="{{ route(
                $leaveRoutePrefix . '.index',
                ['status' => 'approved']
            ) }}"
            class="bg-white rounded-2xl border border-slate-200 p-5
                   hover:shadow-md transition
                   {{ $currentStatus === 'approved'
                       ? 'ring-2 ring-emerald-500'
                       : '' }}"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Disetujui
                    </p>

                    <p class="text-2xl font-bold text-emerald-600 mt-1">
                        {{ $counts['approved'] ?? 0 }}
                    </p>

                </div>


                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="circle-check"
                        class="w-5 h-5 text-emerald-600"
                    ></i>

                </div>

            </div>

        </a>



        {{-- ============================================================
             REJECTED
        ============================================================= --}}

        <a
            href="{{ route(
                $leaveRoutePrefix . '.index',
                ['status' => 'rejected']
            ) }}"
            class="bg-white rounded-2xl border border-slate-200 p-5
                   hover:shadow-md transition
                   {{ $currentStatus === 'rejected'
                       ? 'ring-2 ring-red-500'
                       : '' }}"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Ditolak
                    </p>

                    <p class="text-2xl font-bold text-red-600 mt-1">
                        {{ $counts['rejected'] ?? 0 }}
                    </p>

                </div>


                <div
                    class="w-11 h-11 rounded-xl bg-red-50
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="circle-x"
                        class="w-5 h-5 text-red-600"
                    ></i>

                </div>

            </div>

        </a>



        {{-- ============================================================
             CANCELLED
        ============================================================= --}}

        <a
            href="{{ route(
                $leaveRoutePrefix . '.index',
                ['status' => 'cancelled']
            ) }}"
            class="bg-white rounded-2xl border border-slate-200 p-5
                   hover:shadow-md transition
                   {{ $currentStatus === 'cancelled'
                       ? 'ring-2 ring-slate-500'
                       : '' }}"
        >

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Dibatalkan
                    </p>

                    <p class="text-2xl font-bold text-slate-600 mt-1">
                        {{ $counts['cancelled'] ?? 0 }}
                    </p>

                </div>


                <div
                    class="w-11 h-11 rounded-xl bg-slate-100
                           flex items-center justify-center"
                >

                    <i
                        data-lucide="ban"
                        class="w-5 h-5 text-slate-600"
                    ></i>

                </div>

            </div>

        </a>

    </div>



    {{-- ================================================================
         FILTER
    ================================================================= --}}

    <div class="bg-white rounded-2xl border border-slate-200 p-5">


        <form
            method="GET"
            action="{{ route($leaveRoutePrefix . '.index') }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-4"
        >


            {{-- ========================================================
                 SEARCH
            ========================================================= --}}

            <div class="md:col-span-2">

                <label
                    class="block text-sm font-medium text-slate-700 mb-2"
                >
                    Cari Karyawan
                </label>


                <div class="relative">

                    <i
                        data-lucide="search"
                        class="absolute left-3 top-1/2
                               -translate-y-1/2
                               w-4 h-4 text-slate-400"
                    ></i>


                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, NIK, atau email..."
                        class="w-full
                               pl-10 pr-4 py-2.5
                               rounded-xl
                               border border-slate-300
                               focus:ring-2
                               focus:ring-blue-500
                               focus:border-blue-500"
                    >

                </div>

            </div>



            {{-- ========================================================
                 STATUS
            ========================================================= --}}

            <div>

                <label
                    class="block text-sm font-medium text-slate-700 mb-2"
                >
                    Status
                </label>


                <select
                    name="status"
                    class="w-full
                           px-4 py-2.5
                           rounded-xl
                           border border-slate-300
                           focus:ring-2
                           focus:ring-blue-500
                           focus:border-blue-500"
                >

                    <option
                        value="all"
                        {{ in_array($currentStatus, ['', 'all'], true)
                            ? 'selected'
                            : '' }}
                    >
                        Semua Status
                    </option>


                    <option
                        value="pending"
                        {{ $currentStatus === 'pending'
                            ? 'selected'
                            : '' }}
                    >
                        Menunggu
                    </option>


                    <option
                        value="approved"
                        {{ $currentStatus === 'approved'
                            ? 'selected'
                            : '' }}
                    >
                        Disetujui
                    </option>


                    <option
                        value="rejected"
                        {{ $currentStatus === 'rejected'
                            ? 'selected'
                            : '' }}
                    >
                        Ditolak
                    </option>


                    <option
                        value="cancelled"
                        {{ $currentStatus === 'cancelled'
                            ? 'selected'
                            : '' }}
                    >
                        Dibatalkan
                    </option>

                </select>

            </div>



            {{-- ========================================================
                 BUTTONS
            ========================================================= --}}

            <div class="md:col-span-3 flex flex-wrap gap-2">


                {{-- CARI --}}

                <button
                    type="submit"
                    class="inline-flex
                           items-center
                           gap-2
                           px-5 py-2.5
                           rounded-xl
                           bg-blue-600
                           text-white
                           font-medium
                           hover:bg-blue-700
                           transition"
                >

                    <i
                        data-lucide="search"
                        class="w-4 h-4"
                    ></i>

                    Cari

                </button>



                {{-- RESET --}}

                <a
                    href="{{ route($leaveRoutePrefix . '.index') }}"
                    class="inline-flex
                           items-center
                           gap-2
                           px-5 py-2.5
                           rounded-xl
                           bg-slate-100
                           text-slate-700
                           font-medium
                           hover:bg-slate-200
                           transition"
                >

                    <i
                        data-lucide="rotate-ccw"
                        class="w-4 h-4"
                    ></i>

                    Reset

                </a>

            </div>


        </form>

    </div>



    {{-- ================================================================
         TABLE
    ================================================================= --}}

    <div
        class="bg-white
               rounded-2xl
               border border-slate-200
               overflow-hidden"
    >


        {{-- TABLE HEADER --}}

        <div
            class="px-6 py-5
                   border-b border-slate-200"
        >

            <div
                class="flex
                       items-center
                       justify-between
                       gap-3"
            >

                <div>

                    <h2
                        class="text-lg font-semibold text-slate-800"
                    >
                        Pengajuan Cuti
                    </h2>


                    <p
                        class="text-sm
                               text-slate-500
                               mt-1"
                    >
                        Daftar pengajuan cuti karyawan
                    </p>

                </div>


                <div
                    class="text-sm text-slate-500"
                >
                    {{ $requests->total() }} data
                </div>

            </div>

        </div>



        {{-- ============================================================
             DATA ADA
        ============================================================= --}}

        @if($requests->count() > 0)


            <div class="overflow-x-auto">

                <table class="w-full">


                    {{-- TABLE HEADER --}}

                    <thead
                        class="bg-slate-50
                               border-b
                               border-slate-200"
                    >

                        <tr>

                            <th
                                class="px-6 py-4
                                       text-left
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Karyawan
                            </th>


                            <th
                                class="px-6 py-4
                                       text-left
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Jenis Cuti
                            </th>


                            <th
                                class="px-6 py-4
                                       text-left
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Periode
                            </th>


                            <th
                                class="px-6 py-4
                                       text-center
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Hari
                            </th>


                            <th
                                class="px-6 py-4
                                       text-center
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Status
                            </th>


                            <th
                                class="px-6 py-4
                                       text-right
                                       text-xs
                                       font-semibold
                                       text-slate-500
                                       uppercase"
                            >
                                Aksi
                            </th>

                        </tr>

                    </thead>



                    {{-- TABLE BODY --}}

                    <tbody
                        class="divide-y divide-slate-100"
                    >


                        @foreach($requests as $request)

                            <tr
                                class="hover:bg-slate-50
                                       transition"
                            >


                                {{-- =================================================
                                     KARYAWAN
                                ================================================== --}}

                                <td class="px-6 py-4">

                                    <div
                                        class="flex
                                               items-center
                                               gap-3"
                                    >


                                        @if($request->employee?->photo)

                                            <img
                                                src="{{ asset(
                                                    'storage/' .
                                                    $request->employee->photo
                                                ) }}"
                                                class="w-10 h-10
                                                       rounded-full
                                                       object-cover
                                                       border
                                                       border-slate-200"
                                                alt="{{ $request->employee->name }}"
                                            >

                                        @else

                                            <div
                                                class="w-10 h-10
                                                       rounded-full
                                                       bg-blue-100
                                                       flex
                                                       items-center
                                                       justify-center"
                                            >

                                                <span
                                                    class="text-sm
                                                           font-bold
                                                           text-blue-600"
                                                >
                                                    {{ strtoupper(
                                                        substr(
                                                            $request->employee->name ?? '?',
                                                            0,
                                                            1
                                                        )
                                                    ) }}
                                                </span>

                                            </div>

                                        @endif


                                        <div>

                                            <p
                                                class="font-semibold
                                                       text-slate-800"
                                            >
                                                {{ $request->employee->name ?? '-' }}
                                            </p>


                                            <p
                                                class="text-xs
                                                       text-slate-500"
                                            >
                                                {{ $request->employee->nik ?? '-' }}
                                            </p>


                                            @if($request->employee?->departmentRelation)

                                                <p
                                                    class="text-xs
                                                           text-slate-400"
                                                >
                                                    {{ $request->employee->departmentRelation->name }}
                                                </p>

                                            @endif

                                        </div>

                                    </div>

                                </td>



                                {{-- =================================================
                                     JENIS CUTI
                                ================================================== --}}

                                <td class="px-6 py-4">

                                    <p
                                        class="font-medium
                                               text-slate-800"
                                    >
                                        {{ $request->leaveType->name ?? '-' }}
                                    </p>


                                    @if($request->leaveType?->code)

                                        <p
                                            class="text-xs
                                                   text-slate-400
                                                   mt-1"
                                        >
                                            {{ $request->leaveType->code }}
                                        </p>

                                    @endif

                                </td>



                                {{-- =================================================
                                     PERIODE
                                ================================================== --}}

                                <td class="px-6 py-4">

                                    <p
                                        class="text-sm
                                               font-medium
                                               text-slate-800"
                                    >

                                        {{ $request->start_date?->format('d/m/Y') }}

                                        <span
                                            class="text-slate-400 mx-1"
                                        >
                                            -
                                        </span>

                                        {{ $request->end_date?->format('d/m/Y') }}

                                    </p>


                                    <p
                                        class="text-xs
                                               text-slate-500
                                               mt-1"
                                    >
                                        Diajukan
                                        {{ $request->created_at?->format('d/m/Y H:i') }}
                                    </p>

                                </td>



                                {{-- =================================================
                                     HARI
                                ================================================== --}}

                                <td
                                    class="px-6 py-4
                                           text-center"
                                >

                                    <span
                                        class="inline-flex
                                               items-center
                                               justify-center
                                               min-w-8
                                               px-2.5 py-1
                                               rounded-lg
                                               bg-blue-50
                                               text-blue-700
                                               font-semibold
                                               text-sm"
                                    >
                                        {{ $request->total_days }}
                                    </span>

                                </td>



                                {{-- =================================================
                                     STATUS
                                ================================================== --}}

                                <td
                                    class="px-6 py-4
                                           text-center"
                                >

                                    @switch($request->status)


                                        {{-- PENDING --}}

                                        @case('pending')

                                            <span
                                                class="inline-flex
                                                       items-center
                                                       gap-1.5
                                                       px-3 py-1.5
                                                       rounded-full
                                                       bg-amber-50
                                                       text-amber-700
                                                       text-xs
                                                       font-semibold"
                                            >

                                                <span
                                                    class="w-1.5 h-1.5
                                                           rounded-full
                                                           bg-amber-500"
                                                ></span>

                                                Menunggu

                                            </span>

                                            @break



                                        {{-- APPROVED --}}

                                        @case('approved')

                                            <span
                                                class="inline-flex
                                                       items-center
                                                       gap-1.5
                                                       px-3 py-1.5
                                                       rounded-full
                                                       bg-emerald-50
                                                       text-emerald-700
                                                       text-xs
                                                       font-semibold"
                                            >

                                                <i
                                                    data-lucide="check"
                                                    class="w-3.5 h-3.5"
                                                ></i>

                                                Disetujui

                                            </span>

                                            @break



                                        {{-- REJECTED --}}

                                        @case('rejected')

                                            <span
                                                class="inline-flex
                                                       items-center
                                                       gap-1.5
                                                       px-3 py-1.5
                                                       rounded-full
                                                       bg-red-50
                                                       text-red-700
                                                       text-xs
                                                       font-semibold"
                                                >

                                                <i
                                                    data-lucide="x"
                                                    class="w-3.5 h-3.5"
                                                ></i>

                                                Ditolak

                                            </span>

                                            @break



                                        {{-- CANCELLED --}}

                                        @case('cancelled')

                                            <span
                                                class="inline-flex
                                                       items-center
                                                       gap-1.5
                                                       px-3 py-1.5
                                                       rounded-full
                                                       bg-slate-100
                                                       text-slate-600
                                                       text-xs
                                                       font-semibold"
                                            >

                                                <i
                                                    data-lucide="ban"
                                                    class="w-3.5 h-3.5"
                                                ></i>

                                                Dibatalkan

                                            </span>

                                            @break



                                        {{-- DEFAULT --}}

                                        @default

                                            <span
                                                class="text-xs
                                                       text-slate-500"
                                            >
                                                {{ ucfirst($request->status) }}
                                            </span>

                                    @endswitch

                                </td>



                                {{-- =================================================
                                     AKSI
                                ================================================== --}}

                                <td
                                    class="px-6 py-4
                                           text-right"
                                >

                                    <a
                                        href="{{ route(
                                            $leaveRoutePrefix . '.show',
                                            $request
                                        ) }}"
                                        class="inline-flex
                                               items-center
                                               gap-2
                                               px-3.5 py-2
                                               rounded-xl
                                               bg-slate-100
                                               text-slate-700
                                               text-sm
                                               font-medium
                                               hover:bg-blue-50
                                               hover:text-blue-600
                                               transition"
                                    >

                                        <i
                                            data-lucide="eye"
                                            class="w-4 h-4"
                                        ></i>

                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>



            {{-- ============================================================
                 PAGINATION
            ============================================================= --}}

            @if($requests->hasPages())

                <div
                    class="px-6 py-4
                           border-t
                           border-slate-200"
                >

                    {{ $requests->links() }}

                </div>

            @endif



        @else


            {{-- ============================================================
                 EMPTY
            ============================================================= --}}

            <div
                class="py-16
                       px-6
                       text-center"
            >

                <div
                    class="w-16 h-16
                           mx-auto
                           rounded-2xl
                           bg-slate-100
                           flex
                           items-center
                           justify-center
                           mb-4"
                >

                    <i
                        data-lucide="calendar-off"
                        class="w-8 h-8
                               text-slate-400"
                    ></i>

                </div>


                <h3
                    class="text-lg
                           font-semibold
                           text-slate-700"
                >
                    Belum ada pengajuan cuti
                </h3>


                <p
                    class="text-sm
                           text-slate-500
                           mt-1"
                >
                    Data pengajuan cuti akan muncul di sini.
                </p>

            </div>

        @endif

    </div>

</div>



{{-- ================================================================
     LUCIDE
================================================================= --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});

</script>

@endpush

@endsection
