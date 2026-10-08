<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveTypeController extends Controller
{
    /**
     * Daftar jenis cuti.
     */
    public function index()
    {
        $leaveTypes = LeaveType::query()
            ->orderBy('status', 'desc')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.leave-types.index', compact('leaveTypes'));
    }

    /**
     * Form tambah jenis cuti.
     */
    public function create()
    {
        return view('admin.leave-types.create');
    }

    /**
     * Simpan jenis cuti baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:leave_types,code',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'default_quota' => [
                'required',
                'integer',
                'min:0',
            ],
            'is_paid' => [
                'required',
                'boolean',
            ],
            'status' => [
                'required',
                Rule::in([
                    LeaveType::STATUS_ACTIVE,
                    LeaveType::STATUS_INACTIVE,
                ]),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        LeaveType::create($validated);

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with('success', 'Jenis cuti berhasil ditambahkan.');
    }

    /**
     * Form edit jenis cuti.
     */
    public function edit(LeaveType $leaveType)
    {
        return view(
            'admin.leave-types.edit',
            compact('leaveType')
        );
    }

    /**
     * Update jenis cuti.
     */
    public function update(
        Request $request,
        LeaveType $leaveType
    ) {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('leave_types', 'code')
                    ->ignore($leaveType->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'default_quota' => [
                'required',
                'integer',
                'min:0',
            ],
            'is_paid' => [
                'required',
                'boolean',
            ],
            'status' => [
                'required',
                Rule::in([
                    LeaveType::STATUS_ACTIVE,
                    LeaveType::STATUS_INACTIVE,
                ]),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        $leaveType->update($validated);

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with('success', 'Jenis cuti berhasil diperbarui.');
    }

    /**
     * Aktif / nonaktifkan jenis cuti.
     */
    public function toggleStatus(LeaveType $leaveType)
    {
        $leaveType->update([
            'status' => $leaveType->isActive()
                ? LeaveType::STATUS_INACTIVE
                : LeaveType::STATUS_ACTIVE,
        ]);

        return back()->with(
            'success',
            'Status jenis cuti berhasil diperbarui.'
        );
    }

    /**
     * Hapus jenis cuti.
     *
     * Tidak boleh menghapus jika sudah digunakan
     * oleh saldo atau pengajuan cuti.
     */
    public function destroy(LeaveType $leaveType)
    {
        if (
            $leaveType->balances()->exists() ||
            $leaveType->requests()->exists()
        ) {
            return back()->with(
                'error',
                'Jenis cuti tidak dapat dihapus karena sudah digunakan oleh data cuti. Silakan nonaktifkan saja.'
            );
        }

        $leaveType->delete();

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with('success', 'Jenis cuti berhasil dihapus.');
    }

    /**
     * Tentukan prefix route berdasarkan role.
     */
    private function routePrefix(): string
    {
        $role = auth()->user()->role ?? null;

        return $role === 'hr'
            ? 'hr.leave-types'
            : 'admin.leave-types';
    }
}
