<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        Laporan Keterlambatan
    </title>

    <style>
        @page {
            margin: 25px 25px 30px 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 10px;
            color: #6b7280;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
        }

        .summary td {
            width: 33.33%;
            padding: 8px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }

        .summary-title {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 15px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            padding: 7px 6px;
            font-size: 8.5px;
            text-align: center;
        }

        table.data td {
            border: 1px solid #d1d5db;
            padding: 6px;
            font-size: 8.5px;
            vertical-align: middle;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .late {
            font-weight: bold;
        }

        .status {
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            font-size: 8px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">

        <h1>
            LAPORAN KETERLAMBATAN KARYAWAN
        </h1>

        <p>
            Periode
            {{ $startDate->format('d/m/Y') }}
            -
            {{ $endDate->format('d/m/Y') }}
        </p>

    </div>


    {{-- RINGKASAN --}}
    <table class="summary">

        <tr>

            <td>
                <div class="summary-title">
                    Total Keterlambatan
                </div>

                <div class="summary-value">
                    {{ $totalLateRecords }} kali
                </div>
            </td>


            <td>
                <div class="summary-title">
                    Total Menit Terlambat
                </div>

                <div class="summary-value">
                    {{ number_format($totalLateMinutes, 0, ',', '.') }}
                    menit
                </div>
            </td>


            <td>
                <div class="summary-title">
                    Total Waktu Terlambat
                </div>

                <div class="summary-value">

                    @if($totalLateHours > 0)
                        {{ $totalLateHours }} jam
                    @endif

                    @if($remainingLateMinutes > 0)
                        {{ $remainingLateMinutes }} menit
                    @endif

                    @if($totalLateHours === 0 && $remainingLateMinutes === 0)
                        0 menit
                    @endif

                </div>
            </td>

        </tr>

    </table>


    {{-- DETAIL --}}
    <table class="data">

        <thead>

            <tr>

                <th width="4%">
                    No
                </th>

                <th width="9%">
                    Tanggal
                </th>

                <th width="10%">
                    NIK
                </th>

                <th width="15%">
                    Nama Karyawan
                </th>

                <th width="12%">
                    Departemen
                </th>

                <th width="10%">
                    Shift
                </th>

                <th width="9%">
                    Jam Masuk
                </th>

                <th width="9%">
                    Jam Pulang
                </th>

                <th width="8%">
                    Terlambat
                </th>

                <th width="10%">
                    Durasi
                </th>

                <th width="8%">
                    Status
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse($attendances as $index => $attendance)

                @php
                    $lateMinutes = (int) $attendance->late_minutes;

                    $hours = intdiv(
                        $lateMinutes,
                        60
                    );

                    $minutes = $lateMinutes % 60;
                @endphp

                <tr>

                    <td class="center">
                        {{ $index + 1 }}
                    </td>


                    <td class="center">
                        {{ $attendance->attendance_date
                            ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y')
                            : '-' }}
                    </td>


                    <td>
                        {{ $attendance->employee?->nik ?? '-' }}
                    </td>


                    <td>
                        {{ $attendance->employee?->name ?? '-' }}
                    </td>


                    <td>
                        {{ $attendance->employee?->departmentRelation?->name ?? '-' }}
                    </td>


                    <td class="center">
                        {{ $attendance->shift?->name ?? '-' }}
                    </td>


                    <td class="center">
                        {{ $attendance->check_in
                            ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i:s')
                            : '-' }}
                    </td>


                    <td class="center">
                        {{ $attendance->check_out
                            ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i:s')
                            : '-' }}
                    </td>


                    <td class="center late">
                        {{ $lateMinutes }} menit
                    </td>


                    <td class="center">

                        @if($hours > 0)
                            {{ $hours }} jam
                        @endif

                        @if($minutes > 0)
                            {{ $minutes }} menit
                        @endif

                        @if($hours === 0 && $minutes === 0)
                            0 menit
                        @endif

                    </td>


                    <td class="center status">
                        {{ ucfirst($attendance->status ?? '-') }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="11"
                        class="center"
                    >
                        Tidak ada data keterlambatan.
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
