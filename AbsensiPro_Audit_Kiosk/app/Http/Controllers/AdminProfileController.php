<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminProfileController extends Controller
{
    /**
     * Pastikan hanya akun administratif yang dapat
     * mengakses halaman akun.
     *
     * Role yang diperbolehkan:
     * - admin
     * - hr
     * - manager
     * - owner
     */
    private function authorizeAccountAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user &&
            in_array(
                $user->role,
                ['admin', 'hr', 'manager', 'owner'],
                true
            ),
            403,
            'Anda tidak memiliki akses ke halaman akun.'
        );
    }

    /**
     * Mendapatkan prefix route berdasarkan role user.
     */
    private function getRoleRoute(): string
    {
        $user = auth()->user();

        return match ($user->role) {
            'hr'      => 'hr',
            'manager' => 'manager',
            'owner'   => 'owner',
            default   => 'admin',
        };
    }

    /**
     * Halaman Profil Saya.
     */
    public function index()
    {
        $this->authorizeAccountAccess();

        $user = auth()->user();

        $roleRoute = $this->getRoleRoute();

        return view(
            'admin.profile.index',
            compact('user', 'roleRoute')
        );
    }

    /**
     * Update informasi profil.
     */
    public function update(Request $request)
    {
        $this->authorizeAccountAccess();

        $user = auth()->user();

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
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route(
                $this->getRoleRoute() . '.profile'
            )
            ->with(
                'success',
                'Informasi profil berhasil diperbarui.'
            );
    }

    /**
     * Halaman Pengaturan Akun.
     */
    public function settings()
    {
        $this->authorizeAccountAccess();

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Settings berdasarkan role
        |--------------------------------------------------------------------------
        */
        $settings = session(
            $this->getRoleRoute() . '_settings',
            [
                'timezone' => config(
                    'app.timezone',
                    'Asia/Jakarta'
                ),

                'date_format' => 'd/m/Y',

                'notification_enabled' => true,
            ]
        );

        $roleRoute = $this->getRoleRoute();

        return view(
            'admin.profile.settings',
            compact(
                'user',
                'settings',
                'roleRoute'
            )
        );
    }

    /**
     * Simpan Pengaturan Akun.
     */
    public function updateSettings(Request $request)
    {
        $this->authorizeAccountAccess();

        $validated = $request->validate([
            'timezone' => [
                'required',
                'string',
                'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            ],

            'date_format' => [
                'required',
                'string',
                'in:d/m/Y,Y-m-d',
            ],

            'notification_enabled' => [
                'nullable',
                'boolean',
            ],
        ], [
            'timezone.required' =>
                'Zona waktu wajib dipilih.',

            'date_format.required' =>
                'Format tanggal wajib dipilih.',

            'date_format.in' =>
                'Format tanggal tidak valid.',
        ]);

        $roleRoute = $this->getRoleRoute();

        session([
            $roleRoute . '_settings' => [
                'timezone' =>
                    $validated['timezone'],

                'date_format' =>
                    $validated['date_format'],

                'notification_enabled' =>
                    $request->boolean(
                        'notification_enabled'
                    ),
            ],
        ]);

        return redirect()
            ->route(
                $roleRoute . '.settings'
            )
            ->with(
                'success',
                'Pengaturan akun berhasil disimpan.'
            );
    }

    /**
     * Halaman Keamanan Akun.
     */
    public function security()
    {
        $this->authorizeAccountAccess();

        $user = auth()->user();

        $roleRoute = $this->getRoleRoute();

        return view(
            'admin.profile.security',
            compact(
                'user',
                'roleRoute'
            )
        );
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $this->authorizeAccountAccess();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' =>
                'Password saat ini wajib diisi.',

            'current_password.current_password' =>
                'Password saat ini tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',
        ]);

        $user = auth()->user();

        $user->update([
            'password' => Hash::make(
                $validated['password']
            ),
        ]);

        return redirect()
            ->route(
                $this->getRoleRoute() . '.security'
            )
            ->with(
                'success',
                'Password berhasil diperbarui.'
            );
    }
}
