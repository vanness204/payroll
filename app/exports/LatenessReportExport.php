<?php

namespace App\Exports;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LatenessReportExport implements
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

    /**
     * Ambil data keterlambatan.
     */
    public function collection(): Enumerable
    {
        return Attendance::with([
            'employee',
            'employee.departmentRelation',
            'shift',
            'employeeSchedule',
        ])
            ->whereBetween('attendance_date', [
                $this->startDate->format('Y-m-d'),
                $this->endDate->format('Y-m-d'),
            ])
            ->where('late_minutes', '>', 0)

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

            ->when($this->shiftId, function ($query) {
                $query->where(
                    'shift_id',
                    $this->shiftId
                );
            })

            ->orderBy('attendance_date', 'desc')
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
            'Tanggal',
            'NIK',
            'Nama Karyawan',
            'Departemen',
            'Shift',
            'Jam Masuk',
            'Jam Pulang',
            'Menit Terlambat',
            'Durasi Keterlambatan',
            'Status',
        ];
    }

    /**
     * Mapping data ke Excel.
     */
    public function map($attendance): array
    {
        static $no = 0;

        $no++;

        $lateMinutes = (int) $attendance->late_minutes;

        return [
            $no,

            $attendance->attendance_date
                ? Carbon::parse(
                    $attendance->attendance_date
                )->format('d/m/Y')
                : '-',

            $attendance->employee?->nik ?? '-',

            $attendance->employee?->name ?? '-',

            $attendance->employee?->departmentRelation?->name
                ?? '-',

            $attendance->shift?->name ?? '-',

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

            $lateMinutes,

            $this->formatDuration($lateMinutes),

            ucfirst(
                $attendance->status ?? '-'
            ),
        ];
    }

    /**
     * Format menit keterlambatan.
     */
    private function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0 menit';
        }

        $hours = intdiv($minutes, 60);

        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            return "{$hours} jam {$remainingMinutes} menit";
        }

        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$remainingMinutes} menit";
    }

    /**
     * Styling header Excel.
     *
     * Penting:
     * Return type : ?array wajib untuk
     * Maatwebsite Excel versi yang digunakan.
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
