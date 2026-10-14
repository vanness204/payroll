<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeFace;
use App\Models\EmployeeSchedule;
use App\Models\Overtime;
use App\Models\OvertimeSession;
use App\Models\OvertimeScheduleEmployee;
use App\Models\Shift;
use App\Models\User;
use App\Notifications\AttendanceNotification;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    /**
     * =========================================================
     * MONITORING ABSENSI ADMIN
     * =========================================================
     */
    public function index(Request $request)
    {
        try {
            $date = $request->filled('date')
                ? Carbon::parse($request->date)
                : now();

            $departmentId = $request->department_id;
            $shiftId = $request->shift_id;

            $departments = Department::orderBy('name')->get();
            $shifts = Shift::orderBy('name')->get();

            $schedules = EmployeeSchedule::with([
                'employee.departmentRelation',
                'employee.location',
                'shift',
            ])
                ->whereDate(
                    'date',
                    $date->format('Y-m-d')
                )
                ->when(
                    $departmentId,
                    function ($query) use ($departmentId) {
                        $query->whereHas(
                            'employee',
                            function ($q) use ($departmentId) {
                                $q->where(
                                    'department_id',
                                    $departmentId
                                );
                            }
                        );
                    }
                )
                ->when(
                    $shiftId,
                    function ($query) use ($shiftId) {
                        $query->where(
                            'shift_id',
                            $shiftId
                        );
                    }
                )
                ->get()
                ->sortBy(function ($schedule) {
                    return $schedule->employee->name ?? '';
                });

            $attendances = Attendance::with([
                'employee',
                'employee.departmentRelation',
                'employee.location',
                'shift',
                'employeeSchedule',
                'location',
            ])
                ->whereDate(
                    'attendance_date',
                    $date->format('Y-m-d')
                )
                ->get()
                ->keyBy('employee_id');

            $attendanceRows = $schedules->map(
                function ($schedule) use ($attendances) {
                    return [
                        'employee' => $schedule->employee,
                        'schedule' => $schedule,
                        'attendance' => $attendances->get(
                            $schedule->employee_id
                        ),
                    ];
                }
            );

            $hadir = $attendances
                ->where('status', 'hadir')
                ->count();

            $terlambat = $attendances
                ->where('status', 'terlambat')
                ->count();

            $totalWork = $schedules
                ->where('status', '!=', 'off')
                ->count();

            $belumAbsen = max(
                0,
                $totalWork - $hadir - $terlambat
            );

            $lembur = $attendances
                ->where(
                    'approved_overtime_minutes',
                    '>',
                    0
                )
                ->count();

            return view(
                'admin.attendance.index',
                compact(
                    'date',
                    'departmentId',
                    'shiftId',
                    'departments',
                    'shifts',
                    'schedules',
                    'attendanceRows',
                    'hadir',
                    'terlambat',
                    'belumAbsen',
                    'lembur',
                    'totalWork'
                )
            );
        } catch (\Throwable $e) {
            Log::error(
                'Attendance monitoring error',
                [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat data absensi.'
            );
        }
    }


    /**
     * =========================================================
     * KOREKSI JAM MASUK OLEH ADMIN / HR
     * =========================================================
     */

public function editDetails(Attendance $attendance)
{
    $attendance->load(['employee', 'shift', 'overtime']);

    return view(
        'admin.reports.attendance-edit',
        compact('attendance')
    );
}

public function updateDetails(Request $request, Attendance $attendance)
{
    $validated = $request->validate([
        'attendance_date' => ['required', 'date_format:Y-m-d'],
        'check_in' => ['required', 'date_format:Y-m-d\TH:i'],
        'check_out' => ['nullable', 'date_format:Y-m-d\TH:i'],
        'note' => ['nullable', 'string', 'max:2000'],
    ], [
        'attendance_date.required' => 'Tanggal absensi wajib diisi.',
        'attendance_date.date_format' => 'Format tanggal absensi tidak valid.',
        'check_in.required' => 'Tanggal dan jam masuk wajib diisi.',
        'check_in.date_format' => 'Format tanggal dan jam masuk tidak valid.',
        'check_out.date_format' => 'Format tanggal dan jam pulang tidak valid.',
        'note.max' => 'Catatan maksimal 2000 karakter.',
    ]);

    if (!in_array($attendance->status, ['hadir', 'terlambat'], true)) {
        return redirect()
            ->route('admin.reports.attendance')
            ->with('error', 'Hanya absensi hadir atau terlambat yang dapat dikoreksi.');
    }

    if (!$attendance->scheduled_start) {
        return redirect()
            ->route('admin.reports.attendance')
            ->with('error', 'Jadwal masuk tidak tersedia. Koreksi tidak disimpan.');
    }

    try {
        // Input datetime-local sudah mencakup tanggal dan jam.
        $checkIn = Carbon::createFromFormat(
            'Y-m-d\TH:i',
            $validated['check_in']
        )->startOfMinute();

        $checkOut = null;

        if (!empty($validated['check_out'])) {
            $checkOut = Carbon::createFromFormat(
                'Y-m-d\TH:i',
                $validated['check_out']
            )->startOfMinute();

            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Tanggal dan jam pulang harus setelah tanggal dan jam masuk.'
                    );
            }
        }

        $attendanceDate = Carbon::createFromFormat(
            'Y-m-d',
            $validated['attendance_date']
        )->startOfDay();

        $scheduledStart = Carbon::parse(
            $attendanceDate->format('Y-m-d') . ' ' . $attendance->scheduled_start
        )->startOfMinute();

        $scheduledEnd = null;

        if ($attendance->scheduled_end) {
            $scheduledEnd = Carbon::parse(
                $attendanceDate->format('Y-m-d') . ' ' . $attendance->scheduled_end
            )->startOfMinute();

            $shift = $attendance->shift;

            if (
                ($shift && $shift->isOvernight()) ||
                $scheduledEnd->lessThanOrEqualTo($scheduledStart)
            ) {
                $scheduledEnd->addDay();
            }
        }

        // Hitung keterlambatan.
        $lateMinutes = $checkIn->greaterThan($scheduledStart)
            ? (int) $scheduledStart->diffInMinutes($checkIn)
            : 0;

        // Hitung durasi kerja.
        $workMinutes = $checkOut
            ? (int) $checkIn->diffInMinutes($checkOut)
            : 0;

        // Hitung lembur berdasarkan jadwal selesai.
        $overtimeMinutes = 0;

        if (
            $checkOut &&
            $scheduledEnd &&
            $checkOut->greaterThan($scheduledEnd)
        ) {
            $overtimeMinutes = (int) $scheduledEnd->diffInMinutes($checkOut);
        }

        // =====================================================
        // HITUNG KETERLAMBATAN
        // =====================================================
        $lateMinutes = $checkIn->greaterThan($scheduledStart)
            ? (int) $scheduledStart->diffInMinutes($checkIn)
            : 0;

        // =====================================================
        // HITUNG DURASI KERJA AKTUAL
        // =====================================================
        $workMinutes = $checkOut
            ? max(0, (int) $checkIn->diffInMinutes($checkOut))
            : 0;

        $shift = $attendance->shift;

        // Kurangi hanya waktu istirahat yang beririsan
        // dengan durasi kehadiran karyawan.
        if (
            $checkOut &&
            $shift &&
            $shift->hasBreak()
        ) {
            $breakStartValue = $this->getTimeFromModel(
                $shift,
                ['break_start']
            );

            $breakEndValue = $this->getTimeFromModel(
                $shift,
                ['break_end']
            );

            if ($breakStartValue && $breakEndValue) {
                $breakStart = Carbon::parse(
                    $attendanceDate->format('Y-m-d')
                    . ' '
                    . $breakStartValue
                );

                $breakEnd = Carbon::parse(
                    $attendanceDate->format('Y-m-d')
                    . ' '
                    . $breakEndValue
                );

                if ($breakEnd->lessThanOrEqualTo($breakStart)) {
                    $breakEnd->addDay();
                }

                if (
                    $shift->isOvernight() &&
                    $breakStart->lessThan($scheduledStart)
                ) {
                    $breakStart->addDay();
                    $breakEnd->addDay();
                }

                $overlapStart = $checkIn->greaterThan($breakStart)
                    ? $checkIn
                    : $breakStart;

                $overlapEnd = $checkOut->lessThan($breakEnd)
                    ? $checkOut
                    : $breakEnd;

                if ($overlapEnd->greaterThan($overlapStart)) {
                    $breakMinutes = (int) $overlapStart->diffInMinutes(
                        $overlapEnd
                    );

                    $workMinutes = max(
                        0,
                        $workMinutes - $breakMinutes
                    );
                }
            }
        }

        // =====================================================
        // HITUNG LEMBUR BERDASARKAN RUMUS A
        // Durasi aktual bersih - durasi normal bersih shift.
        // =====================================================
        $normalWorkMinutes = $shift
            ? $shift->getWorkDurationMinutes()
            : 0;

        $overtimeMinutes = $checkOut
            ? max(0, $workMinutes - $normalWorkMinutes)
            : 0;

        DB::transaction(function () use (
            $attendance,
            $attendanceDate,
            $checkIn,
            $checkOut,
            $lateMinutes,
            $workMinutes,
            $overtimeMinutes,
            $validated
        ) {
            $lockedAttendance = Attendance::whereKey($attendance->id)
                ->lockForUpdate()
                ->firstOrFail();

            $overtime = Overtime::where(
                'attendance_id',
                $lockedAttendance->id
            )->lockForUpdate()->first();

            // Lindungi data lembur yang sudah diproses.
            if (
                $overtime &&
                $overtime->status !== Overtime::STATUS_PENDING
            ) {
                throw new \RuntimeException(
                    'Koreksi dibatalkan karena lembur sudah diproses. Periksa status lembur terlebih dahulu.'
                );
            }

            $lockedAttendance->attendance_date = $attendanceDate->format('Y-m-d');
            $lockedAttendance->check_in = $checkIn;
            $lockedAttendance->check_out = $checkOut;
            $lockedAttendance->late_minutes = $lateMinutes;
            $lockedAttendance->work_minutes = $workMinutes;
            $lockedAttendance->overtime_minutes = $overtimeMinutes;
            $lockedAttendance->status = $lateMinutes > 0
                ? 'terlambat'
                : 'hadir';
            $lockedAttendance->note = $validated['note'] ?? null;

            $lockedAttendance->save();

            if ($overtime) {
                $overtime->overtime_date = $attendanceDate->format('Y-m-d');
                $overtime->actual_minutes = $overtimeMinutes;
                $overtime->day_type = $lockedAttendance->is_sunday
                    ? 'sunday'
                    : 'normal';
                $overtime->save();
            } elseif ($overtimeMinutes > 0) {
                Overtime::create([
                    'employee_id' => $lockedAttendance->employee_id,
                    'attendance_id' => $lockedAttendance->id,
                    'overtime_date' => $attendanceDate->format('Y-m-d'),
                    'actual_minutes' => $overtimeMinutes,
                    'approved_minutes' => 0,
                    'day_type' => $lockedAttendance->is_sunday
                        ? 'sunday'
                        : 'normal',
                    'status' => Overtime::STATUS_PENDING,
                    'note' => 'Lembur dibuat dari koreksi detail absensi.',
                ]);
            }
        });

        return redirect()
            ->route('admin.reports.attendance')
            ->with('success', 'Koreksi absensi berhasil disimpan.');

    } catch (\RuntimeException $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());

    } catch (\Throwable $e) {
        Log::error('Gagal mengoreksi detail absensi', [
            'attendance_id' => $attendance->id,
            'message' => $e->getMessage(),
        ]);

        return back()
            ->withInput()
            ->with(
                'error',
                'Gagal menyimpan koreksi absensi. Periksa storage/logs/laravel.log.'
            );
    }
}


    /**
     * =========================================================
     * HALAMAN ABSEN WAJAH ADMIN
     * =========================================================
     */
    public function face()
    {
        return view('admin.attendance.face');
    }


    /**
     * =========================================================
     * RECOGNIZE FACE
     * =========================================================
     *
     * KARYAWAN:
     * - Employee ditentukan dari akun login.
     * - Browser tidak boleh menentukan employee_id.
     * - Wajah hanya dibandingkan dengan wajah milik employee
     *   yang sedang login.
     *
     * ADMIN / HR / OWNER:
     * - Dapat melakukan global face recognition.
     * - employee_id boleh dikirim oleh halaman admin.
     */
    public function recognizeFace(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'image' => [
                    'required',
                    'string',
                ],

                'employee_id' => [
                    'nullable',
                    'integer',
                    'exists:employees,id',
                ],
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'recognized' => false,
                'message' => $validator
                    ->errors()
                    ->first(),
            ], 422);
        }

        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' => 'Sesi login tidak ditemukan.',
                ], 401);
            }

            /*
             * =====================================================
             * TENTUKAN EMPLOYEE LOGIN
             * =====================================================
             */
            $attendanceEmployee =
                $this->resolveAttendanceEmployee($request);

            /*
             * Untuk employee wajib ditemukan.
             *
             * Admin boleh melakukan global recognition.
             */
            if (
                $this->isEmployeeAttendanceRequest($request)
                &&
                !$attendanceEmployee
            ) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Data karyawan dari akun login tidak ditemukan.',
                ], 404);
            }


            /**
             * =====================================================
             * VALIDASI FOTO
             * =====================================================
             */
            $imageData = $request->input('image');

            if (
                !is_string($imageData)
                ||
                trim($imageData) === ''
            ) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' => 'Foto tidak diterima.',
                ], 422);
            }

            if (!preg_match(
                '/^data:image\/(jpeg|jpg);base64,/i',
                $imageData
            )) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Format foto tidak valid. Gunakan JPEG.',
                ], 422);
            }

            $base64 = preg_replace(
                '/^data:image\/(jpeg|jpg);base64,/i',
                '',
                $imageData
            );

            $binary = base64_decode(
                $base64,
                true
            );

            if ($binary === false) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Foto gagal diproses.',
                ], 422);
            }

            if (strlen($binary) > 6 * 1024 * 1024) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Ukuran foto terlalu besar. Maksimal 6 MB.',
                ], 422);
            }


            /**
             * =====================================================
             * PANGGIL PYTHON
             * =====================================================
             */
            $faceApiUrl = env(
                'FACE_API_URL',
                'http://127.0.0.1:5000'
            );

            $faceApiUrl = rtrim(
                trim($faceApiUrl),
                '/'
            );

            if ($faceApiUrl === '') {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'FACE_API_URL belum dikonfigurasi.',
                ], 500);
            }

            try {
                $pythonResponse = Http::timeout(30)
                    ->acceptJson()
                    ->attach(
                        'image',
                        $binary,
                        'attendance.jpg'
                    )
                    ->post(
                        $faceApiUrl . '/recognize'
                    );
            } catch (ConnectionException $e) {
                Log::error(
                    'Face Recognition Python connection failed',
                    [
                        'url' =>
                            $faceApiUrl . '/recognize',

                        'user_id' =>
                            $user->id,

                        'employee_id' =>
                            $attendanceEmployee?->id,

                        'message' =>
                            $e->getMessage(),
                    ]
                );

                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Server Face Recognition Python tidak dapat dihubungi.',
                ], 503);
            } catch (\Throwable $e) {
                Log::error(
                    'Face Recognition HTTP error',
                    [
                        'url' =>
                            $faceApiUrl . '/recognize',

                        'message' =>
                            $e->getMessage(),
                    ]
                );

                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Gagal menghubungi server Face Recognition.',
                ], 502);
            }

            if (!$pythonResponse->successful()) {
                Log::error(
                    'Face Recognition API Error',
                    [
                        'url' =>
                            $faceApiUrl . '/recognize',

                        'status' =>
                            $pythonResponse->status(),

                        'body' =>
                            $pythonResponse->body(),
                    ]
                );

                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Face Recognition API gagal memproses foto.',
                ], 502);
            }

            $pythonData =
                $pythonResponse->json();

            if (!is_array($pythonData)) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Response dari Python tidak valid.',
                ], 502);
            }

            $pythonStatus =
                $pythonData['status'] ?? false;

            if (
                $pythonStatus !== true
                &&
                $pythonStatus !== 1
                &&
                $pythonStatus !== 'true'
            ) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        $pythonData['message']
                        ??
                        $pythonData['error']
                        ??
                        'Wajah tidak dapat diproses.',
                ], 422);
            }

            /**
             * =====================================================
             * AMBIL ENCODING
             * =====================================================
             */
            $inputEncoding =
                $pythonData['face_encoding']
                ??
                $pythonData['encoding']
                ??
                null;

            if (is_string($inputEncoding)) {
                $decodedEncoding =
                    json_decode(
                        $inputEncoding,
                        true
                    );

                if (is_array($decodedEncoding)) {
                    $inputEncoding =
                        $decodedEncoding;
                }
            }

            if (!is_array($inputEncoding)) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Face encoding tidak ditemukan.',
                ], 422);
            }

            if (count($inputEncoding) !== 128) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Face encoding harus berjumlah 128 nilai.',
                    'encoding_length' =>
                        count($inputEncoding),
                ], 422);
            }

            foreach (
                $inputEncoding
                as $index => $value
            ) {
                if (!is_numeric($value)) {
                    return response()->json([
                        'status' => false,
                        'recognized' => false,
                        'message' =>
                            'Face encoding mengandung nilai yang tidak valid.',
                        'index' => $index,
                    ], 422);
                }

                $inputEncoding[$index] =
                    (float) $value;
            }


            /**
             * =====================================================
             * THRESHOLD
             * =====================================================
             */
            $threshold = (float) env(
                'FACE_RECOGNITION_THRESHOLD',
                0.55
            );

            if ($threshold <= 0) {
                $threshold = 0.55;
            }


            /**
             * =====================================================
             * PILIH DATABASE WAJAH
             * =====================================================
             *
             * KARYAWAN:
             *
             * hanya employee_id login.
             *
             * ADMIN:
             *
             * seluruh wajah aktif.
             */
            $knownFacesQuery =
                EmployeeFace::query()
                    ->with([
                        'employee.location',
                    ])
                    ->where(
                        'is_active',
                        true
                    );

            if (
                $this->isEmployeeAttendanceRequest($request)
            ) {
                $knownFacesQuery->where(
                    'employee_id',
                    $attendanceEmployee->id
                );
            }

            $knownFaces =
                $knownFacesQuery->get();

            if ($knownFaces->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        $this->isEmployeeAttendanceRequest($request)
                            ? 'Belum ada wajah yang terdaftar untuk akun karyawan ini.'
                            : 'Belum ada wajah karyawan yang terdaftar.',
                ], 404);
            }


            /**
             * =====================================================
             * CARI WAJAH TERDEKAT
             * =====================================================
             */
            $bestMatch = null;
            $bestDistance = PHP_FLOAT_MAX;

            foreach (
                $knownFaces
                as $knownFace
            ) {
                $knownEncoding =
                    $knownFace->face_encoding;

                if (is_string($knownEncoding)) {
                    $decodedKnown =
                        json_decode(
                            $knownEncoding,
                            true
                        );

                    if (is_array($decodedKnown)) {
                        $knownEncoding =
                            $decodedKnown;
                    }
                }

                if (!is_array($knownEncoding)) {
                    continue;
                }

                if (count($knownEncoding) !== 128) {
                    continue;
                }

                $validEncoding = true;

                foreach (
                    $knownEncoding
                    as $value
                ) {
                    if (!is_numeric($value)) {
                        $validEncoding = false;
                        break;
                    }
                }

                if (!$validEncoding) {
                    continue;
                }

                $distance = 0.0;

                for (
                    $i = 0;
                    $i < 128;
                    $i++
                ) {
                    $difference =
                        (float) $inputEncoding[$i]
                        -
                        (float) $knownEncoding[$i];

                    $distance +=
                        $difference * $difference;
                }

                $distance =
                    sqrt($distance);

                if (
                    $distance < $bestDistance
                ) {
                    $bestDistance =
                        $distance;

                    $bestMatch =
                        $knownFace;
                }
            }


            /**
             * =====================================================
             * CEK HASIL
             * =====================================================
             */
            if (
                !$bestMatch
                ||
                $bestDistance > $threshold
            ) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Wajah tidak dikenali.',
                    'distance' =>
                        is_finite($bestDistance)
                            ? round(
                                $bestDistance,
                                4
                            )
                            : null,
                    'threshold' =>
                        $threshold,
                ], 422);
            }


            /**
             * =====================================================
             * EMPLOYEE HASIL MATCHING
             * =====================================================
             */
            $employee =
                $bestMatch->employee;

            if (!$employee) {
                Log::error(
                    'Employee not found from EmployeeFace',
                    [
                        'employee_face_id' =>
                            $bestMatch->id,
                    ]
                );

                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Data karyawan dari wajah tidak ditemukan.',
                ], 404);
            }


            /**
             * =====================================================
             * PENGAMAN IDENTITAS KARYAWAN
             * =====================================================
             */
            if (
                $this->isEmployeeAttendanceRequest($request)
                &&
                (int) $employee->id !==
                (int) $attendanceEmployee->id
            ) {
                Log::warning(
                    'FACE EMPLOYEE MISMATCH',
                    [
                        'user_id' =>
                            $user->id,

                        'logged_employee_id' =>
                            $attendanceEmployee->id,

                        'matched_employee_id' =>
                            $employee->id,

                        'distance' =>
                            $bestDistance,
                    ]
                );

                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        'Wajah tidak sesuai dengan akun karyawan Anda.',
                ], 422);
            }


            /**
             * =====================================================
             * CONFIDENCE
             * =====================================================
             */
            $confidence = max(
                0,
                min(
                    100,
                    (
                        1 -
                        (
                            $bestDistance /
                            $threshold
                        )
                    ) * 100
                )
            );


            /**
             * =====================================================
             * CEK ATTENDANCE AKTIF
             * =====================================================
             */
            $attendanceNow =
                $this->getAttendanceNow();

            $attendanceDate =
                $attendanceNow
                    ->copy()
                    ->startOfDay();

            $todayAttendance =
                Attendance::with('shift')
                    ->where(
                        'employee_id',
                        $employee->id
                    )
                    ->whereDate(
                        'attendance_date',
                        $attendanceDate
                    )
                    ->latest('id')
                    ->first();

            $activeAttendance =
                $todayAttendance;


            /**
             * SHIFT MALAM DARI HARI SEBELUMNYA
             */
            if (!$activeAttendance) {
                $yesterdayAttendance =
                    Attendance::with('shift')
                        ->where(
                            'employee_id',
                            $employee->id
                        )
                        ->whereDate(
                            'attendance_date',
                            $attendanceDate
                                ->copy()
                                ->subDay()
                        )
                        ->whereNull('check_out')
                        ->latest('id')
                        ->first();

                if (
                    $yesterdayAttendance
                    &&
                    $yesterdayAttendance->shift
                    &&
                    $yesterdayAttendance
                        ->shift
                        ->isOvernight()
                ) {
                    $activeAttendance =
                        $yesterdayAttendance;
                }
            }


            /**
             * =====================================================
             * MODE ABSENSI
             * =====================================================
             */
            $attendanceMode =
                'check_in';

            if ($activeAttendance) {
                if (
                    $activeAttendance->check_out
                ) {
                    $attendanceMode =
                        'completed';
                } else {
                    $attendanceMode =
                        'check_out';
                }
            }


            /**
             * =====================================================
             * LOCATION
             * =====================================================
             */
            $location =
                $employee->location;


            /**
             * =====================================================
             * LOG
             * =====================================================
             */
            Log::info(
                'FACE RECOGNIZED',
                [
                    'user_id' =>
                        $user->id,

                    'employee_id' =>
                        $employee->id,

                    'employee_name' =>
                        $employee->name,

                    'face_id' =>
                        $bestMatch->id,

                    'distance' =>
                        round(
                            $bestDistance,
                            4
                        ),

                    'threshold' =>
                        $threshold,

                    'attendance_mode' =>
                        $attendanceMode,
                ]
            );


            return response()->json([
                'status' => true,

                'recognized' => true,

                'message' =>
                    $attendanceMode === 'check_in'
                        ? 'Wajah berhasil dikenali. Silakan melakukan absensi masuk.'
                        : (
                            $attendanceMode === 'check_out'
                                ? 'Wajah berhasil dikenali. Silakan melakukan absensi keluar.'
                                : 'Absensi hari ini sudah lengkap.'
                        ),

                'employee' => [
                    'id' =>
                        $employee->id,

                    'name' =>
                        $employee->name,

                    'nik' =>
                        $employee->nik,
                ],

                'distance' =>
                    round(
                        $bestDistance,
                        4
                    ),

                'confidence' =>
                    round(
                        $confidence,
                        2
                    ),

                'attendance_mode' =>
                    $attendanceMode,

                'already_attendance' =>
                    $attendanceMode !== 'check_in',

                'location' =>
                    $location
                        ? [
                            'id' =>
                                $location->id,

                            'name' =>
                                $location->name,

                            'latitude' =>
                                (float)
                                $location->latitude,

                            'longitude' =>
                                (float)
                                $location->longitude,

                            'radius' =>
                                (float)
                                $location->radius,
                        ]
                        : null,

                'attendance' =>
                    $activeAttendance
                        ? [
                            'id' =>
                                $activeAttendance->id,

                            'check_in' =>
                                $activeAttendance->check_in
                                    ? Carbon::parse(
                                        $activeAttendance->check_in
                                    )->format('H:i')
                                    : null,

                            'check_out' =>
                                $activeAttendance->check_out
                                    ? Carbon::parse(
                                        $activeAttendance->check_out
                                    )->format('H:i')
                                    : null,

                            'status' =>
                                $activeAttendance->status,

                            'overtime_minutes' =>
                                (int)
                                (
                                    $activeAttendance
                                        ->overtime_minutes
                                    ?? 0
                                ),

                            'approved_overtime_minutes' =>
                                (int)
                                (
                                    $activeAttendance
                                        ->approved_overtime_minutes
                                    ?? 0
                                ),
                        ]
                        : null,
            ]);

        } catch (\Throwable $e) {
            Log::error(
                'FACE RECOGNITION ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),

                    'user_id' =>
                        auth()->id(),
                ]
            );

            return response()->json([
                'status' => false,
                'recognized' => false,
                'message' =>
                    'Terjadi kesalahan saat mengenali wajah.',
                'error' =>
                    $e->getMessage(),
            ], 500);
        }
    }


    /**
     * =========================================================
     * KONFIRMASI ABSENSI
     * =========================================================
     */
    public function confirmAttendance(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'employee_id' => [
                    'nullable',
                    'integer',
                    'exists:employees,id',
                ],

                'image' => [
                    'required',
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

                'distance' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' =>
                    $validator
                        ->errors()
                        ->first(),
            ], 422);
        }

        $transactionStarted = false;
        $savedPhotoPath = null;

        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'Sesi login tidak ditemukan.',
                ], 401);
            }


            /**
             * =====================================================
             * WAKTU SEKARANG
             * =====================================================
             */
            $now =
                $this->getAttendanceNow();

            $attendanceToday =
                $now
                    ->copy()
                    ->startOfDay();


            /**
             * =====================================================
             * TENTUKAN EMPLOYEE
             * =====================================================
             *
             * Untuk employee:
             *
             * employee_id browser DIABAIKAN.
             *
             * Untuk admin:
             *
             * employee_id request boleh digunakan.
             */
            $employee =
                $this->resolveAttendanceEmployee(
                    $request
                );

            if (!$employee) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'Data karyawan dari akun login tidak ditemukan.',
                ], 404);
            }

            $employee->load([
                'location',
                'departmentRelation',
            ]);


            /**
             * =====================================================
             * FOTO
             * =====================================================
             */
            $imageData =
                $request->input('image');

            if (!preg_match(
                '/^data:image\/(jpeg|jpg);base64,/i',
                $imageData
            )) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'Format foto absensi tidak valid. Gunakan JPEG.',
                ], 422);
            }

            $base64 =
                preg_replace(
                    '/^data:image\/(jpeg|jpg);base64,/i',
                    '',
                    $imageData
                );

            $binary =
                base64_decode(
                    $base64,
                    true
                );

            if ($binary === false) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'Foto absensi tidak dapat diproses.',
                ], 422);
            }

            if (
                strlen($binary)
                >
                6 * 1024 * 1024
            ) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'Ukuran foto terlalu besar. Maksimal 6 MB.',
                ], 422);
            }

            $imageInfo =
                @getimagesizefromstring(
                    $binary
                );

            if (
                !$imageInfo
                ||
                !isset($imageInfo['mime'])
                ||
                !in_array(
                    strtolower(
                        $imageInfo['mime']
                    ),
                    [
                        'image/jpeg',
                        'image/jpg',
                    ],
                    true
                )
            ) {
                return response()->json([
                    'status' => false,
                    'message' =>
                        'File foto bukan gambar JPEG yang valid.',
                ], 422);
            }


            /**
             * =====================================================
             * VERIFIKASI WAJAH ULANG
             * =====================================================
             *
             * Ini sengaja dilakukan lagi saat konfirmasi.
             *
             * Jadi browser tidak cukup hanya mengirim:
             *
             * employee_id = 10
             *
             * Backend tetap memverifikasi foto terhadap employee
             * yang benar.
             */
            $faceVerification =
                $this->verifyAttendanceFace(
                    $binary,
                    $employee->id
                );

            if (!$faceVerification['success']) {
                return response()->json([
                    'status' => false,
                    'recognized' => false,
                    'message' =>
                        $faceVerification['message'],
                ], 422);
            }


            /**
             * =====================================================
             * ATTENDANCE YANG SUDAH ADA
             * =====================================================
             */
            $existingAttendance =
                Attendance::with('shift')
                    ->where(
                        'employee_id',
                        $employee->id
                    )
                    ->whereDate(
                        'attendance_date',
                        $attendanceToday
                    )
                    ->latest('id')
                    ->first();


            /**
             * =====================================================
             * CEK SHIFT MALAM HARI SEBELUMNYA
             * =====================================================
             */
            if (!$existingAttendance) {
                $yesterdayAttendance =
                    Attendance::with('shift')
                        ->where(
                            'employee_id',
                            $employee->id
                        )
                        ->whereDate(
                            'attendance_date',
                            $attendanceToday
                                ->copy()
                                ->subDay()
                        )
                        ->whereNull('check_out')
                        ->latest('id')
                        ->first();

                if (
                    $yesterdayAttendance
                    &&
                    $yesterdayAttendance->shift
                    &&
                    $yesterdayAttendance
                        ->shift
                        ->isOvernight()
                ) {
                    $existingAttendance =
                        $yesterdayAttendance;
                }
            }


            /**
             * =====================================================
             * MODE
             * =====================================================
             */
            $attendanceMode =
                'check_in';

            if ($existingAttendance) {
                if (
                    $existingAttendance->check_out
                ) {
                    $attendanceMode =
                        'completed';
                } else {
                    $attendanceMode =
                        'check_out';
                }
            }


            /**
             * =====================================================
             * SUDAH SELESAI
             * =====================================================
             */
            if (
                $attendanceMode ===
                'completed'
            ) {
                return response()->json([
                    'status' => false,

                    'message' =>
                        'Absensi hari ini sudah lengkap.',

                    'attendance_mode' =>
                        'completed',

                    'attendance' => [
                        'id' =>
                            $existingAttendance->id,

                        'check_in' =>
                            $existingAttendance->check_in
                                ? Carbon::parse(
                                    $existingAttendance->check_in
                                )->format('H:i')
                                : null,

                        'check_out' =>
                            $existingAttendance->check_out
                                ? Carbon::parse(
                                    $existingAttendance->check_out
                                )->format('H:i')
                                : null,

                        'status' =>
                            $existingAttendance->status,

                        'work_minutes' =>
                            (int)
                            (
                                $existingAttendance
                                    ->work_minutes
                                ?? 0
                            ),

                        'overtime_minutes' =>
                            (int)
                            (
                                $existingAttendance
                                    ->overtime_minutes
                                ?? 0
                            ),
                    ],
                ], 409);
            }


            /**
             * =====================================================
             * LOCATION / GEOFENCE
             * =====================================================
             */
            $location =
                $employee->location;

            if (!$location) {
                return response()->json([
                    'status' => false,
                    'geofence' => false,
                    'message' =>
                        'Lokasi kerja karyawan belum dikonfigurasi.',
                ], 422);
            }

            if (
                isset($location->status)
                &&
                strtolower(
                    trim(
                        (string)
                        $location->status
                    )
                ) !== 'active'
            ) {
                return response()->json([
                    'status' => false,
                    'geofence' => false,
                    'message' =>
                        'Lokasi kerja sedang tidak aktif.',
                ], 422);
            }

            if (
                is_null($location->latitude)
                ||
                is_null($location->longitude)
                ||
                is_null($location->radius)
            ) {
                return response()->json([
                    'status' => false,
                    'geofence' => false,
                    'message' =>
                        'Koordinat atau radius lokasi belum dikonfigurasi.',
                ], 422);
            }

            $locationLatitude =
                (float)
                $location->latitude;

            $locationLongitude =
                (float)
                $location->longitude;

            $radius =
                (float)
                $location->radius;

            if ($radius <= 0) {
                return response()->json([
                    'status' => false,
                    'geofence' => false,
                    'message' =>
                        'Radius lokasi tidak valid.',
                ], 422);
            }


            /**
             * =====================================================
             * GPS USER
             * =====================================================
             */
            $gpsLatitude =
                (float)
                $request->latitude;

            $gpsLongitude =
                (float)
                $request->longitude;


            /**
             * =====================================================
             * HITUNG JARAK
             * =====================================================
             */
            $calculatedDistance =
                $this->calculateDistance(
                    $gpsLatitude,
                    $gpsLongitude,
                    $locationLatitude,
                    $locationLongitude
                );

            /**
             * PENTING:
             * Nilai rounded dibuat SEBELUM LOG.
             */
            $calculatedDistanceRounded =
                (int)
                round(
                    $calculatedDistance
                );


            /**
             * =====================================================
             * LOG GEOFENCE
             * =====================================================
             */
            Log::info(
                'ATTENDANCE GEOFENCE CHECK',
                [
                    'user_id' =>
                        $user->id,

                    'employee_id' =>
                        $employee->id,

                    'employee_name' =>
                        $employee->name,

                    'gps_latitude' =>
                        $gpsLatitude,

                    'gps_longitude' =>
                        $gpsLongitude,

                    'location_id' =>
                        $location->id,

                    'location_name' =>
                        $location->name,

                    'location_latitude' =>
                        $locationLatitude,

                    'location_longitude' =>
                        $locationLongitude,

                    'radius' =>
                        $radius,

                    'calculated_distance' =>
                        $calculatedDistance,

                    'calculated_distance_rounded' =>
                        $calculatedDistanceRounded,
                ]
            );


            /**
             * =====================================================
             * CEK GEOFENCE
             * =====================================================
             */
            if (
                $calculatedDistance
                >
                $radius
            ) {
                return response()->json([
                    'status' => false,
                    'geofence' => false,

                    'message' =>
                        'Anda berada di luar area absensi.',

                    'location' => [
                        'id' =>
                            $location->id,

                        'name' =>
                            $location->name,

                        'radius' =>
                            round($radius),

                        'distance' =>
                            $calculatedDistanceRounded,
                    ],
                ], 403);
            }


            /**
             * =====================================================
             * CHECK IN
             * =====================================================
             */
            if (
                $attendanceMode ===
                'check_in'
            ) {
                return $this->processCheckIn(
                    $employee,
                    $location,
                    $attendanceToday,
                    $now,
                    $gpsLatitude,
                    $gpsLongitude,
                    $calculatedDistanceRounded,
                    $binary,
                    $transactionStarted,
                    $savedPhotoPath
                );
            }


            /**
             * =====================================================
             * CHECK OUT
             * =====================================================
             */
            return $this->processCheckOut(
                $employee,
                $location,
                $existingAttendance,
                $now,
                $gpsLatitude,
                $gpsLongitude,
                $calculatedDistanceRounded,
                $binary,
                $transactionStarted,
                $savedPhotoPath
            );

        } catch (\Throwable $e) {
            if ($transactionStarted) {
                DB::rollBack();
            }

            if (
                $savedPhotoPath
                &&
                is_file(
                    public_path($savedPhotoPath)
                )
            ) {
                @unlink(
                    public_path($savedPhotoPath)
                );
            }

            Log::error(
                'CONFIRM ATTENDANCE ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),

                    'user_id' =>
                        auth()->id(),

                    'employee_id_request' =>
                        $request->employee_id,

                    'latitude' =>
                        $request->latitude,

                    'longitude' =>
                        $request->longitude,
                ]
            );

            return response()->json([
                'status' => false,

                'message' =>
                    'Absensi gagal disimpan.',

                'error' =>
                    $e->getMessage(),
            ], 500);
        }
    }


    /**
     * =========================================================
     * PROSES CHECK IN
     * =========================================================
     */
    private function processCheckIn(
        Employee $employee,
        $location,
        Carbon $attendanceToday,
        Carbon $now,
        float $gpsLatitude,
        float $gpsLongitude,
        int $calculatedDistanceRounded,
        string $binary,
        bool &$transactionStarted,
        ?string &$savedPhotoPath
    ) {
        /**
         * =====================================================
         * CARI JADWAL
         * =====================================================
         */
        $schedule =
            EmployeeSchedule::with([
                'shift',
            ])
                ->where(
                    'employee_id',
                    $employee->id
                )
                ->whereDate(
                    'date',
                    $attendanceToday
                )
                ->first();

        if (!$schedule) {
            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'check_in',

                'message' =>
                    'Anda tidak memiliki jadwal kerja hari ini. Absensi masuk tidak dapat dilakukan.',
            ], 422);
        }


        /**
         * =====================================================
         * OFF
         * =====================================================
         */
        if (
            strtolower(
                trim(
                    (string)
                    ($schedule->status ?? '')
                )
            ) === 'off'
        ) {
            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'check_in',

                'message' =>
                    'Hari ini Anda memiliki jadwal OFF. Absensi tidak dapat dilakukan.',
            ], 422);
        }


        /**
         * =====================================================
         * SHIFT
         * =====================================================
         */
        $shift =
            $schedule->shift;

        if (!$shift) {
            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'check_in',

                'message' =>
                    'Shift pada jadwal Anda belum dikonfigurasi. Silakan hubungi Admin/HR.',
            ], 422);
        }

        $shiftId =
            $schedule->shift_id;


        /**
         * =====================================================
         * JAM SHIFT
         * =====================================================
         */
        $scheduledStart =
            $this->getScheduleTime(
                $schedule,
                $shift,
                [
                    'start_time',
                    'scheduled_start',
                    'time_in',
                    'jam_masuk',
                ]
            );

        $scheduledEnd =
            $this->getScheduleTime(
                $schedule,
                $shift,
                [
                    'end_time',
                    'scheduled_end',
                    'time_out',
                    'jam_pulang',
                ]
            );


        /**
         * =====================================================
         * VALIDASI JAM MASUK
         * =====================================================
         */
        if (!$scheduledStart) {
            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'check_in',

                'message' =>
                    'Jam masuk pada shift belum dikonfigurasi. Silakan hubungi Admin/HR.',
            ], 422);
        }


        /**
         * =====================================================
         * TOLERANSI
         * =====================================================
         */
        $lateTolerance =
            $this->getLateTolerance(
                $shift
            );


        /**
         * =====================================================
         * PARSE JAM MASUK
         * =====================================================
         */
        try {
            $scheduleTime =
                Carbon::parse(
                    $attendanceToday
                        ->format('Y-m-d')
                    . ' '
                    . $scheduledStart
                );
        } catch (\Throwable $e) {
            Log::error(
                'INVALID SHIFT START TIME',
                [
                    'employee_id' =>
                        $employee->id,

                    'schedule_id' =>
                        $schedule->id,

                    'scheduled_start' =>
                        $scheduledStart,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'check_in',

                'message' =>
                    'Format jam masuk pada jadwal shift tidak valid. Silakan hubungi Admin/HR.',
            ], 422);
        }

        /**
         * =====================================================
         * BATAS KETERLAMBATAN
         * =====================================================
         */
        $lateLimit = $scheduleTime
            ->copy()
            ->addMinutes($lateTolerance);

               /**
 * =====================================================
 * HITUNG KETERLAMBATAN
 * =====================================================
 */
$lateMinutes = 0;
$status = 'hadir';

// Bandingkan jam masuk sampai tingkat menit.
// Contoh: 15:00:59 tetap dianggap 15:00.
$actualCheckInMinute = $now->copy()->startOfMinute();

if ($actualCheckInMinute->greaterThan($scheduleTime)) {
    $lateMinutes = (int) $scheduleTime->diffInMinutes(
        $actualCheckInMinute
    );

    $status = 'terlambat';
}

        /**
         * =====================================================
         * SIMPAN FOTO
         * =====================================================
         */
        $photoPath =
            $this->saveAttendancePhoto(
                $binary,
                'in',
                $employee->id
            );

        if (!$photoPath) {
            return response()->json([
                'status' => false,

                'message' =>
                    'Foto absensi gagal disimpan.',
            ], 500);
        }


        /**
         * =====================================================
         * TRANSACTION
         * =====================================================
         */
        DB::beginTransaction();
        $transactionStarted = true;


        /**
         * =====================================================
         * LOCK DOUBLE ATTENDANCE
         * =====================================================
         */
        $duplicateAttendance =
            Attendance::where(
                'employee_id',
                $employee->id
            )
                ->whereDate(
                    'attendance_date',
                    $attendanceToday
                )
                ->lockForUpdate()
                ->first();

        if ($duplicateAttendance) {
            DB::rollBack();
            $transactionStarted = false;

            if (
                is_file(
                    public_path($photoPath)
                )
            ) {
                @unlink(
                    public_path($photoPath)
                );
            }

            if (
                !$duplicateAttendance->check_out
            ) {
                return response()->json([
                    'status' => false,

                    'attendance_mode' =>
                        'check_out',

                    'message' =>
                        'Anda sudah melakukan absensi masuk. Silakan melakukan absensi keluar.',

                    'attendance' => [
                        'id' =>
                            $duplicateAttendance->id,

                        'check_in' =>
                            $duplicateAttendance->check_in
                                ? Carbon::parse(
                                    $duplicateAttendance->check_in
                                )->format('H:i')
                                : null,

                        'check_out' =>
                            null,

                        'status' =>
                            $duplicateAttendance->status,
                    ],
                ], 409);
            }

            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'completed',

                'message' =>
                    'Absensi hari ini sudah lengkap.',
            ], 409);
        }


        /**
         * =====================================================
         * CREATE
         * =====================================================
         */
        $attendance =
            Attendance::create([
                'employee_id' =>
                    $employee->id,

                'employee_schedule_id' =>
                    $schedule->id,

                'shift_id' =>
                    $shiftId,

                'location_id' =>
                    $location->id,

                'attendance_date' =>
                    $attendanceToday
                        ->format('Y-m-d'),

                'scheduled_start' =>
                    $scheduledStart,

                'scheduled_end' =>
                    $scheduledEnd,

                'check_in' =>
                    $now,

                'check_out' =>
                    null,

                'status' =>
                    $status,

                'late_minutes' =>
                    $lateMinutes,

                'work_minutes' =>
                    0,

                'overtime_minutes' =>
                    0,

                'approved_overtime_minutes' =>
                    0,

                'is_sunday' =>
                    $attendanceToday->isSunday(),

                'has_sunday_meal_allowance' =>
                    false,

                'check_in_latitude' =>
                    $gpsLatitude,

                'check_in_longitude' =>
                    $gpsLongitude,

                'check_out_latitude' =>
                    null,

                'check_out_longitude' =>
                    null,

                'check_in_distance' =>
                    $calculatedDistanceRounded,

                'check_out_distance' =>
                    null,

                'check_in_photo' =>
                    $photoPath,

                'check_out_photo' =>
                    null,

                'face_verified' =>
                    true,

                'note' =>
                    'Absensi masuk menggunakan pengenalan wajah dan geolocation.',
            ]);

        DB::commit();
        $transactionStarted = false;

        /**
 * =========================================================
 * NOTIFIKASI KETERLAMBATAN
 * =========================================================
 *
 * Hanya kirim jika:
 * - status = terlambat
 * - late_minutes > 0
 *
 * Notifikasi dikirim kepada:
 * - Admin
 * - HR
 * - Owner
 *
 * Diletakkan setelah COMMIT agar notification
 * tidak terkirim jika transaksi attendance gagal.
 */
if (
    $attendance->status === 'terlambat'
    &&
    (int) $attendance->late_minutes > 0
) {
    try {

        /*
         * Ambil akun Admin, HR, dan Owner.
         */
        $notificationRecipients = User::query()
            ->whereIn(
                'role',
                [
                    'admin',
                    'hr',
                    'owner',
                ]
            )
            ->get();

        /*
         * Kirim notification.
         */
        foreach (
            $notificationRecipients
            as $recipient
        ) {
            $recipient->notify(
                new AttendanceNotification(
                    $attendance
                )
            );
        }

    } catch (\Throwable $notificationException) {

        /*
         * Jangan sampai kegagalan notification
         * membuat absensi dianggap gagal.
         */
        Log::error(
            'ATTENDANCE LATE NOTIFICATION ERROR',
            [
                'attendance_id' =>
                    $attendance->id,

                'employee_id' =>
                    $attendance->employee_id,

                'message' =>
                    $notificationException->getMessage(),

                'file' =>
                    $notificationException->getFile(),

                'line' =>
                    $notificationException->getLine(),
            ]
        );
    }
}

        /**
         * =====================================================
         * RESPONSE
         * =====================================================
         */
        return response()->json([
            'status' =>
                true,

            'recognized' =>
                true,

            'geofence' =>
                true,

            'attendance_mode' =>
                'check_in',

            'message' =>
                $status === 'terlambat'
                    ? 'Absensi masuk berhasil disimpan. Anda terlambat '
                    . $lateMinutes
                    . ' menit.'
                    : 'Absensi masuk berhasil disimpan.',

            'employee' => [
                'id' =>
                    $employee->id,

                'name' =>
                    $employee->name,

                'nik' =>
                    $employee->nik,
            ],

            'location' => [
                'id' =>
                    $location->id,

                'name' =>
                    $location->name,

                'distance' =>
                    $calculatedDistanceRounded,

                'radius' =>
                    round(
                        $location->radius
                    ),
            ],

            'schedule' => [
                'schedule_id' =>
                    $schedule->id,

                'shift_id' =>
                    $shift->id,

                'shift' =>
                    $shift->name
                    ?? $shift->code
                    ?? null,

                'scheduled_start' =>
                    $scheduleTime
                        ->format('H:i'),

                'attendance_deadline' =>
                    $lateLimit
                        ->format('H:i'),

                'tolerance_minutes' =>
                    $lateTolerance,
            ],

            'attendance' => [
                'id' =>
                    $attendance->id,

                'date' =>
                    Carbon::parse(
                        $attendance->attendance_date
                    )->format('d-m-Y'),

                'check_in' =>
                    Carbon::parse(
                        $attendance->check_in
                    )->format('H:i:s'),

                'check_out' =>
                    null,

                'status' =>
                    $attendance->status,

                'late_minutes' =>
                    (int)
                    $attendance->late_minutes,

                'work_minutes' =>
                    0,

                'overtime_minutes' =>
                    0,
            ],
        ]);

    }


    /**
     * =========================================================
     * PROSES CHECK OUT
     * =========================================================
     */
    private function processCheckOut(
        Employee $employee,
        $location,
        ?Attendance $existingAttendance,
        Carbon $now,
        float $gpsLatitude,
        float $gpsLongitude,
        int $calculatedDistanceRounded,
        string $binary,
        bool &$transactionStarted,
        ?string &$savedPhotoPath
    ) {
        if (!$existingAttendance) {
            return response()->json([
                'status' => false,

                'message' =>
                    'Data absensi masuk tidak ditemukan. Silakan lakukan absensi masuk terlebih dahulu.',
            ], 422);
        }


        /**
         * =====================================================
         * TRANSACTION
         * =====================================================
         */
        DB::beginTransaction();
        $transactionStarted = true;


        /**
         * =====================================================
         * LOCK ATTENDANCE
         * =====================================================
         */
        $attendance =
            Attendance::with([
                'shift',
                'employeeSchedule',
            ])
                ->where(
                    'id',
                    $existingAttendance->id
                )
                ->lockForUpdate()
                ->first();

        if (!$attendance) {
            DB::rollBack();
            $transactionStarted = false;

            return response()->json([
                'status' => false,

                'message' =>
                    'Data absensi tidak ditemukan.',
            ], 404);
        }


        if ($attendance->check_out) {
            DB::rollBack();
            $transactionStarted = false;

            return response()->json([
                'status' => false,

                'attendance_mode' =>
                    'completed',

                'message' =>
                    'Anda sudah melakukan absensi keluar.',
            ], 409);
        }


        /**
         * =====================================================
         * CHECK IN
         * =====================================================
         */
        $checkIn =
            $attendance->check_in
                ? Carbon::parse(
                    $attendance->check_in
                )
                : null;

        if (!$checkIn) {
            DB::rollBack();
            $transactionStarted = false;

            return response()->json([
                'status' => false,

                'message' =>
                    'Jam absensi masuk tidak ditemukan.',
            ], 422);
        }


        /**
         * =====================================================
         * SHIFT
         * =====================================================
         */
        $shift =
            $attendance->shift;


        /**
         * =====================================================
         * JAM SHIFT
         * =====================================================
         */
        $scheduledStart =
            $attendance->scheduled_start;

        $scheduledEnd =
            $attendance->scheduled_end;


        if (
            (!$scheduledStart || !$scheduledEnd)
            &&
            $shift
        ) {
            if (!$scheduledStart) {
                $scheduledStart =
                    $this->getTimeFromModel(
                        $shift,
                        [
                            'start_time',
                            'scheduled_start',
                            'time_in',
                            'jam_masuk',
                        ]
                    );
            }

            if (!$scheduledEnd) {
                $scheduledEnd =
                    $this->getTimeFromModel(
                        $shift,
                        [
                            'end_time',
                            'scheduled_end',
                            'time_out',
                            'jam_pulang',
                        ]
                    );
            }
        }


        /**
         * =====================================================
         * ATTENDANCE DATE
         * =====================================================
         */
        $attendanceDate =
            Carbon::parse(
                $attendance->attendance_date
            )->startOfDay();


        /**
         * =====================================================
         * JAM MULAI
         * =====================================================
         */
        $scheduledStartDateTime =
            null;

        $scheduledEndDateTime =
            null;


        if ($scheduledStart) {
            try {
                $scheduledStartDateTime =
                    Carbon::parse(
                        $attendanceDate
                            ->format('Y-m-d')
                        . ' '
                        . $scheduledStart
                    );
            } catch (\Throwable $e) {
                Log::warning(
                    'INVALID ATTENDANCE START TIME',
                    [
                        'attendance_id' =>
                            $attendance->id,

                        'scheduled_start' =>
                            $scheduledStart,
                    ]
                );
            }
        }


        /**
         * =====================================================
         * JAM SELESAI
         * =====================================================
         */
        if ($scheduledEnd) {
            try {
                $scheduledEndDateTime =
                    Carbon::parse(
                        $attendanceDate
                            ->format('Y-m-d')
                        . ' '
                        . $scheduledEnd
                    );


                /**
                 * SHIFT MALAM
                 */
                if (
                    $shift
                    &&
                    $shift->isOvernight()
                ) {
                    $scheduledEndDateTime
                        ->addDay();
                } elseif (
                    $scheduledStartDateTime
                    &&
                    $scheduledEndDateTime
                        ->lessThanOrEqualTo(
                            $scheduledStartDateTime
                        )
                ) {
                    $scheduledEndDateTime
                        ->addDay();
                }

            } catch (\Throwable $e) {
                Log::warning(
                    'INVALID ATTENDANCE END TIME',
                    [
                        'attendance_id' =>
                            $attendance->id,

                        'scheduled_end' =>
                            $scheduledEnd,
                    ]
                );
            }
        }


        /**
         * =====================================================
         * WORK MINUTES
         * =====================================================
         */
        $workMinutes =
            max(
                0,
                $checkIn->diffInMinutes(
                    $now
                )
            );


        /**
         * =====================================================
         * BREAK
         * =====================================================
         */
        if (
            $shift
            &&
            method_exists(
                $shift,
                'hasBreak'
            )
            &&
            $shift->hasBreak()
        ) {
            try {
                $breakStartValue =
                    $this->getTimeFromModel(
                        $shift,
                        [
                            'break_start',
                        ]
                    );

                $breakEndValue =
                    $this->getTimeFromModel(
                        $shift,
                        [
                            'break_end',
                        ]
                    );

                if (
                    $breakStartValue
                    &&
                    $breakEndValue
                ) {
                    $breakStart =
                        Carbon::parse(
                            $attendanceDate
                                ->format('Y-m-d')
                            . ' '
                            . $breakStartValue
                        );

                    $breakEnd =
                        Carbon::parse(
                            $attendanceDate
                                ->format('Y-m-d')
                            . ' '
                            . $breakEndValue
                        );

                    if (
                        $breakEnd
                            ->lessThanOrEqualTo(
                                $breakStart
                            )
                    ) {
                        $breakEnd->addDay();
                    }


                    if (
                        $shift->isOvernight()
                        &&
                        $scheduledStartDateTime
                        &&
                        $breakStart->lessThan(
                            $scheduledStartDateTime
                        )
                    ) {
                        $breakStart->addDay();
                        $breakEnd->addDay();
                    }


                    $overlapStart =
                        $checkIn->greaterThan(
                            $breakStart
                        )
                            ? $checkIn
                            : $breakStart;

                    $overlapEnd =
                        $now->lessThan(
                            $breakEnd
                        )
                            ? $now
                            : $breakEnd;

                    if (
                        $overlapEnd
                            ->greaterThan(
                                $overlapStart
                            )
                    ) {
                        $breakMinutes =
                            $overlapStart
                                ->diffInMinutes(
                                    $overlapEnd
                                );

                        $workMinutes =
                            max(
                                0,
                                $workMinutes
                                -
                                $breakMinutes
                            );
                    }
                }

            } catch (\Throwable $e) {
                Log::warning(
                    'Gagal menghitung waktu istirahat.',
                    [
                        'attendance_id' =>
                            $attendance->id,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }


        /**
         * =====================================================
         * OVERTIME
         * =====================================================
         */
        $actualOvertimeMinutes =
            0;

        if (
            $scheduledEndDateTime
            &&
            $now->greaterThan(
                $scheduledEndDateTime
            )
        ) {
            $actualOvertimeMinutes =
                $scheduledEndDateTime
                    ->diffInMinutes(
                        $now
                    );
        }

        $overtimeMinutes =
            max(
                0,
                $actualOvertimeMinutes
            );

        $overtimeApprovalRequired =
            $overtimeMinutes > 0;


        /**
         * =====================================================
         * NOTE
         * =====================================================
         */
        $note =
            'Absensi keluar menggunakan pengenalan wajah dan geolocation.';

        if (
            $overtimeMinutes > 0
        ) {
            $overtimeDisplay =
                $this->formatDuration(
                    $overtimeMinutes
                );

            $note .=
                ' Lembur aktual: '
                . $overtimeDisplay
                . '. Menunggu proses persetujuan lembur.';
        }


        /**
         * =====================================================
         * SIMPAN FOTO
         * =====================================================
         */
        $photoPath =
            $this->saveAttendancePhoto(
                $binary,
                'out',
                $employee->id
            );

        if (!$photoPath) {
            DB::rollBack();
            $transactionStarted = false;

            return response()->json([
                'status' => false,

                'message' =>
                    'Foto absensi keluar gagal disimpan.',
            ], 500);
        }


        /**
         * =====================================================
         * UPDATE ATTENDANCE
         * =====================================================
         */
        $attendance->check_out =
            $now;

        $attendance->check_out_latitude =
            $gpsLatitude;

        $attendance->check_out_longitude =
            $gpsLongitude;

        $attendance->check_out_distance =
            $calculatedDistanceRounded;

        $attendance->check_out_photo =
            $photoPath;

        $attendance->work_minutes =
            $workMinutes;

        $attendance->overtime_minutes =
            $overtimeMinutes;

        $attendance->approved_overtime_minutes =
            0;

        $attendance->note =
            $note;

        $attendance->save();


        /**
         * =====================================================
         * BUAT / UPDATE OVERTIME
         * =====================================================
         */
        if (
            $overtimeMinutes > 0
        ) {
            $dayType =
                $attendance->is_sunday
                    ? 'sunday'
                    : 'normal';

            Overtime::updateOrCreate(
                [
                    'attendance_id' =>
                        $attendance->id,
                ],
                [
                    'employee_id' =>
                        $attendance->employee_id,

                    'overtime_date' =>
                        $attendance->attendance_date,

                    'actual_minutes' =>
                        $overtimeMinutes,

                    'approved_minutes' =>
                        0,

                    'day_type' =>
                        $dayType,

                    'status' =>
                        Overtime::STATUS_PENDING,

                    'approved_by' =>
                        null,

                    'approved_at' =>
                        null,

                    'correction_reason' =>
                        null,

                    'note' =>
                        'Lembur dibuat otomatis berdasarkan waktu absensi keluar.',
                ]
            );
        }


        /**
         * =====================================================
         * COMMIT
         * =====================================================
         */
        DB::commit();
        $transactionStarted = false;


        /**
         * =====================================================
         * RESPONSE
         * =====================================================
         */
        return response()->json([
            'status' =>
                true,

            'recognized' =>
                true,

            'geofence' =>
                true,

            'attendance_mode' =>
                'check_out',

            'message' =>
                $overtimeMinutes > 0
                    ? 'Absensi keluar berhasil disimpan. Lembur '
                    . $this->formatDuration($overtimeMinutes)
                    . ' menunggu persetujuan.'
                    : 'Absensi keluar berhasil disimpan.',

            'employee' => [
                'id' =>
                    $employee->id,

                'name' =>
                    $employee->name,

                'nik' =>
                    $employee->nik,
            ],

            'location' => [
                'id' =>
                    $location->id,

                'name' =>
                    $location->name,

                'distance' =>
                    $calculatedDistanceRounded,

                'radius' =>
                    round(
                        $location->radius
                    ),
            ],

            'attendance' => [
                'id' =>
                    $attendance->id,

                'date' =>
                    Carbon::parse(
                        $attendance->attendance_date
                    )->format('d-m-Y'),

                'check_in' =>
                    $attendance->check_in
                        ? Carbon::parse(
                            $attendance->check_in
                        )->format('H:i:s')
                        : null,

                'check_out' =>
                    $attendance->check_out
                        ? Carbon::parse(
                            $attendance->check_out
                        )->format('H:i:s')
                        : null,

                'status' =>
                    $attendance->status,

                'late_minutes' =>
                    (int)
                    (
                        $attendance->late_minutes
                        ?? 0
                    ),

                'work_minutes' =>
                    (int)
                    (
                        $attendance->work_minutes
                        ?? 0
                    ),

                'overtime_minutes' =>
                    (int)
                    (
                        $attendance->overtime_minutes
                        ?? 0
                    ),

                'actual_overtime_minutes' =>
                    (int)
                    $actualOvertimeMinutes,

                'approved_overtime_minutes' =>
                    (int)
                    (
                        $attendance
                            ->approved_overtime_minutes
                        ?? 0
                    ),

                'overtime_approval_required' =>
                    $overtimeApprovalRequired,

                'overtime_display' =>
                    $overtimeMinutes > 0
                        ? $this->formatDuration($overtimeMinutes)
                        : null,
            ],
        ]);

    }


    /**
     * =========================================================
     * FORMAT DURASI
     * =========================================================
     */
    private function formatDuration(int $minutes): string
    {
        $minutes = max(0, $minutes);

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            return $hours . ' jam ' . $remainingMinutes . ' menit';
        }

        if ($hours > 0) {
            return $hours . ' jam';
        }

        return $remainingMinutes . ' menit';
    }


    /**
     * =========================================================
     * VERIFIKASI WAJAH UNTUK KONFIRMASI
     * =========================================================
     *
     * Backend memanggil Python sekali lagi.
     *
     * Tujuannya supaya user tidak bisa memanipulasi:
     *
     * employee_id
     * recognized
     * atau response Javascript.
     *
     * Foto harus benar-benar cocok dengan employee.
     */
    private function verifyAttendanceFace(
        string $binary,
        int $employeeId
    ): array {
        try {
            $faceApiUrl =
                env(
                    'FACE_API_URL',
                    'http://127.0.0.1:5000'
                );

            $faceApiUrl =
                rtrim(
                    trim($faceApiUrl),
                    '/'
                );

            $response =
                Http::timeout(30)
                    ->acceptJson()
                    ->attach(
                        'image',
                        $binary,
                        'attendance_verify.jpg'
                    )
                    ->post(
                        $faceApiUrl
                        . '/recognize'
                    );

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' =>
                        'Server Face Recognition gagal memverifikasi wajah.',
                ];
            }

            $data =
                $response->json();

            if (
                !is_array($data)
                ||
                empty($data['status'])
            ) {
                return [
                    'success' => false,
                    'message' =>
                        $data['message']
                        ??
                        'Wajah tidak dapat diverifikasi.',
                ];
            }


            $inputEncoding =
                $data['face_encoding']
                ??
                $data['encoding']
                ??
                null;

            if (is_string($inputEncoding)) {
                $inputEncoding =
                    json_decode(
                        $inputEncoding,
                        true
                    );
            }

            if (
                !is_array($inputEncoding)
                ||
                count($inputEncoding) !== 128
            ) {
                return [
                    'success' => false,
                    'message' =>
                        'Encoding wajah tidak valid.',
                ];
            }

            foreach (
                $inputEncoding
                as $index => $value
            ) {
                if (!is_numeric($value)) {
                    return [
                        'success' => false,
                        'message' =>
                            'Encoding wajah mengandung data tidak valid.',
                    ];
                }

                $inputEncoding[$index] =
                    (float) $value;
            }


            /**
             * =====================================================
             * HANYA FACE MILIK EMPLOYEE
             * =====================================================
             */
            $faces =
                EmployeeFace::query()
                    ->where(
                        'employee_id',
                        $employeeId
                    )
                    ->where(
                        'is_active',
                        true
                    )
                    ->get();

            if ($faces->isEmpty()) {
                return [
                    'success' => false,
                    'message' =>
                        'Belum ada wajah yang terdaftar untuk karyawan ini.',
                ];
            }


            $threshold =
                (float)
                env(
                    'FACE_RECOGNITION_THRESHOLD',
                    0.55
                );

            if ($threshold <= 0) {
                $threshold = 0.55;
            }

            $bestDistance =
                PHP_FLOAT_MAX;


            foreach (
                $faces
                as $face
            ) {
                $knownEncoding =
                    $face->face_encoding;

                if (
                    is_string(
                        $knownEncoding
                    )
                ) {
                    $knownEncoding =
                        json_decode(
                            $knownEncoding,
                            true
                        );
                }

                if (
                    !is_array(
                        $knownEncoding
                    )
                    ||
                    count($knownEncoding) !== 128
                ) {
                    continue;
                }

                $valid = true;

                foreach (
                    $knownEncoding
                    as $value
                ) {
                    if (!is_numeric($value)) {
                        $valid = false;
                        break;
                    }
                }

                if (!$valid) {
                    continue;
                }


                $distance = 0.0;

                for (
                    $i = 0;
                    $i < 128;
                    $i++
                ) {
                    $difference =
                        $inputEncoding[$i]
                        -
                        (float)
                        $knownEncoding[$i];

                    $distance +=
                        $difference
                        *
                        $difference;
                }

                $distance =
                    sqrt(
                        $distance
                    );

                if (
                    $distance <
                    $bestDistance
                ) {
                    $bestDistance =
                        $distance;
                }
            }


            if (
                !is_finite(
                    $bestDistance
                )
                ||
                $bestDistance >
                $threshold
            ) {
                return [
                    'success' => false,
                    'message' =>
                        'Wajah tidak sesuai dengan akun karyawan Anda.',
                    'distance' =>
                        is_finite(
                            $bestDistance
                        )
                            ? round(
                                $bestDistance,
                                4
                            )
                            : null,
                ];
            }


            return [
                'success' =>
                    true,

                'distance' =>
                    round(
                        $bestDistance,
                        4
                    ),
            ];

        } catch (ConnectionException $e) {
            Log::error(
                'ATTENDANCE FACE VERIFY CONNECTION ERROR',
                [
                    'employee_id' =>
                        $employeeId,

                    'message' =>
                        $e->getMessage(),
                ]
            );

            return [
                'success' => false,
                'message' =>
                    'Server Face Recognition tidak dapat dihubungi.',
            ];

        } catch (\Throwable $e) {
            Log::error(
                'ATTENDANCE FACE VERIFY ERROR',
                [
                    'employee_id' =>
                        $employeeId,

                    'message' =>
                        $e->getMessage(),
                ]
            );

            return [
                'success' => false,
                'message' =>
                    'Gagal memverifikasi wajah karyawan.',
            ];
        }
    }


    /**
     * =========================================================
     * TENTUKAN APAKAH REQUEST DARI EMPLOYEE
     * =========================================================
     */
    private function isEmployeeAttendanceRequest(
        Request $request
    ): bool {
        $routeName =
            (string)
            (
                $request
                    ->route()
                    ?->getName()
                ?? ''
            );

        /**
         * Jika route area employee.
         */
        if (
            str_starts_with(
                $routeName,
                'employee.'
            )
            ||
            str_contains(
                $routeName,
                '.employee.'
            )
        ) {
            return true;
        }


        /**
         * Cek role.
         */
        $user =
            auth()->user();

        if (!$user) {
            return false;
        }

        $role =
            strtolower(
                trim(
                    (string)
                    ($user->role ?? '')
                )
            );

        return in_array(
            $role,
            [
                'employee',
                'karyawan',
                'staff',
            ],
            true
        );
    }


    /**
     * =========================================================
     * RESOLVE EMPLOYEE
     * =========================================================
     */
    private function resolveAttendanceEmployee(
        Request $request
    ): ?Employee {
        $user =
            auth()->user();

        if (!$user) {
            return null;
        }


        /**
         * =====================================================
         * EMPLOYEE
         * =====================================================
         *
         * Jangan percaya employee_id dari browser.
         */
        if (
            $this->isEmployeeAttendanceRequest(
                $request
            )
        ) {
            return $this->findEmployeeFromUser(
                $user
            );
        }


        /**
         * =====================================================
         * ADMIN / HR / OWNER
         * =====================================================
         */
        if (
            $request->filled(
                'employee_id'
            )
        ) {
            return Employee::with([
                'location',
                'departmentRelation',
            ])
                ->find(
                    $request->integer(
                        'employee_id'
                    )
                );
        }


        return null;
    }


    /**
     * =========================================================
     * AMBIL JAM DARI SCHEDULE ATAU SHIFT
     * =========================================================
     */
    private function getScheduleTime(
        $schedule,
        $shift,
        array $fields
    ): ?string {
        $value =
            $this->getTimeFromModel(
                $schedule,
                $fields
            );

        if ($value) {
            return $value;
        }

        return $this->getTimeFromModel(
            $shift,
            $fields
        );
    }


    /**
     * =========================================================
     * AMBIL TIME DARI MODEL
     * =========================================================
     */
    private function getTimeFromModel(
        $model,
        array $fields
    ): ?string {
        if (!$model) {
            return null;
        }

        $attributes =
            $model->getAttributes();

        foreach (
            $fields
            as $field
        ) {
            if (
                array_key_exists(
                    $field,
                    $attributes
                )
                &&
                !empty(
                    $attributes[$field]
                )
            ) {
                return
                    (string)
                    $attributes[$field];
            }
        }

        return null;
    }


    /**
     * =========================================================
     * TOLERANSI SHIFT
     * =========================================================
     */
    private function getLateTolerance(
        $shift
    ): int {
        $default =
            15;

        try {
            if (
                $shift
                &&
                method_exists(
                    $shift,
                    'getLateTolerance'
                )
            ) {
                $value =
                    $shift
                        ->getLateTolerance();

                if (
                    is_numeric($value)
                ) {
                    return max(
                        0,
                        (int) $value
                    );
                }
            }
        } catch (\Throwable $e) {
            Log::warning(
                'Gagal membaca toleransi shift.',
                [
                    'shift_id' =>
                        $shift->id ?? null,

                    'error' =>
                        $e->getMessage(),
                ]
            );
        }

        return $default;
    }


    /**
     * =========================================================
     * WAKTU ABSENSI
     * =========================================================
     *
     * TIDAK ADA TEST MODE.
     * Selalu menggunakan waktu server Laravel.
     */
    private function getAttendanceNow(): Carbon
    {
     if (
        filter_var(
            env('ATTENDANCE_TEST_MODE', false),
            FILTER_VALIDATE_BOOLEAN
        )
        &&
        env('ATTENDANCE_TEST_DATETIME')
    ) {
        return Carbon::parse(
            env('ATTENDANCE_TEST_DATETIME')
        );
    }

    return now();
    }


    /**
     * =========================================================
     * SIMPAN FOTO ABSENSI
     * =========================================================
     */
    private function saveAttendancePhoto(
        string $binary,
        string $type,
        int $employeeId
    ): ?string {
        try {
            $directory =
                public_path(
                    'uploads/attendance'
                );

            if (!is_dir($directory)) {
                if (
                    !mkdir(
                        $directory,
                        0755,
                        true
                    )
                    &&
                    !is_dir(
                        $directory
                    )
                ) {
                    return null;
                }
            }

            $prefix =
                $type === 'in'
                    ? 'attendance_in_'
                    : 'attendance_out_';

            $fileName =
                $prefix
                . $employeeId
                . '_'
                . now()->format(
                    'Ymd_His'
                )
                . '_'
                . uniqid()
                . '.jpg';

            $filePath =
                $directory
                . DIRECTORY_SEPARATOR
                . $fileName;

            $saved =
                file_put_contents(
                    $filePath,
                    $binary
                );

            if ($saved === false) {
                return null;
            }

            return
                'uploads/attendance/'
                . $fileName;

        } catch (\Throwable $e) {
            Log::error(
                'SAVE ATTENDANCE PHOTO ERROR',
                [
                    'employee_id' =>
                        $employeeId,

                    'type' =>
                        $type,

                    'message' =>
                        $e->getMessage(),
                ]
            );

            return null;
        }
    }


    /**
     * =========================================================
     * RIWAYAT ABSENSI KARYAWAN
     * =========================================================
     */
    public function history(Request $request)
    {
        try {
            $user =
                auth()->user();

            if (!$user) {
                return redirect()
                    ->route('login');
            }


            /**
             * =====================================================
             * EMPLOYEE DARI LOGIN
             * =====================================================
             */
            $employee =
                $this->findEmployeeFromUser(
                    $user
                );


            /**
             * =====================================================
             * BULAN
             * =====================================================
             */
            $selectedMonth =
                $request->input(
                    'month',
                    now()->format('Y-m')
                );

            try {
                $monthDate =
                    Carbon::createFromFormat(
                        'Y-m',
                        $selectedMonth
                    );

                if (
                    $monthDate->format('Y-m')
                    !==
                    $selectedMonth
                ) {
                    throw new \Exception(
                        'Format bulan tidak valid.'
                    );
                }

            } catch (\Throwable $e) {
                $selectedMonth =
                    now()->format('Y-m');

                $monthDate =
                    Carbon::createFromFormat(
                        'Y-m',
                        $selectedMonth
                    );
            }


            /**
             * =====================================================
             * STATUS
             * =====================================================
             */
            $selectedStatus =
                strtolower(
                    trim(
                        (string)
                        $request->input(
                            'status',
                            ''
                        )
                    )
                );

            $allowedStatuses = [
                '',
                'hadir',
                'present',
                'terlambat',
                'alpha',
                'tidak_hadir',
            ];

            if (
                !in_array(
                    $selectedStatus,
                    $allowedStatuses,
                    true
                )
            ) {
                $selectedStatus = '';
            }


            /**
             * =====================================================
             * EMPLOYEE TIDAK DITEMUKAN
             * =====================================================
             */
            if (!$employee) {
                Log::warning(
                    'Employee login tidak ditemukan.',
                    [
                        'user_id' =>
                            $user->id,

                        'user_email' =>
                            $user->email ?? null,
                    ]
                );

                return view(
                    'employee.history',
                    [
                        'attendances' =>
                            collect(),

                        'employee' =>
                            null,

                        'selectedMonth' =>
                            $selectedMonth,

                        'selectedStatus' =>
                            $selectedStatus,

                        'statusFilter' =>
                            $selectedStatus,

                        'totalHadir' =>
                            0,

                        'totalTerlambat' =>
                            0,

                        'totalTidakHadir' =>
                            0,

                        'totalWorkMinutes' =>
                            0,
                    ]
                );
            }


            /**
             * =====================================================
             * TANGGAL
             * =====================================================
             */
            $startDate =
                $monthDate
                    ->copy()
                    ->startOfMonth()
                    ->format('Y-m-d');

            $endDate =
                $monthDate
                    ->copy()
                    ->endOfMonth()
                    ->format('Y-m-d');


            /**
             * =====================================================
             * BASE QUERY
             * =====================================================
             */
            $baseQuery =
                Attendance::query()
                    ->where(
                        'employee_id',
                        $employee->id
                    )
                    ->whereBetween(
                        'attendance_date',
                        [
                            $startDate,
                            $endDate,
                        ]
                    );


            /**
             * =====================================================
             * SUMMARY
             * =====================================================
             */
            $totalHadir =
                (clone $baseQuery)
                    ->whereIn(
                        'status',
                        [
                            'hadir',
                            'present',
                            'terlambat',
                        ]
                    )
                    ->count();

            $totalTerlambat =
                (clone $baseQuery)
                    ->where(
                        'status',
                        'terlambat'
                    )
                    ->count();

            $totalTidakHadir =
                (clone $baseQuery)
                    ->whereIn(
                        'status',
                        [
                            'alpha',
                            'tidak_hadir',
                        ]
                    )
                    ->count();

            $totalWorkMinutes =
                (int)
                (clone $baseQuery)
                    ->sum(
                        'work_minutes'
                    );


            /**
             * =====================================================
             * RIWAYAT
             * =====================================================
             */
            $attendances =
                (clone $baseQuery)
                    ->with([
                        'employee',
                        'shift',
                        'employeeSchedule',
                        'location',
                    ])
                    ->when(
                        $selectedStatus !== '',
                        function ($query) use (
                            $selectedStatus
                        ) {
                            if (
                                $selectedStatus ===
                                    'alpha'
                                ||
                                $selectedStatus ===
                                    'tidak_hadir'
                            ) {
                                $query->whereIn(
                                    'status',
                                    [
                                        'alpha',
                                        'tidak_hadir',
                                    ]
                                );

                                return;
                            }

                            if (
                                $selectedStatus ===
                                    'hadir'
                                ||
                                $selectedStatus ===
                                    'present'
                            ) {
                                $query->whereIn(
                                    'status',
                                    [
                                        'hadir',
                                        'present',
                                    ]
                                );

                                return;
                            }

                            $query->where(
                                'status',
                                $selectedStatus
                            );
                        }
                    )
                    ->orderByDesc(
                        'attendance_date'
                    )
                    ->orderByDesc(
                        'check_in'
                    )
                    ->get();


            /**
             * =====================================================
             * LOG
             * =====================================================
             */
            Log::info(
                'EMPLOYEE HISTORY LOADED',
                [
                    'user_id' =>
                        $user->id,

                    'employee_id' =>
                        $employee->id,

                    'month' =>
                        $selectedMonth,

                    'status' =>
                        $selectedStatus,

                    'attendance_count' =>
                        $attendances->count(),
                ]
            );


            return view(
                'employee.history',
                compact(
                    'attendances',
                    'employee',
                    'selectedMonth',
                    'selectedStatus',
                    'totalHadir',
                    'totalTerlambat',
                    'totalTidakHadir',
                    'totalWorkMinutes'
                )
                +
                [
                    'statusFilter' =>
                        $selectedStatus,
                ]
            );

        } catch (\Throwable $e) {
            Log::error(
                'EMPLOYEE ATTENDANCE HISTORY ERROR',
                [
                    'message' =>
                        $e->getMessage(),

                    'file' =>
                        $e->getFile(),

                    'line' =>
                        $e->getLine(),

                    'user_id' =>
                        auth()->id(),
                ]
            );

            return back()->with(
                'error',
                'Gagal memuat riwayat absensi: '
                . $e->getMessage()
            );
        }
    }


    /**
     * =========================================================
     * CARI EMPLOYEE DARI USER LOGIN
     * =========================================================
     *
     * Urutan:
     *
     * 1. users.employee_id
     * 2. employees.user_id
     * 3. employees.email
     * 4. employees.id = users.id
     */
    private function findEmployeeFromUser(
        $user
    ): ?Employee {
        try {
            /**
             * =====================================================
             * 1. users.employee_id
             * =====================================================
             */
            if (
                Schema::hasColumn(
                    'users',
                    'employee_id'
                )
                &&
                !empty(
                    $user->employee_id
                )
            ) {
                $employee =
                    Employee::with([
                        'departmentRelation',
                        'location',
                    ])
                        ->find(
                            $user->employee_id
                        );

                if ($employee) {
                    return $employee;
                }
            }


            /**
             * =====================================================
             * 2. employees.user_id
             * =====================================================
             */
            if (
                Schema::hasColumn(
                    'employees',
                    'user_id'
                )
            ) {
                $employee =
                    Employee::with([
                        'departmentRelation',
                        'location',
                    ])
                        ->where(
                            'user_id',
                            $user->id
                        )
                        ->first();

                if ($employee) {
                    return $employee;
                }
            }


            /**
             * =====================================================
             * 3. EMAIL
             * =====================================================
             */
            if (
                Schema::hasColumn(
                    'employees',
                    'email'
                )
                &&
                !empty(
                    $user->email
                )
            ) {
                $employee =
                    Employee::with([
                        'departmentRelation',
                        'location',
                    ])
                        ->where(
                            'email',
                            $user->email
                        )
                        ->first();

                if ($employee) {
                    return $employee;
                }
            }


            /**
             * =====================================================
             * 4. FALLBACK ID
             * =====================================================
             */
            $employee =
                Employee::with([
                    'departmentRelation',
                    'location',
                ])
                    ->find(
                        $user->id
                    );

            if ($employee) {
                return $employee;
            }

            return null;

        } catch (\Throwable $e) {
            Log::error(
                'FIND EMPLOYEE FROM USER ERROR',
                [
                    'user_id' =>
                        $user->id ?? null,

                    'message' =>
                        $e->getMessage(),
                ]
            );

            return null;
        }
    }


    /**
     * =========================================================
     * HITUNG JARAK GPS
     * =========================================================
     */
    private function calculateDistance(
        float $latitudeFrom,
        float $longitudeFrom,
        float $latitudeTo,
        float $longitudeTo
    ): float {
        $earthRadius =
            6371000;

        $latFrom =
            deg2rad(
                $latitudeFrom
            );

        $latTo =
            deg2rad(
                $latitudeTo
            );

        $latDifference =
            deg2rad(
                $latitudeTo
                -
                $latitudeFrom
            );

        $lonDifference =
            deg2rad(
                $longitudeTo
                -
                $longitudeFrom
            );

        $a =
            sin(
                $latDifference / 2
            )
            *
            sin(
                $latDifference / 2
            )
            +
            cos($latFrom)
            *
            cos($latTo)
            *
            sin(
                $lonDifference / 2
            )
            *
            sin(
                $lonDifference / 2
            );

        $a =
            min(
                1,
                max(
                    0,
                    $a
                )
            );

        $c =
            2
            *
            atan2(
                sqrt($a),
                sqrt(1 - $a)
            );

        return
            $earthRadius
            *
            $c;
    }

    
/**
 * MULAI SESI LEMBUR KARYAWAN
 */
public function startOvertimeSession(Request $request)
{
    $verified = $this->verifyOvertimeRequest($request);

    if ($verified instanceof \Illuminate\Http\JsonResponse) {
        return $verified;
    }

    [
        'employee' => $employee,
        'binary' => $binary,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'distance' => $distance,
    ] = $verified;

    $validator = Validator::make($request->all(), [
        'source' => ['required', 'in:scheduled,ad_hoc'],
        'schedule_employee_id' => ['nullable', 'integer'],
        'reason' => ['nullable', 'string', 'max:5000'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Data lembur tidak valid.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $source = $request->input('source');

    if ($source === OvertimeSession::SOURCE_AD_HOC
        && !trim((string) $request->input('reason'))) {
        return response()->json([
            'status' => false,
            'message' => 'Alasan lembur di luar jadwal wajib diisi.',
        ], 422);
    }

    $scheduleEmployee = null;

    if ($source === OvertimeSession::SOURCE_SCHEDULED) {
        if (!$request->filled('schedule_employee_id')) {
            return response()->json([
                'status' => false,
                'message' => 'Pilih jadwal lembur yang ditugaskan kepada Anda.',
            ], 422);
        }

        $scheduleEmployee = OvertimeScheduleEmployee::query()
            ->with('schedule')
            ->whereKey($request->integer('schedule_employee_id'))
            ->where('employee_id', $employee->id)
            ->where('status', 'assigned')
            ->whereHas('schedule', function ($query) {
                $query->where('status', 'published');
            })
            ->first();

        if (!$scheduleEmployee || !$scheduleEmployee->schedule) {
            return response()->json([
                'status' => false,
                'message' => 'Jadwal lembur tidak ditemukan atau belum dipublikasikan.',
            ], 422);
        }

        $schedule = $scheduleEmployee->schedule;
        $today = $this->getAttendanceNow()->toDateString();

        if ($today < $schedule->start_date->toDateString()
            || $today > $schedule->end_date->toDateString()) {
            return response()->json([
                'status' => false,
                'message' => 'Hari ini berada di luar tanggal jadwal lembur.',
            ], 422);
        }
    }

    $photoPath = null;

    try {
        $now = $this->getAttendanceNow();

        $session = DB::transaction(function () use (
            $employee,
            $scheduleEmployee,
            $source,
            $request,
            $binary,
            $latitude,
            $longitude,
            $distance,
            $now,
            &$photoPath
        ) {
            $activeSession = OvertimeSession::query()
                ->where('employee_id', $employee->id)
                ->where('status', OvertimeSession::STATUS_IN_PROGRESS)
                ->lockForUpdate()
                ->first();

            if ($activeSession) {
                throw new \RuntimeException(
                    'Anda masih memiliki sesi lembur yang belum diselesaikan.'
                );
            }

            $photoPath = $this->saveAttendancePhoto(
                $binary,
                'in',
                (int) $employee->id
            );

            if (!$photoPath) {
                throw new \RuntimeException(
                    'Foto mulai lembur gagal disimpan.'
                );
            }

            return OvertimeSession::create([
                'employee_id' => $employee->id,
                'overtime_schedule_employee_id' => $scheduleEmployee?->id,
                'started_at' => $now,
                'ended_at' => null,
                'actual_minutes' => 0,
                'approved_minutes' => 0,
                'source' => $source,
                'status' => OvertimeSession::STATUS_IN_PROGRESS,
                'day_type' => 'normal',
                'check_in_photo' => $photoPath,
                'check_in_latitude' => $latitude,
                'check_in_longitude' => $longitude,
                'check_in_distance' => (int) round($distance),
                'check_in_face_verified' => true,
                'reason' => $request->input('reason'),
                'note' => 'Sesi lembur dimulai melalui verifikasi wajah.',
            ]);
        });

        return response()->json([
            'status' => true,
            'message' => 'Mulai lembur berhasil dicatat. Jangan lupa melakukan selesai lembur.',
            'session' => [
                'id' => $session->id,
                'started_at' => $session->started_at?->format('Y-m-d H:i:s'),
                'status' => $session->status,
                'source' => $session->source,
            ],
        ]);
    } catch (\RuntimeException $e) {
        if ($photoPath) {
            $fullPath = public_path($photoPath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ], 422);
    } catch (\Throwable $e) {
        if ($photoPath) {
            $fullPath = public_path($photoPath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        Log::error('Gagal memulai sesi lembur.', [
            'employee_id' => $employee->id,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan saat memulai lembur.',
        ], 500);
    }
}

/**
 * SELESAI SESI LEMBUR KARYAWAN
 */
public function finishOvertimeSession(Request $request)
{
    $verified = $this->verifyOvertimeRequest($request);

    if ($verified instanceof \Illuminate\Http\JsonResponse) {
        return $verified;
    }

    [
        'employee' => $employee,
        'binary' => $binary,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'distance' => $distance,
    ] = $verified;

    $photoPath = null;

    try {
        $now = $this->getAttendanceNow();

        $session = DB::transaction(function () use (
            $employee,
            $binary,
            $latitude,
            $longitude,
            $distance,
            $now,
            &$photoPath
        ) {
            $session = OvertimeSession::query()
                ->where('employee_id', $employee->id)
                ->where('status', OvertimeSession::STATUS_IN_PROGRESS)
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->latest('started_at')
                ->first();

            if (!$session) {
                throw new \RuntimeException(
                    'Tidak ada sesi lembur aktif untuk diselesaikan.'
                );
            }

            if ($now->lessThan($session->started_at)) {
                throw new \RuntimeException(
                    'Waktu server tidak valid. Sesi lembur tidak dapat diselesaikan.'
                );
            }

            $photoPath = $this->saveAttendancePhoto(
                $binary,
                'out',
                (int) $employee->id
            );

            if (!$photoPath) {
                throw new \RuntimeException(
                    'Foto selesai lembur gagal disimpan.'
                );
            }

            $actualMinutes = (int) floor(
                $session->started_at->diffInSeconds($now) / 60
            );

            $session->ended_at = $now;
            $session->actual_minutes = max(0, $actualMinutes);
            $session->approved_minutes = 0;
            $session->status = OvertimeSession::STATUS_PENDING;
            $session->check_out_photo = $photoPath;
            $session->check_out_latitude = $latitude;
            $session->check_out_longitude = $longitude;
            $session->check_out_distance = (int) round($distance);
            $session->check_out_face_verified = true;
            $session->note = 'Sesi selesai; menunggu pemeriksaan dan persetujuan Admin/HR.';
            $session->save();

            return $session;
        });

        return response()->json([
            'status' => true,
            'message' => 'Selesai lembur berhasil dicatat dan menunggu persetujuan Admin/HR.',
            'session' => [
                'id' => $session->id,
                'started_at' => $session->started_at?->format('Y-m-d H:i:s'),
                'ended_at' => $session->ended_at?->format('Y-m-d H:i:s'),
                'actual_minutes' => $session->actual_minutes,
                'status' => $session->status,
            ],
        ]);
    } catch (\RuntimeException $e) {
        if ($photoPath) {
            $fullPath = public_path($photoPath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ], 422);
    } catch (\Throwable $e) {
        if ($photoPath) {
            $fullPath = public_path($photoPath);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        Log::error('Gagal menyelesaikan sesi lembur.', [
            'employee_id' => $employee->id,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Terjadi kesalahan saat menyelesaikan lembur.',
        ], 500);
    }
}

/**
 * VALIDASI WAJAH, FOTO, DAN GEOFENCE UNTUK SESI LEMBUR
 *
 * Mengembalikan data terverifikasi atau respons JSON jika gagal.
 */
private function verifyOvertimeRequest(Request $request): array|\Illuminate\Http\JsonResponse
{
    $validator = Validator::make($request->all(), [
        'image' => ['required', 'string'],
        'latitude' => ['required', 'numeric', 'between:-90,90'],
        'longitude' => ['required', 'numeric', 'between:-180,180'],
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Foto dan koordinat GPS wajib dikirim.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Silakan login kembali.',
        ], 401);
    }

    // Identitas karyawan selalu diambil dari akun yang sedang login.
    $employee = $this->findEmployeeFromUser($user);

    if (!$employee) {
        return response()->json([
            'status' => false,
            'message' => 'Akun ini belum terhubung dengan data karyawan.',
        ], 422);
    }

    $image = $request->input('image');

    if (!preg_match('/^data:image\/jpeg;base64,/', $image)) {
        return response()->json([
            'status' => false,
            'message' => 'Foto harus berupa gambar JPEG hasil kamera.',
        ], 422);
    }

    $base64 = substr($image, strpos($image, ',') + 1);
    $binary = base64_decode($base64, true);

    if ($binary === false || strlen($binary) === 0 || strlen($binary) > 6 * 1024 * 1024) {
        return response()->json([
            'status' => false,
            'message' => 'Data foto tidak valid atau melebihi batas 6 MB.',
        ], 422);
    }

    $imageInfo = @getimagesizefromstring($binary);

    if (!$imageInfo || ($imageInfo['mime'] ?? '') !== 'image/jpeg') {
        return response()->json([
            'status' => false,
            'message' => 'File yang dikirim bukan gambar JPEG yang valid.',
        ], 422);
    }

    $face = $this->verifyAttendanceFace($binary, (int) $employee->id);

    if (!($face['success'] ?? false)) {
        return response()->json([
            'status' => false,
            'message' => $face['message'] ?? 'Verifikasi wajah gagal.',
        ], 422);
    }

    $employee->loadMissing('location');
    $location = $employee->location;

    if (!$location || !$location->isActive()) {
        return response()->json([
            'status' => false,
            'message' => 'Lokasi kerja karyawan tidak tersedia atau tidak aktif.',
        ], 422);
    }

    if (
        $location->latitude === null ||
        $location->longitude === null ||
        $location->radius === null ||
        (float) $location->radius <= 0
    ) {
        return response()->json([
            'status' => false,
            'message' => 'Koordinat atau radius geofence belum dikonfigurasi.',
        ], 422);
    }

    $latitude = (float) $request->input('latitude');
    $longitude = (float) $request->input('longitude');

    $distance = $this->calculateDistance(
        $latitude,
        $longitude,
        (float) $location->latitude,
        (float) $location->longitude
    );

    if ($distance > (float) $location->radius) {
        return response()->json([
            'status' => false,
            'message' => 'Anda berada di luar radius lokasi kerja.',
            'distance' => (int) round($distance),
            'radius' => (int) $location->radius,
        ], 422);
    }

    return [
        'employee' => $employee,
        'binary' => $binary,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'distance' => $distance,
    ];
}


public function employeeOvertimeOptions()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Silakan login kembali.',
        ], 401);
    }

    $employee = $this->findEmployeeFromUser($user);

    if (!$employee) {
        return response()->json([
            'status' => false,
            'message' => 'Akun belum terhubung dengan data karyawan.',
        ], 422);
    }

    $today = $this->getAttendanceNow()->toDateString();

    $assignments = OvertimeScheduleEmployee::query()
        ->with('schedule')
        ->where('employee_id', $employee->id)
        ->where('status', 'assigned')
        ->whereHas('schedule', function ($query) use ($today) {
            $query->where('status', 'published')
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today);
        })
        ->get()
        ->filter(fn ($assignment) => $assignment->schedule !== null)
        ->values()
        ->map(function ($assignment) {
            $schedule = $assignment->schedule;

            return [
                'id' => $assignment->id,
                'title' => $schedule->title,
                'start_date' => $schedule->start_date->toDateString(),
                'start_time' => substr((string) $schedule->start_time, 0, 5),
                'end_date' => $schedule->end_date->toDateString(),
                'end_time' => substr((string) $schedule->end_time, 0, 5),
            ];
        });

    $activeSession = OvertimeSession::query()
        ->where('employee_id', $employee->id)
        ->where('status', OvertimeSession::STATUS_IN_PROGRESS)
        ->whereNull('ended_at')
        ->latest('started_at')
        ->first();

    return response()->json([
        'status' => true,
        'schedules' => $assignments,
        'active_session' => $activeSession ? [
            'id' => $activeSession->id,
            'started_at' => $activeSession->started_at?->format('Y-m-d H:i:s'),
            'source' => $activeSession->source,
        ] : null,
    ]);
}

/**
 * Menampilkan halaman detail absensi.
 */
public function showDetails(\App\Models\Attendance $attendance)
{
    $attendance->load([
        'employee',
        'shift',
    ]);

    return view('admin.attendance.show', compact('attendance'));
}

}
