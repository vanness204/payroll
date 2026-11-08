@extends('layouts.employee')

@section('title', 'Detail Payroll')

@section('page_title', 'Detail Payroll')

@section(
    'page_subtitle',
    'Rincian penggajian Anda'
)

@section('content')

<div class="space-y-6">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div
        class="flex flex-col gap-4
               md:flex-row
               md:items-center
               md:justify-between"
    >

        <div>

            <div class="flex items-center gap-3">

                <div
                    class="flex h-12 w-12 items-center
                           justify-center rounded-2xl
                           bg-blue-600
                           shadow-lg shadow-blue-600/20"
                >

                    <i
                        data-lucide="wallet-cards"
                        class="h-6 w-6 text-white"
                    ></i>

                </div>


                <div>

                    <h1
                        class="text-2xl font-bold
                               text-slate-900"
                    >
                        Detail Payroll
                    </h1>

                    <p
                        class="mt-1 text-sm
                               text-slate-500"
                    >
                        {{ $payroll->period->name }}
                    </p>

                </div>

            </div>

        </div>


        <div class="flex flex-wrap gap-2">

            <a
                href="{{ route('employee.payroll.index') }}"
                class="inline-flex items-center
                       justify-center gap-2
                       rounded-xl border
                       border-slate-200
                       bg-white px-4 py-2.5
                       text-sm font-semibold
                       text-slate-700
                       transition
                       hover:bg-slate-50"
            >

                <i
                    data-lucide="arrow-left"
                    class="h-4 w-4"
                ></i>

                Kembali

            </a>


            <a
                href="{{ route(
                    'employee.payroll.slip',
                    $payroll->id
                ) }}"
                target="_blank"
                class="inline-flex items-center
                       justify-center gap-2
                       rounded-xl bg-blue-600
                       px-4 py-2.5
                       text-sm font-semibold
                       text-white
                       shadow-lg shadow-blue-600/20
                       transition
                       hover:bg-blue-700"
            >

                <i
                    data-lucide="file-text"
                    class="h-4 w-4"
                ></i>

                Lihat Slip Gaji

            </a>

        </div>

    </div>



    {{-- =========================================================
         STATUS
    ========================================================== --}}

    <div
        @class([
            'rounded-2xl border p-5',
            'border-purple-200 bg-purple-50 text-purple-800'
                => $payroll->period->status
                    === \App\Models\PayrollPeriod::STATUS_PAID,

            'border-emerald-200 bg-emerald-50 text-emerald-800'
                => $payroll->period->status
                    === \App\Models\PayrollPeriod::STATUS_APPROVED,
        ])
    >

        <div class="flex items-start gap-3">

            @if(
                $payroll->period->status
                === \App\Models\PayrollPeriod::STATUS_PAID
            )

                <i
                    data-lucide="badge-check"
                    class="mt-0.5 h-5 w-5"
                ></i>

                <div>

                    <p class="font-bold">
                        Payroll Sudah Dibayar
                    </p>

                    <p class="mt-1 text-sm opacity-80">
                        Payroll periode ini telah ditandai
                        sebagai sudah dibayar.
                    </p>

                </div>

            @else

                <i
                    data-lucide="shield-check"
                    class="mt-0.5 h-5 w-5"
                ></i>

                <div>

                    <p class="font-bold">
                        Payroll Sudah Disetujui
                    </p>

                    <p class="mt-1 text-sm opacity-80">
                        Payroll periode ini telah disetujui
                        dan data sudah terkunci.
                    </p>

                </div>

            @endif

        </div>

    </div>



    {{-- =========================================================
         INFORMASI PERIODE
    ========================================================== --}}

    <div
        class="grid grid-cols-1 gap-4
               md:grid-cols-3"
    >

        <div
            class="rounded-2xl border
                   border-slate-200
                   bg-white p-5 shadow-sm"
        >

            <p class="text-sm text-slate-500">
                Periode
            </p>

            <p
                class="mt-2 font-bold
                       text-slate-800"
            >
                {{ $payroll->period->name }}
            </p>

        </div>


        <div
            class="rounded-2xl border
                   border-slate-200
                   bg-white p-5 shadow-sm"
        >

            <p class="text-sm text-slate-500">
                Mulai
            </p>

            <p
                class="mt-2 font-bold
                       text-slate-800"
            >
                {{ $payroll->period->start_date->format('d/m/Y') }}
            </p>

        </div>


        <div
            class="rounded-2xl border
                   border-slate-200
                   bg-white p-5 shadow-sm"
        >

            <p class="text-sm text-slate-500">
                Sampai
            </p>

            <p
                class="mt-2 font-bold
                       text-slate-800"
            >
                {{ $payroll->period->end_date->format('d/m/Y') }}
            </p>

        </div>

    </div>



    {{-- =========================================================
         RINGKASAN
    ========================================================== --}}

    <div
        class="grid grid-cols-1 gap-6
               lg:grid-cols-2"
    >

        {{-- PENDAPATAN --}}

        <div
            class="overflow-hidden
                   rounded-2xl
                   border border-slate-200
                   bg-white shadow-sm"
        >

            <div
                class="border-b border-slate-200
                       px-5 py-4"
            >

                <div class="flex items-center gap-2">

                    <i
                        data-lucide="circle-dollar-sign"
                        class="h-5 w-5 text-emerald-600"
                    ></i>

                    <h2
                        class="font-semibold
                               text-slate-800"
                    >
                        Pendapatan
                    </h2>

                </div>

            </div>


            <div class="divide-y divide-slate-100">

                {{-- GAJI POKOK --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <span class="text-sm text-slate-600">
                        Gaji Pokok
                    </span>

                    <span
                        class="font-semibold
                               text-slate-800"
                    >
                        Rp {{ number_format(
                            $payroll->basic_salary_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- UANG MAKAN --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <span class="text-sm text-slate-600">
                        Uang Makan
                    </span>

                    <span
                        class="font-semibold
                               text-slate-800"
                    >
                        Rp {{ number_format(
                            $payroll->meal_allowance_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- KESEHATAN --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <span class="text-sm text-slate-600">
                        Tunjangan Kesehatan
                    </span>

                    <span
                        class="font-semibold
                               text-slate-800"
                    >
                        Rp {{ number_format(
                            $payroll->health_allowance_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- MINGGU --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <span class="text-sm text-slate-600">
                        Uang Makan Hari Minggu
                    </span>

                    <span
                        class="font-semibold
                               text-slate-800"
                    >
                        Rp {{ number_format(
                            $payroll->sunday_meal_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- LEMBUR --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <div>

                        <span
                            class="text-sm text-slate-600"
                        >
                            Uang Lembur
                        </span>

                        <p
                            class="mt-1 text-xs
                                   text-slate-400"
                        >
                            {{ number_format(
                                $payroll->overtime_hours,
                                2,
                                ',',
                                '.'
                            ) }}
                            jam
                        </p>

                    </div>

                    <span
                        class="font-semibold
                               text-indigo-600"
                    >
                        Rp {{ number_format(
                            $payroll->overtime_pay,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- TOTAL --}}

                <div
                    class="flex items-center
                           justify-between
                           bg-slate-50
                           px-5 py-5"
                >

                    <span
                        class="font-bold
                               text-slate-800"
                    >
                        Total Pendapatan
                    </span>

                    <span
                        class="text-lg font-bold
                               text-emerald-600"
                    >
                        Rp {{ number_format(
                            $payroll->gross_total,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>

            </div>

        </div>



        {{-- POTONGAN + DITERIMA --}}

        <div
            class="overflow-hidden
                   rounded-2xl
                   border border-slate-200
                   bg-white shadow-sm"
        >

            <div
                class="border-b border-slate-200
                       px-5 py-4"
            >

                <div class="flex items-center gap-2">

                    <i
                        data-lucide="receipt"
                        class="h-5 w-5 text-rose-600"
                    ></i>

                    <h2
                        class="font-semibold
                               text-slate-800"
                    >
                        Potongan & Total Diterima
                    </h2>

                </div>

            </div>


            <div class="divide-y divide-slate-100">

                {{-- POTONGAN --}}

                <div
                    class="flex items-center
                           justify-between px-5 py-4"
                >

                    <span class="text-sm text-slate-600">
                        Potongan
                    </span>

                    <span
                        class="font-semibold
                               text-rose-600"
                    >
                        Rp {{ number_format(
                            $payroll->deduction,
                            0,
                            ',',
                            '.'
                        ) }}
                    </span>

                </div>


                {{-- KETERANGAN POTONGAN --}}

                @if($payroll->deduction_note)

                    <div
                        class="px-5 py-4
                               bg-rose-50"
                    >

                        <p
                            class="text-xs font-semibold
                                   text-rose-700"
                        >
                            Keterangan Potongan
                        </p>

                        <p
                            class="mt-1 text-sm
                                   text-rose-700"
                        >
                            {{ $payroll->deduction_note }}
                        </p>

                    </div>

                @endif


                {{-- TOTAL DITERIMA --}}

                <div
                    class="bg-emerald-50
                           px-5 py-7"
                >

                    <p
                        class="text-sm font-medium
                               text-emerald-700"
                    >
                        Total Gaji Diterima
                    </p>

                    <p
                        class="mt-2 text-3xl
                               font-bold
                               text-emerald-700"
                    >
                        Rp {{ number_format(
                            $payroll->total_received,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         KEHADIRAN
    ========================================================== --}}

    <div
        class="overflow-hidden
               rounded-2xl
               border border-slate-200
               bg-white shadow-sm"
    >

        <div
            class="border-b border-slate-200
                   px-5 py-4"
        >

            <div>

                <h2
                    class="font-semibold
                           text-slate-800"
                >
                    Ringkasan Kehadiran
                </h2>

                <p
                    class="mt-1 text-sm
                           text-slate-500"
                >
                    Data absensi dalam periode payroll.
                </p>

            </div>

        </div>


        <div
            class="grid grid-cols-1
                   gap-4 p-5
                   sm:grid-cols-3"
        >

            <div
                class="rounded-xl
                       bg-slate-50
                       p-4"
            >

                <p class="text-sm text-slate-500">
                    Hari Hadir
                </p>

                <p
                    class="mt-1 text-2xl
                           font-bold text-slate-800"
                >
                    {{ $presentDays }}
                </p>

            </div>


            <div
                class="rounded-xl
                       bg-amber-50
                       p-4"
            >

                <p class="text-sm text-amber-700">
                    Hari Terlambat
                </p>

                <p
                    class="mt-1 text-2xl
                           font-bold text-amber-700"
                >
                    {{ $lateDays }}
                </p>

            </div>


            <div
                class="rounded-xl
                       bg-indigo-50
                       p-4"
            >

                <p class="text-sm text-indigo-700">
                    Jam Lembur
                </p>

                <p
                    class="mt-1 text-2xl
                           font-bold text-indigo-700"
                >
                    {{ number_format(
                        $overtimeHours,
                        2,
                        ',',
                        '.'
                    ) }}
                </p>

            </div>

        </div>


        @if($attendances->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead
                        class="border-t
                               border-slate-200
                               bg-slate-50"
                    >

                        <tr>

                            <th
                                class="px-5 py-3 text-left
                                       font-semibold text-slate-600"
                            >
                                Tanggal
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Masuk
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Keluar
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody
                        class="divide-y
                               divide-slate-100"
                    >

                        @foreach($attendances as $attendance)

                            <tr>

                                <td class="px-5 py-3">

                                    {{ \Carbon\Carbon::parse(
                                        $attendance->attendance_date
                                    )->format('d/m/Y') }}

                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >

                                    {{ $attendance->check_in
                                        ? \Carbon\Carbon::parse(
                                            $attendance->check_in
                                        )->format('H:i')
                                        : '-'
                                    }}

                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >

                                    {{ $attendance->check_out
                                        ? \Carbon\Carbon::parse(
                                            $attendance->check_out
                                        )->format('H:i')
                                        : '-'
                                    }}

                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >

                                    @if($attendance->status === 'terlambat')

                                        <span
                                            class="inline-flex
                                                   rounded-full
                                                   bg-amber-50
                                                   px-3 py-1
                                                   text-xs
                                                   font-semibold
                                                   text-amber-700"
                                        >
                                            Terlambat
                                        </span>

                                    @elseif($attendance->status === 'hadir')

                                        <span
                                            class="inline-flex
                                                   rounded-full
                                                   bg-emerald-50
                                                   px-3 py-1
                                                   text-xs
                                                   font-semibold
                                                   text-emerald-700"
                                        >
                                            Hadir
                                        </span>

                                    @else

                                        <span
                                            class="inline-flex
                                                   rounded-full
                                                   bg-slate-100
                                                   px-3 py-1
                                                   text-xs
                                                   font-semibold
                                                   text-slate-600"
                                        >
                                            {{ ucfirst(
                                                $attendance->status
                                            ) }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div
                class="border-t border-slate-100
                       px-5 py-10 text-center"
            >

                <p class="text-sm text-slate-500">
                    Tidak ada data absensi pada periode ini.
                </p>

            </div>

        @endif

    </div>



    {{-- =========================================================
         DETAIL LEMBUR
    ========================================================== --}}

    <div
        class="overflow-hidden
               rounded-2xl
               border border-slate-200
               bg-white shadow-sm"
    >

        <div
            class="border-b border-slate-200
                   px-5 py-4"
        >

            <h2
                class="font-semibold
                       text-slate-800"
            >
                Detail Lembur
            </h2>

        </div>


        @if($overtimes->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-slate-50">

                        <tr>

                            <th
                                class="px-5 py-3 text-left
                                       font-semibold text-slate-600"
                            >
                                Tanggal
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Menit
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Jam
                            </th>

                            <th
                                class="px-5 py-3 text-center
                                       font-semibold text-slate-600"
                            >
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody
                        class="divide-y
                               divide-slate-100"
                    >

                        @foreach($overtimes as $overtime)

                            @php
                                $minutes = (int) $overtime->approved_minutes;
                                $hours = intdiv($minutes, 60);
                                $remaining = $minutes % 60;
                            @endphp

                            <tr>

                                <td class="px-5 py-3">

                                    {{ \Carbon\Carbon::parse(
                                        $overtime->overtime_date
                                    )->format('d/m/Y') }}

                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >
                                    {{ $minutes }}
                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >
                                    {{ $hours }}j
                                    {{ $remaining }}m
                                </td>


                                <td
                                    class="px-5 py-3
                                           text-center"
                                >

                                    <span
                                        class="inline-flex
                                               rounded-full
                                               bg-emerald-50
                                               px-3 py-1
                                               text-xs
                                               font-semibold
                                               text-emerald-700"
                                    >
                                        Disetujui
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div
                class="px-5 py-10
                       text-center"
            >

                <p class="text-sm text-slate-500">
                    Tidak ada lembur disetujui pada periode ini.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection
