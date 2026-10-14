<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\OvertimeSchedule;
use App\Models\OvertimeScheduleEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OvertimeScheduleController extends Controller
{
    /**
     * Daftar jadwal lembur.
     */
    public function index()
    {
        $schedules = OvertimeSchedule::with([
            'creator',
            'publisher',
            'assignedEmployees.employee',
        ])
            ->orderByDesc('start_date')
            ->orderByDesc('start_time')
            ->paginate(15);

        return view('admin.overtime-schedules.index', compact('schedules'));
    }

    /**
     * Form membuat jadwal lembur.
     */
    public function create()
    {
        $employees = Employee::query()
            ->orderBy('name')
            ->get();

        return view('admin.overtime-schedules.create', compact('employees'));
    }

    /**
     * Simpan jadwal sebagai draft.
     * Jadwal belum aktif untuk karyawan sampai dipublikasikan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'end_time' => ['required', 'date_format:H:i'],
            'employee_ids' => ['required', 'array', 'min:1'],
            'employee_ids.*' => ['required', 'integer', 'distinct', 'exists:employees,id'],
            'note' => ['nullable', 'string'],
        ]);

        $start = strtotime(
            $validated['start_date'] . ' ' . $validated['start_time']
        );

        $end = strtotime(
            $validated['end_date'] . ' ' . $validated['end_time']
        );

        if ($end <= $start) {
            throw ValidationException::withMessages([
                'end_time' => 'Waktu selesai harus setelah waktu mulai.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $schedule = OvertimeSchedule::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'],
                'start_time' => $validated['start_time'],
                'end_date' => $validated['end_date'],
                'end_time' => $validated['end_time'],
                'status' => 'draft',
                'created_by' => auth()->id(),
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($validated['employee_ids'] as $employeeId) {
                OvertimeScheduleEmployee::create([
                    'overtime_schedule_id' => $schedule->id,
                    'employee_id' => $employeeId,
                    'status' => 'assigned',
                ]);
            }
        });

        return redirect()
            ->route('admin.overtime-schedules.index')
            ->with('success', 'Draft jadwal lembur berhasil disimpan.');
    }

    /**
     * Publikasikan jadwal agar dapat digunakan karyawan.
     */
    public function publish(OvertimeSchedule $overtimeSchedule)
    {
        if ($overtimeSchedule->status !== 'draft') {
            return back()->with(
                'error',
                'Hanya jadwal berstatus draft yang dapat dipublikasikan.'
            );
        }

        if (!$overtimeSchedule->assignedEmployees()->exists()) {
            return back()->with(
                'error',
                'Jadwal belum memiliki karyawan.'
            );
        }

        $overtimeSchedule->update([
            'status' => 'published',
            'published_by' => auth()->id(),
            'published_at' => now(),
        ]);

        return back()->with(
            'success',
            'Jadwal lembur berhasil dipublikasikan.'
        );
    }

    /**
     * Detail jadwal dan karyawan yang ditugaskan.
     */
    public function show(OvertimeSchedule $overtimeSchedule)
    {
        $overtimeSchedule->load([
            'creator',
            'publisher',
            'assignedEmployees.employee',
            'sessions.employee',
        ]);

        return view(
            'admin.overtime-schedules.show',
            compact('overtimeSchedule')
        );
    }
}
