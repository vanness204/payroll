<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Role yang tersedia di sistem.
     */
    private const ROLES = [
        'admin',
        'hr',
        'owner',
        'manager',
        'employee',
    ];

    /**
     * Role global yang tidak membutuhkan
     * departemen tertentu.
     *
     * Admin, Owner, dan Manager bersifat global.
     */
    private const GLOBAL_ROLES = [
        'admin',
        'owner',
        'manager',
    ];

    /**
     * Role yang wajib mempunyai departemen.
     */
    private const DEPARTMENT_ROLES = [
        'hr',
        'employee',
    ];


    /**
     * Menentukan route index berdasarkan
     * URL / route yang sedang digunakan.
     *
     * Jika dibuka melalui:
     * /hr/karyawan
     * maka kembali ke:
     * hr.employees.index
     *
     * Jika dibuka melalui:
     * /admin/karyawan
     * maka kembali ke:
     * admin.employees.index
     *
     * Dengan demikian Admin dan HR dapat
     * menggunakan controller yang sama.
     */
    private function employeeIndexRoute(): string
    {
        return request()->routeIs('hr.employees.*')
            ? 'hr.employees.index'
            : 'admin.employees.index';
    }


    /**
     * Menentukan prefix route berdasarkan
     * halaman yang sedang digunakan.
     */
    private function employeeRoutePrefix(): string
    {
        return request()->routeIs('hr.employees.*')
            ? 'hr.employees'
            : 'admin.employees';
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with([
            'departmentRelation',
            'user',
        ])
            ->latest()
            ->get();

        $totalEmployees = Employee::count();

        $activeEmployees = Employee::where(
            'status',
            'active'
        )->count();

        $inactiveEmployees = Employee::where(
            'status',
            'inactive'
        )->count();

        return view(
            'admin.employees.index',
            compact(
                'employees',
                'totalEmployees',
                'activeEmployees',
                'inactiveEmployees'
            )
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        $roles = self::ROLES;

        /*
         * Digunakan oleh Blade untuk menentukan
         * route HR atau Admin.
         */
        $routePrefix = $this->employeeRoutePrefix();

        return view(
            'admin.employees.create',
            compact(
                'departments',
                'roles',
                'routePrefix'
            )
        );
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        /*
         * Apakah akun login akan dibuat?
         */
        $createAccount = $request->boolean(
            'create_account'
        );

        /*
         * Role yang dipilih.
         */
        $role = $request->input('role');


        // =========================================================
        // VALIDASI DASAR
        // =========================================================

        $validator = Validator::make(
            $request->all(),
            [
                'nik' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:employees,nik',
                ],

                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'nullable',
                    'email',
                    'max:255',
                    Rule::unique(
                        'employees',
                        'email'
                    ),
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'max:30',
                ],

                'domicile_address' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'department_id' => [
                    'nullable',
                    'exists:departments,id',
                ],

                'join_date' => [
                    'nullable',
                    'date',
                ],

                'status' => [
                    'required',
                    'in:active,inactive',
                ],

                'create_account' => [
                    'nullable',
                    'boolean',
                ],

                'role' => [
                    'nullable',
                    Rule::in(
                        self::ROLES
                    ),
                ],

                'password' => [
                    'nullable',
                    'string',
                    'min:8',
                    'confirmed',
                ],

              'ktp_photo_upload' => [
    'nullable',
    'image',
    'mimes:jpg,jpeg,png',
    'max:5120',
],
            ],
            [
                'nik.required' =>
                    'NIK wajib diisi.',

                'nik.unique' =>
                    'NIK sudah digunakan.',

                'name.required' =>
                    'Nama karyawan wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.unique' =>
                    'Email karyawan sudah digunakan.',

                'department_id.exists' =>
                    'Departemen yang dipilih tidak valid.',

                'status.required' =>
                    'Status karyawan wajib dipilih.',

                'role.in' =>
                    'Role yang dipilih tidak valid.',

                'password.min' =>
                    'Password minimal 8 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );


        // =========================================================
        // VALIDASI AKUN LOGIN
        // =========================================================

        if ($createAccount) {

            /*
             * Jika membuat akun login,
             * role wajib dipilih.
             */
            $validator->sometimes(
                'role',
                [
                    'required',
                    Rule::in(
                        self::ROLES
                    ),
                ],
                function () {
                    return true;
                }
            );


            /*
             * Email wajib dan harus unik
             * di tabel users.
             *
             * Email employee juga tetap
             * divalidasi terhadap employees.
             */
            $validator->sometimes(
                'email',
                [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique(
                        'users',
                        'email'
                    ),
                ],
                function () {
                    return true;
                }
            );


            /*
             * Password wajib untuk akun baru.
             */
            $validator->sometimes(
                'password',
                [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
                function () {
                    return true;
                }
            );


            /*
             * HR dan Employee wajib mempunyai
             * departemen.
             *
             * Admin, Owner, Manager bersifat global.
             */
            if (
                in_array(
                    $role,
                    self::DEPARTMENT_ROLES,
                    true
                )
            ) {
                $validator->sometimes(
                    'department_id',
                    [
                        'required',
                        'exists:departments,id',
                    ],
                    function () {
                        return true;
                    }
                );
            }
        } else {

            /*
             * Jika tidak membuat akun login,
             * employee tetap wajib memiliki
             * departemen.
             */
            $validator->sometimes(
                'department_id',
                [
                    'required',
                    'exists:departments,id',
                ],
                function () {
                    return true;
                }
            );
        }


        // =========================================================
        // JALANKAN VALIDASI
        // =========================================================

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }


        // =========================================================
        // TENTUKAN DEPARTEMEN
        // =========================================================

        /*
         * Role global tidak mempunyai
         * department_id.
         *
         * Contoh:
         * Manager -> NULL
         * Owner   -> NULL
         * Admin   -> NULL
         */
        $departmentId = in_array(
            $role,
            self::GLOBAL_ROLES,
            true
        )
            ? null
            : $request->input('department_id');


        /*
         * Ambil department jika diperlukan.
         */
        $department = null;

        if ($departmentId) {

            $department = Department::find(
                $departmentId
            );

            if (!$department) {
                return back()
                    ->withErrors([
                        'department_id' =>
                            'Departemen yang dipilih tidak ditemukan.',
                    ])
                    ->withInput();
            }
        }


        // =========================================================
        // SIMPAN EMPLOYEE + USER
        // =========================================================

        try {

         // Simpan foto KTP ke penyimpanan privat.
            $ktpPhotoPath = null;

            if ($request->hasFile('ktp_photo_upload')) {

                $file = $request->file('ktp_photo_upload');

                $ktpPhotoPath = $file->storeAs(
                    'ktp',
                    Str::uuid() . '.' . $file->extension(),
                    'local'
                );
            }

            $result = DB::transaction(
                function () use (
                    $request,
                    $createAccount,
                    $role,
                    $departmentId,
                    $department,
                    $ktpPhotoPath
                ) {

                    // =============================================
                    // 1. BUAT DATA EMPLOYEE
                    // =============================================

                    $employee = Employee::create([

                        'nik' =>
                            $request->input('nik'),

                        'name' =>
                            $request->input('name'),

                        'email' =>
                            $request->input('email'),

                        'phone' =>
                            $request->input('phone'),

                        'domicile_address' =>
                            $request->input('domicile_address'),

                        /*
                         * Kolom department lama tetap
                         * diisi untuk kompatibilitas.
                         */
                        'department' =>
                            $department?->name,

                        /*
                         * Relasi department utama.
                         */
                        'department_id' =>
                            $departmentId,

                        'join_date' =>
                            $request->input('join_date'),

                        'status' =>
                            $request->input('status'),

                        /*
                         * Foto akan diatur melalui
                         * fitur registrasi wajah.
                         */
                        'photo' =>
                            null,

                        'photo_data' =>
                            null,

                        /*
                         * Lokasi foto KTP disimpan
                         * secara privat.
                         */
                        'ktp_photo_path' =>
                            $ktpPhotoPath,
                    ]);


                    // =============================================
                    // 2. BUAT USER JIKA DIMINTA
                    // =============================================

                    $user = null;

                    if ($createAccount) {

                        $user = User::create([

                            'employee_id' =>
                                $employee->id,

                            'name' =>
                                $employee->name,

                            'email' =>
                                $employee->email,

                            /*
                             * Password akan di-hash oleh
                             * cast pada User model.
                             */
                            'password' =>
                                $request->input(
                                    'password'
                                ),

                            'role' =>
                                $role,
                        ]);
                    }


                    return [
                        'employee' =>
                            $employee,

                        'user' =>
                            $user,
                    ];
                }
            );


            // =====================================================
            // REDIRECT SESUAI ROLE / ROUTE
            // =====================================================

            if ($result['user']) {

                return redirect()
                    ->route(
                        $this->employeeIndexRoute()
                    )
                    ->with(
                        'success',
                        'Data karyawan dan akun login berhasil dibuat.'
                    );
            }


            return redirect()
                ->route(
                    $this->employeeIndexRoute()
                )
                ->with(
                    'success',
                    'Data karyawan berhasil ditambahkan.'
                );

        } catch (\Throwable $e) {

            // Hapus foto KTP jika penyimpanan database gagal.
            if ($ktpPhotoPath) {
                Storage::disk('local')->delete(
                    $ktpPhotoPath
                );
            }

            report($e);

            return back()
                ->withErrors([
                    'error' =>
                        'Gagal menyimpan data karyawan. Silakan periksa data dan coba lagi.',
                ])
                ->withInput();
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::with([
            'departmentRelation',
            'faces',
            'user',
        ])
            ->findOrFail($id);

        /*
         * Route prefix diberikan ke Blade
         * agar tombol kembali / edit dapat
         * mengikuti Admin atau HR.
         */
        $routePrefix = $this->employeeRoutePrefix();

        return view(
            'admin.employees.show',
            compact(
                'employee',
                'routePrefix'
            )
        );
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::with([
            'user',
            'departmentRelation',
        ])
            ->findOrFail($id);

        $departments = Department::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        $roles = self::ROLES;

        /*
         * Route prefix untuk Blade.
         */
        $routePrefix = $this->employeeRoutePrefix();

        return view(
            'admin.employees.edit',
            compact(
                'employee',
                'departments',
                'roles',
                'routePrefix'
            )
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        string $id
    ) {
        $employee = Employee::with(
            'user'
        )->findOrFail($id);


        /*
         * Apakah employee sudah mempunyai
         * akun login?
         */
        $hasUser = $employee->user !== null;


        /*
         * Apakah user meminta membuat
         * akun login baru?
         */
        $createAccount = $request->boolean(
            'create_account'
        );


        /*
         * Akun dianggap diperlukan jika:
         *
         * - sudah mempunyai user
         * atau
         * - user baru akan dibuat.
         */
        $requiresAccount =
            $hasUser ||
            $createAccount;


        /*
         * Role yang dikirim dari form.
         */
        $role = $request->input('role');


        // =========================================================
        // VALIDASI DASAR
        // =========================================================

        $validator = Validator::make(
            $request->all(),
            [
                'nik' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique(
                        'employees',
                        'nik'
                    )->ignore(
                        $employee->id
                    ),
                ],

                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'nullable',
                    'email',
                    'max:255',
                    Rule::unique(
                        'employees',
                        'email'
                    )->ignore(
                        $employee->id
                    ),
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'max:30',
                ],

                'domicile_address' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],

                'department_id' => [
                    'nullable',
                    'exists:departments,id',
                ],

                'join_date' => [
                    'nullable',
                    'date',
                ],

                'status' => [
                    'required',
                    'in:active,inactive',
                ],

                'create_account' => [
                    'nullable',
                    'boolean',
                ],

                'role' => [
                    'nullable',
                    Rule::in(
                        self::ROLES
                    ),
                ],

                'password' => [
                    'nullable',
                    'string',
                    'min:8',
                    'confirmed',
                ],

                'ktp_photo_upload' => [
    'nullable',
    'image',
    'mimes:jpg,jpeg,png',
    'max:5120',
],
            ],
            [
                'nik.required' =>
                    'NIK wajib diisi.',

                'nik.unique' =>
                    'NIK sudah digunakan.',

                'name.required' =>
                    'Nama karyawan wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.unique' =>
                    'Email karyawan sudah digunakan.',

                'department_id.exists' =>
                    'Departemen yang dipilih tidak valid.',

                'status.required' =>
                    'Status karyawan wajib dipilih.',

                'role.in' =>
                    'Role yang dipilih tidak valid.',

                'password.min' =>
                    'Password minimal 8 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );


        // =========================================================
        // VALIDASI AKUN LOGIN
        // =========================================================

        if ($requiresAccount) {

            /*
             * Jika mempunyai akun login,
             * role wajib tersedia.
             */
            $validator->sometimes(
                'role',
                [
                    'required',
                    Rule::in(
                        self::ROLES
                    ),
                ],
                function () {
                    return true;
                }
            );


            /*
             * Email wajib untuk akun login.
             *
             * Jika user sudah ada, email miliknya
             * sendiri harus diabaikan.
             */
            $validator->sometimes(
                'email',
                [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique(
                        'users',
                        'email'
                    )->ignore(
                        $employee->user?->id
                    ),
                ],
                function () {
                    return true;
                }
            );


            /*
             * Password hanya wajib ketika
             * membuat akun baru.
             */
            if (!$hasUser && $createAccount) {

                $validator->sometimes(
                    'password',
                    [
                        'required',
                        'string',
                        'min:8',
                        'confirmed',
                    ],
                    function () {
                        return true;
                    }
                );
            }


            /*
             * HR dan Employee wajib mempunyai
             * departemen.
             */
            if (
                in_array(
                    $role,
                    self::DEPARTMENT_ROLES,
                    true
                )
            ) {
                $validator->sometimes(
                    'department_id',
                    [
                        'required',
                        'exists:departments,id',
                    ],
                    function () {
                        return true;
                    }
                );
            }

        } else {

            /*
             * Employee tanpa akun login tetap
             * wajib mempunyai departemen.
             */
            $validator->sometimes(
                'department_id',
                [
                    'required',
                    'exists:departments,id',
                ],
                function () {
                    return true;
                }
            );
        }


        // =========================================================
        // JALANKAN VALIDASI
        // =========================================================

        if ($validator->fails()) {

            return back()
                ->withErrors($validator)
                ->withInput();
        }


        // =========================================================
        // TENTUKAN DEPARTEMEN
        // =========================================================

        /*
         * Role global:
         *
         * admin
         * owner
         * manager
         *
         * department_id harus NULL.
         */
        $departmentId = in_array(
            $role,
            self::GLOBAL_ROLES,
            true
        )
            ? null
            : $request->input('department_id');


        /*
         * Ambil department jika ada.
         */
        $department = null;

        if ($departmentId) {

            $department = Department::find(
                $departmentId
            );

            if (!$department) {

                return back()
                    ->withErrors([
                        'department_id' =>
                            'Departemen yang dipilih tidak ditemukan.',
                    ])
                    ->withInput();
            }
        }


        // =========================================================
        // UPDATE EMPLOYEE + USER
        // =========================================================

        try {
            // Simpan lokasi foto KTP lama.
            $oldKtpPhotoPath = $employee->ktp_photo_path;

            // Jika tidak ada upload baru, gunakan foto lama.
            $ktpPhotoPath = $oldKtpPhotoPath;

            // Penanda file baru untuk keperluan cleanup.
            $newKtpPhotoPath = null;

            // Simpan foto KTP baru jika diunggah.
            if ($request->hasFile('ktp_photo_upload')) {

                $file = $request->file('ktp_photo_upload');

                $newKtpPhotoPath = $file->storeAs(
                    'ktp',
                    Str::uuid() . '.' . $file->extension(),
                    'local'
                );

                if (!$newKtpPhotoPath) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto KTP.'
                    );
                }

                $ktpPhotoPath = $newKtpPhotoPath;
            }

          DB::transaction(
    function () use (
        $employee,
        $request,
        $createAccount,
        $hasUser,
        $role,
        $departmentId,
        $department,
        $ktpPhotoPath
    ) {
                    // =============================================
                    // 1. UPDATE DATA EMPLOYEE
                    // =============================================

                    $employee->update([

                        'nik' =>
                            $request->input('nik'),

                        'name' =>
                            $request->input('name'),

                        'email' =>
                            $request->input('email'),

                        'phone' =>
                            $request->input('phone'),

                        'domicile_address' =>
                            $request->input('domicile_address'),

                        /*
                         * Kolom lama department tetap
                         * disinkronkan.
                         */
                        'department' =>
                            $department?->name,

                        /*
                         * Department utama.
                         */
                        'department_id' =>
                            $departmentId,

                        'join_date' =>
                            $request->input('join_date'),

                        'status' =>
                            $request->input('status'),

                        /*
                         * Foto TIDAK diubah dari halaman
                         * edit karyawan.
                         */
                        'photo' =>
                            $employee->photo,

                        'photo_data' =>
                            $employee->photo_data,

                             /*
                         * Simpan lokasi foto KTP.
                         * Foto wajah tetap tidak berubah.
                         */
                        'ktp_photo_path' =>
                            $ktpPhotoPath,
                    ]);


                    // =============================================
                    // 2. USER SUDAH ADA
                    // =============================================

                    if ($hasUser) {

                        $userData = [

                            'name' =>
                                $employee->name,

                            'email' =>
                                $employee->email,

                            'employee_id' =>
                                $employee->id,

                            /*
                             * Role mengikuti form.
                             */
                            'role' =>
                                $role,
                        ];


                        /*
                         * Password hanya diubah jika
                         * user mengisi password baru.
                         */
                        if (
                            $request->filled(
                                'password'
                            )
                        ) {

                            $userData['password'] =
                                $request->input(
                                    'password'
                                );
                        }


                        $employee->user->update(
                            $userData
                        );
                    }


                    // =============================================
                    // 3. BELUM ADA USER
                    //    DAN MEMBUAT AKUN BARU
                    // =============================================

                    elseif ($createAccount) {

                        User::create([

                            'employee_id' =>
                                $employee->id,

                            'name' =>
                                $employee->name,

                            'email' =>
                                $employee->email,

                            'password' =>
                                $request->input(
                                    'password'
                                ),

                            'role' =>
                                $role,
                        ]);
                    }
                }
            );

            // Hapus foto KTP lama setelah foto baru berhasil disimpan.
            if (
                $newKtpPhotoPath &&
                $oldKtpPhotoPath &&
                $oldKtpPhotoPath !== $newKtpPhotoPath
            ) {
                Storage::disk('local')->delete(
                    $oldKtpPhotoPath
                );
            }

            // =====================================================
            // REDIRECT SESUAI ROUTE YANG DIGUNAKAN
            // =====================================================

            return redirect()
                ->route(
                    $this->employeeIndexRoute()
                )
                ->with(
                    'success',
                    'Data karyawan berhasil diperbarui.'
                );

        } catch (\Throwable $e) {

            // Hapus foto KTP baru jika update database gagal.
            if ($newKtpPhotoPath) {
                Storage::disk('local')->delete(
                    $newKtpPhotoPath
                );
            }

            report($e);

            return back()
                ->withErrors([
                    'error' =>
                        'Gagal memperbarui data karyawan. Silakan periksa data dan coba lagi.',
                ])
                ->withInput();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);


        /*
         * Untuk saat ini tetap menggunakan
         * delete().
         *
         * Nanti untuk produksi lebih aman menggunakan
         * status inactive agar histori absensi dan
         * payroll tidak hilang.
         */
        $employee->delete();


        /*
         * Kembali ke halaman sesuai route asal:
         *
         * HR    -> /hr/karyawan
         * Admin -> /admin/karyawan
         */
        return redirect()
            ->route(
                $this->employeeIndexRoute()
            )
            ->with(
                'success',
                'Data karyawan berhasil dihapus.'
            );
    }


    /**
     * Menampilkan foto KTP karyawan dari penyimpanan privat.
     */
    public function ktpPhoto(string $id)
    {
        $employee = Employee::findOrFail($id);

        if (
            empty($employee->ktp_photo_path) ||
            !Storage::disk('local')->exists($employee->ktp_photo_path)
        ) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $employee->ktp_photo_path
        );
    }

}
