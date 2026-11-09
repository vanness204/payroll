<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        /*
         * AKSES KHUSUS STANDBY TABLET
         * Hanya route yang tercantum di bawah yang diizinkan.
         */
        if ($user->role === 'standby_tablet') {

            $allowedRoutes = [
                // Dashboard
                'admin.dashboard',

                // Master Data - Karyawan
                'admin.employees.index',
                'admin.employees.create',
                'admin.employees.store',
                'admin.employees.show',
                'admin.employees.edit',
                'admin.employees.update',
                'admin.employees.destroy',

                // Departemen
                'admin.departments.index',
                'admin.departments.create',
                'admin.departments.store',
                'admin.departments.show',
                'admin.departments.edit',
                'admin.departments.update',
                'admin.departments.destroy',

                // Shift
                'admin.shifts.index',
                'admin.shifts.create',
                'admin.shifts.store',
                'admin.shifts.edit',
                'admin.shifts.update',
                'admin.shifts.destroy',
                'admin.shifts.toggle-status',

                // Jadwal Karyawan
                'admin.employee-schedules.index',
                'admin.employee-schedules.store',
                'admin.employee-schedules.destroy',

                // Master Bagian Kerja
                'admin.work-sections.index',
                'admin.work-sections.create',
                'admin.work-sections.store',
                'admin.work-sections.edit',
                'admin.work-sections.update',
                'admin.work-sections.destroy',

                // Penugasan Bagian Kerja
                'admin.work-assignments.index',
                'admin.work-assignments.create',
                'admin.work-assignments.store',
                'admin.work-assignments.edit',
                'admin.work-assignments.update',
                'admin.work-assignments.destroy',
                'admin.work-assignments.bulk',

                // Lokasi
                'admin.locations.index',
                'admin.locations.create',
                'admin.locations.store',
                'admin.locations.edit',
                'admin.locations.update',
                'admin.locations.destroy',
                'admin.locations.toggle-status',

                // Wajah Karyawan
                'admin.employee-faces.index',
                'admin.employee-faces.store',
                'admin.employee.photo',

                // Monitoring Absensi - hanya daftar
                'admin.attendance.index',

                // Operasional Absensi Wajah
                'admin.attendance.face',
                'admin.attendance.recognize',
                'admin.attendance.confirm',
            ];

            $routeName = $request->route()?->getName();

            if (!in_array($routeName, $allowedRoutes, true)) {
                abort(403, 'Akses Standby Tablet tidak diizinkan.');
            }

            return $next($request);
        }

        // Pemeriksaan role yang sudah ada tetap berlaku.
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}

