<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EmployeeProfileController extends Controller
{
    /**
     * Menampilkan profil karyawan.
     */
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Cari data employee
        |--------------------------------------------------------------------------
        | Prioritas:
        | 1. users.employee_id
        | 2. email user = email employee
        */
        $employee = null;

        if (!empty($user->employee_id)) {
            $employee = Employee::with([
                'departmentRelation',
                'location',
            ])->find($user->employee_id);
        }

        if (!$employee && !empty($user->email)) {
            $employee = Employee::with([
                'departmentRelation',
                'location',
            ])->where('email', $user->email)->first();
        }

        if (!$employee) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        return view('employee.profile', compact(
            'user',
            'employee'
        ));
    }

    /**
     * Mengubah password akun karyawan.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::defaults(),
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        $user->update([
            'password' => $request->password,
        ]);

        return back()->with(
            'password_success',
            'Password berhasil diperbarui.'
        );
    }
}
