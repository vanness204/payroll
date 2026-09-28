@extends('layouts.admin')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    |
    | View ini dipakai bersama oleh:
    |
    | Admin -> admin.employees.*
    | HR    -> hr.employees.*
    |
    */

    $isHr = auth()->user()->role === 'hr';

    $employeeIndexRoute   = $isHr ? 'hr.employees.index' : 'admin.employees.index';
    $employeeCreateRoute  = $isHr ? 'hr.employees.create' : 'admin.employees.create';
    $employeeEditRoute    = $isHr ? 'hr.employees.edit' : 'admin.employees.edit';
    $employeeDestroyRoute = $isHr ? 'hr.employees.destroy' : 'admin.employees.destroy';

    /*
    |--------------------------------------------------------------------------
    | ROUTE WAJAH
    |--------------------------------------------------------------------------
    |
    | Untuk sementara route registrasi wajah masih menggunakan route Admin,
    | karena route HR employee-faces belum dibuat.
    |
    */

    $employeePhotoRoute = 'admin.employee.photo';
    $employeeFaceRoute  = 'admin.employee-faces.index';
@endphp


<div class="space-y-6">

    {{-- NOTIFIKASI --}}
    @if (session('success'))

        <div
            class="flex items-center gap-3 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700"
        >
            <i
                data-lucide="circle-check"
                class="w-5 h-5 flex-shrink-0"
            ></i>

            <p class="text-sm font-medium">
                {{ session('success') }}
            </p>
        </div>

    @endif


    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>

            <h2 class="text-2xl font-bold text-slate-900">
                Karyawan
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Kelola data karyawan perusahaan.
            </p>

        </div>


        {{-- TAMBAH KARYAWAN --}}
        <a
            href="{{ route($employeeCreateRoute) }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-medium hover:bg-blue-700 transition shadow-sm"
        >

            <i
                data-lucide="user-plus"
                class="w-4 h-4"
            ></i>

            Tambah Karyawan

        </a>

    </div>


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

        {{-- TOTAL --}}
        <div
            class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Total Karyawan
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $totalEmployees }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        Seluruh karyawan
                    </p>

                </div>


                <div
                    class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="users"
                        class="w-6 h-6"
                    ></i>

                </div>

            </div>

        </div>


        {{-- AKTIF --}}
        <div
            class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Aktif
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $activeEmployees }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        Sedang bekerja
                    </p>

                </div>


                <div
                    class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="user-check"
                        class="w-6 h-6"
                    ></i>

                </div>

            </div>

        </div>


        {{-- NONAKTIF --}}
        <div
            class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
        >

            <div class="flex items-start justify-between">

                <div>

                    <p class="text-sm font-medium text-slate-500">
                        Karyawan Nonaktif
                    </p>

                    <p class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $inactiveEmployees }}
                    </p>

                    <p class="text-xs text-slate-400 mt-2">
                        Tidak aktif
                    </p>

                </div>


                <div
                    class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="user-x"
                        class="w-6 h-6"
                    ></i>

                </div>

            </div>

        </div>

    </div>
    {{-- END STATISTICS --}}


    {{-- DATA KARYAWAN --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"
    >

        {{-- HEADER TABLE --}}
        <div class="p-6 border-b border-slate-100">

            <div
                class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4"
            >

                {{-- JUDUL --}}
                <div>

                    <h3 class="font-semibold text-slate-900">
                        Daftar Karyawan
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Data karyawan yang terdaftar dalam sistem.
                    </p>

                </div>


                {{-- FILTER AREA --}}
                <div
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto"
                >

                    {{-- SEARCH --}}
                    <div class="relative w-full sm:w-64">

                        <input
                            type="text"
                            id="employeeSearch"
                            placeholder="Cari karyawan..."
                            autocomplete="off"
                            class="w-full pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"
                        >

                    </div>


                    {{-- FILTER STATUS --}}
                    <div class="relative w-full sm:w-40">

                        <select
                            id="statusFilter"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 border border-slate-200 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition cursor-pointer"
                        >

                            <option value="">
                                Semua Status
                            </option>

                            <option value="active">
                                Aktif
                            </option>

                            <option value="inactive">
                                Nonaktif
                            </option>

                        </select>

                    </div>


                    {{-- RESET --}}
                    <button
                        type="button"
                        id="resetFilter"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 bg-white hover:bg-slate-50 hover:text-slate-800 transition"
                    >

                        <i
                            data-lucide="rotate-ccw"
                            class="w-4 h-4"
                        ></i>

                        Reset

                    </button>

                </div>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50 border-b border-slate-200">

                    <tr>

                        {{-- KARYAWAN --}}
                        <th
                            class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
                        >
                            Karyawan
                        </th>


                        {{-- NIK --}}
                        <th
                            class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
                        >
                            NIK
                        </th>


                        {{-- DEPARTEMEN --}}
                        <th
                            class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
                        >
                            Departemen
                        </th>


                        {{-- STATUS --}}
                        <th
                            class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider"
                        >
                            Status
                        </th>


                        {{-- AKSI --}}
                        <th
                            class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider"
                        >
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody
                    id="employeeTableBody"
                    class="divide-y divide-slate-100"
                >

                    @forelse ($employees as $employee)

                        <tr
                            class="employee-row hover:bg-slate-50 transition"
                            data-status="{{ $employee->status }}"
                            data-search="{{ strtolower(
                                $employee->name . ' ' .
                                $employee->nik . ' ' .
                                ($employee->email ?? '') . ' ' .
                                ($employee->department ?? '')
                            ) }}"
                        >

                            {{-- KARYAWAN --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    {{-- FOTO --}}
                                    <div
                                        class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center overflow-hidden shrink-0"
                                    >

                                        @if ($employee->photo_data)

                                            <img
                                                src="{{ route($employeePhotoRoute, $employee->id) }}"
                                                alt="{{ $employee->name }}"
                                                class="w-full h-full object-cover"
                                            >

                                        @else

                                            <i
                                                data-lucide="user"
                                                class="w-5 h-5"
                                            ></i>

                                        @endif

                                    </div>


                                    {{-- NAMA --}}
                                    <div>

                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $employee->name }}
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            {{ $employee->email ?? '-' }}
                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- NIK --}}
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $employee->nik }}
                            </td>


                            {{-- DEPARTEMEN --}}
                            <td class="px-6 py-4 text-sm text-slate-600">

                                {{ $employee->departmentRelation?->name ?? $employee->department ?? '-' }}

                            </td>


                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                @if ($employee->status === 'active')

                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600"
                                    >
                                        Aktif
                                    </span>

                                @else

                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-600"
                                    >
                                        Nonaktif
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route($employeeEditRoute, $employee->id) }}"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-blue-600 hover:bg-blue-50 transition"
                                        title="Edit Karyawan"
                                    >

                                        <i
                                            data-lucide="pencil"
                                            class="w-4 h-4"
                                        ></i>

                                    </a>


                                    {{-- WAJAH --}}
                                    <a
                                        href="{{ route($employeeFaceRoute, ['employee_id' => $employee->id]) }}"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-emerald-600 hover:bg-emerald-50 transition"
                                        title="Registrasi / Ganti Wajah"
                                    >

                                        <i
                                            data-lucide="scan-face"
                                            class="w-4 h-4"
                                        ></i>

                                    </a>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route($employeeDestroyRoute, $employee->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus karyawan {{ $employee->name }}? Data karyawan dan foto akan dihapus secara permanen.')"
                                        class="inline"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-red-600 hover:bg-red-50 transition"
                                            title="Hapus Karyawan"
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

                        {{-- EMPTY DATABASE --}}
                        <tr id="databaseEmpty">

                            <td
                                colspan="5"
                                class="px-6 py-16 text-center"
                            >

                                <div
                                    class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center"
                                >

                                    <i
                                        data-lucide="users"
                                        class="w-8 h-8 text-slate-400"
                                    ></i>

                                </div>


                                <h4
                                    class="mt-4 text-base font-semibold text-slate-800"
                                >
                                    Belum ada karyawan
                                </h4>


                                <p class="mt-1 text-sm text-slate-400">
                                    Belum terdapat data karyawan dalam sistem.
                                </p>


                                <a
                                    href="{{ route($employeeCreateRoute) }}"
                                    class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-medium hover:bg-blue-700 transition"
                                >

                                    <i
                                        data-lucide="plus"
                                        class="w-4 h-4"
                                    ></i>

                                    Tambah Karyawan

                                </a>

                            </td>

                        </tr>

                    @endforelse


                    {{-- FILTER EMPTY STATE --}}
                    <tr
                        id="filterEmpty"
                        style="display: none;"
                    >

                        <td
                            colspan="5"
                            class="px-6 py-12 text-center"
                        >

                            <div
                                class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center"
                            >

                                <i
                                    data-lucide="search-x"
                                    class="w-7 h-7 text-slate-400"
                                ></i>

                            </div>


                            <h4 class="mt-4 text-sm font-semibold text-slate-800">
                                Karyawan tidak ditemukan
                            </h4>


                            <p class="mt-1 text-xs text-slate-400">
                                Tidak ada karyawan yang sesuai dengan pencarian atau filter.
                            </p>


                            <button
                                type="button"
                                id="emptyResetButton"
                                class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-medium hover:bg-blue-700 transition"
                            >

                                <i
                                    data-lucide="rotate-ccw"
                                    class="w-4 h-4"
                                ></i>

                                Reset Filter

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- SEARCH + FILTER TANPA RELOAD --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('employeeSearch');
    const statusFilter = document.getElementById('statusFilter');
    const resetFilter = document.getElementById('resetFilter');
    const emptyResetButton = document.getElementById('emptyResetButton');

    const rows = document.querySelectorAll('.employee-row');
    const filterEmpty = document.getElementById('filterEmpty');


    function applyFilters() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        const selectedStatus = statusFilter
            ? statusFilter.value
            : '';

        let visibleRows = 0;


        rows.forEach(function (row) {

            const searchData = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';


            const matchesSearch =
                keyword === '' ||
                searchData.includes(keyword);


            const matchesStatus =
                selectedStatus === '' ||
                rowStatus === selectedStatus;


            if (matchesSearch && matchesStatus) {

                row.style.display = '';
                visibleRows++;

            } else {

                row.style.display = 'none';

            }

        });


        if (filterEmpty) {

            if (rows.length > 0 && visibleRows === 0) {

                filterEmpty.style.display = 'table-row';

            } else {

                filterEmpty.style.display = 'none';

            }

        }

    }


    if (searchInput) {

        searchInput.addEventListener('input', function () {
            applyFilters();
        });

    }


    if (statusFilter) {

        statusFilter.addEventListener('change', function () {
            applyFilters();
        });

    }


    function resetAllFilters() {

        if (searchInput) {
            searchInput.value = '';
        }

        if (statusFilter) {
            statusFilter.value = '';
        }

        applyFilters();

        if (searchInput) {
            searchInput.focus();
        }

    }


    if (resetFilter) {

        resetFilter.addEventListener('click', function () {
            resetAllFilters();
        });

    }


    if (emptyResetButton) {

        emptyResetButton.addEventListener('click', function () {
            resetAllFilters();
        });

    }


    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});
</script>

@endsection
