<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>
    Slip Gaji - {{ $payroll->employee->name ?? 'Karyawan' }}
</title>

<style>

    @page {
        size: A4 portrait;
        margin: 18mm 16mm 18mm 16mm;
    }

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        background: #ffffff;
        color: #1f2937;
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        line-height: 1.5;
    }

    .document {
        width: 100%;
    }

    /* =====================================================
       HEADER PERUSAHAAN
    ====================================================== */

    .company-header {
        width: 100%;
        border-bottom: 2px solid #1f4e79;
        padding-bottom: 12px;
        margin-bottom: 18px;
    }

    .company-table {
        width: 100%;
        border-collapse: collapse;
    }

    .company-name {
        font-size: 20px;
        font-weight: bold;
        color: #1f4e79;
        margin: 0;
        padding: 0;
    }

    .company-address {
        font-size: 9px;
        color: #6b7280;
        margin-top: 3px;
    }

    .document-label {
        text-align: right;
        vertical-align: middle;
    }

    .document-label-title {
        font-size: 16px;
        font-weight: bold;
        color: #111827;
    }

    .document-number {
        margin-top: 3px;
        font-size: 9px;
        color: #6b7280;
    }

    /* =====================================================
       TITLE
    ====================================================== */

    .title-section {
        text-align: center;
        margin-bottom: 18px;
    }

    .title {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
        color: #111827;
        text-transform: uppercase;
    }

    .subtitle {
        margin-top: 4px;
        font-size: 10px;
        color: #6b7280;
    }

    /* =====================================================
       STATUS
    ====================================================== */

    .status-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
    }

    .status-box {
        border: 1px solid #d1d5db;
        padding: 10px 12px;
        background: #f9fafb;
    }

    .status-label {
        font-size: 8px;
        color: #6b7280;
        text-transform: uppercase;
    }

    .status-value {
        margin-top: 2px;
        font-size: 11px;
        font-weight: bold;
        color: #111827;
    }

    .paid-status {
        text-align: center;
        border: 1px solid #86efac;
        background: #f0fdf4;
        color: #15803d;
        padding: 9px 12px;
        font-weight: bold;
        font-size: 11px;
    }

    /* =====================================================
       SECTION
    ====================================================== */

    .section {
        margin-top: 16px;
    }

    .section-title {
        background: #1f4e79;
        color: #ffffff;
        font-size: 10px;
        font-weight: bold;
        padding: 7px 9px;
        text-transform: uppercase;
    }

    /* =====================================================
       DATA TABLE
    ====================================================== */

    .info-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
    }

    .info-table td {
        border-bottom: 1px solid #e5e7eb;
        padding: 7px 9px;
        vertical-align: top;
    }

    .info-table tr:last-child td {
        border-bottom: none;
    }

    .label {
        width: 22%;
        color: #6b7280;
    }

    .separator {
        width: 3%;
        text-align: center;
        color: #9ca3af;
    }

    .value {
        width: 25%;
        font-weight: bold;
        color: #111827;
    }

    /* =====================================================
       ATTENDANCE SUMMARY
    ====================================================== */

    .summary-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
    }

    .summary-table td {
        width: 25%;
        text-align: center;
        border-right: 1px solid #e5e7eb;
        padding: 10px 5px;
    }

    .summary-table td:last-child {
        border-right: none;
    }

    .summary-label {
        font-size: 8px;
        color: #6b7280;
    }

    .summary-value {
        margin-top: 3px;
        font-size: 15px;
        font-weight: bold;
        color: #1f2937;
    }

    /* =====================================================
       ATTENDANCE / OVERTIME TABLE
    ====================================================== */

    .data-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
    }

    .data-table th {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        padding: 7px 6px;
        font-size: 9px;
        font-weight: bold;
        color: #374151;
        text-align: left;
    }

    .data-table td {
        border: 1px solid #e5e7eb;
        padding: 7px 6px;
        font-size: 9px;
    }

    .text-center {
        text-align: center !important;
    }

    .text-right {
        text-align: right !important;
    }

    /* =====================================================
       SALARY TABLE
    ====================================================== */

    .salary-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
    }

    .salary-table th {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        padding: 8px;
        font-size: 9px;
        text-align: left;
    }

    .salary-table td {
        border: 1px solid #e5e7eb;
        padding: 8px;
        font-size: 10px;
    }

    .salary-description {
        width: 65%;
    }

    .salary-amount {
        width: 35%;
        text-align: right;
        white-space: nowrap;
    }

    .salary-total td {
        background: #f9fafb;
        font-weight: bold;
    }

    .deduction-row td {
        color: #b91c1c;
    }

    .grand-total td {
        background: #1f4e79;
        color: #ffffff;
        font-size: 12px;
        font-weight: bold;
        padding: 11px 8px;
    }

    /* =====================================================
       NOTE
    ====================================================== */

    .note-box {
        margin-top: 8px;
        padding: 8px 10px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #991b1b;
        font-size: 9px;
    }

    /* =====================================================
       BANK
    ====================================================== */

    .bank-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #d1d5db;
    }

    .bank-table td {
        border-bottom: 1px solid #e5e7eb;
        padding: 7px 9px;
    }

    .bank-table tr:last-child td {
        border-bottom: none;
    }

    .bank-label {
        width: 25%;
        color: #6b7280;
    }

    .bank-value {
        font-weight: bold;
        color: #111827;
    }

    /* =====================================================
       SIGNATURE
    ====================================================== */

    .signature-section {
        margin-top: 35px;
    }

    .signature-table {
        width: 100%;
        border-collapse: collapse;
    }

    .signature-table td {
        width: 50%;
        text-align: center;
        vertical-align: top;
    }

    .signature-title {
        font-size: 10px;
        font-weight: bold;
        color: #374151;
    }

    .signature-space {
        height: 65px;
    }

    .signature-line {
        width: 75%;
        margin: 0 auto;
        border-bottom: 1px solid #374151;
    }

    .signature-name {
        margin-top: 5px;
        font-size: 10px;
        font-weight: bold;
        color: #111827;
    }

    /* =====================================================
       FOOTER
    ====================================================== */

    .footer {
        margin-top: 25px;
        padding-top: 9px;
        border-top: 1px solid #d1d5db;
        text-align: center;
        font-size: 8px;
        color: #9ca3af;
    }

    .small {
        font-size: 8px;
        color: #6b7280;
    }

    .avoid-break {
        page-break-inside: avoid;
    }

</style>

</head>

<body>

<div class="document">


{{-- =====================================================
     HEADER PERUSAHAAN
====================================================== --}}

<div class="company-header">

    <table class="company-table">

        <tr>

            <td style="width: 65%;">

                {{-- Ganti nama perusahaan di sini --}}
                <div class="company-name">
                    PT BUMI PASIR PUTIH
                </div>

                {{-- Ganti alamat perusahaan di sini --}}
                <div class="company-address">
                  Sukomoro, Kec. Talang Kelapa, Kab. Banyuasin, Sumatera Selatan 30961
                </div>

            </td>

            <td
                style="width: 35%;"
                class="document-label"
            >

                <div class="document-label-title">
                    SLIP GAJI
                </div>

                <div class="document-number">
                    No. Slip:
                    PAY-{{ str_pad($payroll->id, 6, '0', STR_PAD_LEFT) }}
                </div>

            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     JUDUL
====================================================== --}}

<div class="title-section">

    <h1 class="title">
        Slip Gaji Karyawan
    </h1>

    <div class="subtitle">
        Dokumen rincian pembayaran gaji karyawan
    </div>

</div>


{{-- =====================================================
     STATUS + PERIODE
====================================================== --}}

<table class="status-table">

    <tr>

        <td
            class="status-box"
            style="width: 28%;"
        >

            <div class="status-label">
                Periode
            </div>

            <div class="status-value">

                {{ $payroll->period->start_date->format('d/m/Y') }}

                -

                {{ $payroll->period->end_date->format('d/m/Y') }}

            </div>

        </td>


        <td
            class="status-box"
            style="width: 28%;"
        >

            <div class="status-label">
                Nama Periode
            </div>

            <div class="status-value">
                {{ $payroll->period->name }}
            </div>

        </td>


        <td style="width: 44%; padding-left: 8px;">

            <div class="paid-status">

                @if($payroll->period->status === 'paid')

                    ✓ LUNAS / SUDAH DIBAYAR

                @else

                    STATUS:
                    {{ strtoupper($payroll->period->status_label) }}

                @endif

            </div>

        </td>

    </tr>

</table>


{{-- =====================================================
     DATA KARYAWAN
====================================================== --}}

<div class="section avoid-break">

    <div class="section-title">
        Informasi Karyawan
    </div>

    <table class="info-table">

        <tr>

            <td class="label">
                Nama Karyawan
            </td>

            <td class="separator">
                :
            </td>

            <td class="value">
                {{ $payroll->employee->name ?? '-' }}
            </td>

            <td class="label">
                NIK
            </td>

            <td class="separator">
                :
            </td>

            <td class="value">
                {{ $payroll->employee->nik ?? '-' }}
            </td>

        </tr>

        <tr>

            <td class="label">
                Departemen
            </td>

            <td class="separator">
                :
            </td>

            <td class="value">
                {{ $payroll->employee->departmentRelation->name ?? '-' }}
            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     REKAP KEHADIRAN
====================================================== --}}

<div class="section avoid-break">

    <div class="section-title">
        Rekap Kehadiran
    </div>

    <table class="summary-table">

        <tr>

            <td>

                <div class="summary-label">
                    Hari Kerja
                </div>

                <div class="summary-value">
                    {{ $payroll->working_days }}
                </div>

            </td>

            <td>

                <div class="summary-label">
                    Hadir
                </div>

                <div class="summary-value">
                    {{ $payroll->present_days }}
                </div>

            </td>

            <td>

                <div class="summary-label">
                    Terlambat
                </div>

                <div class="summary-value">
                    {{ $payroll->late_days }}
                </div>

            </td>

            <td>

                <div class="summary-label">
                    Total Lembur
                </div>

                <div class="summary-value">
                    {{ number_format(
                        $payroll->overtime_hours,
                        2,
                        ',',
                        '.'
                    ) }}
                    jam
                </div>

            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     RINCIAN KEHADIRAN
====================================================== --}}

@if(isset($attendances) && $attendances->count())

    <div class="section avoid-break">

        <div class="section-title">
            Rincian Kehadiran
        </div>

        <table class="data-table">

            <thead>

                <tr>

                    <th>
                        Tanggal
                    </th>

                    <th class="text-center">
                        Check In
                    </th>

                    <th class="text-center">
                        Check Out
                    </th>

                    <th class="text-center">
                        Status
                    </th>

                    <th class="text-center">
                        Terlambat
                    </th>

                    <th class="text-center">
                        Lembur
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($attendances as $attendance)

                    <tr>

                        <td>
                            {{ $attendance->attendance_date->format('d/m/Y') }}
                        </td>

                        <td class="text-center">

                            {{ $attendance->check_in
                                ? $attendance->check_in->format('H:i')
                                : '-' }}

                        </td>

                        <td class="text-center">

                            {{ $attendance->check_out
                                ? $attendance->check_out->format('d/m/Y H:i')
                                : '-' }}

                        </td>

                        <td class="text-center">
                            {{ ucfirst($attendance->status) }}
                        </td>

                        <td class="text-center">
                            {{ $attendance->late_minutes }} menit
                        </td>

                        <td class="text-center">

                            {{ number_format(
                                $attendance->approved_overtime_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}

                            jam

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

@endif


{{-- =====================================================
     RINCIAN LEMBUR
====================================================== --}}

@if(isset($overtimes) && $overtimes->count())

    <div class="section avoid-break">

        <div class="section-title">
            Rincian Lembur
        </div>

        <table class="data-table">

            <thead>

                <tr>

                    <th>
                        Tanggal
                    </th>

                    <th class="text-center">
                        Aktual
                    </th>

                    <th class="text-center">
                        Disetujui
                    </th>

                    <th class="text-center">
                        Hari
                    </th>

                    <th class="text-center">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($overtimes as $overtime)

                    <tr>

                        <td>
                            {{ $overtime->overtime_date->format('d/m/Y') }}
                        </td>

                        <td class="text-center">

                            {{ number_format(
                                $overtime->actual_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}

                            jam

                        </td>

                        <td class="text-center">

                            {{ number_format(
                                $overtime->approved_minutes / 60,
                                2,
                                ',',
                                '.'
                            ) }}

                            jam

                        </td>

                        <td class="text-center">

                            {{ ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $overtime->day_type
                                )
                            ) }}

                        </td>

                        <td class="text-center">
                            {{ ucfirst($overtime->status) }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

@endif


{{-- =====================================================
     RINCIAN GAJI
====================================================== --}}

<div class="section">

    <div class="section-title">
        Rincian Gaji
    </div>

    <table class="salary-table">

        <thead>

            <tr>

                <th class="salary-description">
                    Komponen Pendapatan
                </th>

                <th class="salary-amount">
                    Jumlah
                </th>

            </tr>

        </thead>

        <tbody>

            {{-- Gaji Pokok --}}
            <tr>

                <td>
                    Gaji Pokok
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->basic_salary_total,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Uang Makan --}}
            <tr>

                <td>
                    Uang Makan
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->meal_allowance_total,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Tunjangan Kesehatan --}}
            <tr>

                <td>

                    Tunjangan Kesehatan

                    <div class="small">

                        Rp
                        {{ number_format(
                            $payroll->health_allowance,
                            0,
                            ',',
                            '.'
                        ) }}

                        / hari

                    </div>

                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->health_allowance_total,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Uang Makan Hari Minggu --}}
            <tr>

                <td>
                    Uang Makan Hari Minggu
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->sunday_meal_total,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Uang Lembur --}}
            <tr>

                <td>

                    Uang Lembur

                    <div class="small">

                        {{ number_format(
                            $payroll->overtime_hours,
                            2,
                            ',',
                            '.'
                        ) }}

                        jam

                    </div>

                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->overtime_pay,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Total Pendapatan --}}
            <tr class="salary-total">

                <td>
                    TOTAL PENDAPATAN
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->gross_total,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Potongan --}}
            <tr class="deduction-row">

                <td>
                    Potongan Kelalaian Kerja
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->deduction,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- Total diterima --}}
            <tr class="grand-total">

                <td>
                    TOTAL GAJI DITERIMA
                </td>

                <td class="salary-amount">

                    Rp
                    {{ number_format(
                        $payroll->total_received,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        </tbody>

    </table>


    {{-- Keterangan potongan --}}
    @if($payroll->deduction_note)

        <div class="note-box">

            <strong>Keterangan Potongan:</strong>

            {{ $payroll->deduction_note }}

        </div>

    @endif

</div>


{{-- =====================================================
     INFORMASI REKENING
====================================================== --}}

<div class="section avoid-break">

    <div class="section-title">
        Informasi Pembayaran
    </div>

    <table class="bank-table">

        <tr>

            <td class="bank-label">
                Bank
            </td>

            <td class="bank-value">
                {{ $payroll->bank_name ?: '-' }}
            </td>

        </tr>

        <tr>

            <td class="bank-label">
                Nomor Rekening
            </td>

            <td class="bank-value">
                {{ $payroll->bank_account ?: '-' }}
            </td>

        </tr>

        <tr>

            <td class="bank-label">
                Atas Nama
            </td>

            <td class="bank-value">
                {{ $payroll->account_holder ?: '-' }}
            </td>

        </tr>

        <tr>

            <td class="bank-label">
                Tanggal Pembayaran
            </td>

            <td class="bank-value">

                @if($payroll->period->paid_at)

                    {{ $payroll->period->paid_at->format('d/m/Y H:i') }}

                @else

                    -

                @endif

            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     STATUS PEMBAYARAN
====================================================== --}}

<div
    class="section avoid-break"
    style="margin-top: 18px;"
>

    <table style="width: 100%; border-collapse: collapse;">

        <tr>

            <td
                style="
                    border: 1px solid #86efac;
                    background: #f0fdf4;
                    padding: 10px;
                    text-align: center;
                "
            >

                @if($payroll->period->status === 'paid')

                    <div
                        style="
                            font-size: 13px;
                            font-weight: bold;
                            color: #15803d;
                        "
                    >
                        ✓ LUNAS
                    </div>

                    <div
                        style="
                            margin-top: 2px;
                            font-size: 9px;
                            color: #166534;
                        "
                    >
                        Slip gaji ini telah dibayarkan kepada karyawan.
                    </div>

                @else

                    <div
                        style="
                            font-size: 12px;
                            font-weight: bold;
                            color: #92400e;
                        "
                    >
                        STATUS:
                        {{ strtoupper($payroll->period->status_label) }}
                    </div>

                @endif

            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     TANDA TANGAN
====================================================== --}}

<div class="signature-section avoid-break">

    <table class="signature-table">

        <tr>

            <td>

                <div class="signature-title">
                    Mengetahui,
                </div>

                <div class="signature-space"></div>

                <div class="signature-line"></div>

                <div class="signature-name">
                    HR / ADMIN
                </div>

            </td>


            <td>

                <div class="signature-title">
                    Karyawan,
                </div>

                <div class="signature-space"></div>

                <div class="signature-line"></div>

                <div class="signature-name">
                    {{ $payroll->employee->name ?? '-' }}
                </div>

            </td>

        </tr>

    </table>

</div>


{{-- =====================================================
     FOOTER
====================================================== --}}

<div class="footer">

    Dokumen ini dibuat secara otomatis oleh sistem payroll.

    <br>

    Slip gaji ini merupakan dokumen administrasi internal perusahaan.

    <br>

    No. Slip:
    PAY-{{ str_pad($payroll->id, 6, '0', STR_PAD_LEFT) }}

</div>


</div>

</body>

</html>
