<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Slip Gaji - {{ $payroll->employee->name ?? 'Karyawan' }}
    </title>


    <style>

        * {
            box-sizing: border-box;
        }


        @page {
            margin: 25px 30px;
        }


        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }


        .container {
            width: 100%;
        }


        /* =====================================================
           HEADER
        ====================================================== */

        .header {
            width: 100%;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }


        .header-table {
            width: 100%;
            border-collapse: collapse;
        }


        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
        }


        .company-subtitle {
            margin-top: 3px;
            font-size: 10px;
            color: #64748b;
        }


        .document-title {
            text-align: right;
            font-size: 17px;
            font-weight: bold;
            color: #2563eb;
        }


        .document-subtitle {
            text-align: right;
            margin-top: 3px;
            font-size: 9px;
            color: #64748b;
        }


        /* =====================================================
           DOCUMENT INFO
        ====================================================== */

        .document-info {
            width: 100%;
            margin-bottom: 18px;
        }


        .document-info-table {
            width: 100%;
            border-collapse: collapse;
        }


        .document-info-table td {
            padding: 3px 0;
            vertical-align: top;
        }


        .document-label {
            width: 18%;
            color: #64748b;
        }


        .document-value {
            font-weight: bold;
            color: #0f172a;
        }


        .document-right {
            text-align: right;
        }


        /* =====================================================
           EMPLOYEE BOX
        ====================================================== */

        .employee-box {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 13px;
            margin-bottom: 20px;
        }


        .employee-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 9px;
        }


        .employee-table {
            width: 100%;
            border-collapse: collapse;
        }


        .employee-table td {
            padding: 4px 0;
            vertical-align: top;
        }


        .employee-label {
            width: 20%;
            color: #64748b;
        }


        .employee-value {
            width: 30%;
            font-weight: bold;
            color: #0f172a;
        }


        /* =====================================================
           SECTION
        ====================================================== */

        .section {
            margin-top: 18px;
            margin-bottom: 8px;
        }


        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }


        /* =====================================================
           TABLE
        ====================================================== */

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }


        .data-table th {
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 10px;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border: 1px solid #dbeafe;
        }


        .data-table td {
            padding: 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
        }


        .text-right {
            text-align: right;
        }


        .text-center {
            text-align: center;
        }


        .muted {
            color: #64748b;
        }


        .bold {
            font-weight: bold;
        }


        /* =====================================================
           ATTENDANCE
        ====================================================== */

        .attendance-table th {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }


        /* =====================================================
           TOTAL PENDAPATAN
        ====================================================== */

        .gross-row td {
            background: #f8fafc;
            font-weight: bold;
            color: #0f172a;
        }


        /* =====================================================
           DEDUCTION
        ====================================================== */

        .deduction-row td {
            color: #b91c1c;
        }


        .deduction-total td {
            background: #fef2f2;
            color: #b91c1c;
            font-weight: bold;
        }


        /* =====================================================
           TOTAL RECEIVED
        ====================================================== */

        .received-box {
            margin-top: 16px;
            width: 100%;
            border: 1px solid #a7f3d0;
            background: #ecfdf5;
            padding: 14px;
        }


        .received-table {
            width: 100%;
            border-collapse: collapse;
        }


        .received-label {
            font-size: 13px;
            font-weight: bold;
            color: #065f46;
        }


        .received-value {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #047857;
        }


        /* =====================================================
           STATUS
        ====================================================== */

        .status-box {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1e40af;
        }


        .status-paid {
            border-color: #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }


        .status-label {
            font-weight: bold;
        }


        /* =====================================================
           NOTE
        ====================================================== */

        .note-box {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #fde68a;
            background: #fffbeb;
        }


        .note-title {
            font-weight: bold;
            color: #92400e;
            margin-bottom: 3px;
        }


        .note-content {
            color: #78350f;
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #64748b;
        }


        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }


        .footer-right {
            text-align: right;
        }


        /* =====================================================
           SIGNATURE
        ====================================================== */

        .signature-space {
            height: 45px;
        }


        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 28px;
        }


        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            color: #475569;
        }

    </style>

</head>


<body>

<div class="container">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="header">

        <table class="header-table">

            <tr>

                <td style="width: 55%;">

                    <div class="company-name">
                        AbsensiPro
                    </div>

                    <div class="company-subtitle">
                        Sistem Absensi dan Payroll Karyawan
                    </div>

                </td>


                <td style="width: 45%;">

                    <div class="document-title">
                        SLIP GAJI KARYAWAN
                    </div>

                    <div class="document-subtitle">
                        Dokumen Penggajian Resmi
                    </div>

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         INFORMASI DOKUMEN
    ====================================================== --}}

    <div class="document-info">

        <table class="document-info-table">

            <tr>

                <td class="document-label">
                    No. Payroll
                </td>

                <td class="document-value">
                    #{{ $payroll->id }}
                </td>


                <td class="document-label document-right">
                    Tanggal Cetak
                </td>

                <td class="document-value document-right">
                    {{ now()->format('d/m/Y') }}
                </td>

            </tr>


            <tr>

                <td class="document-label">
                    Periode
                </td>

                <td class="document-value">

                    @if ($payroll->period)

                        {{ optional($payroll->period->start_date)->format('d/m/Y') }}
                        -
                        {{ optional($payroll->period->end_date)->format('d/m/Y') }}

                    @else

                        -

                    @endif

                </td>


                <td class="document-label document-right">
                    Status
                </td>

                <td class="document-value document-right">

                    @if (
                        $payroll->period &&
                        $payroll->period->status ===
                        \App\Models\PayrollPeriod::STATUS_PAID
                    )

                        SUDAH DIBAYAR

                    @else

                        DISETUJUI

                    @endif

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         INFORMASI KARYAWAN
    ====================================================== --}}

    <div class="employee-box">

        <div class="employee-title">
            Informasi Karyawan
        </div>


        <table class="employee-table">

            <tr>

                <td class="employee-label">
                    Nama Karyawan
                </td>

                <td class="employee-value">
                    {{ $payroll->employee->name ?? '-' }}
                </td>


                <td class="employee-label">
                    NIK
                </td>

                <td class="employee-value">
                    {{ $payroll->employee->nik ?? '-' }}
                </td>

            </tr>


            <tr>

                <td class="employee-label">
                    Departemen
                </td>

                <td class="employee-value">

                    {{ optional(
                        $payroll->employee->departmentRelation ?? null
                    )->name ?? '-' }}

                </td>


                <td class="employee-label">
                    Status
                </td>

                <td class="employee-value">

                    @if($payroll->employee->status === 'active')
                        Aktif
                    @else
                        {{ ucfirst($payroll->employee->status ?? 'Tidak aktif') }}
                    @endif

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         RINGKASAN KEHADIRAN
    ====================================================== --}}

    <div class="section">

        <div class="section-title">
            Ringkasan Kehadiran
        </div>


        <table class="data-table attendance-table">

            <tr>

                <th>
                    Keterangan
                </th>

                <th class="text-center">
                    Nilai
                </th>

            </tr>


            <tr>

                <td>
                    Hari Hadir
                </td>

                <td class="text-center">

                    {{ $payroll->present_days ?? 0 }}
                    hari

                </td>

            </tr>


            <tr>

                <td>
                    Hari Terlambat
                </td>

                <td class="text-center">

                    {{ $payroll->late_days ?? 0 }}
                    hari

                </td>

            </tr>


            <tr>

                <td>
                    Jam Lembur
                </td>

                <td class="text-center">

                    {{ number_format(
                        (float) ($payroll->overtime_hours ?? 0),
                        2,
                        ',',
                        '.'
                    ) }}

                    jam

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         PENDAPATAN
    ====================================================== --}}

    <div class="section">

        <div class="section-title">
            Pendapatan
        </div>


        <table class="data-table">

            <tr>

                <th>
                    Komponen Pendapatan
                </th>

                <th class="text-right">
                    Jumlah
                </th>

            </tr>


            {{-- GAJI POKOK --}}

            <tr>

                <td>
                    Gaji Pokok
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->basic_salary_total ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- UANG MAKAN --}}

            <tr>

                <td>
                    Uang Makan
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->meal_allowance_total ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- KESEHATAN --}}

            <tr>

                <td>
                    Tunjangan Kesehatan
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->health_allowance_total ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- MINGGU --}}

            <tr>

                <td>
                    Tambahan Uang Makan Hari Minggu
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->sunday_meal_total ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- LEMBUR --}}

            <tr>

                <td>
                    Uang Lembur
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->overtime_pay ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            {{-- TOTAL PENDAPATAN --}}

            <tr class="gross-row">

                <td>
                    TOTAL PENDAPATAN
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->gross_total ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         POTONGAN
    ====================================================== --}}

    <div class="section">

        <div class="section-title">
            Potongan
        </div>


        <table class="data-table">

            <tr>

                <th>
                    Keterangan
                </th>

                <th class="text-right">
                    Jumlah
                </th>

            </tr>


            <tr class="deduction-row">

                <td>
                    {{ $payroll->deduction_note ?: 'Potongan' }}
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->deduction ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>


            <tr class="deduction-total">

                <td>
                    TOTAL POTONGAN
                </td>

                <td class="text-right">

                    Rp
                    {{ number_format(
                        (float) ($payroll->deduction ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         TOTAL DITERIMA
    ====================================================== --}}

    <div class="received-box">

        <table class="received-table">

            <tr>

                <td class="received-label">
                    TOTAL GAJI DITERIMA
                </td>

                <td class="received-value">

                    Rp
                    {{ number_format(
                        (float) ($payroll->total_received ?? 0),
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        </table>

    </div>



    {{-- =====================================================
         STATUS PAYROLL
    ====================================================== --}}

    @if (
        $payroll->period &&
        $payroll->period->status ===
        \App\Models\PayrollPeriod::STATUS_PAID
    )

        <div class="status-box status-paid">

            Status Payroll:

            <span class="status-label">
                SUDAH DIBAYAR
            </span>

        </div>

    @else

        <div class="status-box">

            Status Payroll:

            <span class="status-label">
                DISETUJUI
            </span>

        </div>

    @endif



    {{-- =====================================================
         KETERANGAN POTONGAN
    ====================================================== --}}

    @if (!empty($payroll->deduction_note))

        <div class="note-box">

            <div class="note-title">
                Keterangan Potongan
            </div>

            <div class="note-content">
                {{ $payroll->deduction_note }}
            </div>

        </div>

    @endif



    {{-- =====================================================
         TANDA TANGAN
    ====================================================== --}}

    <table class="signature-table">

        <tr>

            <td>

                Mengetahui,

                <div class="signature-space"></div>

                <strong>
                    HR / Admin
                </strong>

            </td>


            <td>

                Karyawan,

                <div class="signature-space"></div>

                <strong>
                    {{ $payroll->employee->name ?? 'Karyawan' }}
                </strong>

            </td>

        </tr>

    </table>



    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    <div class="footer">

        <table class="footer-table">

            <tr>

                <td>

                    Slip gaji ini dibuat secara otomatis oleh
                    sistem AbsensiPro.

                    <br>

                    Dokumen ini bersifat pribadi dan hanya
                    diperuntukkan bagi karyawan yang bersangkutan.

                </td>


                <td class="footer-right">

                    Payroll #{{ $payroll->id }}

                </td>

            </tr>

        </table>

    </div>


</div>

</body>

</html>
