<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShiftController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan role/context URL.
     *
     * Admin:
     * admin.shifts.*
     *
     * HR:
     * hr.shifts.*
     */
    private function routePrefix(): string
    {
        return request()->routeIs('hr.shifts.*')
            ? 'hr.shifts'
            : 'admin.shifts';
    }

    /**
     * Menampilkan daftar shift.
     */
    public function index(Request $request)
    {
        $query = Shift::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        /*
        |--------------------------------------------------------------------------
        | Data Shift
        |--------------------------------------------------------------------------
        */
        $shifts = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Route Prefix
        |--------------------------------------------------------------------------
        */
        $routePrefix = $this->routePrefix();

        return view('shifts.index', compact(
            'shifts',
            'routePrefix'
        ));
    }

    /**
     * Form tambah shift.
     */
    public function create()
    {
        $routePrefix = $this->routePrefix();

        return view('shifts.form', [
            'shift' => new Shift(),
            'title' => 'Tambah Shift',
            'description' => 'Buat konfigurasi shift kerja baru.',
            'routePrefix' => $routePrefix,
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
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Shift berhasil ditambahkan.'
            );
    }

    /**
     * Form edit shift.
     */
    public function edit(Shift $shift)
    {
        $routePrefix = $this->routePrefix();

        return view('shifts.form', [
            'shift' => $shift,
            'title' => 'Edit Shift',
            'description' => 'Perbarui konfigurasi shift kerja.',
            'routePrefix' => $routePrefix,
        ]);
    }

    /**
     * Update shift.
     */
    public function update(
        Request $request,
        Shift $shift
    ) {
        $validated = $this->validateShift(
            $request,
            $shift
        );

        $shift->update($validated);

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Shift berhasil diperbarui.'
            );
    }

    /**
     * Hapus shift.
     */
    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Shift berhasil dihapus.'
            );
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

        $message = $shift->status === 'active'
            ? 'Shift berhasil diaktifkan.'
            : 'Shift berhasil dinonaktifkan.';

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                $message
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
            /*
            |--------------------------------------------------------------------------
            | Kode Shift
            |--------------------------------------------------------------------------
            */
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('shifts', 'code')
                    ->ignore($shift?->id),
            ],

            /*
            |--------------------------------------------------------------------------
            | Nama Shift
            |--------------------------------------------------------------------------
            */
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Jam Mulai
            |--------------------------------------------------------------------------
            */
            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            /*
            |--------------------------------------------------------------------------
            | Jam Selesai
            |--------------------------------------------------------------------------
            */
            'end_time' => [
                'required',
                'date_format:H:i',
            ],

            /*
            |--------------------------------------------------------------------------
            | Istirahat
            |--------------------------------------------------------------------------
            */
            'break_start' => [
                'nullable',
                'date_format:H:i',
            ],

            'break_end' => [
                'nullable',
                'date_format:H:i',
            ],

            /*
            |--------------------------------------------------------------------------
            | Toleransi Keterlambatan
            |--------------------------------------------------------------------------
            */
            'late_tolerance' => [
                'required',
                'integer',
                'min:0',
                'max:180',
            ],

            /*
            |--------------------------------------------------------------------------
            | Shift Lewat Tengah Malam
            |--------------------------------------------------------------------------
            */
            'is_overnight' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Deskripsi
            |--------------------------------------------------------------------------
            */
            'description' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);
    }
}
