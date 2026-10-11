<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Absensi Karyawan</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 15px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h2 {
            text-align: center;
            font-size: 16px;
            margin: 0 0 6px 0;
        }

        .periode {
            text-align: center;
            font-size: 10px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 5px 4px;
            vertical-align: middle;
        }

        th {
            background: #eeeeee;
            text-align: center;
            font-weight: bold;
        }

        td.center {
            text-align: center;
        }

        td.left {
            text-align: left;
        }

        .no {
            width: 25px;
        }

        .tanggal {
            width: 65px;
        }

        .bagian,
        .departemen,
        .shift {
            min-width: 65px;
        }

        .jam {
            width: 55px;
        }

        .durasi {
            width: 65px;
        }

        .status {
            width: 55px;
        }

        .footer {
            margin-top: 10px;
            font-size: 8px;
            color: #555;
        }
    </style>
</head>

<body>

    {{-- =====================================================
         JUDUL LAPORAN
    ====================================================== --}}
    <h2>LAPORAN ABSENSI KARYAWAN</h2>

    <div class="periode">
        Periode:
        {{ $startDate->format('d/m/Y') }}
        -
        {{ $endDate->format('d/m/Y') }}
    </div>


    {{-- =====================================================
         TABEL LAPORAN
    ====================================================== --}}
    <table>
        <thead>
            <tr>
                <th class="no">No</th>
                <th class="tanggal">Tanggal</th>
                <th>Karyawan</th>
                <th class="departemen">Departemen</th>
                <th class="bagian">Bagian Kerja</th>
                <th class="shift">Shift</th>
                <th class="jam">Jam Masuk</th>
                <th class="jam">Jam Pulang</th>
                <th class="durasi">Terlambat</th>
                <th class="durasi">Lembur</th>
                <th class="status">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($attendances as $attendance)

                @php
                    /*
                    |--------------------------------------------------------------------------
                    | DATA PENUGASAN
                    |--------------------------------------------------------------------------
                    | Relasi workAssignment perlu disiapkan oleh ReportController.
                    */
                    $workAssignment = $attendance->workAssignment ?? null;

                    $workSectionName = data_get(
                        $workAssignment,
                        'workSection.name',
                        '-'
                    ) ?: '-';

                    /*
                    |--------------------------------------------------------------------------
                    | SHIFT
                    |--------------------------------------------------------------------------
                    | Shift penugasan diprioritaskan.
                    | Jika tidak tersedia, gunakan shift absensi.
                    */
                    $shiftName = data_get(
                        $workAssignment,
                        'shift.name'
                    ) ?: data_get(
                        $attendance,
                        'shift.name',
                        '-'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | DURASI TERLAMBAT
                    |--------------------------------------------------------------------------
                    */
                    $lateMinutes = (int) (
                        $attendance->late_minutes ?? 0
                    );

                    $lateHours = intdiv($lateMinutes, 60);
                    $lateRemaining = $lateMinutes % 60;

                    if ($lateMinutes <= 0) {
                        $lateDisplay = '-';
                    } elseif ($lateHours > 0 && $lateRemaining > 0) {
                        $lateDisplay = $lateHours
                            . ' jam '
                            . $lateRemaining
                            . ' menit';
                    } elseif ($lateHours > 0) {
                        $lateDisplay = $lateHours . ' jam';
                    } else {
                        $lateDisplay = $lateRemaining . ' menit';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | DURASI LEMBUR
                    |--------------------------------------------------------------------------
                    | Gunakan lembur yang disetujui jika tersedia.
                    */
                    $overtimeMinutes = (int) (
                        $attendance->approved_overtime_minutes
                        ?? $attendance->overtime_minutes
                        ?? 0
                    );

                    $otHours = intdiv($overtimeMinutes, 60);
                    $otRemaining = $overtimeMinutes % 60;

                    if ($overtimeMinutes <= 0) {
                        $otDisplay = '-';
                    } elseif ($otHours > 0 && $otRemaining > 0) {
                        $otDisplay = $otHours
                            . ' jam '
                            . $otRemaining
                            . ' menit';
                    } elseif ($otHours > 0) {
                        $otDisplay = $otHours . ' jam';
                    } else {
                        $otDisplay = $otRemaining . ' menit';
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | TANGGAL DAN STATUS
                    |--------------------------------------------------------------------------
                    */
                    $attendanceDate = $attendance->attendance_date
                        ? \Carbon\Carbon::parse(
                            $attendance->attendance_date
                        )->format('d/m/Y')
                        : '-';

                    $status = ucfirst(
                        $attendance->status ?? '-'
                    );
                @endphp

                <tr>
                    {{-- NOMOR --}}
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    {{-- TANGGAL --}}
                    <td class="center">
                        {{ $attendanceDate }}
                    </td>

                    {{-- KARYAWAN --}}
                    <td class="left">
                        {{ data_get($attendance, 'employee.name', '-') ?: '-' }}
                    </td>

                    {{-- DEPARTEMEN --}}
                    <td class="left">
                        {{ data_get(
                            $attendance,
                            'employee.departmentRelation.name',
                            '-'
                        ) ?: '-' }}
                    </td>

                    {{-- BAGIAN KERJA --}}
                    <td class="left">
                        {{ $workSectionName }}
                    </td>

                    {{-- SHIFT --}}
                    <td class="center">
                        {{ $shiftName ?: '-' }}
                    </td>

                    {{-- JAM MASUK --}}
                    <td class="center">
                        @if($attendance->check_in)
                            {{ \Carbon\Carbon::parse(
                                $attendance->check_in
                            )->format('H:i:s') }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- JAM PULANG --}}
                    <td class="center">
                        @if($attendance->check_out)
                            {{ \Carbon\Carbon::parse(
                                $attendance->check_out
                            )->format('H:i:s') }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- TERLAMBAT --}}
                    <td class="center">
                        {{ $lateDisplay }}
                    </td>

                    {{-- LEMBUR --}}
                    <td class="center">
                        {{ $otDisplay }}
                    </td>

                    {{-- STATUS --}}
                    <td class="center">
                        {{ $status }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="11" class="center">
                        Tidak ada data absensi pada periode yang dipilih.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Jumlah data: {{ $attendances->count() }} catatan absensi
    </div>

</body>
</html>
