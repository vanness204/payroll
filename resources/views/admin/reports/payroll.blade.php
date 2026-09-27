@extends('layouts.admin')

@section('title', 'Laporan Payroll')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Payroll
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Rekap pembayaran gaji karyawan berdasarkan periode payroll.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="{{ route('admin.reports.attendance') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                       bg-slate-100 hover:bg-slate-200 text-slate-700
                       text-sm font-medium transition"
            >
                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                Absensi
            </a>

            @if($periodId)
                <a
                    href="{{ route('admin.reports.payroll.excel', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                           bg-emerald-600 hover:bg-emerald-700 text-white
                           text-sm font-medium transition"
                >
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    Excel
                </a>

                <a
                    href="{{ route('admin.reports.payroll.pdf', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                           bg-red-600 hover:bg-red-700 text-white
                           text-sm font-medium transition"
                >
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    PDF
                </a>
            @endif

        </div>
    </div>


    {{-- FILTER --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

        <form
            method="GET"
            action="{{ route('admin.reports.payroll') }}"
            class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4"
        >

            {{-- PERIODE --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Periode Payroll
                </label>

                <select
                    name="period_id"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
                >
                    <option value="">
                        -- Pilih Periode --
                    </option>

                    @foreach($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            @selected($periodId == $period->id)
                        >
                            {{ $period->name }}
                            @if($period->start_date && $period->end_date)
                                —
                                {{ \Carbon\Carbon::parse($period->start_date)->format('d/m/Y') }}
                                s/d
                                {{ \Carbon\Carbon::parse($period->end_date)->format('d/m/Y') }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- DEPARTEMEN --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Departemen
                </label>

                <select
                    name="department_id"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
                >
                    <option value="">
                        Semua Departemen
                    </option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            @selected($departmentId == $department->id)
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- KARYAWAN --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Karyawan
                </label>

                <select
                    name="employee_id"
                    class="w-full rounded-xl border-slate-300
                           focus:border-blue-500 focus:ring-blue-500"
                >
                    <option value="">
                        Semua Karyawan
                    </option>

                    @foreach($employees as $employee)
                        <option
                            value="{{ $employee->id }}"
                            @selected($employeeId == $employee->id)
                        >
                            {{ $employee->name }}
                            @if($employee->nik)
                                — {{ $employee->nik }}
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- BUTTON --}}
            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="flex-1 inline-flex items-center justify-center
                           gap-2 px-4 py-2.5 rounded-xl
                           bg-blue-600 hover:bg-blue-700
                           text-white font-medium transition"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Tampilkan
                </button>

                <a
                    href="{{ route('admin.reports.payroll') }}"
                    class="inline-flex items-center justify-center
                           px-4 py-2.5 rounded-xl
                           bg-slate-100 hover:bg-slate-200
                           text-slate-700 transition"
                    title="Reset"
                >
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>

            </div>

        </form>
    </div>


    {{-- PERIODE INFO --}}
    @if($selectedPeriod)

        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">

            <div class="flex flex-col md:flex-row md:items-center
                        md:justify-between gap-3">

                <div>

                    <p class="text-xs font-semibold text-blue-600 uppercase">
                        Periode Payroll
                    </p>

                    <h2 class="text-xl font-bold text-slate-800 mt-1">
                        {{ $selectedPeriod->name }}
                    </h2>

                    <p class="text-sm text-slate-600 mt-1">

                        {{ \Carbon\Carbon::parse($selectedPeriod->start_date)->format('d/m/Y') }}

                        s/d

                        {{ \Carbon\Carbon::parse($selectedPeriod->end_date)->format('d/m/Y') }}

                    </p>

                </div>

                <div>
                    @php
                        $periodStatus = strtolower($selectedPeriod->status ?? 'draft');

                        $statusClass = match($periodStatus) {
                            'paid', 'dibayar' =>
                                'bg-emerald-100 text-emerald-700',

                            'approved', 'disetujui' =>
                                'bg-blue-100 text-blue-700',

                            'reviewed', 'ditinjau' =>
                                'bg-amber-100 text-amber-700',

                            default =>
                                'bg-slate-100 text-slate-700',
                        };

                        $statusLabel = match($periodStatus) {
                            'paid' => 'Dibayar',
                            'approved' => 'Disetujui',
                            'reviewed' => 'Ditinjau',
                            'draft' => 'Draft',
                            default => ucfirst($selectedPeriod->status ?? 'Draft'),
                        };
                    @endphp

                    <span
                        class="inline-flex items-center px-3 py-1.5
                               rounded-full text-sm font-semibold
                               {{ $statusClass }}"
                    >
                        {{ $statusLabel }}
                    </span>
                </div>

            </div>

        </div>

    @elseif($periods->count())

        <div class="bg-amber-50 border border-amber-200
                    rounded-2xl p-4 text-sm text-amber-800">

            <div class="flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5"></i>

                <span>
                    Silakan pilih periode payroll untuk melihat laporan.
                </span>
            </div>

        </div>

    @endif


    @if($selectedPeriod)

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Karyawan
                </p>

                <p class="text-2xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalEmployees, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Hari Hadir
                </p>

                <p class="text-2xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalPresentDays, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Lembur
                </p>

                <p class="text-2xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalOvertimeHours, 2, ',', '.') }}
                    <span class="text-sm font-medium">
                        jam
                    </span>
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                <p class="text-sm text-slate-500">
                    Total Gaji Diterima
                </p>

                <p class="text-xl font-bold text-emerald-600 mt-1">
                    Rp {{ number_format($totalReceived, 0, ',', '.') }}
                </p>
            </div>

        </div>


        {{-- RINGKASAN KEUANGAN --}}
        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200">

                <h2 class="font-bold text-slate-800">
                    Ringkasan Payroll
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Rekap komponen penghasilan pada periode terpilih.
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4">

                <div class="p-5 border-b md:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Gaji Pokok
                    </p>

                    <p class="font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalBasicSalary, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 border-b xl:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Uang Makan
                    </p>

                    <p class="font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalMealAllowance, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 border-b md:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Tunjangan Kesehatan
                    </p>

                    <p class="font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalHealthAllowance, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 border-b border-slate-200">
                    <p class="text-sm text-slate-500">
                        Uang Makan Minggu
                    </p>

                    <p class="font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalSundayMeal, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 md:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Uang Lembur
                    </p>

                    <p class="font-bold text-blue-600 mt-1">
                        Rp {{ number_format($totalOvertimePay, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 md:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Total Kotor
                    </p>

                    <p class="font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalGross, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5 md:border-r border-slate-200">
                    <p class="text-sm text-slate-500">
                        Total Potongan
                    </p>

                    <p class="font-bold text-red-600 mt-1">
                        Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                    </p>
                </div>

                <div class="p-5">
                    <p class="text-sm text-slate-500">
                        Total Diterima
                    </p>

                    <p class="font-bold text-emerald-600 mt-1">
                        Rp {{ number_format($totalReceived, 0, ',', '.') }}
                    </p>
                </div>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="bg-white border border-slate-200
                    rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-200">

                <div class="flex flex-col md:flex-row
                            md:items-center md:justify-between gap-3">

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Detail Payroll
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $payrolls->count() }} data payroll ditemukan.
                        </p>

                    </div>

                </div>

            </div>


            @if($payrolls->count())

                <div class="overflow-x-auto">

                    <table class="min-w-[1800px] w-full text-sm">

                        <thead class="bg-slate-50 border-b border-slate-200">

                            <tr class="text-left text-xs
                                       font-semibold text-slate-600">

                                <th class="px-4 py-3">
                                    No
                                </th>

                                <th class="px-4 py-3">
                                    NIK
                                </th>

                                <th class="px-4 py-3">
                                    Nama
                                </th>

                                <th class="px-4 py-3">
                                    Departemen
                                </th>

                                <th class="px-4 py-3 text-center">
                                    HK
                                </th>

                                <th class="px-4 py-3 text-center">
                                    Hadir
                                </th>

                                <th class="px-4 py-3 text-center">
                                    Terlambat
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Gaji Pokok
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Uang Makan
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Kesehatan
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Makan Minggu
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Lembur
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Total Kotor
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Potongan
                                </th>

                                <th class="px-4 py-3 text-right">
                                    Diterima
                                </th>

                                <th class="px-4 py-3">
                                    Rekening
                                </th>

                                <th class="px-4 py-3">
                                    Keterangan
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @foreach($payrolls as $payroll)

                                <tr class="hover:bg-slate-50">

                                    <td class="px-4 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ $payroll->employee?->nik ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 font-medium
                                               text-slate-800 whitespace-nowrap">
                                        {{ $payroll->employee?->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ $payroll->employee?->departmentRelation?->name ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        {{ $payroll->working_days }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        {{ $payroll->present_days }}
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        {{ $payroll->late_days }}
                                    </td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        Rp {{ number_format($payroll->basic_salary_total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        Rp {{ number_format($payroll->meal_allowance_total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        Rp {{ number_format($payroll->health_allowance_total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        Rp {{ number_format($payroll->sunday_meal_total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        Rp {{ number_format($payroll->overtime_pay, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right font-semibold whitespace-nowrap">
                                        Rp {{ number_format($payroll->gross_total, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right text-red-600 whitespace-nowrap">
                                        Rp {{ number_format($payroll->deduction, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-right font-bold
                                               text-emerald-600 whitespace-nowrap">
                                        Rp {{ number_format($payroll->total_received, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 whitespace-nowrap">
                                        {{ $payroll->bank_account ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 max-w-xs">
                                        {{ $payroll->note ?? '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>


                        <tfoot class="bg-slate-50 border-t-2 border-slate-200">

                            <tr class="font-bold">

                                <td
                                    colspan="7"
                                    class="px-4 py-4 text-right"
                                >
                                    TOTAL
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalBasicSalary, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalMealAllowance, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalHealthAllowance, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalSundayMeal, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalOvertimePay, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalGross, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right text-red-600 whitespace-nowrap">
                                    Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4 text-right text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($totalReceived, 0, ',', '.') }}
                                </td>

                                <td colspan="2"></td>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            @else

                <div class="p-12 text-center">

                    <div class="w-14 h-14 mx-auto rounded-2xl
                                bg-slate-100 flex items-center justify-center">

                        <i
                            data-lucide="wallet-cards"
                            class="w-7 h-7 text-slate-400"
                        ></i>

                    </div>

                    <h3 class="font-semibold text-slate-700 mt-4">
                        Belum ada data payroll
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Tidak ada data payroll pada filter yang dipilih.
                    </p>

                </div>

            @endif

        </div>

    @endif

</div>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush

@endsection
