@extends('layouts.employee')

@section('title', 'Cuti')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Cuti
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola pengajuan dan informasi cuti Anda.
            </p>
        </div>

        <a
            href="{{ route('employee.leave.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            <i data-lucide="plus" class="h-5 w-5"></i>
            Ajukan Cuti
        </a>
    </div>


    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
            <i data-lucide="check-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>

            <div class="text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif


    {{-- ERROR --}}
    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            <i data-lucide="alert-circle" class="mt-0.5 h-5 w-5 shrink-0"></i>

            <div class="text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif


    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
            <div class="flex items-center gap-2 font-semibold">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                Terdapat kesalahan
            </div>

            <ul class="mt-2 list-disc space-y-1 pl-6 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- SUMMARY --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- HAK CUTI --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Hak Cuti
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalQuota }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Hari · {{ $year }}
                    </p>
                </div>

                <div class="rounded-xl bg-indigo-50 p-3 text-indigo-600">
                    <i data-lucide="calendar-days" class="h-6 w-6"></i>
                </div>
            </div>
        </div>


        {{-- TERPAKAI --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Terpakai
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalUsed }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Hari
                    </p>
                </div>

                <div class="rounded-xl bg-orange-50 p-3 text-orange-600">
                    <i data-lucide="calendar-check" class="h-6 w-6"></i>
                </div>
            </div>
        </div>


        {{-- SISA --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Sisa Cuti
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $totalRemaining }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Hari
                    </p>
                </div>

                <div class="rounded-xl bg-green-50 p-3 text-green-600">
                    <i data-lucide="calendar-heart" class="h-6 w-6"></i>
                </div>
            </div>
        </div>


        {{-- MENUNGGU --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Menunggu
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-800">
                        {{ $pendingCount }}
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        Pengajuan
                    </p>
                </div>

                <div class="rounded-xl bg-yellow-50 p-3 text-yellow-600">
                    <i data-lucide="clock-3" class="h-6 w-6"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- SALDO CUTI --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Saldo Cuti {{ $year }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Informasi hak dan sisa cuti berdasarkan jenis cuti.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">

                    <tr>
                        <th class="px-5 py-3">
                            Jenis Cuti
                        </th>

                        <th class="px-5 py-3 text-center">
                            Hak
                        </th>

                        <th class="px-5 py-3 text-center">
                            Terpakai
                        </th>

                        <th class="px-5 py-3 text-center">
                            Sisa
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($balances as $balance)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">

                                <div class="font-semibold text-gray-800">
                                    {{ $balance->leaveType->name ?? '-' }}
                                </div>

                                <div class="mt-1 text-xs text-gray-400">
                                    {{ $balance->leaveType->code ?? '-' }}
                                </div>

                            </td>

                            <td class="px-5 py-4 text-center font-medium">
                                {{ $balance->quota }}
                            </td>

                            <td class="px-5 py-4 text-center font-medium text-orange-600">
                                {{ $balance->used }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $balance->remaining > 0
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ $balance->remaining }} hari
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-5 py-10 text-center text-gray-500"
                            >
                                Belum ada data saldo cuti.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- RIWAYAT PENGAJUAN --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-semibold text-gray-800">
                    Riwayat Pengajuan Cuti
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Daftar pengajuan cuti Anda.
                </p>
            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">

                    <tr>

                        <th class="px-5 py-3">
                            Jenis Cuti
                        </th>

                        <th class="px-5 py-3">
                            Tanggal
                        </th>

                        <th class="px-5 py-3 text-center">
                            Hari
                        </th>

                        <th class="px-5 py-3 text-center">
                            Status
                        </th>

                        <th class="px-5 py-3 text-right">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($requests as $request)

                        <tr class="hover:bg-gray-50">

                            <td class="px-5 py-4">

                                <div class="font-semibold text-gray-800">
                                    {{ $request->leaveType->name ?? '-' }}
                                </div>

                            </td>


                            <td class="px-5 py-4 text-gray-600">

                                {{ $request->start_date->format('d/m/Y') }}

                                @if($request->start_date->ne($request->end_date))
                                    -
                                    {{ $request->end_date->format('d/m/Y') }}
                                @endif

                            </td>


                            <td class="px-5 py-4 text-center font-medium">
                                {{ $request->total_days }}
                            </td>


                            <td class="px-5 py-4 text-center">

                                @php

                                    $statusClass = match($request->status) {

                                        'pending' =>
                                            'bg-yellow-100 text-yellow-700',

                                        'approved' =>
                                            'bg-green-100 text-green-700',

                                        'rejected' =>
                                            'bg-red-100 text-red-700',

                                        'cancelled' =>
                                            'bg-gray-100 text-gray-600',

                                        default =>
                                            'bg-gray-100 text-gray-600',

                                    };

                                    $statusText = match($request->status) {

                                        'pending' => 'Menunggu',

                                        'approved' => 'Disetujui',

                                        'rejected' => 'Ditolak',

                                        'cancelled' => 'Dibatalkan',

                                        default => ucfirst($request->status),

                                    };

                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ $statusText }}
                                </span>

                            </td>


                            <td class="px-5 py-4 text-right">

                                <a
                                    href="{{ route('employee.leave.show', $request) }}"
                                    class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-50"
                                >
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-5 py-10 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <i
                                        data-lucide="calendar-x-2"
                                        class="h-10 w-10 text-gray-300"
                                    ></i>

                                    <p class="mt-3 font-medium text-gray-600">
                                        Belum ada pengajuan cuti
                                    </p>

                                    <p class="mt-1 text-sm text-gray-400">
                                        Silakan ajukan cuti jika diperlukan.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if($requests->hasPages())

            <div class="border-t border-gray-100 px-5 py-4">
                {{ $requests->links() }}
            </div>

        @endif

    </div>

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
