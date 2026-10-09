<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeWorkAssignment;
use App\Models\WorkSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EmployeeWorkAssignmentController extends Controller
{
    /**
     * Menentukan route berdasarkan role pengguna.
     */
    private function routePrefix(): string
    {
        return Auth::user()?->role === 'hr' ? 'hr' : 'admin';
    }

    /**
     * Menampilkan daftar penugasan berdasarkan tanggal.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $assignments = EmployeeWorkAssignment::with([
            'employee',
            'workSection',
            'assignedBy',
        ])
            ->whereDate('assignment_date', $date)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->whereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('work_section_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.work-assignments.index', compact(
            'assignments',
            'date'
        ));
    }

    /**
     * Form tambah penugasan.
     */
    public function create()
    {
        $employees = Employee::orderBy('name')->get();

        $workSections = WorkSection::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.work-assignments.create', compact(
            'employees',
            'workSections'
        ));
    }

    /**
     * Menyimpan penugasan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],
            'work_section_id' => [
                'required',
                'integer',
                Rule::exists('work_sections', 'id')
                    ->where('status', 'active'),
            ],
            'assignment_date' => [
                'required',
                'date',
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $exists = EmployeeWorkAssignment::where(
            'employee_id',
            $validated['employee_id']
        )
            ->whereDate('assignment_date', $validated['assignment_date'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Karyawan tersebut sudah memiliki penugasan pada tanggal ini.',
            ]);
        }

        $validated['assigned_by'] = Auth::id();

        EmployeeWorkAssignment::create($validated);

        return redirect()->route(
            $this->routePrefix() . '.work-assignments.index',
            ['date' => $validated['assignment_date']]
        )->with('success', 'Penugasan bagian kerja berhasil ditambahkan.');
    }

    /**
     * Form edit penugasan.
     */
    public function edit(EmployeeWorkAssignment $workAssignment)
    {
        $employees = Employee::orderBy('name')->get();

        // Bagian kerja tidak aktif tetap ditampilkan jika sudah digunakan.
        $workSections = WorkSection::where(function ($query) use ($workAssignment) {
            $query->where('status', 'active')
                ->orWhere('id', $workAssignment->work_section_id);
        })
            ->orderBy('name')
            ->get();

        return view('admin.work-assignments.edit', compact(
            'workAssignment',
            'employees',
            'workSections'
        ));
    }

    /**
     * Memperbarui penugasan.
     */
    public function update(
        Request $request,
        EmployeeWorkAssignment $workAssignment
    ) {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],
            'work_section_id' => [
                'required',
                'integer',
                Rule::exists('work_sections', 'id'),
            ],
            'assignment_date' => [
                'required',
                'date',
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $exists = EmployeeWorkAssignment::where(
            'employee_id',
            $validated['employee_id']
        )
            ->whereDate('assignment_date', $validated['assignment_date'])
            ->where('id', '!=', $workAssignment->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'employee_id' => 'Karyawan tersebut sudah memiliki penugasan pada tanggal ini.',
            ]);
        }

        $workAssignment->update($validated);

        return redirect()->route(
            $this->routePrefix() . '.work-assignments.index',
            ['date' => $validated['assignment_date']]
        )->with('success', 'Penugasan bagian kerja berhasil diperbarui.');
    }

    /**
     * Menghapus penugasan.
     */
    public function destroy(EmployeeWorkAssignment $workAssignment)
    {
        $date = $workAssignment->assignment_date->toDateString();

        $workAssignment->delete();

        return redirect()->route(
            $this->routePrefix() . '.work-assignments.index',
            ['date' => $date]
        )->with('success', 'Penugasan bagian kerja berhasil dihapus.');
    }
}

