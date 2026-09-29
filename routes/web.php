<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\EmployeeScheduleController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EmployeeFaceController;
use App\Http\Controllers\EmployeeProfileController;
use App\Http\Controllers\EmployeeLeaveController;
use App\Http\Controllers\AdminLeaveController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\OvertimeRuleController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeePayrollController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
|
| Setelah login, user diarahkan berdasarkan role.
|
| admin    -> admin.dashboard
| hr       -> hr.dashboard
| owner    -> owner.dashboard
| manager  -> manager.dashboard
| employee -> employee.dashboard
|
*/

Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    return match ($role) {

        'admin' => redirect()->route('admin.dashboard'),

        'hr' => redirect()->route('hr.dashboard'),

        'owner' => redirect()->route('owner.dashboard'),

        'manager' => redirect()->route('manager.dashboard'),

        'employee' => redirect()->route('employee.dashboard'),

        default => abort(
            403,
            'Role pengguna tidak valid.'
        ),

    };

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| NOTIFICATION
|--------------------------------------------------------------------------
|
| Semua user yang login dapat mengelola notifikasinya sendiri.
|
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Tandai satu notifikasi sebagai dibaca
    |--------------------------------------------------------------------------
    */

    Route::post('/notifications/read', function (Request $request) {

        $request->validate([
            'notification_id' => [
                'required',
                'string',
            ],
        ]);

        $notification = Auth::user()
            ->notifications()
            ->where('id', $request->notification_id)
            ->first();

        if ($notification) {
            $notification->markAsRead();
        }

        return response()->json([
            'success' => true,
        ]);

    })->name('notifications.read');


    /*
    |--------------------------------------------------------------------------
    | Tandai semua notifikasi sebagai dibaca
    |--------------------------------------------------------------------------
    */

    Route::post('/notifications/read-all', function () {

        Auth::user()
            ->unreadNotifications
            ->markAsRead();

        return redirect()->back();

    })->name('notifications.read-all');

});


/*
|--------------------------------------------------------------------------
| PROFIL & PENGATURAN ADMIN / HR / OWNER / MANAGER
|--------------------------------------------------------------------------
|
| Semua role pengelola memiliki akses ke profil akunnya sendiri.
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,owner,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/profil',
        [AdminProfileController::class, 'index']
    )->name('admin.profile');


    Route::put(
        '/admin/profil',
        [AdminProfileController::class, 'update']
    )->name('admin.profile.update');


    /*
    |--------------------------------------------------------------------------
    | PENGATURAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/pengaturan',
        [AdminProfileController::class, 'settings']
    )->name('admin.settings');


    Route::put(
        '/admin/pengaturan',
        [AdminProfileController::class, 'updateSettings']
    )->name('admin.settings.update');


    /*
    |--------------------------------------------------------------------------
    | KEAMANAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/keamanan',
        [AdminProfileController::class, 'security']
    )->name('admin.security');


    Route::put(
        '/admin/keamanan/password',
        [AdminProfileController::class, 'updatePassword']
    )->name('admin.password.update');

});


/*
|--------------------------------------------------------------------------
| MONITORING ABSENSI
|--------------------------------------------------------------------------
|
| Admin
| HR
| Owner
| Manager
|
| Semua dapat melihat monitoring.
|
| Hanya Admin dan HR yang dapat melakukan absensi wajah
| operasional dari sisi perusahaan.
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,owner,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MONITORING ABSENSI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/attendance',
        [AttendanceController::class, 'index']
    )->name('admin.attendance.index');

});


/*
|--------------------------------------------------------------------------
| ADMIN + HR
|--------------------------------------------------------------------------
|
| Fitur operasional HR.
|
| Admin dan HR dapat:
|
| - Karyawan
| - Departemen
| - Shift
| - Jadwal
| - Wajah
| - Lokasi
| - Absensi Wajah
| - Gaji
| - Aturan Lembur
| - Membuat periode payroll
| - Menghitung payroll
| - Mengubah potongan
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/karyawan',
        EmployeeController::class
    )->names('admin.employees');

    Route::resource(
    '/hr/karyawan',
    EmployeeController::class
    )->names('hr.employees');


    /*
    |--------------------------------------------------------------------------
    | DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/departemen',
        DepartmentController::class
    )->names('admin.departments');

    Route::resource(
    '/hr/departemen',
    DepartmentController::class
)->names('hr.departments');


    /*
    |--------------------------------------------------------------------------
    | SHIFT - ADMIN
    |--------------------------------------------------------------------------
    */

   Route::resource(
    '/admin/shift',
    ShiftController::class
)
    ->names('admin.shifts')
    ->except([
        'show',
    ]);

Route::patch(
    '/admin/shift/{shift}/toggle-status',
    [ShiftController::class, 'toggleStatus']
)
    ->name('admin.shifts.toggle-status');


/*
|--------------------------------------------------------------------------
| SHIFT - HR
|--------------------------------------------------------------------------
*/

Route::resource(
    '/hr/shift',
    ShiftController::class
)
    ->names('hr.shifts')
    ->except([
        'show',
    ]);

Route::patch(
    '/hr/shift/{shift}/toggle-status',
    [ShiftController::class, 'toggleStatus']
)
    ->name('hr.shifts.toggle-status');
    /*
    |--------------------------------------------------------------------------
    | TOGGLE STATUS SHIFT
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/admin/shift/{shift}/toggle-status',
        [ShiftController::class, 'toggleStatus']
    )->name('admin.shifts.toggle-status');


    /*
    |--------------------------------------------------------------------------
    | JADWAL KERJA KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/employee-schedules',
        EmployeeScheduleController::class
    )
        ->names('admin.employee-schedules')
        ->only([
            'index',
            'store',
            'destroy',
        ]);


/*
|--------------------------------------------------------------------------
| EMPLOYEE SCHEDULE - HR
|--------------------------------------------------------------------------
*/

Route::get(
    '/hr/employee-schedules',
    [EmployeeScheduleController::class, 'index']
)
    ->name('hr.employee-schedules.index');

Route::post(
    '/hr/employee-schedules',
    [EmployeeScheduleController::class, 'store']
)
    ->name('hr.employee-schedules.store');

Route::delete(
    '/hr/employee-schedules/{employee_schedule}',
    [EmployeeScheduleController::class, 'destroy']
)
    ->name('hr.employee-schedules.destroy');

    /*
    |--------------------------------------------------------------------------
    | REGISTRASI WAJAH KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/employee-faces',
        [EmployeeFaceController::class, 'index']
    )->name('admin.employee-faces.index');


    Route::post(
        '/admin/employee-faces',
        [EmployeeFaceController::class, 'store']
    )->name('admin.employee-faces.store');


    Route::get(
        '/admin/employee-faces/{employee}/photo',
        [EmployeeFaceController::class, 'photo']
    )->name('admin.employee.photo');


    Route::get(
    '/hr/employee-faces',
    [EmployeeFaceController::class, 'index']
)->name('hr.employee-faces.index');

Route::post(
    '/hr/employee-faces',
    [EmployeeFaceController::class, 'store']
)->name('hr.employee-faces.store');

Route::get(
    '/hr/employee-faces/{employee}/photo',
    [EmployeeFaceController::class, 'photo']
)->name('hr.employee.photo');

    /*
    |--------------------------------------------------------------------------
    | ABSENSI WAJAH
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/attendance/face',
        [AttendanceController::class, 'face']
    )->name('admin.attendance.face');


    Route::post(
        '/admin/attendance/recognize',
        [AttendanceController::class, 'recognizeFace']
    )->name('admin.attendance.recognize');


    Route::post(
        '/admin/attendance/confirm',
        [AttendanceController::class, 'confirmAttendance']
    )->name('admin.attendance.confirm');


    /*
    |--------------------------------------------------------------------------
    | LOKASI
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/locations',
        LocationController::class
    )
        ->names('admin.locations')
        ->except([
            'show',
        ]);


    /*
    |--------------------------------------------------------------------------
    | TOGGLE STATUS LOKASI
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/admin/locations/{location}/toggle-status',
        [LocationController::class, 'toggleStatus']
    )->name('admin.locations.toggle-status');


    /*
    |--------------------------------------------------------------------------
    | GAJI KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/gaji-karyawan',
        [EmployeeSalaryController::class, 'index']
    )->name('admin.employee-salaries.index');


    Route::get(
        '/admin/gaji-karyawan/{employee}/edit',
        [EmployeeSalaryController::class, 'edit']
    )->name('admin.employee-salaries.edit');


    Route::put(
        '/admin/gaji-karyawan/{employee}',
        [EmployeeSalaryController::class, 'update']
    )->name('admin.employee-salaries.update');


    /*
    |--------------------------------------------------------------------------
    | ATURAN LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/aturan-lembur',
        OvertimeRuleController::class
    )
        ->names('admin.overtime-rules')
        ->parameters([
            'aturan-lembur' => 'overtimeRule',
        ])
        ->except([
            'show',
        ]);


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - BUAT PERIODE
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/periode',
        [PayrollController::class, 'storePeriod']
    )->name('admin.payroll.period.store');


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - HITUNG
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/hitung',
        [PayrollController::class, 'calculate']
    )->name('admin.payroll.calculate');


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - POTONGAN
    |--------------------------------------------------------------------------
    */

    Route::put(
        '/admin/payroll/{payroll}/potongan',
        [PayrollController::class, 'updateDeduction']
    )->name('admin.payroll.deduction.update');

});


/*
|--------------------------------------------------------------------------
| PAYROLL - VIEW
|--------------------------------------------------------------------------
|
| Admin
| HR
| Owner
| Manager
|
| Semua boleh melihat hasil payroll.
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,owner,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PAYROLL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/payroll',
        [PayrollController::class, 'index']
    )->name('admin.payroll.index');


    /*
    |--------------------------------------------------------------------------
    | DETAIL PAYROLL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/payroll/{payroll}',
        [PayrollController::class, 'show']
    )->name('admin.payroll.show');


    /*
    |--------------------------------------------------------------------------
    | SLIP PAYROLL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/payroll/{payroll}/slip',
        [PayrollController::class, 'slip']
    )->name('admin.payroll.slip');

});


/*
|--------------------------------------------------------------------------
| APPROVAL CUTI
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
|
| Owner tidak melakukan approval operasional.
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DAFTAR CUTI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/cuti',
        [AdminLeaveController::class, 'index']
    )->name('admin.leave.index');


    /*
    |--------------------------------------------------------------------------
    | DETAIL CUTI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/cuti/{leaveRequest}',
        [AdminLeaveController::class, 'show']
    )->name('admin.leave.show');


    /*
    |--------------------------------------------------------------------------
    | APPROVE CUTI
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/cuti/{leaveRequest}/approve',
        [AdminLeaveController::class, 'approve']
    )->name('admin.leave.approve');


    /*
    |--------------------------------------------------------------------------
    | REJECT CUTI
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/cuti/{leaveRequest}/reject',
        [AdminLeaveController::class, 'reject']
    )->name('admin.leave.reject');

});


/*
|--------------------------------------------------------------------------
| APPROVAL LEMBUR
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DAFTAR LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/lembur',
        [OvertimeController::class, 'index']
    )->name('admin.overtime.index');


    /*
    |--------------------------------------------------------------------------
    | DETAIL LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/lembur/{overtime}',
        [OvertimeController::class, 'show']
    )->name('admin.overtime.show');


    /*
    |--------------------------------------------------------------------------
    | APPROVE LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/lembur/{overtime}/approve',
        [OvertimeController::class, 'approve']
    )->name('admin.overtime.approve');


    /*
    |--------------------------------------------------------------------------
    | REJECT LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/lembur/{overtime}/reject',
        [OvertimeController::class, 'reject']
    )->name('admin.overtime.reject');

});


/*
|--------------------------------------------------------------------------
| APPROVAL PAYROLL
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
|
| Manager hanya approve.
|
| Manager TIDAK:
| - membuat periode
| - calculate
| - edit deduction
| - mark paid
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    Route::post(
        '/admin/payroll/approve',
        [PayrollController::class, 'approve']
    )->name('admin.payroll.approve');

});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
|
| Fitur paling sensitif.
|
*/

Route::middleware([
    'auth',
    'role:admin',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin',
        [DashboardController::class, 'index']
    )->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN PENGGUNA
    |--------------------------------------------------------------------------
    |
    | Hanya Admin.
    |
    */

    Route::resource(
        '/admin/pengguna',
        UserController::class
    )
        ->names('admin.users')
        ->except([
            'show',
        ]);


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - MARK AS PAID
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/paid',
        [PayrollController::class, 'markAsPaid']
    )->name('admin.payroll.paid');

});


/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
|
| Admin
| HR
| Owner
| Manager
|
*/

Route::prefix('/admin/laporan')
    ->name('admin.reports.')
    ->middleware([
        'auth',
        'role:admin,hr,owner,manager',
    ])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | LAPORAN ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/absensi',
            [ReportController::class, 'attendance']
        )->name('attendance');


        Route::get(
            '/absensi/excel',
            [ReportController::class, 'attendanceExcel']
        )->name('attendance.excel');


        Route::get(
            '/absensi/pdf',
            [ReportController::class, 'attendancePdf']
        )->name('attendance.pdf');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN KETERLAMBATAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/keterlambatan',
            [ReportController::class, 'lateness']
        )->name('lateness');


        Route::get(
            '/keterlambatan/excel',
            [ReportController::class, 'latenessExcel']
        )->name('lateness.excel');


        Route::get(
            '/keterlambatan/pdf',
            [ReportController::class, 'latenessPdf']
        )->name('lateness.pdf');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN LEMBUR
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/lembur',
            [ReportController::class, 'overtime']
        )->name('overtime');


        Route::get(
            '/lembur/excel',
            [ReportController::class, 'overtimeExcel']
        )->name('overtime.excel');


        Route::get(
            '/lembur/pdf',
            [ReportController::class, 'overtimePdf']
        )->name('overtime.pdf');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PAYROLL
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payroll',
            [ReportController::class, 'payroll']
        )->name('payroll');


        Route::get(
            '/payroll/excel',
            [ReportController::class, 'payrollExcel']
        )->name('payroll.excel');


        Route::get(
            '/payroll/pdf',
            [ReportController::class, 'payrollPdf']
        )->name('payroll.pdf');


        /*
        |--------------------------------------------------------------------------
        | REKAP KEHADIRAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/rekap-kehadiran',
            [ReportController::class, 'attendanceRecap']
        )->name('attendance.recap');


        Route::get(
            '/rekap-kehadiran/excel',
            [ReportController::class, 'attendanceRecapExcel']
        )->name('attendance.recap.excel');


        Route::get(
            '/rekap-kehadiran/pdf',
            [ReportController::class, 'attendanceRecapPdf']
        )->name('attendance.recap.pdf');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD HR
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:hr',
])->group(function () {

    Route::get(
        '/hr',
        [DashboardController::class, 'hr']
    )->name('hr.dashboard');

    /*
|--------------------------------------------------------------------------
| HR - DATA KARYAWAN
|--------------------------------------------------------------------------
|
| HR menggunakan EmployeeController yang sama dengan Admin.
| Data tetap menggunakan tabel employees yang sama.
|
*/

Route::middleware([
    'auth',
    'role:hr',
])
    ->prefix('hr')
    ->name('hr.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::resource(
            '/karyawan',
            EmployeeController::class
        )->names('employees');

    });

});


/*
|--------------------------------------------------------------------------
| DASHBOARD OWNER
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:owner',
])->group(function () {

    Route::get(
        '/owner',
        function () {
            return view('owner.dashboard');
        }
    )->name('owner.dashboard');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD MANAGER / GM
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:manager',
])->group(function () {

    Route::get(
        '/manager',
        [DashboardController::class, 'manager']
    )->name('manager.dashboard');

});


/*
|--------------------------------------------------------------------------
| EMPLOYEE / KARYAWAN
|--------------------------------------------------------------------------
|
| Fitur khusus karyawan.
|
*/

Route::middleware([
    'auth',
    'role:employee',
])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/', function () {

            return view('employee.dashboard');

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/absensi', function () {

            return view('employee.attendance');

        })->name('attendance');


        /*
        |--------------------------------------------------------------------------
        | FACE RECOGNITION
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/absensi/recognize',
            [
                AttendanceController::class,
                'recognizeFace',
            ]
        )->name('attendance.recognize');


        /*
        |--------------------------------------------------------------------------
        | KONFIRMASI ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/absensi/confirm',
            [
                AttendanceController::class,
                'confirmAttendance',
            ]
        )->name('attendance.confirm');


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/riwayat',
            [
                AttendanceController::class,
                'history',
            ]
        )->name('history');


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/jadwal',
            [
                EmployeeScheduleController::class,
                'mySchedule',
            ]
        )->name('schedule');


        /*
        |--------------------------------------------------------------------------
        | CUTI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/cuti',
            [
                EmployeeLeaveController::class,
                'index',
            ]
        )->name('leave.index');


        Route::get(
            '/cuti/ajukan',
            [
                EmployeeLeaveController::class,
                'create',
            ]
        )->name('leave.create');


        Route::post(
            '/cuti',
            [
                EmployeeLeaveController::class,
                'store',
            ]
        )->name('leave.store');


        Route::get(
            '/cuti/{leaveRequest}',
            [
                EmployeeLeaveController::class,
                'show',
            ]
        )->name('leave.show');


        Route::post(
            '/cuti/{leaveRequest}/batal',
            [
                EmployeeLeaveController::class,
                'cancel',
            ]
        )->name('leave.cancel');


        /*
        |--------------------------------------------------------------------------
        | PAYROLL SAYA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payroll',
            [
                EmployeePayrollController::class,
                'index',
            ]
        )->name('payroll.index');


        /*
        |--------------------------------------------------------------------------
        | DETAIL PAYROLL SAYA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payroll/{payroll}',
            [
                EmployeePayrollController::class,
                'show',
            ]
        )->name('payroll.show');


        /*
        |--------------------------------------------------------------------------
        | SLIP GAJI SAYA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payroll/{payroll}/slip',
            [
                EmployeePayrollController::class,
                'slip',
            ]
        )->name('payroll.slip');


        /*
        |--------------------------------------------------------------------------
        | PROFIL
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/profil',
            [
                EmployeeProfileController::class,
                'index',
            ]
        )->name('profile');


        /*
        |--------------------------------------------------------------------------
        | PASSWORD
        |--------------------------------------------------------------------------
        */

        Route::put(
            '/profil/password',
            [
                EmployeeProfileController::class,
                'updatePassword',
            ]
        )->name('profile.password');

    });


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
