<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
     * Role yang tidak membutuhkan departemen tertentu.
     *
     * Admin, Owner, dan Manager bersifat global.
     */
    private const GLOBAL_ROLES = [
        'admin',
        'owner',
        'manager',
    ];

    /**
     * Role yang harus memiliki departemen.
     */
    private const DEPARTMENT_ROLES = [
        'hr',
        'employee',
    ];

    /**
     * Menentukan route index berdasarkan route
     * yang sedang digunakan.
     *
     * Jika halaman diakses dari HR:
     *     hr.employees.index
     *
     * Jika halaman diakses dari Admin:
     *     admin.employees.index
     *
     * Dengan cara ini satu controller dapat
     * digunakan oleh Admin dan HR.
     */
    private function employeeIndexRoute(): string
    {
        return request()->routeIs('hr.employees.*')
            ? 'hr.employees.index'
            : 'admin.employees.index';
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

        return view(
            'admin.employees.create',
            compact(
                'departments',
                'roles'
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
        // JIKA MEMBUAT AKUN LOGIN
        // =========================================================

        if ($createAccount) {

            /*
             * Role wajib dipilih.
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
             * Email wajib untuk akun login
             * dan harus unik di tabel users.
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
             * Password wajib ketika membuat
             * akun baru.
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
             * Manager, Owner, dan Admin tidak wajib.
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
             * data karyawan biasa tetap harus
             * memiliki departemen.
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
         * Untuk Admin, Owner, dan Manager,
         * department_id otomatis NULL.
         */
        $departmentId =
            in_array(
                $role,
                self::GLOBAL_ROLES,
                true
            )
                ? null
                : $request->input('department_id');


        /*
         * Ambil object department hanya
         * jika memang mempunyai department.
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

            $result = DB::transaction(
                function () use (
                    $request,
                    $createAccount,
                    $role,
                    $departmentId,
                    $department
                ) {

                    // =============================================
                    // 1. BUAT EMPLOYEE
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

                        /*
                         * Kolom department lama.
                         *
                         * Untuk Manager / Owner / Admin
                         * nilainya NULL.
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
                         * Foto akan diatur oleh
                         * fitur registrasi wajah.
                         */
                        'photo' =>
                            null,

                        'photo_data' =>
                            null,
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
                             * User model sudah mempunyai
                             * cast password => hashed.
                             *
                             * Password akan otomatis
                             * di-hash oleh Laravel.
                             */
                            'password' =>
                                $request->input(
                                    'password'
                                ),

                            /*
                             * Role dipilih langsung
                             * dari form karyawan.
                             */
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
            // PESAN SUKSES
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

        return view(
            'admin.employees.show',
            compact('employee')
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

        return view(
            'admin.employees.edit',
            compact(
                'employee',
                'departments',
                'roles'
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
        $hasUser =
            $employee->user !== null;


        /*
         * Jika user sudah ada, role harus
         * tetap tersedia dari form.
         *
         * Jika belum ada, role hanya diperlukan
         * ketika membuat akun baru.
         */
        $createAccount =
            $request->boolean(
                'create_account'
            );


        $requiresAccount =
            $hasUser ||
            $createAccount;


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
        // AKUN LOGIN
        // =========================================================

        if ($requiresAccount) {

            /*
             * Role wajib ada jika mempunyai
             * akun login.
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
             * Email wajib jika mempunyai
             * akun login.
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
             * Password hanya wajib jika
             * membuat akun baru.
             *
             * Jika akun sudah ada, password
             * boleh dikosongkan.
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
             * HR dan Employee wajib memiliki
             * departemen.
             *
             * Admin, Owner, Manager tidak.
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
             * Karyawan tanpa akun login
             * dianggap karyawan biasa sehingga
             * departemen tetap wajib.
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
         * Untuk Admin, Owner, dan Manager,
         * department_id otomatis NULL.
         */
        $departmentId =
            in_array(
                $role,
                self::GLOBAL_ROLES,
                true
            )
                ? null
                : $request->input('department_id');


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

            DB::transaction(
                function () use (
                    $employee,
                    $request,
                    $createAccount,
                    $hasUser,
                    $role,
                    $departmentId,
                    $department
                ) {

                    // =============================================
                    // 1. UPDATE EMPLOYEE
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

                        /*
                         * Manager / Owner / Admin
                         * tidak mempunyai departemen khusus.
                         */
                        'department' =>
                            $department?->name,

                        'department_id' =>
                            $departmentId,

                        'join_date' =>
                            $request->input('join_date'),

                        'status' =>
                            $request->input('status'),

                        /*
                         * Foto tetap dipertahankan.
                         */
                        'photo' =>
                            $employee->photo,

                        'photo_data' =>
                            $employee->photo_data,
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
                             * Role sekarang bisa diubah
                             * langsung dari halaman Employee.
                             */
                            'role' =>
                                $role,
                        ];


                        /*
                         * Password hanya diubah jika
                         * administrator mengisinya.
                         */
                        if (
                            $request->filled(
                                'password'
                            )
                        ) {

                            /*
                             * User model sudah mempunyai
                             * cast hashed.
                             */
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
                    //    TAPI MEMBUAT AKUN BARU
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


            return redirect()
                ->route(
                    $this->employeeIndexRoute()
                )
                ->with(
                    'success',
                    'Data karyawan dan akun login berhasil diperbarui.'
                );

        } catch (\Throwable $e) {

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
         * Untuk sementara tetap menggunakan delete().
         *
         * Nanti untuk produksi sebaiknya kita ubah
         * menjadi nonaktif agar histori absensi/payroll
         * tidak hilang.
         */
        $employee->delete();


        return redirect()
            ->route(
                $this->employeeIndexRoute()
            )
            ->with(
                'success',
                'Data karyawan berhasil dihapus.'
            );
    }
}
