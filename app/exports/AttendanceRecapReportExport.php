<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceRecapReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected string $startDate;

    protected string $endDate;

    protected $departmentId;

    protected $employeeId;


    /**
     * Constructor
     */
    public function __construct(
        string $startDate,
        string $endDate,
        $departmentId = null,
        $employeeId = null
    ) {
        $this->startDate = $startDate;

        $this->endDate = $endDate;

        $this->departmentId = $departmentId;

        $this->employeeId = $employeeId;
    }


    /**
     * Ambil data rekap kehadiran
     */
    public function collection(): Enumerable
    {
        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE QUERY
        |--------------------------------------------------------------------------
        */

        $employeeQuery = Employee::with(
            'departmentRelation'
        )
            ->orderBy('name');


        /*
        |--------------------------------------------------------------------------
        | FILTER DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        if ($this->departmentId) {

            $employeeQuery->where(
                'department_id',
                $this->departmentId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER KARYAWAN
        |--------------------------------------------------------------------------
        */

        if ($this->employeeId) {

            $employeeQuery->where(
                'id',
                $this->employeeId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL KARYAWAN
        |--------------------------------------------------------------------------
        */

        $employees = $employeeQuery->get();


        /*
        |--------------------------------------------------------------------------
        | ATTENDANCE QUERY
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Kolom tanggal pada tabel attendances adalah:
        |
        | attendance_date
        |
        | BUKAN:
        | tanggal
        |
        |--------------------------------------------------------------------------
        */

        $attendanceQuery = Attendance::query()
            ->whereBetween(
                'attendance_date',
                [
                    $this->startDate,
                    $this->endDate,
                ]
            );


        /*
        |--------------------------------------------------------------------------
        | FILTER DEPARTEMEN PADA ATTENDANCE
        |--------------------------------------------------------------------------
        */

        if ($this->departmentId) {

            $attendanceQuery->whereHas(
                'employee',
                function ($query) {

                    $query->where(
                        'department_id',
                        $this->departmentId
                    );
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER KARYAWAN PADA ATTENDANCE
        |--------------------------------------------------------------------------
        */

        if ($this->employeeId) {

            $attendanceQuery->where(
                'employee_id',
                $this->employeeId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL ATTENDANCE
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Sebelumnya menggunakan:
        |
        | orderBy('tanggal')
        |
        | Sekarang menggunakan:
        |
        | orderBy('attendance_date')
        |
        |--------------------------------------------------------------------------
        */

        $attendances = $attendanceQuery
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id');


        /*
        |--------------------------------------------------------------------------
        | BENTUK DATA REKAP
        |--------------------------------------------------------------------------
        */

        return $employees->map(
            function ($employee) use ($attendances) {

                /*
                |--------------------------------------------------------------------------
                | ATTENDANCE KARYAWAN
                |--------------------------------------------------------------------------
                */

                $employeeAttendances = $attendances->get(
                    $employee->id,
                    collect()
                );


                /*
                |--------------------------------------------------------------------------
                | INISIALISASI STATUS
                |--------------------------------------------------------------------------
                */

                $hadir = 0;

                $terlambat = 0;

                $izin = 0;

                $sakit = 0;

                $cuti = 0;

                $alpha = 0;


                /*
                |--------------------------------------------------------------------------
                | INISIALISASI MENIT
                |--------------------------------------------------------------------------
                */

                $lateMinutes = 0;

                $overtimeMinutes = 0;


                /*
                |--------------------------------------------------------------------------
                | HITUNG ATTENDANCE
                |--------------------------------------------------------------------------
                */

                foreach (
                    $employeeAttendances
                    as $attendance
                ) {

                    $status = strtolower(
                        trim(
                            (string) $attendance->status
                        )
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | HITUNG STATUS
                    |--------------------------------------------------------------------------
                    */

                    switch ($status) {

                        case 'hadir':

                            $hadir++;

                            break;


                        case 'terlambat':

                            $terlambat++;

                            break;


                        case 'izin':

                            $izin++;

                            break;


                        case 'sakit':

                            $sakit++;

                            break;


                        case 'cuti':

                            $cuti++;

                            break;


                        case 'alpha':

                            $alpha++;

                            break;

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL MENIT TERLAMBAT
                    |--------------------------------------------------------------------------
                    */

                    $lateMinutes += (int) (
                        $attendance->late_minutes ?? 0
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL LEMBUR DISETUJUI
                    |--------------------------------------------------------------------------
                    */

                    $overtimeMinutes += (int) (
                        $attendance->approved_overtime_minutes ?? 0
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | RETURN DATA REKAP
                |--------------------------------------------------------------------------
                |
                | Menggunakan object stdClass agar konsisten
                | dengan data yang digunakan pada laporan PDF.
                |--------------------------------------------------------------------------
                */

                return (object) [

                    /*
                    |--------------------------------------------------------------------------
                    | IDENTITAS KARYAWAN
                    |--------------------------------------------------------------------------
                    */

                    'nik' =>
                        $employee->nik ?? '-',


                    'name' =>
                        $employee->name ?? '-',


                    'department' =>
                        optional(
                            $employee->departmentRelation
                        )->name ?? '-',


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL HARI
                    |--------------------------------------------------------------------------
                    */

                    'total_days' =>
                        $employeeAttendances->count(),


                    /*
                    |--------------------------------------------------------------------------
                    | STATUS KEHADIRAN
                    |--------------------------------------------------------------------------
                    */

                    'hadir' =>
                        $hadir,


                    'terlambat' =>
                        $terlambat,


                    'izin' =>
                        $izin,


                    'sakit' =>
                        $sakit,


                    'cuti' =>
                        $cuti,


                    'alpha' =>
                        $alpha,


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL MENIT TERLAMBAT
                    |--------------------------------------------------------------------------
                    */

                    'late_minutes' =>
                        $lateMinutes,


                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL MENIT LEMBUR
                    |--------------------------------------------------------------------------
                    */

                    'overtime_minutes' =>
                        $overtimeMinutes,

                ];
            }
        );
    }


    /**
     * Heading Excel
     */
    public function headings(): array
    {
        return [

            'NIK',

            'Nama',

            'Departemen',

            'Total Hari',

            'Hadir',

            'Terlambat',

            'Izin',

            'Sakit',

            'Cuti',

            'Alpha',

            'Total Terlambat',

            'Lembur Disetujui',

        ];
    }


    /**
     * Mapping data ke Excel
     */
    public function map($row): array
    {
        return [

            $row->nik,

            $row->name,

            $row->department,

            $row->total_days,

            $row->hadir,

            $row->terlambat,

            $row->izin,

            $row->sakit,

            $row->cuti,

            $row->alpha,

            $this->formatMinutes(
                $row->late_minutes
            ),

            $this->formatMinutes(
                $row->overtime_minutes
            ),

        ];
    }


    /**
     * Format menit menjadi jam + menit
     */
    protected function formatMinutes(
        int $minutes
    ): string {

        /*
        |--------------------------------------------------------------------------
        | TIDAK ADA MENIT
        |--------------------------------------------------------------------------
        */

        if ($minutes <= 0) {

            return '-';
        }


        /*
        |--------------------------------------------------------------------------
        | HITUNG JAM
        |--------------------------------------------------------------------------
        */

        $hours = intdiv(
            $minutes,
            60
        );


        /*
        |--------------------------------------------------------------------------
        | SISA MENIT
        |--------------------------------------------------------------------------
        */

        $remainingMinutes =
            $minutes % 60;


        /*
        |--------------------------------------------------------------------------
        | JAM + MENIT
        |--------------------------------------------------------------------------
        */

        if (
            $hours > 0 &&
            $remainingMinutes > 0
        ) {

            return $hours .
                ' jam ' .
                $remainingMinutes .
                ' menit';
        }


        /*
        |--------------------------------------------------------------------------
        | HANYA JAM
        |--------------------------------------------------------------------------
        */

        if ($hours > 0) {

            return $hours . ' jam';
        }


        /*
        |--------------------------------------------------------------------------
        | HANYA MENIT
        |--------------------------------------------------------------------------
        */

        return $remainingMinutes .
            ' menit';
    }


    /**
     * Styling Excel
     */
    public function styles(
        Worksheet $sheet
    ): ?array {

        return [

            1 => [

                'font' => [

                    'bold' => true,

                ],

            ],

        ];
    }
}
