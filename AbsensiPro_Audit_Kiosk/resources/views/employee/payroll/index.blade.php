<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Payroll Saya - AbsensiPro</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>


<body class="min-h-screen bg-slate-50">

    {{-- =========================================================
         SIDEBAR
    ========================================================== --}}

    @include('employee.partials.sidebar')


    {{-- =========================================================
         AREA KANAN
    ========================================================== --}}

    <div class="min-h-screen lg:pl-72">

        {{-- =====================================================
             TOPBAR
        ====================================================== --}}

        <header
            class="sticky top-0 z-30 flex h-20 items-center justify-between
                   border-b border-slate-200 bg-white
                   px-5 sm:px-6 lg:px-8"
        >

            {{-- LEFT --}}

            <div class="flex items-center gap-4">

                <button
                    type="button"
                    onclick="openEmployeeMobileSidebar()"
                    class="flex h-10 w-10 items-center justify-center rounded-xl
                           text-slate-600 transition hover:bg-slate-100 lg:hidden"
                    aria-label="Buka menu"
                >
                    <i
                        data-lucide="menu"
                        class="h-6 w-6"
                    ></i>
                </button>


                <div>

                    <h1
                        class="text-xl font-semibold text-slate-900 sm:text-2xl"
                    >
                        Payroll Saya
                    </h1>

                    <p
                        class="mt-0.5 hidden text-sm text-slate-500 sm:block"
                    >
                        Informasi payroll dan riwayat penggajian Anda
                    </p>

                </div>

            </div>


            {{-- RIGHT --}}

            <div class="flex items-center gap-3">

                <div class="hidden items-center gap-3 sm:flex">

                    <div
                        class="flex h-10 w-10 items-center justify-center
                               rounded-full bg-blue-100 font-bold text-blue-700"
                    >
                        {{
                            strtoupper(
                                substr(
                                    auth()->user()->name,
                                    0,
                                    1
                                )
                            )
                        }}
                    </div>

                    <div>

                        <p
                            class="text-sm font-semibold text-slate-800"
                        >
                            {{ auth()->user()->name }}
                        </p>

                        <p
                            class="text-xs text-slate-500"
                        >
                            Karyawan
                        </p>

                    </div>

                </div>

            </div>

        </header>


        {{-- =====================================================
             CONTENT
        ====================================================== --}}

        <main class="p-5 sm:p-6 lg:p-8">

            {{-- =================================================
                 EMPLOYEE TIDAK DITEMUKAN
            ================================================== --}}

            @if (!$employee)

                <div
                    class="rounded-2xl border border-red-200
                           bg-red-50 p-6"
                >

                    <div class="flex items-start gap-4">

                        <div
                            class="flex h-11 w-11 flex-shrink-0
                                   items-center justify-center rounded-xl
                                   bg-red-100 text-red-600"
                        >
                            <i
                                data-lucide="circle-alert"
                                class="h-6 w-6"
                            ></i>
                        </div>

                        <div>

                            <h2
                                class="font-semibold text-red-900"
                            >
                                Data karyawan tidak ditemukan
                            </h2>

                            <p
                                class="mt-1 text-sm text-red-700"
                            >
                                Akun login Anda belum terhubung dengan
                                data karyawan.
                            </p>

                        </div>

                    </div>

                </div>

            @else

                {{-- =================================================
                     HEADER EMPLOYEE
                ================================================== --}}

                <div class="mb-6">

                    <h2
                        class="text-2xl font-bold text-slate-900"
                    >
                        Halo, {{ $employee->name }}
                    </h2>

                    <p
                        class="mt-1 text-slate-500"
                    >
                        Berikut informasi payroll Anda.
                    </p>

                </div>


                {{-- =================================================
                     STATISTIK
                ================================================== --}}

                <div
                    class="mb-6 grid grid-cols-1 gap-4
                           sm:grid-cols-3"
                >

                    {{-- TOTAL PAYROLL --}}

                    <div
                        class="rounded-2xl border border-slate-200
                               bg-white p-5 shadow-sm"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-slate-500">
                                    Total Payroll
                                </p>

                                <p
                                    class="mt-2 text-2xl font-bold
                                           text-slate-900"
                                >
                                    {{ $totalPayroll }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center
                                       rounded-xl bg-blue-100 text-blue-600"
                            >
                                <i
                                    data-lucide="wallet-cards"
                                    class="h-6 w-6"
                                ></i>
                            </div>

                        </div>

                    </div>


                    {{-- APPROVED --}}

                    <div
                        class="rounded-2xl border border-slate-200
                               bg-white p-5 shadow-sm"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-slate-500">
                                    Disetujui
                                </p>

                                <p
                                    class="mt-2 text-2xl font-bold
                                           text-amber-600"
                                >
                                    {{ $totalApproved }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center
                                       rounded-xl bg-amber-100 text-amber-600"
                            >
                                <i
                                    data-lucide="file-check-2"
                                    class="h-6 w-6"
                                ></i>
                            </div>

                        </div>

                    </div>


                    {{-- PAID --}}

                    <div
                        class="rounded-2xl border border-slate-200
                               bg-white p-5 shadow-sm"
                    >

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-slate-500">
                                    Sudah Dibayar
                                </p>

                                <p
                                    class="mt-2 text-2xl font-bold
                                           text-emerald-600"
                                >
                                    {{ $totalPaid }}
                                </p>

                            </div>

                            <div
                                class="flex h-11 w-11 items-center justify-center
                                       rounded-xl bg-emerald-100 text-emerald-600"
                            >
                                <i
                                    data-lucide="badge-check"
                                    class="h-6 w-6"
                                ></i>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     DETAIL PAYROLL
                ================================================== --}}

                @if ($selectedPayroll)

                    <div class="mb-6">

                        {{-- HEADER DETAIL --}}

                        <div
                            class="mb-4 flex flex-col gap-4
                                   sm:flex-row sm:items-center
                                   sm:justify-between"
                        >

                            <div>

                                <h2
                                    class="text-xl font-bold text-slate-900"
                                >
                                    Detail Payroll
                                </h2>

                                <p
                                    class="text-sm text-slate-500"
                                >
                                    {{ $selectedPayroll->period->name ?? 'Periode Payroll' }}
                                </p>

                            </div>


                            {{-- BUTTONS --}}

                            <div class="flex flex-wrap items-center gap-2">

                                {{-- KEMBALI --}}

                                <a
                                    href="{{ route('employee.payroll.index') }}"
                                    class="inline-flex items-center gap-2
                                           rounded-xl bg-slate-100
                                           px-4 py-2.5
                                           text-sm font-semibold
                                           text-slate-700
                                           transition hover:bg-slate-200"
                                >
                                    <i
                                        data-lucide="arrow-left"
                                        class="h-4 w-4"
                                    ></i>

                                    Kembali
                                </a>


                                {{-- DOWNLOAD SLIP --}}

                                @if (
                                    $selectedPayroll->period &&
                                    in_array(
                                        $selectedPayroll->period->status,
                                        [
                                            \App\Models\PayrollPeriod::STATUS_APPROVED,
                                            \App\Models\PayrollPeriod::STATUS_PAID
                                        ],
                                        true
                                    )
                                )

                                    <a
                                        href="{{ route(
                                            'employee.payroll.slip',
                                            $selectedPayroll->id
                                        ) }}"
                                        class="inline-flex items-center gap-2
                                               rounded-xl
                                               bg-indigo-600
                                               px-4 py-2.5
                                               text-sm font-semibold
                                               text-white
                                               shadow-sm
                                               transition
                                               hover:bg-indigo-700
                                               focus:outline-none
                                               focus:ring-2
                                               focus:ring-indigo-500
                                               focus:ring-offset-2"
                                    >

                                        <i
                                            data-lucide="download"
                                            class="h-4 w-4"
                                        ></i>

                                        Download Slip Gaji

                                    </a>

                                @endif

                            </div>

                        </div>


                        {{-- DETAIL CARD --}}

                        <div
                            class="overflow-hidden rounded-2xl
                                   border border-slate-200
                                   bg-white shadow-sm"
                        >

                            {{-- =================================================
                                 PERIOD HEADER
                            ================================================== --}}

                            <div
                                class="border-b border-slate-200
                                       bg-slate-50 px-6 py-5"
                            >

                                <div
                                    class="flex flex-col gap-4
                                           sm:flex-row sm:items-center
                                           sm:justify-between"
                                >

                                    <div>

                                        <p
                                            class="text-sm text-slate-500"
                                        >
                                            Periode
                                        </p>

                                        <p
                                            class="mt-1 font-semibold
                                                   text-slate-900"
                                        >

                                            {{
                                                optional(
                                                    $selectedPayroll->period?->start_date
                                                )->format('d/m/Y')
                                            }}

                                            -

                                            {{
                                                optional(
                                                    $selectedPayroll->period?->end_date
                                                )->format('d/m/Y')
                                            }}

                                        </p>

                                    </div>


                                    {{-- STATUS --}}

                                    @if (
                                        $selectedPayroll->period?->status
                                        ===
                                        \App\Models\PayrollPeriod::STATUS_PAID
                                    )

                                        <span
                                            class="inline-flex items-center gap-2
                                                   rounded-full
                                                   bg-emerald-100
                                                   px-3 py-2
                                                   text-sm font-semibold
                                                   text-emerald-700"
                                        >

                                            <i
                                                data-lucide="badge-check"
                                                class="h-4 w-4"
                                            ></i>

                                            Dibayar

                                        </span>

                                    @elseif (
                                        $selectedPayroll->period?->status
                                        ===
                                        \App\Models\PayrollPeriod::STATUS_APPROVED
                                    )

                                        <span
                                            class="inline-flex items-center gap-2
                                                   rounded-full
                                                   bg-blue-100
                                                   px-3 py-2
                                                   text-sm font-semibold
                                                   text-blue-700"
                                        >

                                            <i
                                                data-lucide="circle-check"
                                                class="h-4 w-4"
                                            ></i>

                                            Disetujui

                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- =================================================
                                 SUMMARY
                            ================================================== --}}

                            <div class="p-6">

                                <div
                                    class="grid grid-cols-1 gap-4
                                           sm:grid-cols-2
                                           lg:grid-cols-3"
                                >

                                    {{-- HADIR --}}

                                    <div
                                        class="rounded-xl bg-slate-50 p-4"
                                    >

                                        <p
                                            class="text-xs text-slate-500"
                                        >
                                            Hari Kerja / Hadir
                                        </p>

                                        <p
                                            class="mt-2 text-lg font-bold
                                                   text-slate-900"
                                        >
                                            {{ $selectedPayroll->present_days }}
                                        </p>

                                    </div>


                                    {{-- TERLAMBAT --}}

                                    <div
                                        class="rounded-xl bg-slate-50 p-4"
                                    >

                                        <p
                                            class="text-xs text-slate-500"
                                        >
                                            Hari Terlambat
                                        </p>

                                        <p
                                            class="mt-2 text-lg font-bold
                                                   text-amber-600"
                                        >
                                            {{ $selectedPayroll->late_days }}
                                        </p>

                                    </div>


                                    {{-- LEMBUR --}}

                                    <div
                                        class="rounded-xl bg-slate-50 p-4"
                                    >

                                        <p
                                            class="text-xs text-slate-500"
                                        >
                                            Jam Lembur
                                        </p>

                                        <p
                                            class="mt-2 text-lg font-bold
                                                   text-blue-600"
                                        >
                                            {{
                                                number_format(
                                                    (float) $selectedPayroll->overtime_hours,
                                                    2,
                                                    ',',
                                                    '.'
                                                )
                                            }}
                                            jam
                                        </p>

                                    </div>

                                </div>


                                {{-- =================================================
                                     RINCIAN PENDAPATAN
                                ================================================== --}}

                                <div class="mt-6">

                                    <h3
                                        class="mb-3 text-base font-semibold
                                               text-slate-900"
                                    >
                                        Rincian Pendapatan
                                    </h3>


                                    <div
                                        class="overflow-hidden rounded-xl
                                               border border-slate-200"
                                    >

                                        {{-- GAJI POKOK --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-b border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-slate-600"
                                            >
                                                Gaji Pokok
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->basic_salary_total,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- UANG MAKAN --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-b border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-slate-600"
                                            >
                                                Uang Makan
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->meal_allowance_total,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- KESEHATAN --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-b border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-slate-600"
                                            >
                                                Tunjangan Kesehatan
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->health_allowance_total,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- MINGGU --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-b border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-slate-600"
                                            >
                                                Uang Makan Hari Minggu
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->sunday_meal_total,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- LEMBUR --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-b border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-slate-600"
                                            >
                                                Uang Lembur
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->overtime_pay,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- TOTAL PENDAPATAN --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   bg-slate-50 px-4 py-4"
                                        >

                                            <span
                                                class="font-semibold
                                                       text-slate-800"
                                            >
                                                Total Pendapatan
                                            </span>

                                            <span
                                                class="font-bold
                                                       text-slate-900"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->gross_total,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- POTONGAN --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   border-t border-slate-100
                                                   px-4 py-3"
                                        >

                                            <span
                                                class="text-sm text-red-600"
                                            >
                                                Potongan
                                            </span>

                                            <span
                                                class="font-medium
                                                       text-red-600"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->deduction,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>


                                        {{-- TOTAL DITERIMA --}}

                                        <div
                                            class="flex items-center
                                                   justify-between gap-4
                                                   bg-blue-50 px-4 py-5"
                                        >

                                            <span
                                                class="font-bold text-blue-900"
                                            >
                                                Total Gaji Diterima
                                            </span>

                                            <span
                                                class="text-xl font-bold
                                                       text-blue-700"
                                            >
                                                Rp
                                                {{
                                                    number_format(
                                                        $selectedPayroll->total_received,
                                                        0,
                                                        ',',
                                                        '.'
                                                    )
                                                }}
                                            </span>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                                     CATATAN POTONGAN
                                ================================================== --}}

                                @if ($selectedPayroll->deduction_note)

                                    <div
                                        class="mt-5 rounded-xl
                                               border border-amber-200
                                               bg-amber-50 p-4"
                                    >

                                        <div class="flex gap-3">

                                            <i
                                                data-lucide="info"
                                                class="h-5 w-5 flex-shrink-0
                                                       text-amber-600"
                                            ></i>

                                            <div>

                                                <p
                                                    class="font-semibold
                                                           text-amber-900"
                                                >
                                                    Keterangan Potongan
                                                </p>

                                                <p
                                                    class="mt-1 text-sm
                                                           text-amber-800"
                                                >
                                                    {{ $selectedPayroll->deduction_note }}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                @endif


                                {{-- =================================================
                                     DOWNLOAD SLIP INFO
                                ================================================== --}}

                                @if (
                                    $selectedPayroll->period &&
                                    in_array(
                                        $selectedPayroll->period->status,
                                        [
                                            \App\Models\PayrollPeriod::STATUS_APPROVED,
                                            \App\Models\PayrollPeriod::STATUS_PAID
                                        ],
                                        true
                                    )
                                )

                                    <div
                                        class="mt-6 flex flex-col
                                               gap-3 rounded-xl
                                               border border-indigo-100
                                               bg-indigo-50 p-4
                                               sm:flex-row sm:items-center
                                               sm:justify-between"
                                    >

                                        <div class="flex items-start gap-3">

                                            <div
                                                class="flex h-10 w-10
                                                       flex-shrink-0
                                                       items-center justify-center
                                                       rounded-lg
                                                       bg-indigo-100
                                                       text-indigo-600"
                                            >

                                                <i
                                                    data-lucide="file-text"
                                                    class="h-5 w-5"
                                                ></i>

                                            </div>

                                            <div>

                                                <p
                                                    class="font-semibold
                                                           text-indigo-900"
                                                >
                                                    Slip Gaji Tersedia
                                                </p>

                                                <p
                                                    class="mt-1 text-sm
                                                           text-indigo-700"
                                                >
                                                    Download slip gaji dalam
                                                    format PDF untuk disimpan
                                                    atau dicetak.
                                                </p>

                                            </div>

                                        </div>


                                        <a
                                            href="{{ route(
                                                'employee.payroll.slip',
                                                $selectedPayroll->id
                                            ) }}"
                                            class="inline-flex items-center
                                                   justify-center gap-2
                                                   rounded-xl
                                                   bg-indigo-600
                                                   px-5 py-2.5
                                                   text-sm font-semibold
                                                   text-white
                                                   shadow-sm
                                                   transition
                                                   hover:bg-indigo-700
                                                   focus:outline-none
                                                   focus:ring-2
                                                   focus:ring-indigo-500
                                                   focus:ring-offset-2"
                                        >

                                            <i
                                                data-lucide="download"
                                                class="h-4 w-4"
                                            ></i>

                                            Download Slip Gaji

                                        </a>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>


                @else

                    {{-- =================================================
                         DAFTAR PAYROLL
                    ================================================== --}}

                    <div
                        class="overflow-hidden rounded-2xl
                               border border-slate-200
                               bg-white shadow-sm"
                    >

                        <div
                            class="border-b border-slate-200
                                   px-6 py-5"
                        >

                            <h2
                                class="text-lg font-semibold
                                       text-slate-900"
                            >
                                Riwayat Payroll
                            </h2>

                            <p
                                class="mt-1 text-sm text-slate-500"
                            >
                                Payroll yang telah disetujui atau dibayar.
                            </p>

                        </div>


                        @if ($payrolls->isEmpty())

                            <div class="p-10 text-center">

                                <div
                                    class="mx-auto flex h-16 w-16
                                           items-center justify-center
                                           rounded-2xl bg-slate-100
                                           text-slate-400"
                                >

                                    <i
                                        data-lucide="wallet-cards"
                                        class="h-8 w-8"
                                    ></i>

                                </div>

                                <h3
                                    class="mt-4 font-semibold
                                           text-slate-800"
                                >
                                    Belum ada payroll
                                </h3>

                                <p
                                    class="mt-1 text-sm text-slate-500"
                                >
                                    Payroll Anda akan muncul setelah
                                    disetujui oleh admin.
                                </p>

                            </div>

                        @else

                            <div class="divide-y divide-slate-100">

                                @foreach ($payrolls as $payroll)

                                    <a
                                        href="{{ route(
                                            'employee.payroll.show',
                                            $payroll->id
                                        ) }}"
                                        class="block px-6 py-5
                                               transition hover:bg-slate-50"
                                    >

                                        <div
                                            class="flex flex-col gap-4
                                                   sm:flex-row
                                                   sm:items-center
                                                   sm:justify-between"
                                        >

                                            <div
                                                class="flex items-center gap-4"
                                            >

                                                <div
                                                    class="flex h-12 w-12
                                                           flex-shrink-0
                                                           items-center
                                                           justify-center
                                                           rounded-xl
                                                           bg-blue-50
                                                           text-blue-600"
                                                >

                                                    <i
                                                        data-lucide="wallet-cards"
                                                        class="h-6 w-6"
                                                    ></i>

                                                </div>

                                                <div>

                                                    <p
                                                        class="font-semibold
                                                               text-slate-900"
                                                    >
                                                        {{
                                                            $payroll->period->name
                                                            ?? 'Periode Payroll'
                                                        }}
                                                    </p>

                                                    <p
                                                        class="mt-1 text-sm
                                                               text-slate-500"
                                                    >

                                                        {{
                                                            optional(
                                                                $payroll->period?->start_date
                                                            )->format('d/m/Y')
                                                        }}

                                                        -

                                                        {{
                                                            optional(
                                                                $payroll->period?->end_date
                                                            )->format('d/m/Y')
                                                        }}

                                                    </p>

                                                </div>

                                            </div>


                                            <div
                                                class="flex items-center
                                                       justify-between gap-4
                                                       sm:justify-end"
                                            >

                                                <div
                                                    class="text-left
                                                           sm:text-right"
                                                >

                                                    <p
                                                        class="text-xs
                                                               text-slate-500"
                                                    >
                                                        Total Diterima
                                                    </p>

                                                    <p
                                                        class="mt-1 font-bold
                                                               text-slate-900"
                                                    >
                                                        Rp
                                                        {{
                                                            number_format(
                                                                $payroll->total_received,
                                                                0,
                                                                ',',
                                                                '.'
                                                            )
                                                        }}
                                                    </p>

                                                </div>


                                                @if (
                                                    $payroll->period?->status
                                                    ===
                                                    \App\Models\PayrollPeriod::STATUS_PAID
                                                )

                                                    <span
                                                        class="inline-flex
                                                               items-center gap-1.5
                                                               rounded-full
                                                               bg-emerald-100
                                                               px-3 py-1.5
                                                               text-xs font-semibold
                                                               text-emerald-700"
                                                    >

                                                        <i
                                                            data-lucide="badge-check"
                                                            class="h-3.5 w-3.5"
                                                        ></i>

                                                        Dibayar

                                                    </span>

                                                @else

                                                    <span
                                                        class="inline-flex
                                                               items-center gap-1.5
                                                               rounded-full
                                                               bg-blue-100
                                                               px-3 py-1.5
                                                               text-xs font-semibold
                                                               text-blue-700"
                                                    >

                                                        <i
                                                            data-lucide="circle-check"
                                                            class="h-3.5 w-3.5"
                                                        ></i>

                                                        Disetujui

                                                    </span>

                                                @endif


                                                <i
                                                    data-lucide="chevron-right"
                                                    class="h-5 w-5
                                                           text-slate-400"
                                                ></i>

                                            </div>

                                        </div>

                                    </a>

                                @endforeach

                            </div>

                        @endif

                    </div>

                @endif

            @endif

        </main>

    </div>


    {{-- =========================================================
         LUCIDE + MOBILE SIDEBAR
    ========================================================== --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

            }
        );


        function openEmployeeMobileSidebar()
        {
            const sidebar =
                document.querySelector(
                    '[x-data*="mobileSidebar"]'
                );

            if (!sidebar) {
                return;
            }

            const button =
                sidebar.querySelector('button');

            if (button) {
                button.click();
            }
        }

    </script>

</body>

</html>
