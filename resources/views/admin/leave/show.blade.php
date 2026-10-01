@extends('layouts.admin')

@section('title', 'Detail Pengajuan Cuti')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE PREFIX
    |--------------------------------------------------------------------------
    | Menentukan prefix route berdasarkan role pengguna.
    |
    | ADMIN
    |   admin.leave.*
    |
    | HR
    |   hr.leave.*
    |
    | MANAGER
    |   manager.leave.*
    |
    | Dengan begitu halaman detail cuti yang sama dapat digunakan
    | oleh Admin, HR, maupun Manager tanpa mengarahkan kembali
    | ke URL /admin/cuti.
    |--------------------------------------------------------------------------
    */

    $currentRole = auth()->user()->role ?? null;

    if ($currentRole === 'manager') {

        $leaveRoutePrefix = 'manager.leave';

    } elseif ($currentRole === 'hr') {

        $leaveRoutePrefix = 'hr.leave';

    } else {

        $leaveRoutePrefix = 'admin.leave';

    }
@endphp

<div class="min-h-screen bg-slate-50 py-6">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">


        {{-- =============================================================
             HEADER
        ============================================================= --}}

        <div class="mb-6">

            <div
                class="flex flex-col gap-4
                       sm:flex-row
                       sm:items-center
                       sm:justify-between"
            >

                <div>

                    {{-- BREADCRUMB --}}
                    <div
                        class="mb-2
                               flex items-center gap-2
                               text-sm text-slate-500"
                    >

                        <a
                            href="{{ route($leaveRoutePrefix . '.index') }}"
                            class="hover:text-indigo-600"
                        >
                            Cuti
                        </a>

                        <span>/</span>

                        <span>
                            Detail Pengajuan
                        </span>

                    </div>


                    <h1
                        class="text-2xl
                               font-bold
                               text-slate-900"
                    >
                        Detail Pengajuan Cuti
                    </h1>


                    <p
                        class="mt-1
                               text-sm
                               text-slate-500"
                    >
                        Informasi lengkap pengajuan cuti karyawan.
                    </p>

                </div>


                {{-- KEMBALI --}}
                <a
                    href="{{ route($leaveRoutePrefix . '.index') }}"
                    class="inline-flex
                           items-center
                           justify-center
                           gap-2
                           rounded-xl
                           border
                           border-slate-300
                           bg-white
                           px-4
                           py-2.5
                           text-sm
                           font-semibold
                           text-slate-700
                           shadow-sm
                           transition
                           hover:bg-slate-50"
                >

                    <i
                        data-lucide="arrow-left"
                        class="h-4 w-4"
                    ></i>

                    Kembali

                </a>

            </div>

        </div>



        {{-- =============================================================
             ALERT SUCCESS
        ============================================================= --}}

        @if(session('success'))

            <div
                class="mb-6
                       flex items-start gap-3
                       rounded-xl
                       border
                       border-emerald-200
                       bg-emerald-50
                       p-4
                       text-emerald-800"
            >

                <i
                    data-lucide="circle-check"
                    class="mt-0.5
                           h-5 w-5
                           shrink-0"
                ></i>


                <div
                    class="text-sm
                           font-medium"
                >
                    {{ session('success') }}
                </div>

            </div>

        @endif



        {{-- =============================================================
             ALERT ERROR
        ============================================================= --}}

        @if(session('error'))

            <div
                class="mb-6
                       flex items-start gap-3
                       rounded-xl
                       border
                       border-red-200
                       bg-red-50
                       p-4
                       text-red-800"
            >

                <i
                    data-lucide="circle-alert"
                    class="mt-0.5
                           h-5 w-5
                           shrink-0"
                ></i>


                <div
                    class="text-sm
                           font-medium"
                >
                    {{ session('error') }}
                </div>

            </div>

        @endif



        {{-- =============================================================
             CONTENT
        ============================================================= --}}

        <div
            class="grid
                   grid-cols-1
                   gap-6
                   lg:grid-cols-3"
        >


            {{-- =========================================================
                 KOLOM UTAMA
            ========================================================= --}}

            <div
                class="space-y-6
                       lg:col-span-2"
            >


                {{-- =====================================================
                     DATA PENGAJU
                ====================================================== --}}

                <div
                    class="overflow-hidden
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-sm"
                >

                    <div
                        class="border-b
                               border-slate-200
                               px-6
                               py-5"
                    >

                        <div
                            class="flex
                                   items-center
                                   gap-3"
                        >

                            <div
                                class="flex
                                       h-10 w-10
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-indigo-100
                                       text-indigo-600"
                            >

                                <i
                                    data-lucide="user"
                                    class="h-5 w-5"
                                ></i>

                            </div>


                            <div>

                                <h2
                                    class="font-bold
                                           text-slate-900"
                                >
                                    Data Karyawan
                                </h2>


                                <p
                                    class="text-sm
                                           text-slate-500"
                                >
                                    Informasi karyawan yang mengajukan cuti.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6">

                        <div
                            class="grid
                                   grid-cols-1
                                   gap-5
                                   sm:grid-cols-2"
                        >


                            {{-- NAMA --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Nama Karyawan
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->employee->name ?? '-' }}
                                </p>

                            </div>



                            {{-- NIK --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    NIK
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->employee->nik ?? '-' }}
                                </p>

                            </div>



                            {{-- EMAIL --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Email
                                </p>


                                <p
                                    class="mt-1
                                           text-slate-700"
                                >
                                    {{ $leaveRequest->employee->email ?? '-' }}
                                </p>

                            </div>



                            {{-- TELEPON --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    No. Telepon
                                </p>


                                <p
                                    class="mt-1
                                           text-slate-700"
                                >
                                    {{ $leaveRequest->employee->phone ?? '-' }}
                                </p>

                            </div>



                            {{-- DEPARTEMEN --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Departemen
                                </p>


                                <p
                                    class="mt-1
                                           text-slate-700"
                                >
                                    {{ $leaveRequest->employee->departmentRelation->name ?? '-' }}
                                </p>

                            </div>



                            {{-- LOKASI --}}

                            <div class="sm:col-span-2">

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Lokasi Kerja
                                </p>


                                <p
                                    class="mt-1
                                           text-slate-700"
                                >
                                    {{ $leaveRequest->employee->location->name ?? '-' }}
                                </p>

                            </div>


                        </div>

                    </div>

                </div>



                {{-- =====================================================
                     DETAIL CUTI
                ====================================================== --}}

                <div
                    class="overflow-hidden
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-sm"
                >

                    <div
                        class="border-b
                               border-slate-200
                               px-6
                               py-5"
                    >

                        <div
                            class="flex
                                   items-center
                                   gap-3"
                        >

                            <div
                                class="flex
                                       h-10 w-10
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-blue-100
                                       text-blue-600"
                            >

                                <i
                                    data-lucide="calendar-days"
                                    class="h-5 w-5"
                                ></i>

                            </div>


                            <div>

                                <h2
                                    class="font-bold
                                           text-slate-900"
                                >
                                    Detail Cuti
                                </h2>


                                <p
                                    class="text-sm
                                           text-slate-500"
                                >
                                    Periode dan informasi pengajuan.
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6">

                        <div
                            class="grid
                                   grid-cols-1
                                   gap-5
                                   sm:grid-cols-2"
                        >


                            {{-- JENIS CUTI --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Jenis Cuti
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->leaveType->name ?? '-' }}
                                </p>


                                @if($leaveRequest->leaveType?->code)

                                    <p
                                        class="mt-1
                                               text-xs
                                               text-slate-500"
                                    >
                                        Kode:
                                        {{ $leaveRequest->leaveType->code }}
                                    </p>

                                @endif

                            </div>



                            {{-- JUMLAH HARI --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Jumlah Hari
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->total_days }} hari
                                </p>

                            </div>



                            {{-- MULAI --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Mulai Cuti
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->start_date?->format('d F Y') ?? '-' }}
                                </p>

                            </div>



                            {{-- SELESAI --}}

                            <div>

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Selesai Cuti
                                </p>


                                <p
                                    class="mt-1
                                           font-semibold
                                           text-slate-900"
                                >
                                    {{ $leaveRequest->end_date?->format('d F Y') ?? '-' }}
                                </p>

                            </div>



                            {{-- ALASAN --}}

                            <div class="sm:col-span-2">

                                <p
                                    class="text-xs
                                           font-semibold
                                           uppercase
                                           tracking-wide
                                           text-slate-400"
                                >
                                    Alasan
                                </p>


                                <div
                                    class="mt-2
                                           rounded-xl
                                           bg-slate-50
                                           p-4
                                           text-sm
                                           leading-6
                                           text-slate-700"
                                >
                                    {{ $leaveRequest->reason }}
                                </div>

                            </div>


                        </div>

                    </div>

                </div>



                {{-- =====================================================
                     LAMPIRAN
                ====================================================== --}}

                @if($leaveRequest->attachment)

                    <div
                        class="overflow-hidden
                               rounded-2xl
                               border
                               border-slate-200
                               bg-white
                               shadow-sm"
                    >

                        <div
                            class="border-b
                                   border-slate-200
                                   px-6
                                   py-5"
                        >

                            <div
                                class="flex
                                       items-center
                                       gap-3"
                            >

                                <div
                                    class="flex
                                           h-10 w-10
                                           items-center
                                           justify-center
                                           rounded-xl
                                           bg-amber-100
                                           text-amber-600"
                                >

                                    <i
                                        data-lucide="paperclip"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <h2
                                        class="font-bold
                                               text-slate-900"
                                    >
                                        Lampiran
                                    </h2>


                                    <p
                                        class="text-sm
                                               text-slate-500"
                                    >
                                        Dokumen pendukung pengajuan cuti.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <div class="p-6">

                            @php

                                $attachmentUrl = asset(
                                    'storage/' . $leaveRequest->attachment
                                );

                                $attachmentExtension = strtolower(
                                    pathinfo(
                                        $leaveRequest->attachment,
                                        PATHINFO_EXTENSION
                                    )
                                );

                            @endphp


                            {{-- PREVIEW GAMBAR --}}

                            @if(
                                in_array(
                                    $attachmentExtension,
                                    ['jpg', 'jpeg', 'png', 'webp']
                                )
                            )

                                <div
                                    class="overflow-hidden
                                           rounded-xl
                                           border
                                           border-slate-200
                                           bg-slate-50"
                                >

                                    <img
                                        src="{{ $attachmentUrl }}"
                                        alt="Lampiran cuti"
                                        class="max-h-[500px]
                                               w-full
                                               object-contain"
                                    >

                                </div>

                            @endif


                            {{-- BUKA LAMPIRAN --}}

                            <div class="mt-4">

                                <a
                                    href="{{ $attachmentUrl }}"
                                    target="_blank"
                                    class="inline-flex
                                           items-center
                                           gap-2
                                           rounded-xl
                                           bg-slate-900
                                           px-4
                                           py-2.5
                                           text-sm
                                           font-semibold
                                           text-white
                                           transition
                                           hover:bg-slate-800"
                                >

                                    <i
                                        data-lucide="external-link"
                                        class="h-4 w-4"
                                    ></i>

                                    Buka Lampiran

                                </a>

                            </div>

                        </div>

                    </div>

                @endif



                {{-- =====================================================
                     ALASAN PENOLAKAN
                ====================================================== --}}

                @if(
                    $leaveRequest->status === \App\Models\LeaveRequest::STATUS_REJECTED
                    && $leaveRequest->rejected_reason
                )

                    <div
                        class="overflow-hidden
                               rounded-2xl
                               border
                               border-red-200
                               bg-red-50
                               shadow-sm"
                    >

                        <div class="p-6">

                            <div class="flex gap-3">

                                <div
                                    class="flex
                                           h-10 w-10
                                           shrink-0
                                           items-center
                                           justify-center
                                           rounded-xl
                                           bg-red-100
                                           text-red-600"
                                >

                                    <i
                                        data-lucide="circle-x"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <h2
                                        class="font-bold
                                               text-red-900"
                                    >
                                        Alasan Penolakan
                                    </h2>


                                    <p
                                        class="mt-2
                                               text-sm
                                               leading-6
                                               text-red-800"
                                    >
                                        {{ $leaveRequest->rejected_reason }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                @endif


            </div>



            {{-- =========================================================
                 SIDEBAR
            ============================================================= --}}

            <div class="space-y-6">


                {{-- =====================================================
                     STATUS
                ====================================================== --}}

                <div
                    class="overflow-hidden
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-sm"
                >

                    <div
                        class="border-b
                               border-slate-200
                               px-6
                               py-5"
                    >

                        <h2
                            class="font-bold
                                   text-slate-900"
                        >
                            Status Pengajuan
                        </h2>

                    </div>


                    <div class="p-6">


                        {{-- PENDING --}}

                        @if(
                            $leaveRequest->status
                            === \App\Models\LeaveRequest::STATUS_PENDING
                        )

                            <div
                                class="flex
                                       items-center
                                       gap-3
                                       rounded-xl
                                       border
                                       border-amber-200
                                       bg-amber-50
                                       p-4"
                            >

                                <div
                                    class="flex
                                           h-10 w-10
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-amber-100
                                           text-amber-600"
                                >

                                    <i
                                        data-lucide="clock-3"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        class="font-bold
                                               text-amber-800"
                                    >
                                        Menunggu Persetujuan
                                    </p>


                                    <p
                                        class="text-xs
                                               text-amber-700"
                                    >
                                        Pengajuan belum diproses.
                                    </p>

                                </div>

                            </div>



                        {{-- APPROVED --}}

                        @elseif(
                            $leaveRequest->status
                            === \App\Models\LeaveRequest::STATUS_APPROVED
                        )

                            <div
                                class="flex
                                       items-center
                                       gap-3
                                       rounded-xl
                                       border
                                       border-emerald-200
                                       bg-emerald-50
                                       p-4"
                            >

                                <div
                                    class="flex
                                           h-10 w-10
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-emerald-100
                                           text-emerald-600"
                                >

                                    <i
                                        data-lucide="circle-check"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        class="font-bold
                                               text-emerald-800"
                                    >
                                        Disetujui
                                    </p>


                                    <p
                                        class="text-xs
                                               text-emerald-700"
                                    >
                                        Pengajuan telah disetujui.
                                    </p>

                                </div>

                            </div>



                        {{-- REJECTED --}}

                        @elseif(
                            $leaveRequest->status
                            === \App\Models\LeaveRequest::STATUS_REJECTED
                        )

                            <div
                                class="flex
                                       items-center
                                       gap-3
                                       rounded-xl
                                       border
                                       border-red-200
                                       bg-red-50
                                       p-4"
                            >

                                <div
                                    class="flex
                                           h-10 w-10
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-red-100
                                           text-red-600"
                                >

                                    <i
                                        data-lucide="circle-x"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        class="font-bold
                                               text-red-800"
                                    >
                                        Ditolak
                                    </p>


                                    <p
                                        class="text-xs
                                               text-red-700"
                                    >
                                        Pengajuan telah ditolak.
                                    </p>

                                </div>

                            </div>



                        {{-- CANCELLED --}}

                        @elseif(
                            $leaveRequest->status
                            === \App\Models\LeaveRequest::STATUS_CANCELLED
                        )

                            <div
                                class="flex
                                       items-center
                                       gap-3
                                       rounded-xl
                                       border
                                       border-slate-200
                                       bg-slate-100
                                       p-4"
                            >

                                <div
                                    class="flex
                                           h-10 w-10
                                           items-center
                                           justify-center
                                           rounded-full
                                           bg-slate-200
                                           text-slate-600"
                                >

                                    <i
                                        data-lucide="ban"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        class="font-bold
                                               text-slate-800"
                                    >
                                        Dibatalkan
                                    </p>


                                    <p
                                        class="text-xs
                                               text-slate-600"
                                    >
                                        Pengajuan telah dibatalkan.
                                    </p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>



                {{-- =====================================================
                     SALDO CUTI
                ====================================================== --}}

                <div
                    class="overflow-hidden
                           rounded-2xl
                           border
                           border-slate-200
                           bg-white
                           shadow-sm"
                >

                    <div
                        class="border-b
                               border-slate-200
                               px-6
                               py-5"
                    >

                        <div
                            class="flex
                                   items-center
                                   gap-3"
                        >

                            <div
                                class="flex
                                       h-10 w-10
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-violet-100
                                       text-violet-600"
                            >

                                <i
                                    data-lucide="wallet-cards"
                                    class="h-5 w-5"
                                ></i>

                            </div>


                            <div>

                                <h2
                                    class="font-bold
                                           text-slate-900"
                                >
                                    Saldo Cuti
                                </h2>


                                <p
                                    class="text-sm
                                           text-slate-500"
                                >
                                    Tahun {{ $leaveRequest->start_date?->year }}
                                </p>

                            </div>

                        </div>

                    </div>


                    <div class="p-6">

                        @if($balance)

                            <div class="space-y-4">


                                {{-- KUOTA --}}

                                <div
                                    class="flex
                                           items-center
                                           justify-between"
                                >

                                    <span
                                        class="text-sm
                                               text-slate-500"
                                    >
                                        Kuota
                                    </span>


                                    <span
                                        class="font-bold
                                               text-slate-900"
                                    >
                                        {{ $balance->quota }} hari
                                    </span>

                                </div>



                                {{-- DIGUNAKAN --}}

                                <div
                                    class="flex
                                           items-center
                                           justify-between"
                                >

                                    <span
                                        class="text-sm
                                               text-slate-500"
                                    >
                                        Sudah digunakan
                                    </span>


                                    <span
                                        class="font-bold
                                               text-slate-900"
                                    >
                                        {{ $balance->used }} hari
                                    </span>

                                </div>



                                {{-- SISA --}}

                                <div
                                    class="border-t
                                           border-slate-200
                                           pt-4"
                                >

                                    <div
                                        class="flex
                                               items-center
                                               justify-between"
                                    >

                                        <span
                                            class="text-sm
                                                   font-semibold
                                                   text-slate-700"
                                        >
                                            Sisa saat ini
                                        </span>


                                        <span
                                            class="text-xl
                                                   font-bold
                                                   text-indigo-600"
                                        >
                                            {{ $balance->remaining }} hari
                                        </span>

                                    </div>

                                </div>



                                {{-- BEFORE / AFTER --}}

                                @if($balanceBefore !== null)

                                    <div
                                        class="rounded-xl
                                               bg-slate-50
                                               p-4"
                                    >

                                        <div
                                            class="flex
                                                   items-center
                                                   justify-between"
                                        >

                                            <span
                                                class="text-xs
                                                       text-slate-500"
                                            >
                                                Saldo sebelum pengajuan
                                            </span>


                                            <span
                                                class="font-semibold
                                                       text-slate-800"
                                            >
                                                {{ $balanceBefore }} hari
                                            </span>

                                        </div>


                                        <div
                                            class="mt-2
                                                   flex
                                                   items-center
                                                   justify-between"
                                        >

                                            <span
                                                class="text-xs
                                                       text-slate-500"
                                            >
                                                Saldo setelah pengajuan
                                            </span>


                                            <span
                                                class="font-semibold
                                                       text-indigo-600"
                                            >
                                                {{ $balanceAfter }} hari
                                            </span>

                                        </div>

                                    </div>

                                @endif

                            </div>

                        @else

                            <div
                                class="rounded-xl
                                       bg-slate-50
                                       p-4
                                       text-sm
                                       text-slate-500"
                            >
                                Saldo cuti karyawan belum tersedia.
                            </div>

                        @endif

                    </div>

                </div>



                {{-- =====================================================
                     TINDAKAN
                ====================================================== --}}

                @if(
                    $leaveRequest->status
                    === \App\Models\LeaveRequest::STATUS_PENDING
                )

                    <div
                        class="overflow-hidden
                               rounded-2xl
                               border
                               border-slate-200
                               bg-white
                               shadow-sm"
                    >

                        <div
                            class="border-b
                                   border-slate-200
                                   px-6
                                   py-5"
                        >

                            <h2
                                class="font-bold
                                       text-slate-900"
                            >
                                Tindakan
                            </h2>


                            <p
                                class="mt-1
                                       text-sm
                                       text-slate-500"
                            >
                                Proses pengajuan cuti ini.
                            </p>

                        </div>


                        <div
                            class="space-y-4
                                   p-6"
                        >


                            {{-- =================================================
                                 APPROVE
                            ================================================== --}}

                            <form
                                action="{{ route(
                                    $leaveRoutePrefix . '.approve',
                                    $leaveRequest
                                ) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pengajuan cuti ini?');"
                            >

                                @csrf


                                <button
                                    type="submit"
                                    class="flex
                                           w-full
                                           items-center
                                           justify-center
                                           gap-2
                                           rounded-xl
                                           bg-emerald-600
                                           px-4
                                           py-3
                                           text-sm
                                           font-bold
                                           text-white
                                           shadow-sm
                                           transition
                                           hover:bg-emerald-700"
                                >

                                    <i
                                        data-lucide="check"
                                        class="h-5 w-5"
                                    ></i>

                                    Setujui Cuti

                                </button>

                            </form>



                            {{-- =================================================
                                 REJECT
                            ================================================== --}}

                            <button
                                type="button"
                                onclick="openRejectModal()"
                                class="flex
                                       w-full
                                       items-center
                                       justify-center
                                       gap-2
                                       rounded-xl
                                       bg-red-600
                                       px-4
                                       py-3
                                       text-sm
                                       font-bold
                                       text-white
                                       shadow-sm
                                       transition
                                       hover:bg-red-700"
                            >

                                <i
                                    data-lucide="x"
                                    class="h-5 w-5"
                                ></i>

                                Tolak Cuti

                            </button>

                        </div>

                    </div>

                @endif



                {{-- =====================================================
                     INFORMASI
                ====================================================== --}}

                <div
                    class="rounded-2xl
                           border
                           border-blue-200
                           bg-blue-50
                           p-5"
                >

                    <div class="flex gap-3">

                        <i
                            data-lucide="info"
                            class="mt-0.5
                                   h-5 w-5
                                   shrink-0
                                   text-blue-600"
                        ></i>


                        <div>

                            <h3
                                class="font-semibold
                                       text-blue-900"
                            >
                                Informasi
                            </h3>


                            <p
                                class="mt-1
                                       text-sm
                                       leading-6
                                       text-blue-800"
                            >
                                Persetujuan cuti akan otomatis mengurangi
                                saldo cuti karyawan sesuai jumlah hari
                                yang diajukan.
                            </p>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>



{{-- ===================================================================
     MODAL TOLAK CUTI
=================================================================== --}}

@if(
    $leaveRequest->status
    === \App\Models\LeaveRequest::STATUS_PENDING
)

    <div
        id="rejectModal"
        class="fixed
               inset-0
               z-50
               hidden"
    >


        {{-- BACKDROP --}}

        <div
            class="absolute
                   inset-0
                   bg-slate-900/60"
            onclick="closeRejectModal()"
        ></div>



        {{-- MODAL CONTAINER --}}

        <div
            class="relative
                   flex
                   min-h-full
                   items-center
                   justify-center
                   p-4"
        >

            <div
                class="w-full
                       max-w-lg
                       overflow-hidden
                       rounded-2xl
                       bg-white
                       shadow-2xl"
            >


                {{-- MODAL HEADER --}}

                <div
                    class="border-b
                           border-slate-200
                           px-6
                           py-5"
                >

                    <div
                        class="flex
                               items-center
                               justify-between"
                    >

                        <div>

                            <h2
                                class="text-lg
                                       font-bold
                                       text-slate-900"
                            >
                                Tolak Pengajuan Cuti
                            </h2>


                            <p
                                class="mt-1
                                       text-sm
                                       text-slate-500"
                            >
                                Masukkan alasan penolakan.
                            </p>

                        </div>


                        <button
                            type="button"
                            onclick="closeRejectModal()"
                            class="rounded-lg
                                   p-2
                                   text-slate-400
                                   transition
                                   hover:bg-slate-100
                                   hover:text-slate-700"
                        >

                            <i
                                data-lucide="x"
                                class="h-5 w-5"
                            ></i>

                        </button>

                    </div>

                </div>



                {{-- =====================================================
                     FORM REJECT
                ====================================================== --}}

                <form
                    action="{{ route(
                        $leaveRoutePrefix . '.reject',
                        $leaveRequest
                    ) }}"
                    method="POST"
                >

                    @csrf


                    <div class="p-6">


                        <label
                            for="rejected_reason"
                            class="block
                                   text-sm
                                   font-semibold
                                   text-slate-700"
                        >
                            Alasan Penolakan
                        </label>


                        <textarea
                            name="rejected_reason"
                            id="rejected_reason"
                            rows="5"
                            required
                            minlength="3"
                            maxlength="1000"
                            class="mt-2
                                   w-full
                                   rounded-xl
                                   border
                                   border-slate-300
                                   px-4
                                   py-3
                                   text-sm
                                   text-slate-800
                                   outline-none
                                   transition
                                   focus:border-red-500
                                   focus:ring-2
                                   focus:ring-red-100"
                            placeholder="Contoh: Pengajuan cuti tidak dapat disetujui karena kebutuhan operasional."
                        ></textarea>


                        @error('rejected_reason')

                            <p
                                class="mt-2
                                       text-sm
                                       text-red-600"
                            >
                                {{ $message }}
                            </p>

                        @enderror

                    </div>



                    {{-- MODAL FOOTER --}}

                    <div
                        class="flex
                               items-center
                               justify-end
                               gap-3
                               border-t
                               border-slate-200
                               bg-slate-50
                               px-6
                               py-4"
                    >


                        {{-- BATAL --}}

                        <button
                            type="button"
                            onclick="closeRejectModal()"
                            class="rounded-xl
                                   border
                                   border-slate-300
                                   bg-white
                                   px-4
                                   py-2.5
                                   text-sm
                                   font-semibold
                                   text-slate-700
                                   transition
                                   hover:bg-slate-50"
                        >
                            Batal
                        </button>



                        {{-- SUBMIT --}}

                        <button
                            type="submit"
                            class="inline-flex
                                   items-center
                                   gap-2
                                   rounded-xl
                                   bg-red-600
                                   px-5
                                   py-2.5
                                   text-sm
                                   font-bold
                                   text-white
                                   transition
                                   hover:bg-red-700"
                        >

                            <i
                                data-lucide="x-circle"
                                class="h-4 w-4"
                            ></i>

                            Tolak Pengajuan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endif



{{-- ===================================================================
     JAVASCRIPT
=================================================================== --}}

@push('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | OPEN REJECT MODAL
    |--------------------------------------------------------------------------
    */

    function openRejectModal() {

        const modal =
            document.getElementById('rejectModal');


        if (!modal) {
            return;
        }


        modal.classList.remove('hidden');


        document.body.classList.add(
            'overflow-hidden'
        );


        setTimeout(function () {

            const textarea =
                document.getElementById(
                    'rejected_reason'
                );


            if (textarea) {

                textarea.focus();

            }

        }, 100);

    }



    /*
    |--------------------------------------------------------------------------
    | CLOSE REJECT MODAL
    |--------------------------------------------------------------------------
    */

    function closeRejectModal() {

        const modal =
            document.getElementById('rejectModal');


        if (!modal) {
            return;
        }


        modal.classList.add('hidden');


        document.body.classList.remove(
            'overflow-hidden'
        );

    }



    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                closeRejectModal();

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | LUCIDE
    |--------------------------------------------------------------------------
    */

    if (
        typeof lucide !== 'undefined'
    ) {

        lucide.createIcons();

    }

</script>

@endpush

@endsection
