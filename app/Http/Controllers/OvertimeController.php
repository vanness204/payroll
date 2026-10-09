<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use Carbon\Carbon;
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
     * FORM EDIT LEMBUR
     * =========================================================
     */
    public function edit(Overtime $overtime)
    {
        if ($overtime->status !== Overtime::STATUS_PENDING) {
            return redirect()
                ->route($this->overtimeRoutePrefix() . '.show', $overtime)
                ->with('error', 'Hanya lembur berstatus pending yang dapat diedit.');
        }

        $overtime->load([
            'employee',
            'attendance.shift',
        ]);

        if (!$overtime->attendance) {
            return redirect()
                ->route($this->overtimeRoutePrefix() . '.show', $overtime)
                ->with('error', 'Data absensi yang terhubung dengan lembur tidak ditemukan.');
        }

        return view('admin.overtime.edit', compact('overtime'));
    }

    /**
     * =========================================================
     * SIMPAN KOREKSI ABSENSI DAN HITUNG ULANG LEMBUR
     * =========================================================
     */
    public function update(Request $request, Overtime $overtime)
    {
        $validated = $request->validate(
            [
                'check_in' => ['required', 'date'],
                'check_out' => ['required', 'date', 'after:check_in'],
                'correction_reason' => ['required', 'string', 'max:1000'],
            ],
            [
                'check_in.required' => 'Jam masuk wajib diisi.',
                'check_in.date' => 'Format jam masuk tidak valid.',
                'check_out.required' => 'Jam keluar wajib diisi.',
                'check_out.date' => 'Format jam keluar tidak valid.',
                'check_out.after' => 'Jam keluar harus sesudah jam masuk.',
                'correction_reason.required' => 'Alasan koreksi wajib diisi.',
                'correction_reason.max' => 'Alasan koreksi maksimal 1000 karakter.',
            ]
        );

        try {
            DB::transaction(function () use ($overtime, $validated) {
                $lockedOvertime = Overtime::query()
                    ->lockForUpdate()
                    ->findOrFail($overtime->id);

                if ($lockedOvertime->status !== Overtime::STATUS_PENDING) {
                    throw new \RuntimeException(
                        'Lembur sudah diproses dan tidak dapat dikoreksi.'
                    );
                }

                $attendance = Attendance::query()
                    ->lockForUpdate()
                    ->findOrFail($lockedOvertime->attendance_id);

                $attendance->load('shift');

                if ((int) $attendance->employee_id !== (int) $lockedOvertime->employee_id) {
                    throw new \RuntimeException(
                        'Data karyawan pada lembur tidak cocok dengan data absensi.'
                    );
                }

                if (!$attendance->attendance_date) {
                    throw new \RuntimeException(
                        'Tanggal absensi tidak tersedia.'
                    );
                }

                $checkIn = Carbon::parse($validated['check_in']);
                $checkOut = Carbon::parse($validated['check_out']);

                $attendanceDate = Carbon::parse(
                    $attendance->attendance_date
                )->format('Y-m-d');

                /*
                 * Untuk saat ini, koreksi hanya mendukung absensi
                 * masuk dan keluar pada tanggal yang sama.
                 */
                if (
                    $checkIn->format('Y-m-d') !== $attendanceDate ||
                    $checkOut->format('Y-m-d') !== $attendanceDate
                ) {
                    throw new \RuntimeException(
                        'Tanggal jam masuk dan keluar harus sama dengan tanggal absensi. Koreksi shift lintas tengah malam belum didukung.'
                    );
                }

                /*
                 * Ambil jadwal selesai dari data absensi.
                 * Jika tidak tersedia, gunakan jadwal shift.
                 */
                $scheduledEndValue = $attendance->scheduled_end
                    ?? $attendance->shift?->end_time;

                if (!$scheduledEndValue) {
                    throw new \RuntimeException(
                        'Jadwal selesai tidak ditemukan. Lengkapi jadwal absensi sebelum mengoreksi lembur.'
                    );
                }

                $scheduledStartValue = $attendance->scheduled_start
                    ?? $attendance->shift?->start_time;

                if ($scheduledStartValue) {
                    $startTime = Carbon::parse($scheduledStartValue)->format('H:i:s');
                    $endTime = Carbon::parse($scheduledEndValue)->format('H:i:s');

                    if ($endTime < $startTime) {
                        throw new \RuntimeException(
                            'Shift melewati tengah malam. Koreksi otomatis untuk shift ini belum didukung.'
                        );
                    }
                }

                $scheduledEnd = Carbon::parse(
                    $attendanceDate . ' ' .
                    Carbon::parse($scheduledEndValue)->format('H:i:s')
                );

               
/*
 * Hitung durasi kerja aktual.
 * Catatan: waktu istirahat belum dikurangi di bagian ini.
 */
$workMinutes = max(
    0,
    (int) $checkIn->diffInMinutes($checkOut)
);

/*
 * Hitung durasi jadwal kerja.
 */
$scheduledStart = null;

if ($scheduledStartValue) {
    $scheduledStart = Carbon::parse(
        $attendanceDate . ' ' .
        Carbon::parse($scheduledStartValue)->format('H:i:s')
    );
}

if (!$scheduledStart) {
    throw new \RuntimeException(
        'Jadwal mulai tidak ditemukan. Lengkapi jadwal sebelum mengoreksi lembur.'
    );
}

$scheduledMinutes = max(
    0,
    (int) $scheduledStart->diffInMinutes($scheduledEnd)
);

/*
 * Lembur = durasi kerja aktual - durasi jadwal.
 * Contoh: 490 menit - 420 menit = 70 menit.
 */
$overtimeMinutes = max(
    0,
    $workMinutes - $scheduledMinutes
);
                /*
                 * Perbarui absensi.
                 */
                $attendance->check_in = $checkIn;
                $attendance->check_out = $checkOut;
                $attendance->work_minutes = max(0, $workMinutes);
                $attendance->overtime_minutes = max(0, $overtimeMinutes);

                /*
                 * Koreksi membatalkan nilai persetujuan sebelumnya.
                 */
                $attendance->approved_overtime_minutes = 0;
                $attendance->save();

                /*
                 * Sinkronkan data lembur.
                 * Status tetap pending agar perlu diperiksa kembali.
                 */
                $lockedOvertime->actual_minutes = max(0, $overtimeMinutes);
                $lockedOvertime->approved_minutes = 0;
                $lockedOvertime->status = Overtime::STATUS_PENDING;
                $lockedOvertime->approved_by = null;
                $lockedOvertime->approved_at = null;
                $lockedOvertime->correction_reason = $validated['correction_reason'];
                $lockedOvertime->save();
            });

            return redirect()
                ->route($this->overtimeRoutePrefix() . '.show', $overtime)
                ->with(
                    'success',
                    'Jam absensi berhasil dikoreksi. Durasi lembur sudah dihitung ulang dan menunggu persetujuan kembali.'
                );

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            Log::error('OVERTIME UPDATE ERROR', [
                'overtime_id' => $overtime->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal mengoreksi absensi. Periksa log Laravel untuk detail kesalahan.');
        }
    }

    /**
     * =========================================================
     * PREFIX ROUTE SESUAI ROLE
     * =========================================================
     */
    private function overtimeRoutePrefix(): string
    {
        $role = auth()->user()->role ?? '';

        if ($role === 'manager') {
            return 'manager.overtime';
        }

        if ($role === 'hr') {
            return 'hr.overtime';
        }

        return 'admin.overtime';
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
