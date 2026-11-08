<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Notifications\LeaveRequestNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class EmployeeLeaveController extends Controller
{
    /**
     * Dashboard cuti karyawan.
     */
    public function index()
    {
        $employee = $this->findEmployee();

        $year = now()->year;

        /*
        |--------------------------------------------------------------------------
        | Ambil jenis cuti aktif
        |--------------------------------------------------------------------------
        */

        $leaveTypes = LeaveType::query()
            ->where('status', LeaveType::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Ambil saldo cuti tahun berjalan
        |--------------------------------------------------------------------------
        */

        $balances = LeaveBalance::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('year', $year)
            ->orderBy('leave_type_id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Buat saldo otomatis jika jenis cuti aktif belum memiliki balance
        |--------------------------------------------------------------------------
        */

        foreach ($leaveTypes as $leaveType) {

            $exists = $balances->firstWhere(
                'leave_type_id',
                $leaveType->id
            );

            if (!$exists) {

                $balance = LeaveBalance::create([
                    'employee_id'   => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year'          => $year,
                    'quota'         => $leaveType->default_quota,
                    'used'          => 0,
                    'remaining'     => $leaveType->default_quota,
                ]);

                $balances->push(
                    $balance->load('leaveType')
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Pengajuan terbaru
        |--------------------------------------------------------------------------
        */

        $requests = LeaveRequest::with([
            'leaveType',
        ])
            ->where('employee_id', $employee->id)
            ->latest()
            ->paginate(10);

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */

        $totalQuota = $balances->sum('quota');
        $totalUsed = $balances->sum('used');
        $totalRemaining = $balances->sum('remaining');

        $pendingCount = LeaveRequest::where(
            'employee_id',
            $employee->id
        )
            ->where(
                'status',
                LeaveRequest::STATUS_PENDING
            )
            ->count();

        return view('employee.leave.index', compact(
            'employee',
            'leaveTypes',
            'balances',
            'requests',
            'totalQuota',
            'totalUsed',
            'totalRemaining',
            'pendingCount',
            'year'
        ));
    }


    /**
     * Form pengajuan cuti.
     */
    public function create()
    {
        $employee = $this->findEmployee();

        $leaveTypes = LeaveType::query()
            ->where('status', LeaveType::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        return view(
            'employee.leave.create',
            compact(
                'employee',
                'leaveTypes'
            )
        );
    }


    /**
     * Simpan pengajuan cuti.
     */
    public function store(Request $request)
    {
        $employee = $this->findEmployee();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'leave_type_id' => [
                'required',
                'integer',
                'exists:leave_types,id',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ], [
            'leave_type_id.required' =>
                'Jenis cuti wajib dipilih.',

            'leave_type_id.exists' =>
                'Jenis cuti tidak valid.',

            'start_date.required' =>
                'Tanggal mulai wajib diisi.',

            'end_date.required' =>
                'Tanggal selesai wajib diisi.',

            'end_date.after_or_equal' =>
                'Tanggal selesai tidak boleh sebelum tanggal mulai.',

            'reason.required' =>
                'Alasan cuti wajib diisi.',

            'reason.min' =>
                'Alasan cuti minimal 5 karakter.',

            'attachment.mimes' =>
                'Lampiran harus berupa JPG, JPEG, PNG, atau PDF.',

            'attachment.max' =>
                'Ukuran lampiran maksimal 2 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan jenis cuti aktif
        |--------------------------------------------------------------------------
        */

        $leaveType = LeaveType::query()
            ->where(
                'id',
                $validated['leave_type_id']
            )
            ->where(
                'status',
                LeaveType::STATUS_ACTIVE
            )
            ->first();

        if (!$leaveType) {
            throw ValidationException::withMessages([
                'leave_type_id' =>
                    'Jenis cuti yang dipilih tidak aktif.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Hitung jumlah hari
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse(
            $validated['start_date']
        )->startOfDay();

        $endDate = Carbon::parse(
            $validated['end_date']
        )->startOfDay();

        $totalDays = $startDate->diffInDays($endDate) + 1;

        /*
        |--------------------------------------------------------------------------
        | Ambil / buat saldo cuti
        |--------------------------------------------------------------------------
        */

        $balance = LeaveBalance::firstOrCreate(
            [
                'employee_id'   => $employee->id,
                'leave_type_id' => $leaveType->id,
                'year'          => $startDate->year,
            ],
            [
                'quota'     => $leaveType->default_quota,
                'used'      => 0,
                'remaining' => $leaveType->default_quota,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Cek saldo
        |--------------------------------------------------------------------------
        */

        if ($balance->remaining < $totalDays) {
            throw ValidationException::withMessages([
                'start_date' =>
                    "Sisa cuti {$leaveType->name} Anda hanya {$balance->remaining} hari, sedangkan pengajuan membutuhkan {$totalDays} hari.",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Cek pengajuan aktif yang bentrok
        |--------------------------------------------------------------------------
        */

        $hasConflict = LeaveRequest::query()
            ->where(
                'employee_id',
                $employee->id
            )
            ->whereIn('status', [
                LeaveRequest::STATUS_PENDING,
                LeaveRequest::STATUS_APPROVED,
            ])
            ->whereDate(
                'start_date',
                '<=',
                $endDate
            )
            ->whereDate(
                'end_date',
                '>=',
                $startDate
            )
            ->exists();

        if ($hasConflict) {
            throw ValidationException::withMessages([
                'start_date' =>
                    'Tanggal cuti yang dipilih bertabrakan dengan pengajuan cuti lain.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload lampiran
        |--------------------------------------------------------------------------
        */

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request
                ->file('attachment')
                ->store(
                    'leave-attachments',
                    'public'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan pengajuan
        |--------------------------------------------------------------------------
        */

        $leaveRequest = LeaveRequest::create([
            'employee_id'   => $employee->id,
            'leave_type_id' => $leaveType->id,
            'start_date'    => $startDate->toDateString(),
            'end_date'      => $endDate->toDateString(),
            'total_days'    => $totalDays,
            'reason'        => $validated['reason'],
            'attachment'    => $attachmentPath,
            'status'        => LeaveRequest::STATUS_PENDING,
        ]);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI KE ADMIN & HR
        |--------------------------------------------------------------------------
        |
        | Setelah pengajuan berhasil disimpan,
        | kirim notifikasi ke seluruh user dengan role:
        |
        | - admin
        | - hr
        |
        */

        $leaveRequest->load([
            'employee',
            'leaveType',
        ]);

        $approvers = User::query()
            ->whereIn('role', [
                'admin',
                'hr',
                'owner',
            ])
            ->get();

        foreach ($approvers as $approver) {

            $approver->notify(
                new LeaveRequestNotification(
                    $leaveRequest,
                    'submitted'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE HALAMAN CUTI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('employee.leave.index')
            ->with(
                'success',
                'Pengajuan cuti berhasil dikirim dan menunggu persetujuan.'
            );
    }


    /**
     * Detail pengajuan cuti.
     */
    public function show(LeaveRequest $leaveRequest)
    {
        $employee = $this->findEmployee();

        /*
        |--------------------------------------------------------------------------
        | Keamanan:
        | Karyawan hanya boleh melihat pengajuan miliknya sendiri.
        |--------------------------------------------------------------------------
        */

        if (
            $leaveRequest->employee_id !== $employee->id
        ) {
            abort(403);
        }

        $leaveRequest->load([
            'leaveType',
            'employee',
            'approvedBy',
        ]);

        return view(
            'employee.leave.show',
            compact(
                'employee',
                'leaveRequest'
            )
        );
    }


    /**
     * Batalkan pengajuan yang masih pending.
     */
    public function cancel(
        LeaveRequest $leaveRequest
    ) {
        $employee = $this->findEmployee();

        /*
        |--------------------------------------------------------------------------
        | Keamanan:
        | Karyawan hanya boleh membatalkan pengajuan miliknya sendiri.
        |--------------------------------------------------------------------------
        */

        if (
            $leaveRequest->employee_id !== $employee->id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Hanya pending yang boleh dibatalkan
        |--------------------------------------------------------------------------
        */

        if (
            $leaveRequest->status !== LeaveRequest::STATUS_PENDING
        ) {
            return back()->with(
                'error',
                'Pengajuan yang sudah diproses tidak dapat dibatalkan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Batalkan pengajuan
        |--------------------------------------------------------------------------
        */

        $leaveRequest->update([
            'status' => LeaveRequest::STATUS_CANCELLED,
        ]);

        return redirect()
            ->route('employee.leave.index')
            ->with(
                'success',
                'Pengajuan cuti berhasil dibatalkan.'
            );
    }


    /**
     * Cari employee berdasarkan user login.
     */
    private function findEmployee(): Employee
    {
        $user = Auth::user();

        $employee = null;

        /*
        |--------------------------------------------------------------------------
        | Prioritas 1: users.employee_id
        |--------------------------------------------------------------------------
        */

        if (!empty($user->employee_id)) {

            $employee = Employee::find(
                $user->employee_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prioritas 2: email
        |--------------------------------------------------------------------------
        */

        if (
            !$employee &&
            !empty($user->email)
        ) {

            $employee = Employee::where(
                'email',
                $user->email
            )->first();
        }

        /*
        |--------------------------------------------------------------------------
        | Employee tidak ditemukan
        |--------------------------------------------------------------------------
        */

        if (!$employee) {
            abort(
                404,
                'Data karyawan tidak ditemukan.'
            );
        }

        return $employee;
    }
}
