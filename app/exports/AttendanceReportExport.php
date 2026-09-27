<?php

namespace App\Exports;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    protected $startDate;
    protected $endDate;
    protected $departmentId;
    protected $employeeId;
    protected $shiftId;

    public function __construct(
        $startDate,
        $endDate,
        $departmentId = null,
        $employeeId = null,
        $shiftId = null
    ) {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->departmentId = $departmentId;
        $this->employeeId = $employeeId;
        $this->shiftId = $shiftId;
    }


    /*
    |--------------------------------------------------------------------------
    | DATA EXCEL
    |--------------------------------------------------------------------------
    */

    public function collection(): Enumerable
    {
        return Attendance::with([
            'employee',
            'employee.departmentRelation',
            'shift',
            'employeeSchedule',
        ])
            ->whereBetween(
                'attendance_date',
                [
                    $this->startDate->format('Y-m-d'),
                    $this->endDate->format('Y-m-d'),
                ]
            )

            ->when(
                $this->departmentId,
                function ($query) {
                    $query->whereHas(
                        'employee',
                        function ($q) {
                            $q->where(
                                'department_id',
                                $this->departmentId
                            );
                        }
                    );
                }
            )

            ->when(
                $this->employeeId,
                function ($query) {
                    $query->where(
                        'employee_id',
                        $this->employeeId
                    );
                }
            )

            ->when(
                $this->shiftId,
                function ($query) {
                    $query->where(
                        'shift_id',
                        $this->shiftId
                    );
                }
            )

            ->orderBy(
                'attendance_date',
                'desc'
            )

            ->get();
    }


    /*
    |--------------------------------------------------------------------------
    | HEADER EXCEL
    |--------------------------------------------------------------------------
    */

    public function headings(): array
    {
        return [
            'Tanggal',
            'Karyawan',
            'Departemen',
            'Shift',
            'Jam Masuk',
            'Jam Pulang',
            'Terlambat',
            'Lembur',
            'Status',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | MAPPING DATA
    |--------------------------------------------------------------------------
    */

    public function map($attendance): array
    {
        return [
            Carbon::parse(
                $attendance->attendance_date
            )->format('d/m/Y'),

            $attendance->employee->name ?? '-',

            $attendance
                ->employee
                ->departmentRelation
                ->name ?? '-',

            $attendance->shift->name ?? '-',

            $attendance->check_in
                ? Carbon::parse(
                    $attendance->check_in
                )->format('H:i:s')
                : '-',

            $attendance->check_out
                ? Carbon::parse(
                    $attendance->check_out
                )->format('H:i:s')
                : '-',

            $this->formatDuration(
                (int) ($attendance->late_minutes ?? 0)
            ),

            $this->formatDuration(
                (int) (
                    $attendance->approved_overtime_minutes ?? 0
                )
            ),

            ucfirst(
                $attendance->status ?? '-'
            ),
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT DURASI
    |--------------------------------------------------------------------------
    |
    | Contoh:
    | 300 menit -> 5 jam
    | 90 menit  -> 1 jam 30 menit
    | 30 menit  -> 30 menit
    |
    */

    private function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return '-';
        }

        $hours = intdiv(
            $minutes,
            60
        );

        $remainingMinutes = $minutes % 60;

        if (
            $hours > 0 &&
            $remainingMinutes > 0
        ) {
            return $hours
                . ' jam '
                . $remainingMinutes
                . ' menit';
        }

        if ($hours > 0) {
            return $hours . ' jam';
        }

        return $remainingMinutes . ' menit';
    }
}
