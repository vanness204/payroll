<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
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
        /*
         * Sekarang sistem karyawan hanya menggunakan Departemen.
         *
         */
        $departments = Department::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        return view(
            'admin.employees.create',
            compact('departments')
        );
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // =========================================================
        // VALIDASI DATA KARYAWAN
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
                    'unique:employees,email',
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'max:30',
                ],

                'department_id' => [
                    'required',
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

                // =================================================
                // AKUN LOGIN
                // =================================================

                'create_account' => [
                    'nullable',
                    'boolean',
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
                    'Email sudah digunakan.',

                'department_id.required' =>
                    'Departemen wajib dipilih.',

                'department_id.exists' =>
                    'Departemen yang dipilih tidak valid.',

                'password.min' =>
                    'Password minimal 8 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );


        // =========================================================
        // VALIDASI TAMBAHAN UNTUK AKUN LOGIN
        // =========================================================

        /*
         * Jika admin mencentang "Buat akun login",
         * maka email wajib diisi dan harus unik di tabel users.
         */
        $validator->sometimes(
            'email',
            [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            function ($input) {
                return filter_var(
                    $input->create_account ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );
            }
        );


        /*
         * Jika admin mencentang "Buat akun login",
         * password wajib diisi.
         */
        $validator->sometimes(
            'password',
            [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            function ($input) {
                return filter_var(
                    $input->create_account ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );
            }
        );


        // =========================================================
        // JALANKAN VALIDASI
        // =========================================================

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }


        // =========================================================
        // AMBIL DATA DEPARTEMEN
        // =========================================================

        $department = Department::find(
            $request->department_id
        );


        if (!$department) {
            return back()
                ->withErrors([
                    'department_id' =>
                        'Departemen yang dipilih tidak ditemukan.'
                ])
                ->withInput();
        }


        // =========================================================
        // CEK CHECKBOX AKUN LOGIN
        // =========================================================

        $createAccount = $request->boolean(
            'create_account'
        );


        /*
         * Pengaman tambahan.
         */
        if (
            $createAccount &&
            empty($request->email)
        ) {
            return back()
                ->withErrors([
                    'email' =>
                        'Email wajib diisi jika akun login dibuat.'
                ])
                ->withInput();
        }


        // =========================================================
        // SIMPAN EMPLOYEE + USER
        // DALAM SATU TRANSACTION
        // =========================================================

        try {

            $result = DB::transaction(function () use (
                $request,
                $department,
                $createAccount
            ) {

                // =================================================
                // 1. BUAT DATA KARYAWAN
                // =================================================

                $employee = Employee::create([

                    'nik' =>
                        $request->nik,

                    'name' =>
                        $request->name,

                    'email' =>
                        $request->email,

                    'phone' =>
                        $request->phone,

                    /*
                     * Kolom lama department tetap diisi
                     * untuk kompatibilitas sementara.
                     */
                    'department' =>
                        $department->name,

                    /*
                     * Departemen utama.
                     */
                    'department_id' =>
                        $request->department_id,

                    /*
                     *
                     * Kolom lama tidak disentuh dari alur
                     * aplikasi baru.
                     */
                    'join_date' =>
                        $request->join_date,

                    'status' =>
                        $request->status,

                    /*
                     * Foto tidak dibuat dari halaman ini.
                     *
                     * Registrasi wajah akan mengisi
                     * employees.photo_data.
                     */
                    'photo' =>
                        null,

                    'photo_data' =>
                        null,
                ]);


                // =================================================
                // 2. BUAT AKUN LOGIN JIKA DIPILIH
                // =================================================

                $user = null;

                if ($createAccount) {

                    $user = User::create([

                        /*
                         * Hubungkan User dengan Employee.
                         */
                        'employee_id' =>
                            $employee->id,

                        /*
                         * Nama mengikuti nama karyawan.
                         */
                        'name' =>
                            $employee->name,

                        /*
                         * Email login menggunakan email karyawan.
                         */
                        'email' =>
                            $employee->email,

                        /*
                         * Password di-hash secara eksplisit.
                         */
                        'password' =>
                            Hash::make(
                                $request->password
                            ),

                        /*
                         * Akun yang dibuat dari menu
                         * karyawan otomatis menjadi employee.
                         */
                        'role' =>
                            'employee',
                    ]);
                }


                return [
                    'employee' =>
                        $employee,

                    'user' =>
                        $user,
                ];
            });


            // =====================================================
            // PESAN SUKSES
            // =====================================================

            if ($result['user']) {

                return redirect()
                    ->route('admin.employees.index')
                    ->with(
                        'success',
                        'Data karyawan dan akun login berhasil dibuat.'
                    );
            }


            return redirect()
                ->route('admin.employees.index')
                ->with(
                    'success',
                    'Data karyawan berhasil ditambahkan. Akun login belum dibuat.'
                );

        } catch (\Throwable $e) {

            /*
             * Simpan error ke Laravel log.
             */
            report($e);

            return back()
                ->withErrors([
                    'error' =>
                        'Gagal menyimpan data karyawan. Silakan periksa data dan coba lagi.'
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
        ])
            ->findOrFail($id);

        /*
         * Hanya Departemen yang digunakan.
         */
        $departments = Department::where(
            'status',
            'active'
        )
            ->orderBy('name')
            ->get();

        return view(
            'admin.employees.edit',
            compact(
                'employee',
                'departments'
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
        $employee = Employee::with('user')
            ->findOrFail($id);


        // =========================================================
        // VALIDASI
        // =========================================================

        $validated = $request->validate(
            [
                'nik' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:employees,nik,' . $employee->id,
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
                    'unique:employees,email,' . $employee->id,
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'max:30',
                ],

                'department_id' => [
                    'required',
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

                'department_id.required' =>
                    'Departemen wajib dipilih.',

                'department_id.exists' =>
                    'Departemen yang dipilih tidak valid.',

                'status.required' =>
                    'Status karyawan wajib dipilih.',

                'password.min' =>
                    'Password minimal 8 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );


        // =========================================================
        // AMBIL DATA DEPARTEMEN
        // =========================================================

        $department = Department::find(
            $validated['department_id']
        );


        if (!$department) {

            return back()
                ->withErrors([
                    'department_id' =>
                        'Departemen yang dipilih tidak ditemukan.'
                ])
                ->withInput();
        }


        // =========================================================
        // CEK AKUN LOGIN
        // =========================================================

        $createAccount = $request->boolean(
            'create_account'
        );


        /*
         * Jika employee belum memiliki akun
         * dan admin ingin membuat akun baru.
         */
        if (
            !$employee->user &&
            $createAccount
        ) {

            if (
                empty($validated['email'])
            ) {

                return back()
                    ->withErrors([
                        'email' =>
                            'Email wajib diisi jika akun login dibuat.'
                    ])
                    ->withInput();
            }


            if (
                empty($request->password)
            ) {

                return back()
                    ->withErrors([
                        'password' =>
                            'Password wajib diisi untuk membuat akun login.'
                    ])
                    ->withInput();
            }
        }


        // =========================================================
        // CEK EMAIL USER
        // =========================================================

        if (
            !empty($validated['email'])
        ) {

            $emailUsedByOtherUser =
                User::where(
                    'email',
                    $validated['email']
                )
                ->when(
                    $employee->user,
                    function ($query) use ($employee) {

                        $query->where(
                            'id',
                            '!=',
                            $employee->user->id
                        );
                    }
                )
                ->exists();


            if ($emailUsedByOtherUser) {

                return back()
                    ->withErrors([
                        'email' =>
                            'Email tersebut sudah digunakan oleh akun login lain.'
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
                    $validated,
                    $department,
                    $request,
                    $createAccount
                ) {

                    // =============================================
                    // UPDATE DATA EMPLOYEE
                    // =============================================

                    $employee->update([

                        'nik' =>
                            $validated['nik'],

                        'name' =>
                            $validated['name'],

                        'email' =>
                            $validated['email'] ?? null,

                        'phone' =>
                            $validated['phone'] ?? null,

                        /*
                         * Kolom department lama tetap diperbarui
                         * untuk kompatibilitas sementara.
                         */
                        'department' =>
                            $department->name,

                        /*
                         * Departemen utama.
                         */
                        'department_id' =>
                            $validated['department_id'],

                        'join_date' =>
                            $validated['join_date'] ?? null,

                        'status' =>
                            $validated['status'],

                        /*
                         * Pertahankan foto yang sudah ada.
                         */
                        'photo' =>
                            $employee->photo,

                        'photo_data' =>
                            $employee->photo_data,
                    ]);


                    // =============================================
                    // USER SUDAH ADA
                    // =============================================

                    if ($employee->user) {

                        $userData = [

                            'name' =>
                                $employee->name,

                            'email' =>
                                $employee->email,

                            /*
                             * Akun dari menu karyawan
                             * tetap role employee.
                             */
                            'role' =>
                                'employee',

                            'employee_id' =>
                                $employee->id,
                        ];


                        /*
                         * Password hanya diubah jika
                         * admin mengisinya.
                         *
                         * User model menggunakan cast
                         * password => hashed.
                         */
                        if (
                            !empty($request->password)
                        ) {

                            $userData['password'] =
                                $request->password;
                        }


                        $employee->user->update(
                            $userData
                        );
                    }


                    // =============================================
                    // BELUM ADA USER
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
                                $request->password,

                            'role' =>
                                'employee',
                        ]);
                    }
                }
            );


            return redirect()
                ->route('admin.employees.index')
                ->with(
                    'success',
                    'Data karyawan dan akun login berhasil diperbarui.'
                );

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withErrors([
                    'error' =>
                        'Gagal memperbarui data karyawan. Silakan periksa data dan coba lagi.'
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


        // =========================================================
        // HAPUS DATA KARYAWAN
        // =========================================================
        //
        // Untuk saat ini masih menggunakan delete.
        //
        // Namun untuk sistem produksi/payroll,
        // lebih aman menggunakan status "inactive"
        // agar histori absensi dan payroll tetap terjaga.
        // =========================================================

        $employee->delete();


        // =========================================================
        // KEMBALI KE DAFTAR
        // =========================================================

        return redirect()
            ->route('admin.employees.index')
            ->with(
                'success',
                'Data karyawan berhasil dihapus.'
            );
    }
}
