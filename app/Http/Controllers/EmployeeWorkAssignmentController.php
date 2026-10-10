<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeWorkAssignment;
use App\Models\Shift;
use App\Models\WorkSection;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeWorkAssignmentController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan role pengguna.
     */
    private function routePrefix(): string
    {
        return Auth::user()?->role === 'hr' ? 'hr' : 'admin';
    }

    /**
     * Menampilkan penugasan bagian kerja dalam satu minggu.
     *
     * Setiap karyawan dapat memiliki penugasan untuk setiap tanggal,
     * yang terdiri dari bagian kerja dan shift.
     */
    public function index(Request $request)
    {
        $startDateInput = $request->input(
            'start_date',
            now()->startOfWeek(Carbon::MONDAY)->toDateString()
        );

        try {
            $startDate = Carbon::parse($startDateInput)->startOfWeek(
                Carbon::MONDAY
            );
        } catch (\Throwable $e) {
            $startDate = now()->startOfWeek(Carbon::MONDAY);
        }

        $endDate = $startDate->copy()->addDays(6);

        $dates = collect();

        for ($i = 0; $i < 7; $i++) {
            $dates->push($startDate->copy()->addDays($i));
        }

        $employees = Employee::query()
            ->when($request->filled('department_id'), function ($query) use ($request) {
                $query->where('department_id', $request->input('department_id'));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        $workSections = WorkSection::query()
            ->where(function ($query) {
                $query->where('status', 'active');
            })
            ->orderBy('name')
            ->get();

        $shifts = Shift::query()
            ->where('status', Shift::STATUS_ACTIVE)
            ->orderBy('start_time')
            ->orderBy('name')
            ->get();

        $assignments = EmployeeWorkAssignment::query()
            ->with(['workSection', 'shift'])
            ->whereBetween('assignment_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->get()
            ->keyBy(function ($assignment) {
                return $assignment->employee_id . '_' .
                    $assignment->assignment_date->toDateString();
            });

        /*
         * Daftar departemen dibuat dari data karyawan yang ada,
         * supaya tidak bergantung pada nama tabel departemen tertentu.
         */
        $departments = Employee::query()
            ->whereNotNull('department_id')
            ->select('department_id')
            ->distinct()
            ->with('departmentRelation')
            ->get()
            ->pluck('departmentRelation')
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        $prefix = $this->routePrefix();

        return view('admin.work-assignments.index', compact(
            'startDate',
            'endDate',
            'dates',
            'employees',
            'workSections',
            'shifts',
            'assignments',
            'departments',
            'prefix'
        ));
    }

    /**
     * Menampilkan form penugasan tunggal yang sudah tersedia.
     */
    public function create()
    {
        $employees = Employee::orderBy('name')->get();

        $workSections = WorkSection::where('status', 'active')
            ->orderBy('name')
            ->get();

        $shifts = Shift::active()
            ->orderBy('start_time')
            ->orderBy('name')
            ->get();

        return view('admin.work-assignments.create', compact(
            'employees',
            'workSections',
            'shifts'
        ));
    }

    /**
     * Menyimpan satu penugasan.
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
            'shift_id' => [
                'required',
                'integer',
                Rule::exists('shifts', 'id')
                    ->where('status', Shift::STATUS_ACTIVE),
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

        $exists = EmployeeWorkAssignment::query()
            ->where('employee_id', $validated['employee_id'])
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
            [
                'start_date' => Carbon::parse(
                    $validated['assignment_date']
                )->startOfWeek(Carbon::MONDAY)->toDateString(),
            ]
        )->with('success', 'Penugasan bagian kerja dan shift berhasil ditambahkan.');
    }

/**
 * Menyimpan penugasan bagian kerja mingguan.
 *
 * Hanya work_section_id yang diubah.
 * shift_id yang sudah tersimpan harus tetap dipertahankan.
 *
 * Sel kosong tidak menghapus atau mengubah penugasan yang ada.
 */
public function bulkStore(Request $request)
{
    $validated = $request->validate([
        'start_date' => [
            'required',
            'date',
        ],
        'assignments' => [
            'nullable',
            'array',
        ],
        'assignments.*' => [
            'array',
        ],
        'assignments.*.*' => [
            'array',
        ],
        'assignments.*.*.work_section_id' => [
            'nullable',
            'integer',
            Rule::exists('work_sections', 'id')
                ->where('status', 'active'),
        ],
    ]);

    $startDate = Carbon::parse($validated['start_date'])
        ->startOfWeek(Carbon::MONDAY);

    $endDate = $startDate->copy()->addDays(6);

    $assignments = $validated['assignments'] ?? [];

    DB::transaction(function () use (
        $assignments,
        $startDate,
        $endDate
    ) {
        foreach ($assignments as $employeeId => $dailyAssignments) {
            if (!Employee::whereKey($employeeId)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'assignments' => 'Data karyawan tidak ditemukan.',
                ]);
            }

            foreach ($dailyAssignments as $date => $values) {
                try {
                    $assignmentDate = Carbon::createFromFormat(
                        '!Y-m-d',
                        $date
                    )->toDateString();
                } catch (\Throwable $e) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'assignments' => 'Format tanggal penugasan tidak valid.',
                    ]);
                }

                if (
                    $assignmentDate < $startDate->toDateString()
                    || $assignmentDate > $endDate->toDateString()
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'assignments' => 'Tanggal penugasan berada di luar minggu yang dipilih.',
                    ]);
                }

                $sectionId = $values['work_section_id'] ?? null;

                if ($sectionId === '') {
                    $sectionId = null;
                }

                // Pilihan kosong tidak mengubah data lama.
                if ($sectionId === null) {
                    continue;
                }

                $assignment = EmployeeWorkAssignment::firstOrNew([
                    'employee_id' => $employeeId,
                    'assignment_date' => $assignmentDate,
                ]);

                // Hanya ubah bagian kerja dan pencatat.
                // Jangan mengisi atau menimpa shift_id.
                $assignment->work_section_id = $sectionId;
                $assignment->assigned_by = Auth::id();
                $assignment->save();
            }
        }
    });

    return redirect()->route(
        $this->routePrefix() . '.work-assignments.index',
        [
            'start_date' => $startDate->toDateString(),
            'department_id' => $request->input('department_id'),
            'search' => $request->input('search'),
        ]
    )->with(
        'success',
        'Penugasan bagian kerja selama satu minggu berhasil disimpan.'
    );
}

    /**
     * Menampilkan form edit penugasan tunggal.
     */
    public function edit(EmployeeWorkAssignment $workAssignment)
    {
        $employees = Employee::orderBy('name')->get();

        $workSections = WorkSection::query()
            ->where('status', 'active')
            ->orWhere('id', $workAssignment->work_section_id)
            ->orderBy('name')
            ->get();

        $shifts = Shift::query()
            ->where('status', Shift::STATUS_ACTIVE)
            ->orWhere('id', $workAssignment->shift_id)
            ->orderBy('start_time')
            ->get();

        return view('admin.work-assignments.edit', compact(
            'workAssignment',
            'employees',
            'workSections',
            'shifts'
        ));
    }

    /**
     * Memperbarui satu penugasan.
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
            'shift_id' => [
                'required',
                'integer',
                Rule::exists('shifts', 'id'),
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

        $exists = EmployeeWorkAssignment::query()
            ->where('employee_id', $validated['employee_id'])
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
            [
                'start_date' => Carbon::parse(
                    $validated['assignment_date']
                )->startOfWeek(Carbon::MONDAY)->toDateString(),
            ]
        )->with('success', 'Penugasan berhasil diperbarui.');
    }

    /**
     * Menghapus satu penugasan.
     */
    public function destroy(EmployeeWorkAssignment $workAssignment)
    {
        $date = $workAssignment->assignment_date->toDateString();

        $workAssignment->delete();

        return redirect()->route(
            $this->routePrefix() . '.work-assignments.index',
            [
                'start_date' => Carbon::parse($date)
                    ->startOfWeek(Carbon::MONDAY)
                    ->toDateString(),
            ]
        )->with('success', 'Penugasan berhasil dihapus.');
    }
}
