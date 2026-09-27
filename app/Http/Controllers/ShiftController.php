<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShiftController extends Controller
{
    /**
     * Menampilkan daftar shift.
     */
    public function index(Request $request)
    {
        $query = Shift::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shifts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('shifts.index', compact('shifts'));
    }

    /**
     * Form tambah shift.
     */
    public function create()
    {
        return view('shifts.form', [
            'shift' => new Shift(),
            'title' => 'Tambah Shift',
            'description' => 'Buat konfigurasi shift kerja baru.',
        ]);
    }

    /**
     * Simpan shift baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateShift($request);

        Shift::create($validated);

        return redirect()
            ->route('admin.shifts.index')
            ->with('success', 'Shift berhasil ditambahkan.');
    }

    /**
     * Form edit shift.
     */
    public function edit(Shift $shift)
    {
        return view('shifts.form', [
            'shift' => $shift,
            'title' => 'Edit Shift',
            'description' => 'Perbarui konfigurasi shift kerja.',
        ]);
    }

    /**
     * Update shift.
     */
    public function update(Request $request, Shift $shift)
    {
        $validated = $this->validateShift($request, $shift);

        $shift->update($validated);

        return redirect()
            ->route('admin.shifts.index')
            ->with('success', 'Shift berhasil diperbarui.');
    }

    /**
     * Hapus shift.
     */
    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()
            ->route('admin.shifts.index')
            ->with('success', 'Shift berhasil dihapus.');
    }

    /**
     * Mengubah status aktif/nonaktif.
     */
    public function toggleStatus(Shift $shift)
    {
        $shift->update([
            'status' => $shift->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return redirect()
            ->route('shifts.index')
            ->with(
                'success',
                $shift->status === 'active'
                    ? 'Shift berhasil diaktifkan.'
                    : 'Shift berhasil dinonaktifkan.'
            );
    }

    /**
     * Validasi data shift.
     */
    private function validateShift(
        Request $request,
        ?Shift $shift = null
    ): array {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('shifts', 'code')
                    ->ignore($shift?->id),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
            ],

            'break_start' => [
                'nullable',
                'date_format:H:i',
            ],

            'break_end' => [
                'nullable',
                'date_format:H:i',
            ],

            'late_tolerance' => [
                'required',
                'integer',
                'min:0',
                'max:180',
            ],

            'is_overnight' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);
    }
}
