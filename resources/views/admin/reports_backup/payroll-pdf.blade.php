<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Payroll</title>

    <style>

        @page {
            size: A4 landscape;
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .period {
            text-align: center;
            font-size: 10px;
            margin-bottom: 15px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        .summary .label {
            background: #f1f5f9;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #e2e8f0;
            border: 1px solid #999;
            padding: 5px;
            font-size: 8px;
        }

        table.data td {
            border: 1px solid #aaa;
            padding: 4px;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .total {
            background: #f1f5f9;
            font-weight: bold;
        }

        .green {
            color: #047857;
            font-weight: bold;
        }

        .red {
            color: #dc2626;
        }

        .footer {
            margin-top: 15px;
            font-size: 8px;
            color: #666;
        }

    </style>

</head>

<body>

    <h1>
        LAPORAN PAYROLL KARYAWAN
    </h1>

    <div class="period">

        Periode:
        <strong>
            {{ $period->name }}
        </strong>

        &nbsp; |

        {{ \Carbon\Carbon::parse($period->start_date)->format('d/m/Y') }}

        s/d

        {{ \Carbon\Carbon::parse($period->end_date)->format('d/m/Y') }}

    </div>


    {{-- SUMMARY --}}

    <table class="summary">

        <tr>

            <td class="label">
                Jumlah Karyawan
            </td>

            <td>
                {{ number_format($totalEmployees, 0, ',', '.') }}
            </td>

            <td class="label">
                Total Hari Hadir
            </td>

            <td>
                {{ number_format($totalPresentDays, 0, ',', '.') }}
            </td>

            <td class="label">
                Total Terlambat
            </td>

            <td>
                {{ number_format($totalLateDays, 0, ',', '.') }}
            </td>

            <td class="label">
                Total Lembur
            </td>

            <td>
                {{ number_format($totalOvertimeHours, 2, ',', '.') }} jam
            </td>

        </tr>

        <tr>

            <td class="label">
                Gaji Pokok
            </td>

            <td>
                Rp {{ number_format($totalBasicSalary, 0, ',', '.') }}
            </td>

            <td class="label">
                Uang Makan
            </td>

            <td>
                Rp {{ number_format($totalMealAllowance, 0, ',', '.') }}
            </td>

            <td class="label">
                Kesehatan
            </td>

            <td>
                Rp {{ number_format($totalHealthAllowance, 0, ',', '.') }}
            </td>

            <td class="label">
                Uang Makan Minggu
            </td>

            <td>
                Rp {{ number_format($totalSundayMeal, 0, ',', '.') }}
            </td>

        </tr>

        <tr>

            <td class="label">
                Uang Lembur
            </td>

            <td>
                Rp {{ number_format($totalOvertimePay, 0, ',', '.') }}
            </td>

            <td class="label">
                Total Kotor
            </td>

            <td>
                Rp {{ number_format($totalGross, 0, ',', '.') }}
            </td>

            <td class="label">
                Potongan
            </td>

            <td class="red">
                Rp {{ number_format($totalDeduction, 0, ',', '.') }}
            </td>

            <td class="label">
                Total Diterima
            </td>

            <td class="green">
                Rp {{ number_format($totalReceived, 0, ',', '.') }}
            </td>

        </tr>

    </table>


    {{-- DETAIL --}}

    <table class="data">

        <thead>

            <tr>

                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th>HK</th>
                <th>Hadir</th>
                <th>Terlambat</th>
                <th>Gaji Pokok</th>
                <th>Uang Makan</th>
                <th>Kesehatan</th>
                <th>Makan Minggu</th>
                <th>Lembur</th>
                <th>Total Kotor</th>
                <th>Potongan</th>
                <th>Total Diterima</th>
                <th>Rekening</th>

            </tr>

        </thead>


        <tbody>

            @forelse($payrolls as $payroll)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $payroll->employee?->nik ?? '-' }}
                    </td>

                    <td class="bold">
                        {{ $payroll->employee?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $payroll->employee?->departmentRelation?->name ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $payroll->working_days }}
                    </td>

                    <td class="text-center">
                        {{ $payroll->present_days }}
                    </td>

                    <td class="text-center">
                        {{ $payroll->late_days }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($payroll->basic_salary_total, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($payroll->meal_allowance_total, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($payroll->health_allowance_total, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($payroll->sunday_meal_total, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($payroll->overtime_pay, 0, ',', '.') }}
                    </td>

                    <td class="text-right bold">
                        Rp {{ number_format($payroll->gross_total, 0, ',', '.') }}
                    </td>

                    <td class="text-right red">
                        Rp {{ number_format($payroll->deduction, 0, ',', '.') }}
                    </td>

                    <td class="text-right green">
                        Rp {{ number_format($payroll->total_received, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $payroll->bank_account ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="16"
                        class="text-center"
                    >
                        Tidak ada data payroll.
                    </td>

                </tr>

            @endforelse

        </tbody>


        @if($payrolls->count())

            <tfoot>

                <tr class="total">

                    <td
                        colspan="7"
                        class="text-right"
                    >
                        TOTAL
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalBasicSalary, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalMealAllowance, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalHealthAllowance, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalSundayMeal, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalOvertimePay, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($totalGross, 0, ',', '.') }}
                    </td>

                    <td class="text-right red">
                        Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                    </td>

                    <td class="text-right green">
                        Rp {{ number_format($totalReceived, 0, ',', '.') }}
                    </td>

                    <td></td>

                </tr>

            </tfoot>

        @endif

    </table>


    <div class="footer">

        Dicetak:
        {{ now()->format('d/m/Y H:i:s') }}

    </div>

</body>

</html>
