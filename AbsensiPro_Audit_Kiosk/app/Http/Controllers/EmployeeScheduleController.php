<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeScheduleController extends Controller
{

    /**
     * Menentukan prefix route berdasarkan role area yang sedang digunakan.
     */
    private function routePrefix(): string
    {
        return request()->routeIs('hr.employee-schedules.*')
            ? 'hr.employee-schedules'
            : 'admin.employee-schedules';
    }

    /**
     * =========================================================
     * JADWAL KERJA MINGGUAN - ADMIN
     * =========================================================
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Tentukan awal minggu
        |--------------------------------------------------------------------------
        */

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)
            : now();

        // Senin sebagai awal minggu
        $startDate = $startDate->copy()->startOfWeek(Carbon::MONDAY);

        $endDate = $startDate->copy()->endOfWeek(Carbon::SUNDAY);

        /*
        |--------------------------------------------------------------------------
        | Tanggal dalam 1 minggu
        |--------------------------------------------------------------------------
        */

        $dates = collect();

        for ($i = 0; $i < 7; $i++) {
            $dates->push(
                $startDate->copy()->addDays($i)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Departemen
        |--------------------------------------------------------------------------
        */

        $departments = Department::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Filter departemen
        |--------------------------------------------------------------------------
        */

        $departmentId = $request->get('department_id');

        /*
        |--------------------------------------------------------------------------
        | Karyawan aktif
        |--------------------------------------------------------------------------
        */

        $employeesQuery = Employee::query()
            ->where('status', 'active')
            ->with('departmentRelation')
            ->orderBy('name');

        if ($departmentId) {
            $employeesQuery->where(
                'department_id',
                $departmentId
            );
        }

        $employees = $employeesQuery->get();

        /*
        |--------------------------------------------------------------------------
        | Shift aktif
        |--------------------------------------------------------------------------
        */

        $shifts = Shift::query()
            ->where('status', 'active')
            ->orderBy('code')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Jadwal yang sudah tersimpan
        |--------------------------------------------------------------------------
        |
        | PENTING:
        | Kolom database adalah "date", bukan "schedule_date".
        |
        */

        $schedules = EmployeeSchedule::query()
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->whereIn(
                'employee_id',
                $employees->pluck('id')
            )
            ->with('shift')
            ->get()
            ->keyBy(function ($schedule) {
                return $schedule->employee_id
                    . '|'
                    . $schedule->date->format('Y-m-d');
            });


$routePrefix = $this->routePrefix();

        return view(
            'admin.employee-schedules.index',
            compact(
                'startDate',
                'endDate',
                'dates',
                'departments',
                'departmentId',
                'employees',
                'shifts',
                'schedules'
            )
        );
    }

    /**
     * =========================================================
     * SIMPAN JADWAL MINGGUAN - ADMIN
     * =========================================================
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => [
                'required',
                'date',
            ],

            'schedules' => [
                'nullable',
                'array',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Tentukan periode minggu
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse(
            $request->start_date
        )->startOfWeek(Carbon::MONDAY);

        $endDate = $startDate
            ->copy()
            ->endOfWeek(Carbon::SUNDAY);

        /*
        |--------------------------------------------------------------------------
        | Simpan semua jadwal
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $request,
            $startDate,
            $endDate
        ) {
            $schedules = $request->input(
                'schedules',
                []
            );

            foreach ($schedules as $employeeId => $employeeDates) {

                /*
                |--------------------------------------------------------------------------
                | Pastikan employee benar-benar ada
                |--------------------------------------------------------------------------
                */

                $employee = Employee::find($employeeId);

                if (!$employee) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | Pastikan data tanggal berupa array
                |--------------------------------------------------------------------------
                */

                if (!is_array($employeeDates)) {
                    continue;
                }

                foreach ($employeeDates as $date => $shiftValue) {

                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan tanggal valid
                    |--------------------------------------------------------------------------
                    */

                    try {
                        $scheduleDate = Carbon::parse($date);
                    } catch (\Throwable $e) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan tanggal masih dalam minggu
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $scheduleDate->lt($startDate) ||
                        $scheduleDate->gt($endDate)
                    ) {
                        continue;
                    }

                    $formattedDate = $scheduleDate->format('Y-m-d');

                    /*
                    |--------------------------------------------------------------------------
                    | OFF
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $shiftValue === 'off' ||
                        $shiftValue === null ||
                        $shiftValue === ''
                    ) {
                        EmployeeSchedule::updateOrCreate(
                            [
                                'employee_id' => $employee->id,
                                'date' => $formattedDate,
                            ],
                            [
                                'shift_id' => null,
                                'status' => 'off',
                            ]
                        );

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Pastikan shift tersedia dan aktif
                    |--------------------------------------------------------------------------
                    */

                    $shift = Shift::query()
                        ->where('id', $shiftValue)
                        ->where('status', 'active')
                        ->first();

                    if (!$shift) {
                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | WORK
                    |--------------------------------------------------------------------------
                    */

                    EmployeeSchedule::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'date' => $formattedDate,
                        ],
                        [
                            'shift_id' => $shift->id,
                            'status' => 'work',
                        ]
                    );
                }
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman jadwal
        |--------------------------------------------------------------------------
        */

       return redirect()
    ->route(
        $this->routePrefix() . '.index',
        [
            'start_date' => $startDate->format('Y-m-d'),
            'department_id' => $request->department_id,
        ]
    )
            ->with(
                'success',
                'Jadwal kerja mingguan berhasil disimpan.'
            );
    }

    /**
     * =========================================================
     * HAPUS JADWAL - ADMIN
     * =========================================================
     */
    public function destroy(EmployeeSchedule $employeeSchedule)
    {
        /*
        |--------------------------------------------------------------------------
        | Simpan tanggal jadwal sebelum dihapus
        |--------------------------------------------------------------------------
        */

        $scheduleDate = $employeeSchedule->date instanceof Carbon
            ? $employeeSchedule->date->copy()
            : Carbon::parse($employeeSchedule->date);

        /*
        |--------------------------------------------------------------------------
        | Tentukan minggu jadwal
        |--------------------------------------------------------------------------
        */

        $startDate = $scheduleDate
            ->copy()
            ->startOfWeek(Carbon::MONDAY);

        /*
        |--------------------------------------------------------------------------
        | Hapus jadwal
        |--------------------------------------------------------------------------
        */

        $employeeSchedule->delete();

        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman jadwal
        |--------------------------------------------------------------------------
        */

        return redirect()
    ->route(
        $this->routePrefix() . '.index',
        [
            'start_date' => $startDate->format('Y-m-d'),
        ]
    )
            ->with(
                'success',
                'Jadwal berhasil dihapus.'
            );
    }

    /**
     * =========================================================
     * JADWAL SAYA - KARYAWAN
     * =========================================================
     */
    public function mySchedule(Request $request)
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | User login
            |--------------------------------------------------------------------------
            */

            $user = auth()->user();

            if (!$user) {
                return redirect()->route('login');
            }

            /*
            |--------------------------------------------------------------------------
            | Cari employee dari user login
            |--------------------------------------------------------------------------
            |
            | Prioritas:
            | 1. employee_id
            | 2. email
            |
            */

            $employee = null;

            if (!empty($user->employee_id)) {

                $employee = Employee::query()
                    ->with([
                        'departmentRelation',
                        'location',
                    ])
                    ->find($user->employee_id);
            }

            /*
            |--------------------------------------------------------------------------
            | Fallback berdasarkan email
            |--------------------------------------------------------------------------
            */

            if (
                !$employee &&
                !empty($user->email)
            ) {

                $employee = Employee::query()
                    ->with([
                        'departmentRelation',
                        'location',
                    ])
                    ->where(
                        'email',
                        $user->email
                    )
                    ->first();
            }

            /*
            |--------------------------------------------------------------------------
            | Employee tidak ditemukan
            |--------------------------------------------------------------------------
            */

            if (!$employee) {

                $startDate = now()
                    ->copy()
                    ->startOfWeek(Carbon::MONDAY);

                $endDate = now()
                    ->copy()
                    ->endOfWeek(Carbon::SUNDAY);

                return view(
                    'employee.schedule',
                    [
                        'employee' => null,

                        'startDate' => $startDate,

                        'endDate' => $endDate,

                        'dates' => collect(),

                        'schedules' => collect(),

                        'todaySchedule' => null,

                        'selectedMonth' => now()
                            ->format('Y-m'),

                        'monthSchedules' => collect(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Minggu yang ditampilkan
            |--------------------------------------------------------------------------
            */

            $startDate = $request->filled('start_date')
                ? Carbon::parse(
                    $request->start_date
                )
                : now();

            $startDate = $startDate
                ->copy()
                ->startOfWeek(Carbon::MONDAY);

            $endDate = $startDate
                ->copy()
                ->endOfWeek(Carbon::SUNDAY);

            /*
            |--------------------------------------------------------------------------
            | Daftar 7 hari
            |--------------------------------------------------------------------------
            */

            $dates = collect();

            for ($i = 0; $i < 7; $i++) {

                $dates->push(
                    $startDate
                        ->copy()
                        ->addDays($i)
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Jadwal minggu ini
            |--------------------------------------------------------------------------
            */

            $schedules = EmployeeSchedule::query()
                ->with('shift')
                ->where(
                    'employee_id',
                    $employee->id
                )
                ->whereBetween(
                    'date',
                    [
                        $startDate->toDateString(),
                        $endDate->toDateString(),
                    ]
                )
                ->get()
                ->keyBy(function ($schedule) {

                    return $schedule->date
                        ->format('Y-m-d');
                });

            /*
            |--------------------------------------------------------------------------
            | Jadwal hari ini
            |--------------------------------------------------------------------------
            */

            $todaySchedule = EmployeeSchedule::query()
                ->with('shift')
                ->where(
                    'employee_id',
                    $employee->id
                )
                ->whereDate(
                    'date',
                    today()
                )
                ->first();

            /*
            |--------------------------------------------------------------------------
            | Riwayat jadwal bulan
            |--------------------------------------------------------------------------
            */

            $selectedMonth = $request->input(
                'month',
                now()->format('Y-m')
            );

            /*
            |--------------------------------------------------------------------------
            | Validasi format bulan
            |--------------------------------------------------------------------------
            */

            try {

                $monthDate = Carbon::createFromFormat(
                    'Y-m',
                    $selectedMonth
                );

                if (
                    $monthDate->format('Y-m')
                    !==
                    $selectedMonth
                ) {
                    throw new \Exception(
                        'Format bulan tidak valid.'
                    );
                }

            } catch (\Throwable $e) {

                $selectedMonth = now()
                    ->format('Y-m');

                $monthDate = Carbon::createFromFormat(
                    'Y-m',
                    $selectedMonth
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Awal dan akhir bulan
            |--------------------------------------------------------------------------
            */

            $monthStart = $monthDate
                ->copy()
                ->startOfMonth()
                ->toDateString();

            $monthEnd = $monthDate
                ->copy()
                ->endOfMonth()
                ->toDateString();

            /*
            |--------------------------------------------------------------------------
            | Jadwal bulan
            |--------------------------------------------------------------------------
            */

            $monthSchedules = EmployeeSchedule::query()
                ->with('shift')
                ->where(
                    'employee_id',
                    $employee->id
                )
                ->whereBetween(
                    'date',
                    [
                        $monthStart,
                        $monthEnd,
                    ]
                )
                ->orderBy('date')
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Kirim ke view
            |--------------------------------------------------------------------------
            */

            return view(
                'employee.schedule',
                compact(
                    'employee',
                    'startDate',
                    'endDate',
                    'dates',
                    'schedules',
                    'todaySchedule',
                    'selectedMonth',
                    'monthSchedules'
                )
            );

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | Logging error
            |--------------------------------------------------------------------------
            */

            Log::error(
                'EMPLOYEE SCHEDULE ERROR',
                [
                    'message' => $e->getMessage(),

                    'file' => $e->getFile(),

                    'line' => $e->getLine(),

                    'user_id' => auth()->id(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Kembali dengan pesan error
            |--------------------------------------------------------------------------
            */

            return back()->with(
                'error',
                'Gagal memuat jadwal: '
                . $e->getMessage()
            );
        }
    }
}
