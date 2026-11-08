<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan halaman yang sedang dibuka.
     *
     * HR    -> hr.departments.*
     * Admin -> admin.departments.*
     */
    private function routePrefix(): string
    {
        return request()->routeIs('hr.departments.*')
            ? 'hr.departments'
            : 'admin.departments';
    }

    public function index()
    {
        $totalDepartments = Department::count();

        $activeDepartments = Department::where('status', 'active')->count();

        $inactiveDepartments = Department::where('status', 'inactive')->count();

        $departments = Department::latest()->get();

        $routePrefix = $this->routePrefix();

        return view(
            'admin.departments.index',
            compact(
                'departments',
                'totalDepartments',
                'activeDepartments',
                'inactiveDepartments',
                'routePrefix'
            )
        );
    }

    public function create()
    {
        $routePrefix = $this->routePrefix();

        return view(
            'admin.departments.create',
            compact('routePrefix')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                'unique:departments,code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        Department::create($validated);

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Departemen berhasil ditambahkan.'
            );
    }

    public function show(string $id)
    {
        $department = Department::findOrFail($id);

        $routePrefix = $this->routePrefix();

        return view(
            'admin.departments.show',
            compact(
                'department',
                'routePrefix'
            )
        );
    }

    public function edit(string $id)
    {
        $department = Department::findOrFail($id);

        $routePrefix = $this->routePrefix();

        return view(
            'admin.departments.edit',
            compact(
                'department',
                'routePrefix'
            )
        );
    }

    public function update(Request $request, string $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                'unique:departments,code,' . $department->id,
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],
        ]);

        $department->update($validated);

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Departemen berhasil diperbarui.'
            );
    }

    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return redirect()
            ->route($this->routePrefix() . '.index')
            ->with(
                'success',
                'Departemen berhasil dihapus.'
            );
    }
}
