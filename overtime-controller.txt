<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Overtime;
use App\Notifications\OvertimeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OvertimeController extends Controller
{
    /**
     * =========================================================
     * DAFTAR LEMBUR
     * =========================================================
     */
    public function index(Request $request)
    {
        try {
            $startDate = $request->input(
                'start_date',
                now()->startOfMonth()->format('Y-m-d')
            );

            $endDate = $request->input(
                'end_date',
                now()->endOfMonth()->format('Y-m-d')
            );

            $departmentId = $request->input('department_id');
            $employeeId = $request->input('employee_id');
            $status = $request->input('status');

            $overtimes = Overtime::with([
                'employee.departmentRelation',
                'attendance.shift',
                'attendance.employeeSchedule',
                'attendance.location',
                'approver',
            ])
                ->whereBetween(
                    'overtime_date',
                    [
                        $startDate,
                        $endDate,
                    ]
                )

                // =====================================================
                // FILTER DEPARTEMEN
                // =====================================================
                ->when(
                    $departmentId,
                    function ($query) use ($departmentId) {
                        $query->whereHas(
                            'employee',
                            function ($q) use ($departmentId) {
                                $q->where(
                                    'department_id',
                                    $departmentId
                                );
                            }
                        );
                    }
                )

                // =====================================================
                // FILTER KARYAWAN
                // =====================================================
                ->when(
                    $employeeId,
                    function ($query) use ($employeeId) {
                        $query->where(
                            'employee_id',
                            $employeeId
                        );
                    }
                )

                // =====================================================
                // FILTER STATUS
                // =====================================================
                ->when(
                    $status,
                    function ($query) use ($status) {
                        $query->where(
                            'status',
                            $status
                        );
                    }
                )

                ->orderByDesc('overtime_date')
                ->orderByDesc('id')
                ->get();

            $departments = Department::query()
                ->orderBy('name')
                ->get();

            $employees = Employee::query()
                ->orderBy('name')
                ->get();

            return view(
                'admin.overtime.index',
                compact(
                    'overtimes',
                    'departments',
                    'employees',
                    'startDate',
                    'endDate',
                    'departmentId',
                    'employeeId',
                    'status'
                )
            );

        } catch (\Throwable $e) {

            Log::error(
                'OVERTIME INDEX ERROR',
                [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat daftar lembur.'
            );
        }
    }


    /**
     * =========================================================
     * DETAIL LEMBUR
     * =========================================================
     */
    public function show(Overtime $overtime)
    {
        $overtime->load([
            'employee.departmentRelation',
            'attendance.shift',
            'attendance.employeeSchedule',
            'attendance.location',
            'approver',
        ]);

        return view(
            'admin.overtime.show',
            compact('overtime')
        );
    }


    /**
     * =========================================================
     * APPROVE LEMBUR
     * =========================================================
     *
     * Ketika admin menyetujui lembur:
     *
     * actual_minutes
     *      ↓
     * approved_minutes
     *
     * Kemudian:
     *
     * attendances.approved_overtime_minutes
     *      =
     * overtime.approved_minutes
     *
     * actual_minutes TIDAK DIUBAH.
     *
     * Setelah berhasil:
     * karyawan mendapatkan notifikasi.
     */
    public function approve(Overtime $overtime)
    {
        try {

            DB::transaction(
                function () use ($overtime) {

                    /*
                     * =================================================
                     * LOCK DATA LEMBUR
                     * =================================================
                     */
                    $overtime = Overtime::query()
                        ->lockForUpdate()
                        ->with([
                            'attendance',
                            'employee.user',
                        ])
                        ->findOrFail($overtime->id);

                    /*
                     * =================================================
                     * CEK STATUS
                     * =================================================
                     *
                     * Hanya lembur pending yang boleh diproses.
                     */
                    if (
                        $overtime->status
                        !==
                        Overtime::STATUS_PENDING
                    ) {
                        throw new \RuntimeException(
                            'Data lembur ini sudah diproses.'
                        );
                    }

                    /*
                     * =================================================
                     * HITUNG MENIT YANG DISETUJUI
                     * =================================================
                     *
                     * Default:
                     * seluruh actual overtime disetujui.
                     *
                     * Contoh:
                     *
                     * actual_minutes = 180
                     * approved_minutes = 180
                     */
                    $approvedMinutes = max(
                        0,
                        (int) $overtime->actual_minutes
                    );

                    /*
                     * =================================================
                     * SIMPAN APPROVAL
                     * =================================================
                     */
                    $overtime->approved_minutes =
                        $approvedMinutes;

                    $overtime->status =
                        Overtime::STATUS_APPROVED;

                    $overtime->approved_by =
                        auth()->id();

                    $overtime->approved_at =
                        now();

                    $overtime->save();

                    /*
                     * =================================================
                     * SINKRONISASI KE ATTENDANCE
                     * =================================================
                     */
                    if ($overtime->attendance) {

                        $overtime->attendance->update([
                            'approved_overtime_minutes' =>
                                $approvedMinutes,
                        ]);
                    }

                    /*
                     * =================================================
                     * NOTIFIKASI KARYAWAN
                     * =================================================
                     *
                     * Employee -> User
                     *
                     * Notifikasi dikirim ke akun login karyawan
                     * yang memiliki employee_id tersebut.
                     */
                    $employeeUser =
                        $overtime->employee?->user;

                    if ($employeeUser) {

                        $employeeUser->notify(
                            new OvertimeNotification(
                                $overtime,
                                'approved'
                            )
                        );
                    }
                }
            );

            return back()->with(
                'success',
                'Lembur berhasil disetujui.'
            );

        } catch (\RuntimeException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (\Throwable $e) {

            Log::error(
                'OVERTIME APPROVE ERROR',
                [
                    'overtime_id' =>
                        $overtime->id,

                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal menyetujui lembur.'
            );
        }
    }


    /**
     * =========================================================
     * REJECT LEMBUR
     * =========================================================
     *
     * Ketika lembur ditolak:
     *
     * actual_minutes
     *      tetap disimpan
     *
     * approved_minutes
     *      = 0
     *
     * status
     *      = rejected
     *
     * correction_reason
     *      = alasan admin
     *
     * Setelah berhasil:
     * karyawan mendapatkan notifikasi.
     */
    public function reject(
        Request $request,
        Overtime $overtime
    ) {

        /*
         * =========================================================
         * VALIDASI ALASAN PENOLAKAN
         * =========================================================
         */
        $validated = $request->validate(
            [
                'correction_reason' => [
                    'required',
                    'string',
                    'max:1000',
                ],
            ],
            [
                'correction_reason.required' =>
                    'Alasan penolakan wajib diisi.',
            ]
        );

        try {

            DB::transaction(
                function () use (
                    $overtime,
                    $validated
                ) {

                    /*
                     * =================================================
                     * LOCK DATA LEMBUR
                     * =================================================
                     */
                    $overtime = Overtime::query()
                        ->lockForUpdate()
                        ->with([
                            'attendance',
                            'employee.user',
                        ])
                        ->findOrFail($overtime->id);

                    /*
                     * =================================================
                     * CEK STATUS
                     * =================================================
                     *
                     * Hanya lembur pending yang boleh ditolak.
                     */
                    if (
                        $overtime->status
                        !==
                        Overtime::STATUS_PENDING
                    ) {
                        throw new \RuntimeException(
                            'Data lembur ini sudah diproses.'
                        );
                    }

                    /*
                     * =================================================
                     * SIMPAN HASIL PENOLAKAN
                     * =================================================
                     *
                     * Actual overtime tetap dipertahankan
                     * sebagai histori.
                     */
                    $overtime->approved_minutes = 0;

                    $overtime->status =
                        Overtime::STATUS_REJECTED;

                    $overtime->approved_by =
                        auth()->id();

                    $overtime->approved_at =
                        now();

                    $overtime->correction_reason =
                        $validated['correction_reason'];

                    $overtime->save();

                    /*
                     * =================================================
                     * SINKRONISASI KE ATTENDANCE
                     * =================================================
                     *
                     * Karena lembur ditolak:
                     *
                     * approved_overtime_minutes = 0
                     */
                    if ($overtime->attendance) {

                        $overtime->attendance->update([
                            'approved_overtime_minutes' => 0,
                        ]);
                    }

                    /*
                     * =================================================
                     * NOTIFIKASI KARYAWAN
                     * =================================================
                     */
                    $employeeUser =
                        $overtime->employee?->user;

                    if ($employeeUser) {

                        $employeeUser->notify(
                            new OvertimeNotification(
                                $overtime,
                                'rejected'
                            )
                        );
                    }
                }
            );

            return back()->with(
                'success',
                'Lembur berhasil ditolak.'
            );

        } catch (\RuntimeException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (\Throwable $e) {

            Log::error(
                'OVERTIME REJECT ERROR',
                [
                    'overtime_id' =>
                        $overtime->id,

                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal menolak lembur.'
            );
        }
    }
}
