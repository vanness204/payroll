@extends('layouts.admin')

@section('content')
@php
    $isHr = request()->routeIs('hr.*');

    $indexRoute = $isHr
        ? 'hr.work-sections.index'
        : 'admin.work-sections.index';

    $createRoute = $isHr
        ? 'hr.work-sections.create'
        : 'admin.work-sections.create';

    $editRoute = $isHr
        ? 'hr.work-sections.edit'
        : 'admin.work-sections.edit';

    $deleteRoute = $isHr
        ? 'hr.work-sections.destroy'
        : 'admin.work-sections.destroy';
@endphp

<div class="space-y-6 p-4 md:p-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Master Bagian Kerja
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola daftar bagian kerja perusahaan.
            </p>
        </div>

        <a href="{{ route($createRoute) }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            <span class="text-base leading-none">+</span>
            <span>Tambah Bagian Kerja</span>
        </a>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <span class="font-bold">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if (session('error'))
        <div class="flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <span class="font-bold">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <form method="GET"
              action="{{ route($indexRoute) }}"
              class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">

            {{-- PENCARIAN --}}
            <div class="md:col-span-2">
                <label for="search"
                       class="mb-1.5 block text-sm font-medium text-gray-700">
                    Cari Bagian Kerja
                </label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama bagian..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >
            </div>

            {{-- FILTER STATUS --}}
            <div>
                <label for="status"
                       class="mb-1.5 block text-sm font-medium text-gray-700">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >
                    <option value="">Semua Status</option>
                    <option value="active" @selected($status === 'active')>
                        Aktif
                    </option>
                    <option value="inactive" @selected($status === 'inactive')>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            {{-- TOMBOL CARI DAN RESET --}}
            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-gray-800 px-3 py-2 text-sm font-medium leading-5 text-white transition hover:bg-gray-900"
                >
                    Cari
                </button>

                <a
                    href="{{ route($indexRoute) }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium leading-5 text-gray-700 transition hover:bg-gray-50"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL BAGIAN KERJA --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        {{-- JUDUL TABEL --}}
        <div class="flex flex-col gap-1 border-b border-gray-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h2 class="font-semibold text-gray-800">
                Daftar Bagian Kerja
            </h2>

            <p class="text-sm text-gray-500">
                Total data pada halaman:
                <span class="font-semibold text-gray-700">
                    {{ $workSections->count() }}
                </span>
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">

                {{-- HEADER KOLOM --}}
                <thead class="bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            No.
                        </th>

                        <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Kode
                        </th>

                        <th class="min-w-48 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Nama Bagian
                        </th>

                        <th class="min-w-48 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Keterangan
                        </th>

                        <th class="whitespace-nowrap px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Status
                        </th>

                        <th class="whitespace-nowrap px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                {{-- ISI TABEL --}}
                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse ($workSections as $section)
                        <tr class="transition hover:bg-gray-50">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600">
                                {{ $workSections->firstItem() + $loop->index }}
                            </td>

                            {{-- KODE --}}
                            <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-gray-800">
                                {{ $section->code }}
                            </td>

                            {{-- NAMA BAGIAN --}}
                            <td class="px-4 py-4 text-sm font-semibold text-gray-800">
                                {{ $section->name }}
                            </td>

                            {{-- KETERANGAN --}}
                            <td class="px-4 py-4 text-sm text-gray-600">
                                {{ $section->description ?: '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-4 py-4 text-center">
                                @if ($section->status === 'active')
                                    <span class="inline-flex items-center justify-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                                        <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-green-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center gap-2 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                        <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-gray-400"></span>
                                        <span>Tidak Aktif</span>
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-4 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route($editRoute, $section) }}"
                                        class="inline-flex h-8 min-w-16 shrink-0 items-center justify-center rounded-md border border-amber-200 bg-amber-50 px-3 text-sm font-medium leading-none text-amber-700 transition hover:bg-amber-100"
                                    >
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route($deleteRoute, $section) }}"
                                        method="POST"
                                        class="m-0 inline-flex shrink-0 items-center"
                                        onsubmit="return confirm('Yakin ingin menghapus bagian kerja ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex h-8 min-w-16 items-center justify-center rounded-md border border-red-200 bg-red-50 px-3 text-sm font-medium leading-none text-red-700 transition hover:bg-red-100"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">

                                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <span class="text-2xl">▤</span>
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        Belum Ada Data Bagian Kerja
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Silakan tambahkan bagian kerja melalui tombol di atas.
                                    </p>

                                    <a
                                        href="{{ route($createRoute) }}"
                                        class="mt-4 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700"
                                    >
                                        + Tambah Bagian Kerja
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($workSections->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-4 sm:px-6">
                {{ $workSections->links() }}
            </div>
        @endif

    </div>
</div>
@endsection