<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Rekap Kehadiran</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #111827;
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 16px;
            margin: 0 0 4px 0;
            font-weight: bold;
        }

        .header h2 {
            font-size: 11px;
            margin: 0;
            font-weight: normal;
        }

        .period {
            text-align: center;
            margin-top: 5px;
            font-size: 9px;
            color: #4b5563;
        }

        .filter-info {
            margin-bottom: 12px;
        }

        .filter-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .filter-info td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .filter-label {
            width: 90px;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            margin-bottom: 14px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            border: 1px solid #d1d5db;
            padding: 6px;
            text-align: center;
        }

        .summary-label {
            font-size: 8px;
            color: #4b5563;
        }

        .summary-value {
            font-size: 12px;
            font-weight: bold;
            margin-top: 2px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .report-table th {
            background: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 5px 3px;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
        }

        .report-table td {
            border: 1px solid #d1d5db;
            padding: 4px 3px;
            font-size: 8px;
            vertical-align: middle;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-row td {
            background: #f3f4f6;
            font-weight: bold;
        }

        .footer {
            margin-top: 15px;
            font-size: 8px;
            color: #6b7280;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td {
            padding: 2px;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">

        <h1>REKAP KEHADIRAN KARYAWAN</h1>

        <h2>Laporan Rekapitulasi Kehadiran</h2>

        <div class="period">
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </div>

    </div>


    {{-- FILTER --}}
    <div class="filter-info">

        <table>

            <tr>

                <td class="filter-label">
                    Departemen
                </td>

                <td>
                    :

                    @if($departmentId)

                        {{ optional($departments->firstWhere('id', $departmentId))->name ?? 'Semua Departemen' }}

                    @else

                        Semua Departemen

                    @endif

                </td>


                <td class="filter-label">
                    Karyawan
                </td>

                <td>
                    :

                    @if($employeeId)

                        {{ optional($employees->firstWhere('id', $employeeId))->name ?? 'Semua Karyawan' }}

                    @else

                        Semua Karyawan

                    @endif

                </td>

            </tr>

        </table>

    </div>


    {{-- SUMMARY --}}
    <div class="summary">

        <table class="summary-table">

            <tr>

                <td>
                    <div class="summary-label">
                        TOTAL KARYAWAN
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalEmployees'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        TOTAL HADIR
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalHadir'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        TERLAMBAT
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalTerlambat'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        IZIN
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalIzin'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        SAKIT
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalSakit'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        CUTI
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalCuti'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        ALPHA
                    </div>

                    <div class="summary-value">
                        {{ $summary['totalAlpha'] ?? 0 }}
                    </div>
                </td>


                <td>
                    <div class="summary-label">
                        TOTAL LEMBUR
                    </div>

                    <div class="summary-value">

                        {{ number_format(($summary['totalOvertimeMinutes'] ?? 0) / 60, 2, ',', '.') }}
                        jam

                    </div>
                </td>

            </tr>

        </table>

    </div>


    {{-- DETAIL --}}
    <div class="section-title">
        Detail Rekap Kehadiran
    </div>


    <table class="report-table">

        <thead>

            <tr>

                <th style="width: 3%;">
                    No
                </th>

                <th style="width: 11%;">
                    NIK
                </th>

                <th style="width: 18%;">
                    Nama Karyawan
                </th>

                <th style="width: 13%;">
                    Departemen
                </th>

                <th style="width: 6%;">
                    Total Hari
                </th>

                <th style="width: 6%;">
                    Hadir
                </th>

                <th style="width: 7%;">
                    Terlambat
                </th>

                <th style="width: 6%;">
                    Izin
                </th>

                <th style="width: 6%;">
                    Sakit
                </th>

                <th style="width: 6%;">
                    Cuti
                </th>

                <th style="width: 6%;">
                    Alpha
                </th>

                <th style="width: 8%;">
                    Menit Terlambat
                </th>

                <th style="width: 8%;">
                    Lembur
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse($recaps as $index => $recap)

                <tr>

                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>


                    {{-- FIX: stdClass menggunakan -> --}}
                    <td class="text-center nowrap">
                        {{ $recap->nik ?? '-' }}
                    </td>


                    <td class="text-left">
                        {{ $recap->name ?? '-' }}
                    </td>


                    <td class="text-left">
                        {{ $recap->department ?? '-' }}
                    </td>


                    <td class="text-center">
                        {{ $recap->total_days ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->hadir ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->terlambat ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->izin ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->sakit ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->cuti ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->alpha ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $recap->late_minutes ?? 0 }}
                    </td>


                    <td class="text-center">

                        @php
                            $overtimeMinutes = $recap->overtime_minutes ?? 0;

                            $overtimeHours = intdiv(
                                (int) $overtimeMinutes,
                                60
                            );

                            $overtimeRemainingMinutes =
                                ((int) $overtimeMinutes) % 60;
                        @endphp


                        @if($overtimeMinutes > 0)

                            {{ $overtimeHours }}j

                            @if($overtimeRemainingMinutes > 0)
                                {{ $overtimeRemainingMinutes }}m
                            @endif

                        @else

                            -

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="13"
                        class="text-center"
                        style="padding: 15px;"
                    >
                        Tidak ada data rekap kehadiran.
                    </td>

                </tr>

            @endforelse

        </tbody>


        {{-- TOTAL --}}
        @if(count($recaps) > 0)

            <tfoot>

                <tr class="total-row">

                    <td
                        colspan="4"
                        class="text-right"
                    >
                        TOTAL
                    </td>


                    <td class="text-center">
                        {{ $summary['totalDays'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalHadir'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalTerlambat'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalIzin'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalSakit'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalCuti'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalAlpha'] ?? 0 }}
                    </td>


                    <td class="text-center">
                        {{ $summary['totalLateMinutes'] ?? 0 }}
                    </td>


                    <td class="text-center">

                        @php

                            $totalOvertimeMinutes =
                                $summary['totalOvertimeMinutes'] ?? 0;

                            $totalOvertimeHours =
                                intdiv(
                                    (int) $totalOvertimeMinutes,
                                    60
                                );

                            $totalOvertimeRemainingMinutes =
                                ((int) $totalOvertimeMinutes) % 60;

                        @endphp


                        @if($totalOvertimeMinutes > 0)

                            {{ $totalOvertimeHours }}j

                            @if($totalOvertimeRemainingMinutes > 0)
                                {{ $totalOvertimeRemainingMinutes }}m
                            @endif

                        @else

                            -

                        @endif

                    </td>

                </tr>

            </tfoot>

        @endif

    </table>


    {{-- FOOTER --}}
    <div class="footer">

        <table class="footer-table">

            <tr>

                <td style="width: 50%;">

                    Dicetak pada:
                    {{ now()->format('d/m/Y H:i:s') }}

                </td>


                <td
                    style="width: 50%; text-align: right;"
                >
                    Sistem Absensi & Payroll
                </td>

            </tr>

        </table>

    </div>


</body>
</html>
