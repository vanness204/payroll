@extends('layouts.admin')

@section('title', 'Gaji Karyawan')

@section('content')
<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Gaji Karyawan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola komponen gaji dan informasi rekening karyawan.
            </p>
        </div>

    </div>


    {{-- =========================================================
        ALERT
    ========================================================== --}}
    @if(session('success'))

        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>

    @endif


    {{-- =========================================================
        SEARCH
    ========================================================== --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">

        <form
            method="GET"
            action="{{ route('admin.employee-salaries.index') }}"
            class="flex flex-col gap-3 sm:flex-row"
        >

            <div class="flex-1">

                <label class="mb-1 block text-sm font-medium text-gray-700">
                    Cari Karyawan
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau NIK..."
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

            </div>


            {{-- Cari --}}
            <div class="flex items-end">

                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto"
                >
                    Cari
                </button>

            </div>


            {{-- Reset --}}
            @if($search)

                <div class="flex items-end">

                    <a
                        href="{{ route('admin.employee-salaries.index') }}"
                        class="w-full rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 sm:w-auto"
                    >
                        Reset
                    </a>

                </div>

            @endif

        </form>

    </div>


    {{-- =========================================================
        TABLE GAJI KARYAWAN
    ========================================================== --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>

                        {{-- Karyawan --}}
                        <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Karyawan
                        </th>


                        {{-- Gaji Pokok --}}
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Gaji Pokok / Hari
                        </th>


                        {{-- Uang Makan --}}
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Uang Makan / Hari
                        </th>


                        {{-- Tunjangan Kesehatan --}}
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Tunjangan Kesehatan / Hari
                        </th>


                        {{-- Total --}}
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Total / Hari
                        </th>


                        {{-- Status --}}
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>


                        {{-- Aksi --}}
                        <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100 bg-white">

                    @forelse($employees as $employee)

                        @php
                            $salary = $employee->activeSalary;
                        @endphp


                        <tr class="transition hover:bg-gray-50">

                            {{-- =================================================
                                KARYAWAN
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4">

                                <div class="font-semibold text-gray-900">
                                    {{ $employee->name }}
                                </div>

                                <div class="mt-0.5 text-xs text-gray-500">
                                    NIK: {{ $employee->nik ?? '-' }}
                                </div>

                            </td>


                            {{-- =================================================
                                GAJI POKOK / HARI
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm text-gray-700">

                                @if($salary)

                                    Rp {{ number_format(
                                        $salary->basic_salary_daily,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- =================================================
                                UANG MAKAN / HARI
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm text-gray-700">

                                @if($salary)

                                    Rp {{ number_format(
                                        $salary->meal_allowance_daily,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- =================================================
                                TUNJANGAN KESEHATAN / HARI
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm text-gray-700">

                                @if($salary)

                                    Rp {{ number_format(
                                        $salary->health_allowance,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- =================================================
                                TOTAL / HARI
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-900">

                                @if($salary)

                                    Rp {{ number_format(
                                        $salary->daily_total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- =================================================
                                STATUS
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">

                                @if($salary && $salary->status === 'active')

                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        Belum diatur
                                    </span>

                                @endif

                            </td>


                            {{-- =================================================
                                AKSI
                            ================================================== --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">

                                <a
                                    href="{{ route(
                                        'admin.employee-salaries.edit',
                                        $employee
                                    ) }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                                >

                                    <i
                                        data-lucide="pencil"
                                        class="h-4 w-4"
                                    ></i>

                                    {{ $salary ? 'Edit Gaji' : 'Atur Gaji' }}

                                </a>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-12 text-center"
                            >

                                <div class="text-sm font-medium text-gray-500">
                                    Tidak ada data karyawan.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =========================================================
            PAGINATION
        ========================================================== --}}
        @if($employees->hasPages())

            <div class="border-t border-gray-200 px-5 py-4">

                {{ $employees->links() }}

            </div>

        @endif

    </div>

</div>
@endsection
