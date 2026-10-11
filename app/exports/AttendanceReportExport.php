<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\EmployeeWorkAssignment;
use Carbon\Carbon;
use Illuminate\Support\Collection;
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
    protected $workSectionId;

    public function __construct(
        $startDate,
        $endDate,
        $departmentId = null,
        $employeeId = null,
        $shiftId = null,
        $workSectionId = null
    ) {
        $this->startDate = $startDate instanceof Carbon
            ? $startDate
            : Carbon::parse($startDate);

        $this->endDate = $endDate instanceof Carbon
            ? $endDate
            : Carbon::parse($endDate);

        $this->departmentId = $departmentId;
        $this->employeeId = $employeeId;
        $this->shiftId = $shiftId;
        $this->workSectionId = $workSectionId;
    }

    /**
     * Mengambil data laporan absensi untuk Excel.
     */
    public function collection(): Collection
    {
        $query = Attendance::query()
            ->with([
                'employee',
                'employee.departmentRelation',
                'shift',
                'employeeSchedule',
            ])
            ->whereBetween('attendance_date', [
                $this->startDate->toDateString(),
                $this->endDate->toDateString(),
            ]);

        // Filter departemen.
        $query->when(
            $this->departmentId,
            function ($q) {
                $q->whereHas(
                    'employee',
                    function ($employeeQuery) {
                        $employeeQuery->where(
                            'department_id',
                            $this->departmentId
                        );
                    }
                );
            }
        );

        // Filter karyawan.
        $query->when(
            $this->employeeId,
            function ($q) {
                $q->where(
                    'employee_id',
                    $this->employeeId
                );
            }
        );

        // Filter bagian kerja berdasarkan penugasan
        // karyawan pada tanggal absensi.
        $query->when(
            $this->workSectionId,
            function ($q) {
                $q->whereExists(function ($subQuery) {
                    $subQuery
                        ->selectRaw('1')
                        ->from('employee_work_assignments as ewa')
                        ->whereColumn(
                            'ewa.employee_id',
                            'attendances.employee_id'
                        )
                        ->whereColumn(
                            'ewa.assignment_date',
                            'attendances.attendance_date'
                        )
                        ->where(
                            'ewa.work_section_id',
                            $this->workSectionId
                        );
                });
            }
        );

        // Filter shift:
        // gunakan shift penugasan apabila tersedia;
        // jika tidak, gunakan shift pada data absensi.
        $query->when(
            $this->shiftId,
            function ($q) {
                $q->where(function ($shiftQuery) {
                    $shiftQuery
                        ->where(function ($attendanceShift) {
                            $attendanceShift
                                ->whereNotExists(
                                    function ($subQuery) {
                                        $subQuery
                                            ->selectRaw('1')
                                            ->from(
                                                'employee_work_assignments as ewa'
                                            )
                                            ->whereColumn(
                                                'ewa.employee_id',
                                                'attendances.employee_id'
                                            )
                                            ->whereColumn(
                                                'ewa.assignment_date',
                                                'attendances.attendance_date'
                                            )
                                            ->whereNotNull(
                                                'ewa.shift_id'
                                            );
                                    }
                                )
                                ->where(
                                    'attendances.shift_id',
                                    $this->shiftId
                                );
                        })
                        ->orWhereExists(function ($subQuery) {
                            $subQuery
                                ->selectRaw('1')
                                ->from('employee_work_assignments as ewa')
                                ->whereColumn(
                                    'ewa.employee_id',
                                    'attendances.employee_id'
                                )
                                ->whereColumn(
                                    'ewa.assignment_date',
                                    'attendances.attendance_date'
                                )
                                ->where(
                                    'ewa.shift_id',
                                    $this->shiftId
                                );
                        });
                });
            }
        );

        $attendances = $query
            ->orderByDesc('attendance_date')
            ->get();

        // Tidak perlu mengambil penugasan jika tidak ada absensi.
        if ($attendances->isEmpty()) {
            return $attendances;
        }

        // Ambil penugasan sesuai karyawan dan tanggal absensi.
        $employeeIds = $attendances
            ->pluck('employee_id')
            ->filter()
            ->unique()
            ->values();

        $attendanceDates = $attendances
            ->pluck('attendance_date')
            ->filter()
            ->map(function ($date) {
                return Carbon::parse($date)->toDateString();
            })
            ->unique()
            ->values();

        $assignments = EmployeeWorkAssignment::query()
            ->with([
                'workSection',
                'shift',
            ])
            ->whereIn('employee_id', $employeeIds)
            ->whereIn('assignment_date', $attendanceDates)
            ->get()
            ->keyBy(function ($assignment) {
                return $assignment->employee_id
                    . '|'
                    . Carbon::parse(
                        $assignment->assignment_date
                    )->toDateString();
            });

        // Lampirkan penugasan pada setiap baris absensi
        // agar dapat digunakan oleh fungsi map().
        foreach ($attendances as $attendance) {
            $key = $attendance->employee_id
                . '|'
                . Carbon::parse(
                    $attendance->attendance_date
                )->toDateString();

            $attendance->setRelation(
                'workAssignment',
                $assignments->get($key)
            );
        }

        return $attendances;
    }

    /**
     * Judul kolom Excel.
     */
    public function headings(): array
    {
        return [
            'Tanggal',
            'Karyawan',
            'Departemen',
            'Bagian Kerja',
            'Shift',
            'Jam Masuk',
            'Jam Pulang',
            'Terlambat',
            'Lembur',
            'Status',
        ];
    }

    /**
     * Mengubah data absensi menjadi baris Excel.
     */
    public function map($attendance): array
    {
        $assignment = $attendance->workAssignment;

        $attendanceDate = $attendance->attendance_date
            ? Carbon::parse(
                $attendance->attendance_date
            )->format('d/m/Y')
            : '-';

        $departmentName = data_get(
            $attendance,
            'employee.departmentRelation.name',
            '-'
        ) ?: '-';

        $workSectionName = data_get(
            $assignment,
            'workSection.name',
            '-'
        ) ?: '-';

        // Shift dari penugasan diprioritaskan.
        $shiftName = data_get(
            $assignment,
            'shift.name'
        ) ?: data_get(
            $attendance,
            'shift.name',
            '-'
        );

        return [
            $attendanceDate,

            data_get(
                $attendance,
                'employee.name',
                '-'
            ) ?: '-',

            $departmentName,

            $workSectionName,

            $shiftName ?: '-',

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

    /**
     * Mengubah menit menjadi format jam dan menit.
     */
    private function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return '-';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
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
