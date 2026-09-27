<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Notifications\LeaveRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminLeaveController extends Controller
{
    /**
     * Daftar pengajuan cuti
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');
        $search = $request->input('search');

        /*
        |--------------------------------------------------------------------------
        | DATA PENGAJUAN CUTI
        |--------------------------------------------------------------------------
        */

        $requests = LeaveRequest::with([
            'employee.departmentRelation',
            'leaveType',
            'approvedBy',
        ])
            ->when(
                $status && $status !== 'all',
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->when(
                $search,
                function ($query) use ($search) {
                    $query->whereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery->where(function ($q) use ($search) {
                            $q->where('name', 'like', '%' . $search . '%')
                                ->orWhere('nik', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                    });
                }
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | JUMLAH DATA BERDASARKAN STATUS
        |--------------------------------------------------------------------------
        */

        $counts = [
            'all' => LeaveRequest::count(),

            'pending' => LeaveRequest::where(
                'status',
                LeaveRequest::STATUS_PENDING
            )->count(),

            'approved' => LeaveRequest::where(
                'status',
                LeaveRequest::STATUS_APPROVED
            )->count(),

            'rejected' => LeaveRequest::where(
                'status',
                LeaveRequest::STATUS_REJECTED
            )->count(),

            'cancelled' => LeaveRequest::where(
                'status',
                LeaveRequest::STATUS_CANCELLED
            )->count(),
        ];

        return view(
            'admin.leave.index',
            compact(
                'requests',
                'counts',
                'status',
                'search'
            )
        );
    }

    /**
     * Detail pengajuan cuti
     */
    public function show(LeaveRequest $leaveRequest)
    {
        /*
        |--------------------------------------------------------------------------
        | LOAD RELATION
        |--------------------------------------------------------------------------
        */

        $leaveRequest->load([
            'employee.departmentRelation',
            'employee.location',
            'leaveType',
            'approvedBy',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SALDO CUTI
        |--------------------------------------------------------------------------
        */

        $balance = LeaveBalance::where(
            'employee_id',
            $leaveRequest->employee_id
        )
            ->where(
                'leave_type_id',
                $leaveRequest->leave_type_id
            )
            ->where(
                'year',
                $leaveRequest->start_date->year
            )
            ->first();

        /*
        |--------------------------------------------------------------------------
        | INFORMASI SALDO
        |--------------------------------------------------------------------------
        */

        $balanceBefore = null;
        $balanceAfter = null;

        if ($balance) {

            /*
             * Pending / rejected / cancelled:
             * saldo belum dipotong.
             */
            if (
                $leaveRequest->status === LeaveRequest::STATUS_PENDING ||
                $leaveRequest->status === LeaveRequest::STATUS_REJECTED ||
                $leaveRequest->status === LeaveRequest::STATUS_CANCELLED
            ) {
                $balanceBefore = $balance->remaining;
                $balanceAfter = $balance->remaining;
            }

            /*
             * Approved:
             * saldo sudah dipotong.
             */
            elseif (
                $leaveRequest->status === LeaveRequest::STATUS_APPROVED
            ) {
                $balanceAfter = $balance->remaining;

                $balanceBefore = min(
                    $balance->quota,
                    $balance->remaining + $leaveRequest->total_days
                );
            }
        }

        return view(
            'admin.leave.show',
            compact(
                'leaveRequest',
                'balance',
                'balanceBefore',
                'balanceAfter'
            )
        );
    }

    /**
     * Setujui pengajuan cuti
     */
    public function approve(LeaveRequest $leaveRequest)
    {
        /*
        |--------------------------------------------------------------------------
        | HANYA PENDING YANG BOLEH DISETUJUI
        |--------------------------------------------------------------------------
        */

        if (
            $leaveRequest->status !== LeaveRequest::STATUS_PENDING
        ) {
            return back()->with(
                'error',
                'Pengajuan cuti ini sudah diproses sebelumnya.'
            );
        }

        try {

            DB::transaction(function () use ($leaveRequest) {

                /*
                |--------------------------------------------------------------------------
                | LOCK REQUEST
                |--------------------------------------------------------------------------
                */

                $requestData = LeaveRequest::whereKey(
                    $leaveRequest->id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $requestData->status !== LeaveRequest::STATUS_PENDING
                ) {
                    throw new \RuntimeException(
                        'Pengajuan cuti sudah diproses oleh pengguna lain.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL SALDO CUTI
                |--------------------------------------------------------------------------
                */

                $balance = LeaveBalance::where(
                    'employee_id',
                    $requestData->employee_id
                )
                    ->where(
                        'leave_type_id',
                        $requestData->leave_type_id
                    )
                    ->where(
                        'year',
                        $requestData->start_date->year
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$balance) {
                    throw new \RuntimeException(
                        'Saldo cuti karyawan tidak ditemukan.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | CEK SALDO
                |--------------------------------------------------------------------------
                */

                if (
                    $balance->remaining < $requestData->total_days
                ) {
                    throw new \RuntimeException(
                        'Sisa cuti tidak mencukupi untuk pengajuan ini.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | CEK BENTROK CUTI
                |--------------------------------------------------------------------------
                */

                $overlap = LeaveRequest::where(
                    'employee_id',
                    $requestData->employee_id
                )
                    ->where(
                        'id',
                        '!=',
                        $requestData->id
                    )
                    ->whereIn('status', [
                        LeaveRequest::STATUS_PENDING,
                        LeaveRequest::STATUS_APPROVED,
                    ])
                    ->where(function ($query) use ($requestData) {

                        $query
                            ->whereBetween('start_date', [
                                $requestData->start_date,
                                $requestData->end_date,
                            ])
                            ->orWhereBetween('end_date', [
                                $requestData->start_date,
                                $requestData->end_date,
                            ])
                            ->orWhere(function ($q) use ($requestData) {

                                $q->where(
                                    'start_date',
                                    '<=',
                                    $requestData->start_date
                                )
                                    ->where(
                                        'end_date',
                                        '>=',
                                        $requestData->end_date
                                    );
                            });
                    })
                    ->exists();

                if ($overlap) {
                    throw new \RuntimeException(
                        'Pengajuan cuti bertabrakan dengan pengajuan cuti lain pada periode tersebut.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | POTONG SALDO CUTI
                |--------------------------------------------------------------------------
                */

                $balance->used += $requestData->total_days;

                $balance->remaining = max(
                    0,
                    $balance->quota - $balance->used
                );

                $balance->save();

                /*
                |--------------------------------------------------------------------------
                | APPROVE
                |--------------------------------------------------------------------------
                */

                $requestData->update([
                    'status' => LeaveRequest::STATUS_APPROVED,
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'rejected_reason' => null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | SIMPAN ID UNTUK NOTIFIKASI
                |--------------------------------------------------------------------------
                */

                $leaveRequest->id = $requestData->id;
            });

            /*
            |--------------------------------------------------------------------------
            | NOTIFIKASI KE EMPLOYEE
            |--------------------------------------------------------------------------
            */

            $employeeUser = User::where(
                'employee_id',
                $leaveRequest->employee_id
            )->first();

            if ($employeeUser) {
                $leaveRequest->load([
                    'employee',
                    'leaveType',
                ]);

                $employeeUser->notify(
                    new LeaveRequestNotification(
                        $leaveRequest,
                        'approved'
                    )
                );
            }

            return redirect()
                ->route(
                    'admin.leave.show',
                    $leaveRequest
                )
                ->with(
                    'success',
                    'Pengajuan cuti berhasil disetujui.'
                );

        } catch (\Throwable $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    /**
     * Tolak pengajuan cuti
     */
    public function reject(
        Request $request,
        LeaveRequest $leaveRequest
    ) {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI ALASAN PENOLAKAN
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'rejected_reason' => [
                'required',
                'string',
                'min:3',
                'max:1000',
            ],
        ], [
            'rejected_reason.required' =>
                'Alasan penolakan wajib diisi.',

            'rejected_reason.min' =>
                'Alasan penolakan minimal 3 karakter.',

            'rejected_reason.max' =>
                'Alasan penolakan maksimal 1000 karakter.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | HANYA PENDING YANG BOLEH DITOLAK
        |--------------------------------------------------------------------------
        */

        if (
            $leaveRequest->status !== LeaveRequest::STATUS_PENDING
        ) {
            return back()->with(
                'error',
                'Pengajuan cuti ini sudah diproses sebelumnya.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REJECT
        |--------------------------------------------------------------------------
        */

        $leaveRequest->update([
            'status' => LeaveRequest::STATUS_REJECTED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejected_reason' => $request->rejected_reason,
        ]);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI KE EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $employeeUser = User::where(
            'employee_id',
            $leaveRequest->employee_id
        )->first();

        if ($employeeUser) {
            $leaveRequest->load([
                'employee',
                'leaveType',
            ]);

            $employeeUser->notify(
                new LeaveRequestNotification(
                    $leaveRequest,
                    'rejected'
                )
            );
        }

        return redirect()
            ->route(
                'admin.leave.show',
                $leaveRequest
            )
            ->with(
                'success',
                'Pengajuan cuti berhasil ditolak.'
            );
    }
}
