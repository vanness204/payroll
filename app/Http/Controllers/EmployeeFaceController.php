<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeFace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmployeeFaceController extends Controller
{
    /**
     * Halaman registrasi wajah karyawan.
     */
    public function index(Request $request)
    {
        $employees = Employee::with([
            'departmentRelation',
            'faces',
        ])
            ->orderBy('name', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Karyawan yang dikirim dari halaman Data Karyawan
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /admin/employee-faces?employee_id=10
        |
        | Maka halaman Registrasi Wajah akan otomatis memilih ID 10.
        |--------------------------------------------------------------------------
        */

        $selectedEmployeeId = $request->integer('employee_id');

        return view(
            'admin.employee-faces.index',
            compact(
                'employees',
                'selectedEmployeeId'
            )
        );
    }

    /**
     * Simpan foto wajah + face encoding.
     *
     * Foto disimpan langsung ke:
     * employees.photo_data
     *
     * Face encoding disimpan ke:
     * employee_faces.face_encoding
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI REQUEST
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'image' => [
                'required',
                'string',
            ],
        ], [
            'employee_id.required' =>
                'Karyawan wajib dipilih.',

            'employee_id.exists' =>
                'Karyawan tidak ditemukan.',

            'image.required' =>
                'Foto wajah wajib dikirim.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL KARYAWAN
        |--------------------------------------------------------------------------
        */

        $employee = Employee::findOrFail(
            $validated['employee_id']
        );

        /*
        |--------------------------------------------------------------------------
        | AMBIL IMAGE BASE64
        |--------------------------------------------------------------------------
        */

        $image = $validated['image'];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FORMAT JPEG
        |--------------------------------------------------------------------------
        */

        if (!preg_match(
            '/^data:image\/jpeg;base64,/',
            $image
        )) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Format foto harus JPEG Base64.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS PREFIX BASE64
        |--------------------------------------------------------------------------
        */

        $base64Image = substr(
            $image,
            strpos($image, ',') + 1
        );

        /*
        |--------------------------------------------------------------------------
        | DECODE BASE64 KE BINARY
        |--------------------------------------------------------------------------
        */

        $imageBinary = base64_decode(
            $base64Image,
            true
        );

        if ($imageBinary === false) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Data gambar tidak valid.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | BATAS UKURAN FOTO
        |--------------------------------------------------------------------------
        */

        $maxBytes = 6 * 1024 * 1024;

        if (strlen($imageBinary) > $maxBytes) {
            return response()->json([
                'status' => false,
                'message' =>
                    'Ukuran gambar terlalu besar. '
                    . 'Maksimal 6 MB.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | FACE RECOGNITION API
        |--------------------------------------------------------------------------
        */

        $faceApiUrl = rtrim(
            env(
                'FACE_API_URL',
                'http://127.0.0.1:5000'
            ),
            '/'
        );

        /*
        |--------------------------------------------------------------------------
        | KIRIM FOTO KE PYTHON
        |--------------------------------------------------------------------------
        */

        try {

            $response = Http::timeout(30)
                ->acceptJson()
                ->post(
                    $faceApiUrl . '/register_base64',
                    [
                        'employee_id' =>
                            $employee->id,

                        'nik' =>
                            $employee->nik,

                        'name' =>
                            $employee->name,

                        'image' =>
                            $image,
                    ]
                );

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,

                'message' =>
                    'Face Recognition API '
                    . 'tidak dapat dihubungi.',

                'error' =>
                    $e->getMessage(),

            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | CEK RESPONSE PYTHON
        |--------------------------------------------------------------------------
        */

        if (!$response->successful()) {

            $pythonResponse = $response->json();

            return response()->json([
                'status' => false,

                'message' =>
                    $pythonResponse['message']
                    ?? 'Face Recognition gagal memproses wajah.',

                'python_status' =>
                    $response->status(),

                'python_response' =>
                    $pythonResponse,

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL RESPONSE PYTHON
        |--------------------------------------------------------------------------
        */

        $pythonData = $response->json();

        /*
        |--------------------------------------------------------------------------
        | CEK STATUS
        |--------------------------------------------------------------------------
        */

        if (
            !isset($pythonData['status']) ||
            $pythonData['status'] !== true
        ) {
            return response()->json([
                'status' => false,

                'message' =>
                    $pythonData['message']
                    ?? 'Face encoding gagal dibuat.',

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL FACE ENCODING
        |--------------------------------------------------------------------------
        */

        $faceEncoding =
            $pythonData['face_encoding']
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FACE ENCODING
        |--------------------------------------------------------------------------
        */

        if (
            !is_array($faceEncoding) ||
            count($faceEncoding) !== 128
        ) {
            return response()->json([
                'status' => false,

                'message' =>
                    'Face encoding tidak valid. '
                    . 'Encoding harus berjumlah 128 nilai.',

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | NONAKTIFKAN FACE LAMA
        |--------------------------------------------------------------------------
        */

        EmployeeFace::where(
            'employee_id',
            $employee->id
        )
            ->where(
                'is_active',
                true
            )
            ->update([
                'is_active' => false,
            ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN FACE ENCODING
        |--------------------------------------------------------------------------
        */

        $employeeFace = EmployeeFace::create([
            'employee_id' =>
                $employee->id,

            'face_encoding' =>
                $faceEncoding,

            /*
             * Tidak menggunakan storage.
             */
            'photo_path' =>
                null,

            'is_active' =>
                true,

            'registered_at' =>
                now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO LANGSUNG KE DATABASE
        |--------------------------------------------------------------------------
        |
        | Foto JPEG disimpan sebagai binary
        | pada kolom employees.photo_data
        |
        */

        $employee->update([
            'photo_data' =>
                $imageBinary,
        ]);

        /*
        |--------------------------------------------------------------------------
        | RESPONSE BERHASIL
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'status' => true,

            'message' =>
                'Registrasi wajah dan foto '
                . 'karyawan berhasil disimpan ke database.',

            'employee' => [
                'id' =>
                    $employee->id,

                'nik' =>
                    $employee->nik,

                'name' =>
                    $employee->name,

                'photo_url' => route(
                $request->routeIs('hr.employee-faces.store')
                    ? 'hr.employee.photo'
                    : 'admin.employee.photo',
                $employee->id
            ),
            ],

            'face' => [
                'id' =>
                    $employeeFace->id,

                'encoding_length' =>
                    count($faceEncoding),

                'registered_at' =>
                    $employeeFace->registered_at,
            ],
        ]);
    }

    /**
     * Menampilkan foto karyawan
     * langsung dari database.
     */
    public function photo(Employee $employee)
    {
        /*
        |--------------------------------------------------------------------------
        | CEK FOTO
        |--------------------------------------------------------------------------
        */

        if (empty($employee->photo_data)) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM BINARY IMAGE
        |--------------------------------------------------------------------------
        */

        return response($employee->photo_data)
            ->header('Content-Type', 'image/jpeg')
            ->header(
                'Cache-Control',
                'no-store, no-cache, must-revalidate, max-age=0'
            )
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
