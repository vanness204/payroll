<?php

namespace App\Exports;

use App\Models\Overtime;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OvertimeReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected $startDate;
    protected $endDate;
    protected $departmentId;
    protected $employeeId;
    protected $status;
    protected $dayType;

    public function __construct(
        $startDate,
        $endDate,
        $departmentId = null,
        $employeeId = null,
        $status = null,
        $dayType = null
    ) {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->departmentId = $departmentId;
        $this->employeeId = $employeeId;
        $this->status = $status;
        $this->dayType = $dayType;
    }

    /**
     * Ambil data lembur.
     */
    public function collection(): Enumerable
    {
        return Overtime::with([
            'employee',
            'employee.departmentRelation',
            'attendance',
            'attendance.shift',
            'approver',
        ])
            ->whereBetween('overtime_date', [
                $this->startDate->format('Y-m-d'),
                $this->endDate->format('Y-m-d'),
            ])

            ->when($this->departmentId, function ($query) {
                $query->whereHas('employee', function ($q) {
                    $q->where(
                        'department_id',
                        $this->departmentId
                    );
                });
            })

            ->when($this->employeeId, function ($query) {
                $query->where(
                    'employee_id',
                    $this->employeeId
                );
            })

            ->when($this->status, function ($query) {
                $query->where(
                    'status',
                    $this->status
                );
            })

            ->when($this->dayType, function ($query) {
                $query->where(
                    'day_type',
                    $this->dayType
                );
            })

            ->orderBy('overtime_date', 'desc')
            ->orderBy('employee_id')
            ->get();
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal Lembur',
            'NIK',
            'Nama Karyawan',
            'Departemen',
            'Shift',
            'Jam Masuk',
            'Jam Pulang',
            'Jam Aktual',
            'Jam Disetujui',
            'Tipe Hari',
            'Status',
            'Catatan',
            'Alasan Koreksi',
            'Approver',
        ];
    }

    /**
     * Mapping data ke Excel.
     */
    public function map($overtime): array
    {
        static $no = 0;

        $no++;

        $actualMinutes = (int) ($overtime->actual_minutes ?? 0);

        $approvedMinutes = (int) ($overtime->approved_minutes ?? 0);

        return [
            $no,

            $overtime->overtime_date
                ? Carbon::parse(
                    $overtime->overtime_date
                )->format('d/m/Y')
                : '-',

            $overtime->employee?->nik ?? '-',

            $overtime->employee?->name ?? '-',

            $overtime->employee?->departmentRelation?->name
                ?? '-',

            $overtime->attendance?->shift?->name
                ?? '-',

            $overtime->attendance?->check_in
                ? Carbon::parse(
                    $overtime->attendance->check_in
                )->format('H:i:s')
                : '-',

            $overtime->attendance?->check_out
                ? Carbon::parse(
                    $overtime->attendance->check_out
                )->format('H:i:s')
                : '-',

            $this->formatDuration(
                $actualMinutes
            ),

            $this->formatDuration(
                $approvedMinutes
            ),

            $this->formatDayType(
                $overtime->day_type
            ),

            ucfirst(
                $overtime->status ?? '-'
            ),

            $overtime->note ?? '-',

            $overtime->correction_reason ?? '-',

            $overtime->approver?->name ?? '-',
        ];
    }

    /**
     * Format menit menjadi jam dan menit.
     */
    private function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0 menit';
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
            return "{$hours} jam {$remainingMinutes} menit";
        }

        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$remainingMinutes} menit";
    }

    /**
     * Format tipe hari.
     */
    private function formatDayType($dayType): string
    {
        if (!$dayType) {
            return '-';
        }

        return match ($dayType) {
            'workday' => 'Hari Kerja',
            'weekday' => 'Hari Kerja',
            'weekend' => 'Akhir Pekan',
            'holiday' => 'Hari Libur',
            'sunday' => 'Minggu',
            default => ucfirst(
                str_replace(
                    '_',
                    ' ',
                    $dayType
                )
            ),
        };
    }

    /**
     * Styling header Excel.
     */
    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
