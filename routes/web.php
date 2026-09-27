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
| employee -> employee.dashboard
|
*/

Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    return match ($role) {

        'admin' => redirect()->route('admin.dashboard'),

        'hr' => redirect()->route('hr.dashboard'),

        'owner' => redirect()->route('owner.dashboard'),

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
| Semua role yang sudah login boleh membaca notifikasi miliknya sendiri.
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
| ADMIN / HR / OWNER
|--------------------------------------------------------------------------
|
| Bagian ini berisi halaman yang bersifat:
|
| - monitoring
| - melihat data
| - profil akun sendiri
| - pengaturan akun sendiri
| - keamanan akun sendiri
|
| Owner boleh melihat.
| Admin dan HR juga boleh melihat.
|
*/


Route::middleware([
    'auth',
    'role:admin,hr,owner',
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
    */

    Route::get(
        '/admin/attendance',
        [AttendanceController::class, 'index']
    )->name('admin.attendance.index');


    /*
    |--------------------------------------------------------------------------
    | DETAIL PAYROLL
    |--------------------------------------------------------------------------
    |
    | Admin, HR, Owner boleh melihat payroll.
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


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    |
    | Admin, HR, Owner boleh melihat dan export laporan.
    |
    */

});


/*
|--------------------------------------------------------------------------
| ADMIN + HR
|--------------------------------------------------------------------------
|
| Role yang boleh melakukan pekerjaan operasional:
|
| Admin
| HR
|
*/


Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD OPERASIONAL
    |--------------------------------------------------------------------------
    |
    | Dashboard admin utama.
    | HR juga boleh membuka dashboard admin jika diperlukan.
    |
    */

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
    | CUTI
    |--------------------------------------------------------------------------
    |
    | Admin dan HR boleh melihat, approve, reject.
    |
    */

    Route::get(
        '/admin/cuti',
        [AdminLeaveController::class, 'index']
    )->name('admin.leave.index');


    Route::get(
        '/admin/cuti/{leaveRequest}',
        [AdminLeaveController::class, 'show']
    )->name('admin.leave.show');


    Route::post(
        '/admin/cuti/{leaveRequest}/approve',
        [AdminLeaveController::class, 'approve']
    )->name('admin.leave.approve');


    Route::post(
        '/admin/cuti/{leaveRequest}/reject',
        [AdminLeaveController::class, 'reject']
    )->name('admin.leave.reject');


    /*
    |--------------------------------------------------------------------------
    | LEMBUR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/lembur',
        [OvertimeController::class, 'index']
    )->name('admin.overtime.index');


    Route::get(
        '/admin/lembur/{overtime}',
        [OvertimeController::class, 'show']
    )->name('admin.overtime.show');


    Route::post(
        '/admin/lembur/{overtime}/approve',
        [OvertimeController::class, 'approve']
    )->name('admin.overtime.approve');


    Route::post(
        '/admin/lembur/{overtime}/reject',
        [OvertimeController::class, 'reject']
    )->name('admin.overtime.reject');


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
    | PAYROLL - APPROVE
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/approve',
        [PayrollController::class, 'approve']
    )->name('admin.payroll.approve');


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
    | TANDAI PAYROLL SUDAH DIBAYAR
    |--------------------------------------------------------------------------
    |
    | Untuk saat ini hanya Admin.
    |
    */

    Route::post(
        '/admin/payroll/paid',
        [PayrollController::class, 'markAsPaid']
    )->name('admin.payroll.paid');

});


/*
|--------------------------------------------------------------------------
| LAPORAN ADMIN / HR / OWNER
|--------------------------------------------------------------------------
|
| Ketiga role boleh melihat dan export laporan.
|
*/


Route::prefix('/admin/laporan')
    ->name('admin.reports.')
    ->middleware([
        'auth',
        'role:admin,hr,owner',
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
        |
        | Catatan:
        | Sebelumnya ada route:
        |
        | /employee/payroll/{payroll}/slip
        |
        | di dalam prefix employee sehingga menjadi:
        |
        | /employee/employee/payroll/...
        |
        | Route tersebut dihapus.
        |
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
