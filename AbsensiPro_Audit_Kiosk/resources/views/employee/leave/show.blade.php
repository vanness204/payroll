@extends('layouts.employee')

@section('title', 'Detail Cuti')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center gap-3">

        <a
            href="{{ route('employee.leave.index') }}"
            class="rounded-xl border border-gray-200 bg-white p-2.5 text-gray-600 shadow-sm hover:bg-gray-50"
        >
            <i data-lucide="arrow-left" class="h-5 w-5"></i>
        </a>

        <div>

            <h1 class="text-2xl font-bold text-gray-800">
                Detail Pengajuan Cuti
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap pengajuan cuti.
            </p>

        </div>

    </div>


    {{-- STATUS --}}
    @php

        $statusClass = match($leaveRequest->status) {

            'pending' =>
                'bg-yellow-100 text-yellow-700 border-yellow-200',

            'approved' =>
                'bg-green-100 text-green-700 border-green-200',

            'rejected' =>
                'bg-red-100 text-red-700 border-red-200',

            'cancelled' =>
                'bg-gray-100 text-gray-600 border-gray-200',

            default =>
                'bg-gray-100 text-gray-600 border-gray-200',

        };

        $statusText = match($leaveRequest->status) {

            'pending' => 'Menunggu Persetujuan',

            'approved' => 'Disetujui',

            'rejected' => 'Ditolak',

            'cancelled' => 'Dibatalkan',

            default => ucfirst($leaveRequest->status),

        };

    @endphp


    <div class="rounded-2xl border p-5 {{ $statusClass }}">

        <div class="flex items-center gap-3">

            @if($leaveRequest->status === 'pending')

                <i data-lucide="clock-3" class="h-6 w-6"></i>

            @elseif($leaveRequest->status === 'approved')

                <i data-lucide="circle-check" class="h-6 w-6"></i>

            @elseif($leaveRequest->status === 'rejected')

                <i data-lucide="circle-x" class="h-6 w-6"></i>

            @else

                <i data-lucide="ban" class="h-6 w-6"></i>

            @endif


            <div>

                <p class="font-bold">
                    {{ $statusText }}
                </p>

                @if($leaveRequest->status === 'pending')

                    <p class="mt-1 text-sm">
                        Pengajuan Anda sedang menunggu persetujuan Admin/HR.
                    </p>

                @elseif($leaveRequest->status === 'approved')

                    <p class="mt-1 text-sm">
                        Pengajuan cuti Anda telah disetujui.
                    </p>

                @elseif($leaveRequest->status === 'rejected')

                    <p class="mt-1 text-sm">
                        Pengajuan cuti Anda ditolak.
                    </p>

                @endif

            </div>

        </div>

    </div>


    {{-- DETAIL --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-4">

            <h2 class="font-semibold text-gray-800">
                Informasi Cuti
            </h2>

        </div>


        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

            {{-- JENIS --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                    Jenis Cuti
                </p>

                <p class="mt-2 font-semibold text-gray-800">
                    {{ $leaveRequest->leaveType->name ?? '-' }}
                </p>

            </div>


            {{-- TOTAL --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                    Total Hari
                </p>

                <p class="mt-2 font-semibold text-gray-800">
                    {{ $leaveRequest->total_days }} hari
                </p>

            </div>


            {{-- MULAI --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                    Tanggal Mulai
                </p>

                <p class="mt-2 font-semibold text-gray-800">
                    {{ $leaveRequest->start_date->translatedFormat('d F Y') }}
                </p>

            </div>


            {{-- SELESAI --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                    Tanggal Selesai
                </p>

                <p class="mt-2 font-semibold text-gray-800">
                    {{ $leaveRequest->end_date->translatedFormat('d F Y') }}
                </p>

            </div>


            {{-- DIAJUKAN --}}
            <div>

                <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                    Diajukan
                </p>

                <p class="mt-2 font-semibold text-gray-800">
                    {{ $leaveRequest->created_at->format('d/m/Y H:i') }}
                </p>

            </div>


            {{-- DISETUJUI --}}
            @if($leaveRequest->approved_at)

                <div>

                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                        Diproses
                    </p>

                    <p class="mt-2 font-semibold text-gray-800">
                        {{ $leaveRequest->approved_at->format('d/m/Y H:i') }}
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- ALASAN --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-6 py-4">

            <h2 class="font-semibold text-gray-800">
                Alasan
            </h2>

        </div>

        <div class="p-6">

            <p class="whitespace-pre-line text-sm leading-7 text-gray-600">
                {{ $leaveRequest->reason }}
            </p>

        </div>

    </div>


    {{-- LAMPIRAN --}}
    @if($leaveRequest->attachment)

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-4">

                <h2 class="font-semibold text-gray-800">
                    Lampiran
                </h2>

            </div>

            <div class="p-6">

                <a
                    href="{{ asset('storage/' . $leaveRequest->attachment) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-50 px-4 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-100"
                >
                    <i data-lucide="paperclip" class="h-5 w-5"></i>
                    Lihat Lampiran
                </a>

            </div>

        </div>

    @endif


    {{-- ALASAN DITOLAK --}}
    @if($leaveRequest->status === 'rejected' && $leaveRequest->rejected_reason)

        <div class="rounded-2xl border border-red-200 bg-red-50 p-6">

            <div class="flex items-start gap-3">

                <i
                    data-lucide="message-square-warning"
                    class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                ></i>

                <div>

                    <p class="font-semibold text-red-800">
                        Alasan Penolakan
                    </p>

                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-red-700">
                        {{ $leaveRequest->rejected_reason }}
                    </p>

                </div>

            </div>

        </div>

    @endif


    {{-- ACTION --}}
    @if($leaveRequest->status === 'pending')

        <div class="flex justify-end">

            <form
                action="{{ route('employee.leave.cancel', $leaveRequest) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan pengajuan cuti ini?')"
            >

                @csrf

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-600 hover:bg-red-50"
                >
                    <i data-lucide="x-circle" class="h-5 w-5"></i>
                    Batalkan Pengajuan
                </button>

            </form>

        </div>

    @endif

</div>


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
