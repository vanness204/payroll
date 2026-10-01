<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Laporan Absensi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 5px;
        }

        th {
            background: #eeeeee;
            text-align: center;
        }

        td.center {
            text-align: center;
        }
    </style>
</head>

<body>

    <h2>LAPORAN ABSENSI KARYAWAN</h2>

    <div class="periode">
        Periode:
        {{ $startDate->format('d/m/Y') }}
        -
        {{ $endDate->format('d/m/Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Karyawan</th>
                <th>Departemen</th>
                <th>Shift</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Terlambat</th>
                <th>Lembur</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($attendances as $attendance)

                @php
                    $lateMinutes = (int) ($attendance->late_minutes ?? 0);
                    $overtimeMinutes = (int) ($attendance->approved_overtime_minutes ?? 0);

                    $lateHours = intdiv($lateMinutes, 60);
                    $lateRemaining = $lateMinutes % 60;

                    $otHours = intdiv($overtimeMinutes, 60);
                    $otRemaining = $overtimeMinutes % 60;

                    $lateDisplay = '-';
                    $otDisplay = '-';

                    if ($lateMinutes > 0) {
                        $lateDisplay = $lateHours > 0
                            ? $lateHours . ' jam ' . $lateRemaining . ' menit'
                            : $lateRemaining . ' menit';
                    }

                    if ($overtimeMinutes > 0) {
                        $otDisplay = $otHours > 0
                            ? $otHours . ' jam ' . $otRemaining . ' menit'
                            : $otRemaining . ' menit';
                    }
                @endphp

                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $attendance->employee->name ?? '-' }}
                    </td>

                    <td>
                        {{ $attendance->employee->departmentRelation->name ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $attendance->shift->name ?? '-' }}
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

                    <td class="center">
                        {{ $lateDisplay }}
                    </td>

                    <td class="center">
                        {{ $otDisplay }}
                    </td>

                    <td class="center">
                        {{ ucfirst($attendance->status ?? '-') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10" class="center">
                        Tidak ada data absensi.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

</body>
</html>
