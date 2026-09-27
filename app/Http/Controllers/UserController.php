<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Daftar semua pengguna.
     */
    public function index()
    {
        $users = User::with('employee')
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('users'));
    }


    /**
     * Form tambah pengguna.
     */
    public function create()
    {
        $employees = Employee::with('departmentRelation')
            ->whereDoesntHave('user')
            ->orderBy('name')
            ->get();

        return view('admin.users.create', compact('employees'));
    }


    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'hr',
                    'owner',
                    'manager',
                    'employee',
                ]),
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
                'unique:users,employee_id',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Validasi tambahan
        |--------------------------------------------------------------------------
        |
        | Admin/HR/Owner/Manager/Employee boleh dibuat.
        |
        | Untuk role employee, manager, HR, dan owner sebaiknya
        | akun dihubungkan dengan data karyawan.
        |
        */

        if (
            in_array($validated['role'], [
                'hr',
                'owner',
                'manager',
                'employee',
            ], true)
            && empty($validated['employee_id'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                        'Role ' . strtoupper($validated['role']) .
                        ' harus dihubungkan dengan data karyawan.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Buat User
        |--------------------------------------------------------------------------
        */

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'employee_id' => $validated['employee_id'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);


        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }


    /**
     * Form edit pengguna.
     */
    public function edit(User $user)
    {
        $employees = Employee::with('departmentRelation')
            ->where(function ($query) use ($user) {
                $query->whereDoesntHave('user')
                    ->orWhereHas('user', function ($q) use ($user) {
                        $q->where('id', $user->id);
                    });
            })
            ->orderBy('name')
            ->get();

        return view('admin.users.edit', compact(
            'user',
            'employees'
        ));
    }


    /**
     * Update pengguna.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'hr',
                    'owner',
                    'manager',
                    'employee',
                ]),
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
                'unique:users,employee_id,' . $user->id,
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Jangan sampai akun non-admin tidak punya employee
        |--------------------------------------------------------------------------
        */

        if (
            in_array($validated['role'], [
                'hr',
                'owner',
                'manager',
                'employee',
            ], true)
            && empty($validated['employee_id'])
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' =>
                        'Role ' . strtoupper($validated['role']) .
                        ' harus dihubungkan dengan data karyawan.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Update data utama
        |--------------------------------------------------------------------------
        */

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->employee_id = $validated['employee_id'] ?? null;


        /*
        |--------------------------------------------------------------------------
        | Password hanya diubah jika diisi
        |--------------------------------------------------------------------------
        */

        if (!empty($validated['password'])) {
            $user->password = Hash::make(
                $validated['password']
            );
        }


        $user->save();


        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }


    /**
     * Hapus pengguna.
     */
    public function destroy(User $user)
    {
        /*
        |--------------------------------------------------------------------------
        | Jangan izinkan Admin menghapus dirinya sendiri.
        |--------------------------------------------------------------------------
        */

        if ($user->id === auth()->id()) {
            return back()
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }


        /*
        |--------------------------------------------------------------------------
        | Hapus user
        |--------------------------------------------------------------------------
        */

        $user->delete();


        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
