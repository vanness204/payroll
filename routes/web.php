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
| Setelah login, user diarahkan sesuai role:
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
| Semua role yang sudah login boleh membaca
| notifikasi miliknya sendiri.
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
| ADMIN / HR / OWNER / MANAGER
|--------------------------------------------------------------------------
|
| Fitur monitoring dan informasi.
|
| Role:
|
| Admin
| HR
| Owner
| Manager
|
| Manager hanya mendapatkan akses yang memang diperlukan.
|
*/


Route::middleware([
    'auth',
    'role:admin,hr,owner,manager',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | PROFIL AKUN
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
    | PENGATURAN AKUN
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
    | KEAMANAN AKUN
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


    /*
    |--------------------------------------------------------------------------
    | MONITORING ABSENSI
    |--------------------------------------------------------------------------
    |
    | Admin, HR, Owner, Manager boleh melihat monitoring absensi.
    |
    */

    Route::get(
        '/admin/attendance',
        [AttendanceController::class, 'index']
    )->name('admin.attendance.index');


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - LIHAT
    |--------------------------------------------------------------------------
    |
    | Admin, HR, Owner, Manager boleh melihat payroll.
    |
    | Manager:
    | - boleh melihat
    | - boleh membuka detail
    | - boleh melihat slip
    |
    | Manager TIDAK otomatis mendapatkan hak calculate,
    | edit deduction, atau mark as paid.
    |
    */

    Route::get(
        '/admin/payroll',
        [PayrollController::class, 'index']
    )->name('admin.payroll.index');


    Route::get(
        '/admin/payroll/{payroll}',
        [PayrollController::class, 'show']
    )->name('admin.payroll.show');


    Route::get(
        '/admin/payroll/{payroll}/slip',
        [PayrollController::class, 'slip']
    )->name('admin.payroll.slip');

});


/*
|--------------------------------------------------------------------------
| ADMIN + HR
|--------------------------------------------------------------------------
|
| Operasional HR dan administrasi.
|
| Manager TIDAK masuk group ini.
|
| Karena group ini mempunyai akses:
|
| - CRUD karyawan
| - departemen
| - shift
| - jadwal
| - registrasi wajah
| - lokasi
| - gaji
| - calculate payroll
| - deduction payroll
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


    /*
    |--------------------------------------------------------------------------
    | DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/departemen',
        DepartmentController::class
    )->names('admin.departments');


    /*
    |--------------------------------------------------------------------------
    | SHIFT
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


    /*
    |--------------------------------------------------------------------------
    | ABSENSI WAJAH ADMIN / HR
    |--------------------------------------------------------------------------
    |
    | Hanya Admin dan HR yang dapat menggunakan
    | halaman absensi wajah operasional ini.
    |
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
    | LOCATIONS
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
    | TOGGLE STATUS LOCATION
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
    |
    | Hanya Admin dan HR.
    |
    | Manager hanya boleh melihat payroll hasil perhitungan,
    | bukan mengubah master gaji.
    |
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
    |
    | Hanya Admin dan HR.
    |
    */

    Route::post(
        '/admin/payroll/periode',
        [PayrollController::class, 'storePeriod']
    )->name('admin.payroll.period.store');


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - HITUNG
    |--------------------------------------------------------------------------
    |
    | Hanya Admin dan HR.
    |
    */

    Route::post(
        '/admin/payroll/hitung',
        [PayrollController::class, 'calculate']
    )->name('admin.payroll.calculate');


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - POTONGAN
    |--------------------------------------------------------------------------
    |
    | Hanya Admin dan HR.
    |
    */

    Route::put(
        '/admin/payroll/{payroll}/potongan',
        [PayrollController::class, 'updateDeduction']
    )->name('admin.payroll.deduction.update');

});


/*
|--------------------------------------------------------------------------
| APPROVAL CUTI
|--------------------------------------------------------------------------
|
| Admin, HR, Manager boleh melakukan approval cuti.
|
| Manager TIDAK mendapatkan CRUD karyawan.
|
*/


Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | CUTI - DAFTAR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/cuti',
        [AdminLeaveController::class, 'index']
    )->name('admin.leave.index');


    /*
    |--------------------------------------------------------------------------
    | CUTI - DETAIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/cuti/{leaveRequest}',
        [AdminLeaveController::class, 'show']
    )->name('admin.leave.show');


    /*
    |--------------------------------------------------------------------------
    | CUTI - APPROVE
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/cuti/{leaveRequest}/approve',
        [AdminLeaveController::class, 'approve']
    )->name('admin.leave.approve');


    /*
    |--------------------------------------------------------------------------
    | CUTI - REJECT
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
| Admin, HR, Manager boleh melakukan approval lembur.
|
*/


Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | LEMBUR - DAFTAR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/lembur',
        [OvertimeController::class, 'index']
    )->name('admin.overtime.index');


    /*
    |--------------------------------------------------------------------------
    | LEMBUR - DETAIL
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/lembur/{overtime}',
        [OvertimeController::class, 'show']
    )->name('admin.overtime.show');


    /*
    |--------------------------------------------------------------------------
    | LEMBUR - APPROVE
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/lembur/{overtime}/approve',
        [OvertimeController::class, 'approve']
    )->name('admin.overtime.approve');


    /*
    |--------------------------------------------------------------------------
    | LEMBUR - REJECT
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/lembur/{overtime}/reject',
        [OvertimeController::class, 'reject']
    )->name('admin.overtime.reject');

});


/*
|--------------------------------------------------------------------------
| PAYROLL - APPROVAL
|--------------------------------------------------------------------------
|
| Admin, HR, Manager boleh approve payroll.
|
| INI BAGIAN PENTING UNTUK MANAGER.
|
| Manager:
| - boleh melihat payroll
| - boleh approve payroll
|
| Manager TIDAK:
| - calculate payroll
| - membuat periode payroll
| - mengubah deduction
| - mark as paid
|
*/


Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | PAYROLL - APPROVE
    |--------------------------------------------------------------------------
    */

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
| Operasi yang sangat sensitif hanya Admin.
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
| Hanya Admin yang boleh:
| - melihat akun
| - membuat akun
| - mengedit akun
| - menghapus akun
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
    | TANDAI PAYROLL SUDAH DIBAYAR
    |--------------------------------------------------------------------------
    |
    | Hanya Admin.
    |
    */

    Route::post(
        '/admin/payroll/paid',
        [PayrollController::class, 'markAsPaid']
    )->name('admin.payroll.paid');

});


/*
|--------------------------------------------------------------------------
| LAPORAN ADMIN / HR / OWNER / MANAGER
|--------------------------------------------------------------------------
|
| Semua role pengelola boleh melihat dan export laporan.
|
| Admin
| HR
| Owner
| Manager
|
| Catatan:
| Manager boleh melihat laporan payroll karena sebelumnya
| sudah disepakati Manager boleh melihat payroll.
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
| HR
|--------------------------------------------------------------------------
|
| Dashboard khusus HR.
|
*/


Route::middleware([
    'auth',
    'role:hr',
])->group(function () {

    Route::get(
        '/hr',
        function () {

            return view('hr.dashboard');

        }
    )->name('hr.dashboard');

});


/*
|--------------------------------------------------------------------------
| OWNER
|--------------------------------------------------------------------------
|
| Dashboard khusus Owner.
|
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
| MANAGER / GM
|--------------------------------------------------------------------------
|
| Dashboard khusus Manager / GM.
|
*/


Route::middleware([
    'auth',
    'role:manager',
])->group(function () {

    Route::get(
        '/manager',
        function () {

            return view('manager.dashboard');

        }
    )->name('manager.dashboard');

});


/*
|--------------------------------------------------------------------------
| EMPLOYEE / KARYAWAN
|--------------------------------------------------------------------------
|
| Hanya role employee.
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

        Route::post('/absensi/recognize', [
            AttendanceController::class,
            'recognizeFace',
        ])->name('attendance.recognize');


        /*
        |--------------------------------------------------------------------------
        | KONFIRMASI ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::post('/absensi/confirm', [
            AttendanceController::class,
            'confirmAttendance',
        ])->name('attendance.confirm');


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT ABSENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/riwayat', [
            AttendanceController::class,
            'history',
        ])->name('history');


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */

        Route::get('/jadwal', [
            EmployeeScheduleController::class,
            'mySchedule',
        ])->name('schedule');


        /*
        |--------------------------------------------------------------------------
        | CUTI
        |--------------------------------------------------------------------------
        */

        Route::get('/cuti', [
            EmployeeLeaveController::class,
            'index',
        ])->name('leave.index');


        Route::get('/cuti/ajukan', [
            EmployeeLeaveController::class,
            'create',
        ])->name('leave.create');


        Route::post('/cuti', [
            EmployeeLeaveController::class,
            'store',
        ])->name('leave.store');


        Route::get('/cuti/{leaveRequest}', [
            EmployeeLeaveController::class,
            'show',
        ])->name('leave.show');


        Route::post('/cuti/{leaveRequest}/batal', [
            EmployeeLeaveController::class,
            'cancel',
        ])->name('leave.cancel');


        /*
        |--------------------------------------------------------------------------
        | PAYROLL SAYA
        |--------------------------------------------------------------------------
        */

        Route::get('/payroll', [
            EmployeePayrollController::class,
            'index',
        ])->name('payroll.index');


        /*
        |--------------------------------------------------------------------------
        | DETAIL PAYROLL SAYA
        |--------------------------------------------------------------------------
        */

        Route::get('/payroll/{payroll}', [
            EmployeePayrollController::class,
            'show',
        ])->name('payroll.show');


        /*
        |--------------------------------------------------------------------------
        | SLIP GAJI SAYA
        |--------------------------------------------------------------------------
        */

        Route::get('/payroll/{payroll}/slip', [
            EmployeePayrollController::class,
            'slip',
        ])->name('payroll.slip');


        /*
        |--------------------------------------------------------------------------
        | PROFIL KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [
            EmployeeProfileController::class,
            'index',
        ])->name('profile');


        /*
        |--------------------------------------------------------------------------
        | PASSWORD KARYAWAN
        |--------------------------------------------------------------------------
        */

        Route::put('/profil/password', [
            EmployeeProfileController::class,
            'updatePassword',
        ])->name('profile.password');

    });


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
