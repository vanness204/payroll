<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkScheduleController extends Controller
{
    /**
     * Menampilkan daftar jadwal kerja.
     */
    public function index(Request $request)
    {
        $query = WorkSchedule::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TYPE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $workSchedules = $query
            ->with('days.shift')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('work-schedules.index', compact('workSchedules'));
    }


    /**
     * Form tambah jadwal kerja.
     */
    public function create()
    {
        $shifts = Shift::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('work-schedules.form', [
            'workSchedule' => new WorkSchedule(),
            'shifts' => $shifts,
            'title' => 'Tambah Jadwal Kerja',
            'description' => 'Buat jadwal kerja baru untuk karyawan.',
        ]);
    }


    /**
     * Simpan jadwal kerja baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use ($validated, $request) {

            $workSchedule = WorkSchedule::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'type' => $validated['type'],
                'status' => $validated['status'],
            ]);

            $this->saveDays(
                $workSchedule,
                $request
            );
        });

        return redirect()
            ->route('admin.work-schedules.index')
            ->with('success', 'Jadwal kerja berhasil ditambahkan.');
    }


    /**
     * Form edit jadwal kerja.
     */
    public function edit(WorkSchedule $workSchedule)
    {
        $workSchedule->load('days.shift');

        $shifts = Shift::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('work-schedules.form', [
            'workSchedule' => $workSchedule,
            'shifts' => $shifts,
            'title' => 'Edit Jadwal Kerja',
            'description' => 'Perbarui konfigurasi jadwal kerja.',
        ]);
    }


    /**
     * Update jadwal kerja.
     */
    public function update(
        Request $request,
        WorkSchedule $workSchedule
    ) {
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use (
            $validated,
            $request,
            $workSchedule
        ) {

            $workSchedule->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'type' => $validated['type'],
                'status' => $validated['status'],
            ]);

            /*
            |--------------------------------------------------------------------------
            | Hapus detail lama
            |--------------------------------------------------------------------------
            */

            $workSchedule->days()->delete();

            /*
            |--------------------------------------------------------------------------
            | Simpan detail baru
            |--------------------------------------------------------------------------
            */

            $this->saveDays(
                $workSchedule,
                $request
            );
        });

        return redirect()
            ->route('admin.work-schedules.index')
            ->with('success', 'Jadwal kerja berhasil diperbarui.');
    }


    /**
     * Hapus jadwal kerja.
     */
    public function destroy(WorkSchedule $workSchedule)
    {
        $workSchedule->delete();

        return redirect()
            ->route('admin.work-schedules.index')
            ->with('success', 'Jadwal kerja berhasil dihapus.');
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    private function validateSchedule(Request $request): array
    {
        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'type' => [
                'required',
                'in:regular,shift',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            /*
            |--------------------------------------------------------------------------
            | HARI
            |--------------------------------------------------------------------------
            */

            'days' => [
                'required',
                'array',
            ],

            'days.*.day_type' => [
                'required',
                'in:work,off',
            ],

            'days.*.shift_id' => [
                'nullable',
                'exists:shifts,id',
            ],

            'days.*.start_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'days.*.end_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'days.*.break_start' => [
                'nullable',
                'date_format:H:i',
            ],

            'days.*.break_end' => [
                'nullable',
                'date_format:H:i',
            ],

            'days.*.late_tolerance' => [
                'nullable',
                'integer',
                'min:0',
                'max:180',
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE DAYS
    |--------------------------------------------------------------------------
    */

    private function saveDays(
        WorkSchedule $workSchedule,
        Request $request
    ): void {

        $days = $request->input('days', []);

        foreach ($days as $dayOfWeek => $day) {

            $dayType = $day['day_type'] ?? 'off';

            /*
            |--------------------------------------------------------------------------
            | Jika libur
            |--------------------------------------------------------------------------
            */

            if ($dayType === 'off') {

                $workSchedule->days()->create([
                    'day_of_week' => $dayOfWeek,
                    'day_type' => 'off',
                    'shift_id' => null,
                    'start_time' => null,
                    'end_time' => null,
                    'break_start' => null,
                    'break_end' => null,
                    'late_tolerance' => null,
                ]);

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Jika menggunakan SHIFT
            |--------------------------------------------------------------------------
            */

            if ($workSchedule->type === 'shift') {

                $workSchedule->days()->create([
                    'day_of_week' => $dayOfWeek,
                    'day_type' => 'work',
                    'shift_id' => $day['shift_id'] ?? null,
                    'start_time' => null,
                    'end_time' => null,
                    'break_start' => null,
                    'break_end' => null,
                    'late_tolerance' => null,
                ]);

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Jika REGULER
            |--------------------------------------------------------------------------
            */

            $workSchedule->days()->create([
                'day_of_week' => $dayOfWeek,
                'day_type' => 'work',
                'shift_id' => null,
                'start_time' => $day['start_time'] ?? null,
                'end_time' => $day['end_time'] ?? null,
                'break_start' => $day['break_start'] ?? null,
                'break_end' => $day['break_end'] ?? null,
                'late_tolerance' => $day['late_tolerance'] ?? 15,
            ]);
        }
    }
}
