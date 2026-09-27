<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Laporan Lembur
    </title>

    <style>

        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 10px;
            color: #64748b;
        }

        .summary {
            width: 100%;
            margin-bottom: 15px;
        }

        .summary td {
            width: 25%;
            padding: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .summary-title {
            font-size: 9px;
            color: #64748b;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 3px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #e2e8f0;
            color: #334155;
            font-weight: bold;
            padding: 6px;
            border: 1px solid #cbd5e1;
            text-align: center;
        }

        table.data td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .approved {
            color: #047857;
            font-weight: bold;
        }

        .pending {
            color: #b45309;
            font-weight: bold;
        }

        .rejected {
            color: #b91c1c;
            font-weight: bold;
        }

        .cancelled {
            color: #475569;
            font-weight: bold;
        }

        .footer {
            margin-top: 15px;
            font-size: 8px;
            color: #64748b;
            text-align: right;
        }

    </style>

</head>

<body>

    <div class="header">

        <h1>
            LAPORAN LEMBUR KARYAWAN
        </h1>

        <p>
            Periode:
            {{ $startDate->format('d/m/Y') }}
            -
            {{ $endDate->format('d/m/Y') }}
        </p>

    </div>


    {{-- SUMMARY --}}

    <table class="summary">

        <tr>

            <td>

                <div class="summary-title">
                    Total Data Lembur
                </div>

                <div class="summary-value">
                    {{ $totalRecords }}
                </div>

            </td>

            <td>

                <div class="summary-title">
                    Total Lembur Aktual
                </div>

                <div class="summary-value">

                    {{ $totalActualHours }} jam

                    @if($totalActualRemainingMinutes > 0)
                        {{ $totalActualRemainingMinutes }} menit
                    @endif

                </div>

            </td>

            <td>

                <div class="summary-title">
                    Total Lembur Disetujui
                </div>

                <div class="summary-value">

                    {{ $totalApprovedHours }} jam

                    @if($totalApprovedRemainingMinutes > 0)
                        {{ $totalApprovedRemainingMinutes }} menit
                    @endif

                </div>

            </td>

            <td>

                <div class="summary-title">
                    Status
                </div>

                <div class="summary-value">

                    Disetujui:
                    {{ $approvedCount }}

                    &nbsp;|&nbsp;

                    Menunggu:
                    {{ $pendingCount }}

                </div>

            </td>

        </tr>

    </table>


    {{-- DATA --}}

    <table class="data">

        <thead>

            <tr>

                <th>No</th>

                <th>Tanggal</th>

                <th>NIK</th>

                <th>Nama</th>

                <th>Departemen</th>

                <th>Shift</th>

                <th>Jam Pulang</th>

                <th>Aktual</th>

                <th>Disetujui</th>

                <th>Jenis Hari</th>

                <th>Status</th>

                <th>Disetujui Oleh</th>

                <th>Catatan</th>

            </tr>

        </thead>

        <tbody>

            @forelse($overtimes as $index => $overtime)

                @php

                    $actualMinutes =
                        (int) $overtime->actual_minutes;

                    $approvedMinutes =
                        (int) $overtime->approved_minutes;

                    $actualHours =
                        intdiv($actualMinutes, 60);

                    $actualRemaining =
                        $actualMinutes % 60;

                    $approvedHours =
                        intdiv($approvedMinutes, 60);

                    $approvedRemaining =
                        $approvedMinutes % 60;

                    $dayTypeLabels = [
                        'normal' => 'Hari Biasa',
                        'sunday' => 'Hari Minggu',
                        'holiday' => 'Hari Libur',
                        'major_holiday' => 'Hari Raya',
                    ];

                    $statusLabels = [
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'cancelled' => 'Dibatalkan',
                    ];

                @endphp

                <tr>

                    <td class="center">
                        {{ $index + 1 }}
                    </td>

                    <td class="center">

                        {{ $overtime->overtime_date
                            ? \Carbon\Carbon::parse(
                                $overtime->overtime_date
                            )->format('d/m/Y')
                            : '-' }}

                    </td>

                    <td>
                        {{ $overtime->employee?->nik ?? '-' }}
                    </td>

                    <td>
                        {{ $overtime->employee?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $overtime->employee?->departmentRelation?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $overtime->attendance?->shift?->name ?? '-' }}
                    </td>

                    <td class="center">

                        {{ $overtime->attendance?->check_out
                            ? \Carbon\Carbon::parse(
                                $overtime->attendance->check_out
                            )->format('H:i:s')
                            : '-' }}

                    </td>

                    <td class="center">

                        {{ $actualHours }} jam

                        @if($actualRemaining > 0)
                            {{ $actualRemaining }} menit
                        @endif

                    </td>

                    <td class="center approved">

                        {{ $approvedHours }} jam

                        @if($approvedRemaining > 0)
                            {{ $approvedRemaining }} menit
                        @endif

                    </td>

                    <td class="center">

                        {{ $dayTypeLabels[$overtime->day_type]
                            ?? ucfirst($overtime->day_type ?? '-') }}

                    </td>

                    <td class="center">

                        @if($overtime->status === 'approved')

                            <span class="approved">
                                Disetujui
                            </span>

                        @elseif($overtime->status === 'pending')

                            <span class="pending">
                                Menunggu
                            </span>

                        @elseif($overtime->status === 'rejected')

                            <span class="rejected">
                                Ditolak
                            </span>

                        @elseif($overtime->status === 'cancelled')

                            <span class="cancelled">
                                Dibatalkan
                            </span>

                        @else

                            {{ ucfirst($overtime->status ?? '-') }}

                        @endif

                    </td>

                    <td>

                        {{ $overtime->approver?->name ?? '-' }}

                    </td>

                    <td>

                        {{ $overtime->note
                            ?: ($overtime->correction_reason ?? '-') }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="13"
                        class="center"
                    >
                        Tidak ada data lembur pada periode yang dipilih.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="footer">

        Dicetak pada:
        {{ now()->format('d/m/Y H:i:s') }}

    </div>

</body>

</html>
