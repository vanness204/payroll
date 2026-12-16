@extends('layouts.admin')

@section('content')

    {{-- ============================================================
         ROUTE PREFIX
         Admin : admin.employee-schedules.*
         HR    : hr.employee-schedules.*
    ============================================================ --}}

    @php
        $routePrefix = $routePrefix
            ?? (
                request()->routeIs('hr.employee-schedules.*')
                    ? 'hr.employee-schedules'
                    : 'admin.employee-schedules'
            );
    @endphp


    {{-- ============================================================
         NOTIFIKASI BERHASIL
    ============================================================ --}}

    @if (session('success'))
        <div
            id="success-alert"
            class="mb-5 flex items-center gap-3 rounded-xl
                   border border-emerald-200 bg-emerald-50
                   px-4 py-3 text-sm font-medium text-emerald-700"
        >
            <div
                class="flex h-9 w-9 shrink-0 items-center justify-center
                       rounded-full bg-emerald-100"
            >
                <i
                    data-lucide="check-circle"
                    class="w-5 h-5 text-emerald-600"
                ></i>
            </div>

            <div class="flex-1">
                <div class="font-semibold">
                    Berhasil!
                </div>

                <div class="text-emerald-600">
                    {{ session('success') }}
                </div>
            </div>

            <button
                type="button"
                onclick="closeSuccessAlert()"
                class="text-emerald-500 hover:text-emerald-700"
            >
                <i
                    data-lucide="x"
                    class="w-5 h-5"
                ></i>
            </button>
        </div>
    @endif


    {{-- ============================================================
         NOTIFIKASI ERROR
    ============================================================ --}}

    @if ($errors->any())
        <div
            id="error-alert"
            class="mb-5 rounded-xl
                   border border-red-200 bg-red-50
                   px-4 py-4 text-sm text-red-700"
        >
            <div class="flex items-start gap-3">

                <div
                    class="flex h-9 w-9 shrink-0 items-center justify-center
                           rounded-full bg-red-100"
                >
                    <i
                        data-lucide="circle-alert"
                        class="w-5 h-5 text-red-600"
                    ></i>
                </div>

                <div class="flex-1">

                    <div class="font-semibold mb-1">
                        Gagal!
                    </div>

                    <ul class="list-disc ml-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>

                </div>

                <button
                    type="button"
                    onclick="closeErrorAlert()"
                    class="text-red-500 hover:text-red-700"
                >
                    <i
                        data-lucide="x"
                        class="w-5 h-5"
                    ></i>
                </button>

            </div>
        </div>
    @endif


    {{-- ============================================================
         CONTENT
    ============================================================ --}}

    <div class="py-6">

        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ====================================================
                 HEADER
            ==================================================== --}}

            <div
                class="flex flex-col md:flex-row
                       md:items-center md:justify-between
                       gap-4 mb-6"
            >

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        Jadwal Kerja Karyawan
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Atur shift karyawan per hari
                    </p>

                </div>


                {{-- TOMBOL SIMPAN SEMUA --}}

                <button
                    type="submit"
                    form="schedule-form"
                    id="save-schedule-button"
                    style="
                        background-color: #4f46e5;
                        color: white;
                        width: fit-content;
                        display: inline-flex;
                    "
                    class="items-center gap-2
                           px-3 py-2
                           text-white text-sm font-semibold
                           rounded-lg shadow-sm
                           transition hover:opacity-90"
                >
                    <i
                        data-lucide="save"
                        class="w-4 h-4"
                    ></i>

                    <span id="save-button-text">
                        Simpan Semua
                    </span>
                </button>

            </div>


            {{-- ====================================================
                 FILTER
            ==================================================== --}}

            <div
                class="bg-white rounded-2xl shadow-sm
                       border border-gray-200 p-5 mb-6"
            >

                <form
                    method="GET"
                    action="{{ route($routePrefix . '.index') }}"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4"
                >

                    {{-- TANGGAL --}}

                    <div>

                        <label
                            class="block text-sm font-medium
                                   text-gray-700 mb-2"
                        >
                            Periode Minggu
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            value="{{ $startDate->format('Y-m-d') }}"
                            onchange="this.form.submit()"
                            class="w-full rounded-xl border-gray-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >

                    </div>


                    {{-- DEPARTEMEN --}}

                    <div>

                        <label
                            class="block text-sm font-medium
                                   text-gray-700 mb-2"
                        >
                            Departemen
                        </label>

                        <select
                            name="department_id"
                            onchange="this.form.submit()"
                            class="w-full rounded-xl border-gray-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500"
                        >

                            <option value="">
                                Semua Departemen
                            </option>

                            @foreach($departments as $department)

                                <option
                                    value="{{ $department->id }}"
                                    @selected(
                                        (string) $departmentId ===
                                        (string) $department->id
                                    )
                                >
                                    {{ $department->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- INFO PERIODE --}}

                    <div class="flex items-end">

                        <div
                            class="w-full rounded-xl
                                   bg-gray-50 border border-gray-200
                                   px-4 py-3"
                        >

                            <div class="text-xs text-gray-500">
                                Periode jadwal
                            </div>

                            <div class="font-semibold text-gray-800">

                                {{ $startDate->translatedFormat('d F Y') }}

                                -

                                {{ $endDate->translatedFormat('d F Y') }}

                            </div>

                        </div>

                    </div>

                </form>

            </div>


            {{-- ====================================================
                 PENCARIAN KARYAWAN
            ==================================================== --}}

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6">
                <label for="employee-schedule-search"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Cari Karyawan
                </label>

                <div class="relative">
                    <i data-lucide="search"
                       class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input
                        id="employee-schedule-search"
                        type="search"
                        autocomplete="off"
                        placeholder="Cari nama, NIK/ID, atau departemen..."
                        class="w-full rounded-xl border-gray-300 pl-10 pr-12
                               focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    <button
                        type="button"
                        id="clear-employee-schedule-search"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2
                               text-sm font-medium text-indigo-600 hover:text-indigo-800"
                        aria-label="Hapus pencarian">
                        Hapus
                    </button>
                </div>

                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                    <span>Cari berdasarkan nama karyawan, NIK/ID, atau departemen.</span>
                    <span id="employee-schedule-search-count" aria-live="polite">
                        Menampilkan {{ $employees->count() }} dari {{ $employees->count() }} karyawan
                    </span>
                </div>

                <div id="employee-schedule-no-results"
                     class="hidden mt-4 rounded-xl border border-dashed border-gray-300
                            bg-gray-50 px-4 py-6 text-center text-sm text-gray-500"
                     role="status">
                    Tidak ada karyawan yang cocok dengan pencarian.
                </div>
            </div>


            {{-- ====================================================
                 FORM SIMPAN JADWAL
            ==================================================== --}}

            <form
                id="schedule-form"
                method="POST"
                action="{{ route($routePrefix . '.store') }}"
            >

                @csrf

                <input
                    type="hidden"
                    name="start_date"
                    value="{{ $startDate->format('Y-m-d') }}"
                >

                {{-- Supaya filter departemen tetap tersimpan --}}
                <input
                    type="hidden"
                    name="department_id"
                    value="{{ $departmentId }}"
                >


                {{-- =================================================
                     TABLE
                ================================================== --}}

                <div
                    class="bg-white rounded-2xl shadow-sm
                           border border-gray-200 overflow-hidden"
                >

                    <div class="overflow-x-auto">

                        <table
                            class="min-w-[1100px] w-full border-collapse"
                        >

                            {{-- ======================================
                                 HEADER TABLE
                            ======================================= --}}

                            <thead>

                                <tr
                                    class="bg-gray-50
                                           border-b border-gray-200"
                                >

                                    <th
                                        class="sticky left-0 z-20
                                               bg-gray-50
                                               px-5 py-4 text-left
                                               text-sm font-bold
                                               text-gray-700
                                               border-r border-gray-200
                                               min-w-[220px]"
                                    >
                                        Karyawan
                                    </th>


                                    @foreach($dates as $date)

                                        @php

                                            $dayNames = [
                                                1 => 'SEN',
                                                2 => 'SEL',
                                                3 => 'RAB',
                                                4 => 'KAM',
                                                5 => 'JUM',
                                                6 => 'SAB',
                                                7 => 'MINGGU',
                                            ];

                                            $dayNumber =
                                                $date->dayOfWeekIso;

                                            $isSunday =
                                                $dayNumber === 7;

                                        @endphp


                                        <th
                                            class="px-3 py-3 text-center
                                                   border-r border-gray-200
                                                   min-w-[130px]
                                                   {{ $isSunday
                                                        ? 'bg-red-50'
                                                        : '' }}"
                                        >

                                            <div
                                                class="text-xs font-bold
                                                       {{ $isSunday
                                                            ? 'text-red-600'
                                                            : 'text-gray-700' }}"
                                            >
                                                {{ $dayNames[$dayNumber] }}
                                            </div>

                                            <div
                                                class="text-xs text-gray-500 mt-1"
                                            >
                                                {{ $date->format('d/m') }}
                                            </div>

                                        </th>

                                    @endforeach

                                </tr>

                            </thead>


                            {{-- ======================================
                                 BODY
                            ======================================= --}}

                            <tbody
                                class="divide-y divide-gray-200"
                            >

                                @forelse($employees as $employee)

                                    <tr
                                        class="employee-schedule-row hover:bg-gray-50
                                               transition"
                                        data-employee-search="{{ mb_strtolower(trim($employee->name . ' ' . $employee->nik . ' ' . optional($employee->departmentRelation)->name)) }}"
                                    >

                                        {{-- ==========================
                                             KARYAWAN
                                        =========================== --}}

                                        <td
                                            class="sticky left-0 z-10
                                                   bg-white
                                                   px-5 py-4
                                                   border-r
                                                   border-gray-200"
                                        >

                                            <div
                                                class="flex items-center gap-3"
                                            >

                                                <div
                                                    class="w-9 h-9
                                                           rounded-full
                                                           bg-indigo-100
                                                           flex items-center
                                                           justify-center
                                                           text-indigo-700
                                                           font-bold text-sm"
                                                >
                                                    {{ strtoupper(
                                                        substr(
                                                            $employee->name,
                                                            0,
                                                            1
                                                        )
                                                    ) }}
                                                </div>


                                                <div>

                                                    <div
                                                        class="font-semibold
                                                               text-gray-800
                                                               text-sm"
                                                    >
                                                        {{ $employee->name }}
                                                    </div>

                                                    <div
                                                        class="text-xs
                                                               text-gray-500"
                                                    >
                                                        {{ $employee->nik }}
                                                    </div>


                                                    @if(
                                                        $employee->departmentRelation
                                                    )

                                                        <div
                                                            class="text-[11px]
                                                                   text-gray-400"
                                                        >
                                                            {{
                                                                $employee
                                                                    ->departmentRelation
                                                                    ->name
                                                            }}
                                                        </div>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>


                                        {{-- ==========================
                                             JADWAL HARIAN
                                        =========================== --}}

                                        @foreach($dates as $date)

                                            @php

                                                $key =
                                                    $employee->id .
                                                    '|' .
                                                    $date->format(
                                                        'Y-m-d'
                                                    );

                                                $existingSchedule =
                                                    $schedules->get($key);

                                                $currentValue = 'off';


                                                if (
                                                    $existingSchedule &&
                                                    $existingSchedule->status ===
                                                        'work'
                                                ) {

                                                    $currentValue =
                                                        $existingSchedule
                                                            ->shift_id;

                                                }

                                            @endphp


                                            <td
                                                class="p-2
                                                       border-r
                                                       border-gray-200
                                                       {{
                                                            $date->dayOfWeekIso === 7
                                                                ? 'bg-red-50/30'
                                                                : ''
                                                       }}"
                                            >

                                                <select
                                                    name="schedules[{{ $employee->id }}][{{ $date->format('Y-m-d') }}]"
                                                    class="w-full rounded-lg
                                                           border-gray-300
                                                           text-sm font-medium
                                                           focus:border-indigo-500
                                                           focus:ring-indigo-500
                                                           schedule-select"
                                                >

                                                    {{-- OFF --}}

                                                    <option
                                                        value="off"
                                                        @selected(
                                                            $currentValue ===
                                                            'off'
                                                        )
                                                    >
                                                        OFF - Libur
                                                    </option>


                                                    {{-- SHIFT --}}

                                                    @foreach($shifts as $shift)

                                                        <option
                                                            value="{{ $shift->id }}"
                                                            @selected(
                                                                (string) $currentValue ===
                                                                (string) $shift->id
                                                            )
                                                        >
                                                            {{ $shift->code }}
                                                            -
                                                            {{ $shift->name }}
                                                        </option>

                                                    @endforeach

                                                </select>

                                            </td>

                                        @endforeach

                                    </tr>


                                @empty

                                    {{-- ==========================
                                         TIDAK ADA KARYAWAN
                                    =========================== --}}

                                    <tr>

                                        <td
                                            colspan="{{ count($dates) + 1 }}"
                                            class="px-6 py-12
                                                   text-center"
                                        >

                                            <div
                                                class="flex flex-col
                                                       items-center"
                                            >

                                                <i
                                                    data-lucide="users-round"
                                                    class="w-10 h-10
                                                           text-gray-300
                                                           mb-3"
                                                ></i>

                                                <div
                                                    class="font-semibold
                                                           text-gray-600"
                                                >
                                                    Tidak ada karyawan
                                                </div>

                                                <div
                                                    class="text-sm
                                                           text-gray-400
                                                           mt-1"
                                                >
                                                    Belum ada karyawan aktif
                                                    pada filter tersebut.
                                                </div>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- =================================================
                         FOOTER
                    ================================================== --}}

                    @if($employees->count() > 0)

                        <div
                            class="px-5 py-4
                                   border-t border-gray-200
                                   bg-gray-50
                                   flex flex-col md:flex-row
                                   md:items-center
                                   md:justify-between
                                   gap-3"
                        >

                            <div class="text-sm text-gray-500">

                                Menampilkan

                                <span
                                    id="employee-schedule-visible-count"
                                    class="font-semibold text-gray-700"
                                >
                                    {{ $employees->count() }}
                                </span>

                                karyawan

                            </div>


                            <div
                                class="flex items-center gap-3
                                       text-xs text-gray-500"
                            >

                                {{-- SHIFT --}}

                                <span
                                    class="inline-flex
                                           items-center gap-1"
                                >

                                    <span
                                        class="w-3 h-3 rounded
                                               bg-indigo-100"
                                    ></span>

                                    Shift

                                </span>


                                {{-- OFF --}}

                                <span
                                    class="inline-flex
                                           items-center gap-1"
                                >

                                    <span
                                        class="w-3 h-3 rounded
                                               bg-gray-200"
                                    ></span>

                                    OFF

                                </span>


                                {{-- MINGGU --}}

                                <span
                                    class="inline-flex
                                           items-center gap-1"
                                >

                                    <span
                                        class="w-3 h-3 rounded
                                               bg-red-100"
                                    ></span>

                                    Minggu

                                </span>

                            </div>

                        </div>

                    @endif

                </div>

            </form>

        </div>

    </div>


    {{-- ================================================================
         JAVASCRIPT
    ================================================================= --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                /*
                |--------------------------------------------------------------------------
                | Icon Lucide
                |--------------------------------------------------------------------------
                */

                if (
                    typeof lucide !== 'undefined'
                ) {
                    lucide.createIcons();
                }


                /*
                |--------------------------------------------------------------------------
                | Pencarian karyawan pada tabel jadwal
                |--------------------------------------------------------------------------
                */

                const employeeSearch =
                    document.getElementById('employee-schedule-search');

                const clearEmployeeSearch =
                    document.getElementById('clear-employee-schedule-search');

                const employeeRows = Array.from(
                    document.querySelectorAll('.employee-schedule-row')
                );

                const searchCount =
                    document.getElementById('employee-schedule-search-count');

                const visibleEmployeeCount =
                    document.getElementById('employee-schedule-visible-count');

                const noSearchResults =
                    document.getElementById('employee-schedule-no-results');

                function filterEmployeeScheduleRows() {
                    if (!employeeSearch) {
                        return;
                    }

                    const keyword = employeeSearch.value
                        .trim()
                        .toLocaleLowerCase();

                    let visibleCount = 0;

                    employeeRows.forEach(function (row) {
                        const searchableText =
                            (row.dataset.employeeSearch || '').toLocaleLowerCase();

                        const matches =
                            keyword === '' || searchableText.includes(keyword);

                        row.hidden = !matches;

                        if (matches) {
                            visibleCount++;
                        }
                    });

                    if (searchCount) {
                        searchCount.textContent =
                            'Menampilkan ' + visibleCount + ' dari ' +
                            employeeRows.length + ' karyawan';
                    }

                    if (visibleEmployeeCount) {
                        visibleEmployeeCount.textContent = visibleCount;
                    }

                    if (noSearchResults) {
                        noSearchResults.classList.toggle(
                            'hidden',
                            visibleCount > 0 || employeeRows.length === 0
                        );
                    }

                    if (clearEmployeeSearch) {
                        clearEmployeeSearch.classList.toggle(
                            'hidden',
                            keyword === ''
                        );
                    }
                }

                if (employeeSearch) {
                    employeeSearch.addEventListener(
                        'input',
                        filterEmployeeScheduleRows
                    );
                }

                if (clearEmployeeSearch && employeeSearch) {
                    clearEmployeeSearch.addEventListener('click', function () {
                        employeeSearch.value = '';
                        filterEmployeeScheduleRows();
                        employeeSearch.focus();
                    });
                }


                /*
                |--------------------------------------------------------------------------
                | Warna Select
                |--------------------------------------------------------------------------
                */

                function updateSelectColor(select) {

                    if (
                        select.value === 'off'
                    ) {

                        select.classList.remove(
                            'border-indigo-300',
                            'bg-indigo-50',
                            'text-indigo-700'
                        );

                        select.classList.add(
                            'border-gray-300',
                            'bg-gray-100',
                            'text-gray-500'
                        );

                    } else {

                        select.classList.remove(
                            'border-gray-300',
                            'bg-gray-100',
                            'text-gray-500'
                        );

                        select.classList.add(
                            'border-indigo-300',
                            'bg-indigo-50',
                            'text-indigo-700'
                        );

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | Jalankan warna awal
                |--------------------------------------------------------------------------
                */

                document
                    .querySelectorAll('.schedule-select')
                    .forEach(
                        function (select) {

                            updateSelectColor(
                                select
                            );


                            select.addEventListener(
                                'change',
                                function () {

                                    updateSelectColor(
                                        this
                                    );

                                }
                            );

                        }
                    );


                /*
                |--------------------------------------------------------------------------
                | Tombol Simpan
                |--------------------------------------------------------------------------
                */

                const scheduleForm =
                    document.getElementById(
                        'schedule-form'
                    );

                const saveButton =
                    document.getElementById(
                        'save-schedule-button'
                    );

                const saveButtonText =
                    document.getElementById(
                        'save-button-text'
                    );


                if (
                    scheduleForm &&
                    saveButton
                ) {

                    scheduleForm.addEventListener(
                        'submit',
                        function () {

                            saveButton.disabled = true;

                            saveButton.classList.add(
                                'opacity-75',
                                'cursor-not-allowed'
                            );


                            if (
                                saveButtonText
                            ) {

                                saveButtonText.innerText =
                                    'Menyimpan...';

                            }

                        }
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Auto hilangkan success
                |--------------------------------------------------------------------------
                */

                const successAlert =
                    document.getElementById(
                        'success-alert'
                    );

                if (
                    successAlert
                ) {

                    setTimeout(
                        function () {

                            closeSuccessAlert();

                        },
                        3000
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | Auto hilangkan error
                |--------------------------------------------------------------------------
                */

                const errorAlert =
                    document.getElementById(
                        'error-alert'
                    );

                if (
                    errorAlert
                ) {

                    setTimeout(
                        function () {

                            closeErrorAlert();

                        },
                        5000
                    );

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | Tutup Success Alert
        |--------------------------------------------------------------------------
        */

        function closeSuccessAlert() {

            const alert =
                document.getElementById(
                    'success-alert'
                );

            if (
                alert
            ) {

                alert.style.transition =
                    'opacity 0.4s ease';

                alert.style.opacity = '0';

                setTimeout(
                    function () {

                        alert.remove();

                    },
                    400
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Tutup Error Alert
        |--------------------------------------------------------------------------
        */

        function closeErrorAlert() {

            const alert =
                document.getElementById(
                    'error-alert'
                );

            if (
                alert
            ) {

                alert.style.transition =
                    'opacity 0.4s ease';

                alert.style.opacity = '0';

                setTimeout(
                    function () {

                        alert.remove();

                    },
                    400
                );

            }

        }

    </script>

@endsection
