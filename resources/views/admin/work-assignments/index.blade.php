@extends('layouts.admin')

@section('title', 'Penugasan Bagian Kerja')

@section('content')
@php
    $prefix = auth()->user()->role === 'hr' ? 'hr' : 'admin';
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Penugasan Bagian Kerja
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Atur bagian kerja setiap karyawan untuk setiap hari dalam satu minggu.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            <div class="mb-1 font-semibold">
                Penugasan belum berhasil disimpan:
            </div>
            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER MINGGU --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-4">

        <form method="GET"
              action="{{ route($prefix . '.work-assignments.index') }}"
              class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-4">

            {{-- MINGGU MULAI --}}
            <div>
                <label for="start_date"
                       class="mb-1 block text-sm font-medium text-slate-700">
                    Minggu Mulai
                </label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="{{ $startDate->toDateString() }}"
                       class="h-[50px] w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                <p class="mt-1 text-xs text-slate-400">
                    Tabel dimulai dari hari Senin.
                </p>
            </div>

            {{-- DEPARTEMEN --}}
            <div>
                <label for="department_id"
                       class="mb-1 block text-sm font-medium text-slate-700">
                    Departemen
                </label>

                <select id="department_id"
                        name="department_id"
                        class="h-[50px] w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Departemen</option>

                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected((string) request('department_id') === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- CARI KARYAWAN --}}
            <div>
                <label for="search"
                       class="mb-1 block text-sm font-medium text-slate-700">
                    Cari Karyawan
                </label>

                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nama atau NIK"
                       class="h-[50px] w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            {{-- TOMBOL TAMPILKAN --}}
                <div class="flex items-end">
                    <button type="submit"
                            class="w-full rounded-xl bg-slate-800 px-4 py-2.5 font-medium text-white shadow-sm transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                        Tampilkan
                    </button>
                </div>

        </form>

        {{-- PERIODE DAN NAVIGASI MINGGU --}}
        <div class="mt-4 flex flex-col gap-4 border-t border-slate-100 pt-4 lg:flex-row lg:items-center lg:justify-between">

            <div class="text-sm text-slate-600">
                Periode:
                <strong class="text-slate-800">
                    {{ $startDate->translatedFormat('d M Y') }}
                </strong>
                sampai
                <strong class="text-slate-800">
                    {{ $endDate->translatedFormat('d M Y') }}
                </strong>
            </div>

            <div class="flex flex-wrap gap-2">

                <a href="{{ route($prefix . '.work-assignments.index', [
                    'start_date' => $startDate->copy()->subWeek()->toDateString(),
                    'department_id' => request('department_id'),
                    'search' => request('search'),
                ]) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                    &larr; Minggu Sebelumnya
                </a>

                <a href="{{ route($prefix . '.work-assignments.index', [
                    'start_date' => now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString(),
                    'department_id' => request('department_id'),
                    'search' => request('search'),
                ]) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                    Minggu Ini
                </a>

                <a href="{{ route($prefix . '.work-assignments.index', [
                    'start_date' => $startDate->copy()->addWeek()->toDateString(),
                    'department_id' => request('department_id'),
                    'search' => request('search'),
                ]) }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-50">
                    Minggu Berikutnya &rarr;
                </a>

            </div>
        </div>
    </div>

    {{-- PETUNJUK --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm leading-6 text-blue-800">
        <strong>Petunjuk:</strong>
        Pilih bagian kerja pada tanggal yang diinginkan, kemudian klik
        <strong>Simpan Semua</strong>. Sel yang dikosongkan tidak menghapus
        atau mengubah penugasan yang sudah tersimpan.
        Pengaturan shift tetap dilakukan melalui menu Jadwal Karyawan.
    </div>

    {{-- FORM PENUGASAN MINGGUAN --}}
    <form method="POST"
          action="{{ route($prefix . '.work-assignments.bulk') }}"
          id="bulk-assignment-form">
        @csrf

        <input type="hidden"
               name="start_date"
               value="{{ $startDate->toDateString() }}">

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

            {{-- HEADER TABEL --}}
            <div class="border-b border-slate-200 p-4">
                <h2 class="font-semibold text-slate-800">
                    Tabel Penugasan Mingguan
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Jumlah karyawan: {{ $employees->count() }}
                </p>
            </div>

            {{-- TABEL --}}
            <div class="overflow-x-auto">
                <table class="min-w-[1250px] divide-y divide-slate-200">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="sticky left-0 z-20 min-w-[60px] border-r border-slate-200 bg-slate-100 px-3 py-3 text-center text-xs font-semibold uppercase text-slate-600">
                                No.
                            </th>

                            <th class="sticky left-[60px] z-20 min-w-[220px] border-r border-slate-200 bg-slate-100 px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">
                                Karyawan
                            </th>

                            @foreach($dates as $date)
                                <th class="min-w-[150px] border-l border-slate-200 px-3 py-3 text-center text-xs font-semibold uppercase text-slate-600">
                                    <div>
                                        {{ $date->translatedFormat('l') }}
                                    </div>

                                    <div class="mt-1 text-sm font-bold text-slate-800">
                                        {{ $date->format('d/m/Y') }}
                                    </div>

                                    <div class="mt-2 text-xs font-medium text-slate-500">
                                        Bagian Kerja
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($employees as $employee)
                            <tr class="hover:bg-slate-50/70">

                                {{-- NOMOR --}}
                                <td class="sticky left-0 z-10 border-r border-slate-200 bg-white px-3 py-3 text-center text-sm text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- IDENTITAS KARYAWAN --}}
                                <td class="sticky left-[60px] z-10 border-r border-slate-200 bg-white px-4 py-3">
                                    <div class="font-semibold text-slate-800">
                                        {{ $employee->name }}
                                    </div>

                                    <div class="mt-1 text-xs text-slate-500">
                                        NIK: {{ $employee->nik ?? '-' }}
                                    </div>
                                </td>

                                {{-- BAGIAN KERJA SETIAP HARI --}}
                                @foreach($dates as $date)
                                    @php
                                        $key = $employee->id . '_' . $date->toDateString();
                                        $assignment = $assignments->get($key);
                                    @endphp

                                    <td class="min-w-[150px] border-l border-slate-100 px-2 py-3 align-top">

                                        <select
                                            name="assignments[{{ $employee->id }}][{{ $date->toDateString() }}][work_section_id]"
                                            aria-label="Bagian kerja {{ $employee->name }} tanggal {{ $date->format('d/m/Y') }}"
                                            class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">

                                            <option value="">
                                                -- Pilih Bagian --
                                            </option>

                                            @foreach($workSections as $section)
                                                <option value="{{ $section->id }}"
                                                    @selected((string) old(
                                                        "assignments.{$employee->id}.{$date->toDateString()}.work_section_id",
                                                        $assignment?->work_section_id
                                                    ) === (string) $section->id)>
                                                    {{ $section->code }} - {{ $section->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </td>
                                @endforeach

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center">
                                    <div class="font-medium text-slate-600">
                                        Tidak ada data karyawan.
                                    </div>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Coba ubah filter atau periksa data karyawan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- FOOTER DAN SATU TOMBOL SIMPAN --}}
            <div class="flex flex-col gap-3 border-t border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-slate-500">
                    Geser tabel ke kanan untuk melihat seluruh hari dalam seminggu.
                </p>

                <button type="submit"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    Simpan Semua
                </button>

            </div>

        </div>
    </form>

</div>
@endsection
