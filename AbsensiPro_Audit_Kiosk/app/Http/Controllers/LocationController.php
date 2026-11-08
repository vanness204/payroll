<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    /**
     * Daftar lokasi.
     */
    public function index()
    {
        $locations = Location::query()
            ->withCount('employees')
            ->with('employees')
            ->orderBy('name')
            ->get();

        return view(
            'admin.locations.index',
            compact('locations')
        );
    }

    /**
     * Form tambah lokasi.
     */
    public function create()
    {
        $employees = Employee::query()
            ->orderBy('name')
            ->get();

        return view(
            'admin.locations.create',
            compact('employees')
        );
    }

    /**
     * Simpan lokasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'radius' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'employee_ids' => [
                'nullable',
                'array',
            ],

            'employee_ids.*' => [
                'integer',
                'exists:employees,id',
            ],
        ]);

        $employeeIds = array_unique(
            $validated['employee_ids'] ?? []
        );

        unset($validated['employee_ids']);

        DB::transaction(function () use (
            $validated,
            $employeeIds
        ) {
            $location = Location::create($validated);

            if (!empty($employeeIds)) {
                Employee::whereIn('id', $employeeIds)
                    ->update([
                        'location_id' => $location->id,
                    ]);
            }
        });

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                'Lokasi berhasil ditambahkan dan karyawan berhasil ditentukan.'
            );
    }

    /**
     * Form edit lokasi.
     */
   public function edit(Location $location)
{
    $location->load('employees');

    $employees = Employee::query()
        ->orderBy('name')
        ->get();

    // ID karyawan yang saat ini menggunakan lokasi ini
    $selectedEmployeeIds = $location->employees
        ->pluck('id')
        ->toArray();

    return view(
        'admin.locations.edit',
        compact(
            'location',
            'employees',
            'selectedEmployeeIds'
        )
    );
}

    /**
     * Update lokasi.
     */
    public function update(
        Request $request,
        Location $location
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'radius' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'employee_ids' => [
                'nullable',
                'array',
            ],

            'employee_ids.*' => [
                'integer',
                'exists:employees,id',
            ],
        ]);

        $employeeIds = array_unique(
            $validated['employee_ids'] ?? []
        );

        unset($validated['employee_ids']);

        DB::transaction(function () use (
            $validated,
            $employeeIds,
            $location
        ) {
            $location->update($validated);

            /*
             * Lepaskan semua karyawan yang sebelumnya
             * menggunakan lokasi ini.
             */
            Employee::where(
                'location_id',
                $location->id
            )->update([
                'location_id' => null,
            ]);

            /*
             * Pasang karyawan yang dipilih ke lokasi ini.
             *
             * Jika sebelumnya karyawan berada di lokasi lain,
             * otomatis dipindahkan ke lokasi ini.
             */
            if (!empty($employeeIds)) {
                Employee::whereIn('id', $employeeIds)
                    ->update([
                        'location_id' => $location->id,
                    ]);
            }
        });

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                'Lokasi dan penempatan karyawan berhasil diperbarui.'
            );
    }

    /**
     * Hapus lokasi.
     */
    public function destroy(Location $location)
    {
        if ($location->employees()->exists()) {
            return redirect()
                ->route('admin.locations.index')
                ->with(
                    'error',
                    'Lokasi tidak dapat dihapus karena masih digunakan oleh karyawan.'
                );
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                'Lokasi berhasil dihapus.'
            );
    }

    /**
     * Aktif/nonaktifkan lokasi.
     */
    public function toggleStatus(Location $location)
    {
        $location->update([
            'status' => $location->status === Location::STATUS_ACTIVE
                ? Location::STATUS_INACTIVE
                : Location::STATUS_ACTIVE,
        ]);

        $status = $location->status === Location::STATUS_ACTIVE
            ? 'diaktifkan'
            : 'dinonaktifkan';

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                "Lokasi berhasil {$status}."
            );
    }
}
