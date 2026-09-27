<?php

namespace App\Exports;

use App\Models\Payroll;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles
{
    protected $periodId;
    protected $departmentId;
    protected $employeeId;

    public function __construct(
        $periodId,
        $departmentId = null,
        $employeeId = null
    ) {
        $this->periodId = $periodId;
        $this->departmentId = $departmentId;
        $this->employeeId = $employeeId;
    }

    public function collection(): Enumerable
    {
        return Payroll::with([
            'employee',
            'employee.departmentRelation',
        ])
            ->where(
                'payroll_period_id',
                $this->periodId
            )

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

            ->orderBy('employee_id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama Karyawan',
            'Departemen',
            'HK',
            'Hadir',
            'Terlambat',
            'Gaji Pokok',
            'Uang Makan',
            'Tunjangan Kesehatan',
            'Uang Makan Minggu',
            'Lembur',
            'Total Kotor',
            'Potongan',
            'Total Gaji Diterima',
            'No Rekening',
            'Keterangan',
        ];
    }

    public function map($payroll): array
    {
        static $no = 0;

        $no++;

        return [
            $no,

            $payroll->employee?->nik ?? '-',

            $payroll->employee?->name ?? '-',

            $payroll->employee?->departmentRelation?->name
                ?? '-',

            (int) $payroll->working_days,

            (int) $payroll->present_days,

            (int) $payroll->late_days,

            $this->currency(
                $payroll->basic_salary_total
            ),

            $this->currency(
                $payroll->meal_allowance_total
            ),

            $this->currency(
                $payroll->health_allowance_total
            ),

            $this->currency(
                $payroll->sunday_meal_total
            ),

            $this->currency(
                $payroll->overtime_pay
            ),

            $this->currency(
                $payroll->gross_total
            ),

            $this->currency(
                $payroll->deduction
            ),

            $this->currency(
                $payroll->total_received
            ),

            $payroll->bank_account ?? '-',

            $payroll->note ?? '-',
        ];
    }

    private function currency($value): string
    {
        return 'Rp ' . number_format(
            (int) $value,
            0,
            ',',
            '.'
        );
    }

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
