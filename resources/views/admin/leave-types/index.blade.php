@extends('layouts.admin')

@section('title', 'Jenis Cuti')

@section('content')

@php
    $currentRole = auth()->user()->role ?? null;

    $routePrefix = $currentRole === 'hr'
        ? 'hr.leave-types'
        : 'admin.leave-types';
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Jenis Cuti
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kelola master jenis cuti yang dapat digunakan karyawan.
            </p>
        </div>

        <a
            href="{{ route($routePrefix . '.create') }}"
            class="inline-flex items-center justify-center gap-2
                   rounded-xl bg-indigo-600 px-4 py-2.5
                   text-sm font-semibold text-white
                   shadow-sm transition
                   hover:bg-indigo-700"
        >
            <i data-lucide="plus" class="h-4 w-4"></i>
            Tambah Jenis Cuti
        </a>

    </div>


    {{-- FLASH SUCCESS --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <div class="flex items-start gap-3">

                <i
                    data-lucide="circle-check"
                    class="mt-0.5 h-5 w-5 text-emerald-600"
                ></i>

                <p class="text-sm font-medium text-emerald-700">
                    {{ session('success') }}
                </p>

            </div>
        </div>
    @endif


    {{-- FLASH ERROR --}}
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-start gap-3">

                <i
                    data-lucide="circle-alert"
                    class="mt-0.5 h-5 w-5 text-red-600"
                ></i>

                <p class="text-sm font-medium text-red-700">
                    {{ session('error') }}
                </p>

            </div>
        </div>
    @endif


    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <p class="mb-2 text-sm font-semibold text-red-700">
                Terdapat kesalahan:
            </p>

            <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-slate-200">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Kode
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Jenis Cuti
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Kuota / Tahun
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Dibayar
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100 bg-white">

                    @forelse($leaveTypes as $leaveType)

                        <tr class="transition hover:bg-slate-50">

                            {{-- CODE --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                    {{ $leaveType->code }}
                                </span>

                            </td>


                            {{-- NAME --}}
                            <td class="px-6 py-4">

                                <div class="font-semibold text-slate-800">
                                    {{ $leaveType->name }}
                                </div>

                                @if($leaveType->description)
                                    <div class="mt-1 max-w-md text-xs text-slate-500">
                                        {{ $leaveType->description }}
                                    </div>
                                @endif

                            </td>


                            {{-- QUOTA --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                <span class="font-semibold text-slate-700">
                                    {{ $leaveType->default_quota }}
                                </span>

                                <span class="text-xs text-slate-500">
                                    hari
                                </span>

                            </td>


                            {{-- PAID --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                @if($leaveType->is_paid)

                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        <i data-lucide="check" class="h-3.5 w-3.5"></i>
                                        Ya
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        <i data-lucide="minus" class="h-3.5 w-3.5"></i>
                                        Tidak
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center">

                                @if($leaveType->isActive())

                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        Tidak Aktif
                                    </span>

                                @endif

                            </td>


                            {{-- ACTION --}}
                            <td class="whitespace-nowrap px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route($routePrefix . '.edit', $leaveType) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg
                                               border border-slate-200 bg-white
                                               px-3 py-2 text-xs font-semibold
                                               text-slate-700 transition
                                               hover:bg-slate-50"
                                    >
                                        <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        Edit
                                    </a>


                                    {{-- TOGGLE STATUS --}}
                                    <form
                                        method="POST"
                                        action="{{ route($routePrefix . '.toggle-status', $leaveType) }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg
                                                   border border-slate-200 bg-white
                                                   px-3 py-2 text-xs font-semibold
                                                   text-slate-700 transition
                                                   hover:bg-slate-50"
                                        >

                                            @if($leaveType->isActive())
                                                <i data-lucide="power-off" class="h-3.5 w-3.5"></i>
                                                Nonaktifkan
                                            @else
                                                <i data-lucide="power" class="h-3.5 w-3.5"></i>
                                                Aktifkan
                                            @endif

                                        </button>

                                    </form>


                                    {{-- DELETE --}}
                                    <form
                                        method="POST"
                                        action="{{ route($routePrefix . '.destroy', $leaveType) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus jenis cuti ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg
                                                   border border-red-200 bg-white
                                                   px-3 py-2 text-xs font-semibold
                                                   text-red-600 transition
                                                   hover:bg-red-50"
                                        >

                                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-6 py-14 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">

                                        <i
                                            data-lucide="file-text"
                                            class="h-7 w-7 text-slate-400"
                                        ></i>

                                    </div>

                                    <h3 class="text-sm font-semibold text-slate-700">
                                        Belum ada jenis cuti
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Silakan tambahkan jenis cuti terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route($routePrefix . '.create') }}"
                                        class="mt-4 inline-flex items-center gap-2 rounded-xl
                                               bg-indigo-600 px-4 py-2.5
                                               text-sm font-semibold text-white
                                               hover:bg-indigo-700"
                                    >
                                        <i data-lucide="plus" class="h-4 w-4"></i>
                                        Tambah Jenis Cuti
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($leaveTypes->hasPages())

            <div class="border-t border-slate-200 px-6 py-4">
                {{ $leaveTypes->links() }}
            </div>

        @endif

    </div>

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
