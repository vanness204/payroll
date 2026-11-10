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
use App\Http\Controllers\OvertimeScheduleController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\OvertimeRuleController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeePayrollController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\WorkSectionController;
use App\Http\Controllers\EmployeeWorkAssignmentController;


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
*/

Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    return match ($role) {

        'admin' => redirect()->route('admin.dashboard'),

        'hr' => redirect()->route('hr.dashboard'),

        'owner' => redirect()->route('owner.dashboard'),

        'manager' => redirect()->route('manager.dashboard'),

        'employee' => redirect()->route('employee.dashboard'),

        'standby_tablet' => redirect()->route('admin.dashboard'),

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
    | READ ONE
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
    | READ ALL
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
| PROFIL / PENGATURAN / KEAMANAN
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
| Owner
|
| Masing-masing mempunyai URL sendiri.
|
*/


/*
|--------------------------------------------------------------------------
| ADMIN - PROFIL
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin',
])->group(function () {

    Route::get(
        '/admin/profil',
        [AdminProfileController::class, 'index']
    )->name('admin.profile');

    Route::put(
        '/admin/profil',
        [AdminProfileController::class, 'update']
    )->name('admin.profile.update');

    Route::get(
        '/admin/pengaturan',
        [AdminProfileController::class, 'settings']
    )->name('admin.settings');

    Route::put(
        '/admin/pengaturan',
        [AdminProfileController::class, 'updateSettings']
    )->name('admin.settings.update');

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
| HR - PROFIL
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:hr',
])->group(function () {

    Route::get(
        '/hr/profil',
        [AdminProfileController::class, 'index']
    )->name('hr.profile');

    Route::put(
        '/hr/profil',
        [AdminProfileController::class, 'update']
    )->name('hr.profile.update');

    Route::get(
        '/hr/pengaturan',
        [AdminProfileController::class, 'settings']
    )->name('hr.settings');

    Route::put(
        '/hr/pengaturan',
        [AdminProfileController::class, 'updateSettings']
    )->name('hr.settings.update');

    Route::get(
        '/hr/keamanan',
        [AdminProfileController::class, 'security']
    )->name('hr.security');

    Route::put(
        '/hr/keamanan/password',
        [AdminProfileController::class, 'updatePassword']
    )->name('hr.password.update');

});


/*
|--------------------------------------------------------------------------
| MANAGER - PROFIL
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:manager',
])->group(function () {

    Route::get(
        '/manager/profil',
        [AdminProfileController::class, 'index']
    )->name('manager.profile');

    Route::put(
        '/manager/profil',
        [AdminProfileController::class, 'update']
    )->name('manager.profile.update');

    Route::get(
        '/manager/pengaturan',
        [AdminProfileController::class, 'settings']
    )->name('manager.settings');

    Route::put(
        '/manager/pengaturan',
        [AdminProfileController::class, 'updateSettings']
    )->name('manager.settings.update');

    Route::get(
        '/manager/keamanan',
        [AdminProfileController::class, 'security']
    )->name('manager.security');

    Route::put(
        '/manager/keamanan/password',
        [AdminProfileController::class, 'updatePassword']
    )->name('manager.password.update');

});


/*
|--------------------------------------------------------------------------
| OWNER - PROFIL
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:owner',
])->group(function () {

    Route::get(
        '/owner/profil',
        [AdminProfileController::class, 'index']
    )->name('owner.profile');

    Route::put(
        '/owner/profil',
        [AdminProfileController::class, 'update']
    )->name('owner.profile.update');

    Route::get(
        '/owner/pengaturan',
        [AdminProfileController::class, 'settings']
    )->name('owner.settings');

    Route::put(
        '/owner/pengaturan',
        [AdminProfileController::class, 'updateSettings']
    )->name('owner.settings.update');

    Route::get(
        '/owner/keamanan',
        [AdminProfileController::class, 'security']
    )->name('owner.security');

    Route::put(
        '/owner/keamanan/password',
        [AdminProfileController::class, 'updatePassword']
    )->name('owner.password.update');

});


/*
|--------------------------------------------------------------------------
| ADMIN + HR
|--------------------------------------------------------------------------
|
| Fitur operasional:
|
| - Karyawan
| - Departemen
| - Shift
| - Jadwal
| - Wajah
| - Absensi wajah
| - Lokasi
| - Gaji
| - Aturan lembur
| - Payroll periode
| - Payroll hitung
| - Payroll potongan
|
*/


/*
|--------------------------------------------------------------------------
| KARYAWAN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/admin/karyawan',
        EmployeeController::class
    )->names('admin.employees');


    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/hr/karyawan',
        EmployeeController::class
    )->names('hr.employees');

        /*
    |--------------------------------------------------------------------------
    | FOTO KTP KARYAWAN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/karyawan/{id}/ktp',
        [EmployeeController::class, 'ktpPhoto']
    )->name('employees.ktp-photo');
});




/*
|--------------------------------------------------------------------------
| DEPARTEMEN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    Route::resource(
        '/admin/departemen',
        DepartmentController::class
    )->names('admin.departments');


    Route::resource(
        '/hr/departemen',
        DepartmentController::class
    )->names('hr.departments');

});


/*
|--------------------------------------------------------------------------
| SHIFT
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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
    )->name('admin.shifts.toggle-status');


    /*
    |--------------------------------------------------------------------------
    | HR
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
    )->name('hr.shifts.toggle-status');

});


/*
|--------------------------------------------------------------------------
| JADWAL KERJA
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/employee-schedules',
        [EmployeeScheduleController::class, 'index']
    )->name('admin.employee-schedules.index');

    Route::post(
        '/admin/employee-schedules',
        [EmployeeScheduleController::class, 'store']
    )->name('admin.employee-schedules.store');

    Route::delete(
        '/admin/employee-schedules/{employee_schedule}',
        [EmployeeScheduleController::class, 'destroy']
    )->name('admin.employee-schedules.destroy');

    /*
    |----------------------------------------------------------------------
    | MASTER BAGIAN KERJA - ADMIN
    |----------------------------------------------------------------------
    */

    Route::get('/admin/work-sections', [WorkSectionController::class, 'index'])
        ->name('admin.work-sections.index');

    Route::get('/admin/work-sections/create', [WorkSectionController::class, 'create'])
        ->name('admin.work-sections.create');

    Route::post('/admin/work-sections', [WorkSectionController::class, 'store'])
        ->name('admin.work-sections.store');

    Route::get('/admin/work-sections/{workSection}/edit', [WorkSectionController::class, 'edit'])
        ->name('admin.work-sections.edit');

    Route::put('/admin/work-sections/{workSection}', [WorkSectionController::class, 'update'])
        ->name('admin.work-sections.update');

    Route::delete('/admin/work-sections/{workSection}', [WorkSectionController::class, 'destroy'])
        ->name('admin.work-sections.destroy');

    /*
    |--------------------------------------------------------------------------
    | PENUGASAN BAGIAN KERJA - ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/work-assignments',
        [EmployeeWorkAssignmentController::class, 'index']
    )->name('admin.work-assignments.index');

    Route::get(
        '/admin/work-assignments/create',
        [EmployeeWorkAssignmentController::class, 'create']
    )->name('admin.work-assignments.create');

    Route::post(
        '/admin/work-assignments',
        [EmployeeWorkAssignmentController::class, 'store']
    )->name('admin.work-assignments.store');

    Route::get(
        '/admin/work-assignments/{workAssignment}/edit',
        [EmployeeWorkAssignmentController::class, 'edit']
    )->name('admin.work-assignments.edit');

    Route::put(
        '/admin/work-assignments/{workAssignment}',
        [EmployeeWorkAssignmentController::class, 'update']
    )->name('admin.work-assignments.update');

    Route::delete(
        '/admin/work-assignments/{workAssignment}',
        [EmployeeWorkAssignmentController::class, 'destroy']
    )->name('admin.work-assignments.destroy');

    Route::post(
    '/admin/work-assignments/bulk',
    [EmployeeWorkAssignmentController::class, 'bulkStore']
    )->name('admin.work-assignments.bulk');

    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/employee-schedules',
        [EmployeeScheduleController::class, 'index']
    )->name('hr.employee-schedules.index');

    Route::post(
        '/hr/employee-schedules',
        [EmployeeScheduleController::class, 'store']
    )->name('hr.employee-schedules.store');

    Route::delete(
        '/hr/employee-schedules/{employee_schedule}',
        [EmployeeScheduleController::class, 'destroy']
    )->name('hr.employee-schedules.destroy');

    /*
    |----------------------------------------------------------------------
    | MASTER BAGIAN KERJA - HR
    |----------------------------------------------------------------------
    */

    Route::get('/hr/work-sections', [WorkSectionController::class, 'index'])
        ->name('hr.work-sections.index');

    Route::get('/hr/work-sections/create', [WorkSectionController::class, 'create'])
        ->name('hr.work-sections.create');

    Route::post('/hr/work-sections', [WorkSectionController::class, 'store'])
        ->name('hr.work-sections.store');

    Route::get('/hr/work-sections/{workSection}/edit', [WorkSectionController::class, 'edit'])
        ->name('hr.work-sections.edit');

    Route::put('/hr/work-sections/{workSection}', [WorkSectionController::class, 'update'])
        ->name('hr.work-sections.update');

    Route::delete('/hr/work-sections/{workSection}', [WorkSectionController::class, 'destroy'])
        ->name('hr.work-sections.destroy');

        /*
    |--------------------------------------------------------------------------
    | PENUGASAN BAGIAN KERJA - HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/work-assignments',
        [EmployeeWorkAssignmentController::class, 'index']
    )->name('hr.work-assignments.index');

    Route::get(
        '/hr/work-assignments/create',
        [EmployeeWorkAssignmentController::class, 'create']
    )->name('hr.work-assignments.create');

    Route::post(
        '/hr/work-assignments',
        [EmployeeWorkAssignmentController::class, 'store']
    )->name('hr.work-assignments.store');

    Route::get(
        '/hr/work-assignments/{workAssignment}/edit',
        [EmployeeWorkAssignmentController::class, 'edit']
    )->name('hr.work-assignments.edit');

    Route::put(
        '/hr/work-assignments/{workAssignment}',
        [EmployeeWorkAssignmentController::class, 'update']
    )->name('hr.work-assignments.update');

    Route::delete(
        '/hr/work-assignments/{workAssignment}',
        [EmployeeWorkAssignmentController::class, 'destroy']
    )->name('hr.work-assignments.destroy');

    Route::post(
    '/hr/work-assignments/bulk',
    [EmployeeWorkAssignmentController::class, 'bulkStore']
    )->name('hr.work-assignments.bulk');

});

/*
|--------------------------------------------------------------------------
| REGISTRASI WAJAH KARYAWAN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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
    | HR
    |--------------------------------------------------------------------------
    */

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

});


/*
|--------------------------------------------------------------------------
| MONITORING ABSENSI
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
| Owner
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager,owner',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/attendance',
        [AttendanceController::class, 'index']
    )->name('admin.attendance.index');


    // HALAMAN DETAIL ABSENSI
    Route::get(
        '/admin/attendance/{attendance}',
        [AttendanceController::class, 'showDetails']
    )
        ->whereNumber('attendance')
        ->name('admin.attendance.show');



    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/attendance',
        [AttendanceController::class, 'index']
    )->name('hr.attendance.index');


    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/manager/attendance',
        [AttendanceController::class, 'index']
    )->name('manager.attendance.index');


    /*
    |--------------------------------------------------------------------------
    | OWNER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/owner/attendance',
        [AttendanceController::class, 'index']
    )->name('owner.attendance.index');

});



/*
|--------------------------------------------------------------------------
| KOREKSI DETAIL ABSENSI
|--------------------------------------------------------------------------
| Hanya admin dan HR yang boleh mengubah detail absensi.
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

  Route::get(
        '/admin/attendance/{attendance}/edit-details',
        [AttendanceController::class, 'editDetails']
    )->name('admin.attendance.edit-details');

    Route::put(
        '/admin/attendance/{attendance}/update-details',
        [AttendanceController::class, 'updateDetails']
    )->name('admin.attendance.update-details');
});

/*
|--------------------------------------------------------------------------
| ABSENSI WAJAH OPERASIONAL
|--------------------------------------------------------------------------
|
| Hanya Admin dan HR.
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/attendance/face',
        [AttendanceController::class, 'face']
    )->name('hr.attendance.face');

    Route::post(
        '/hr/attendance/recognize',
        [AttendanceController::class, 'recognizeFace']
    )->name('hr.attendance.recognize');

    Route::post(
        '/hr/attendance/confirm',
        [AttendanceController::class, 'confirmAttendance']
    )->name('hr.attendance.confirm');

});


/*
|--------------------------------------------------------------------------
| LOKASI
|--------------------------------------------------------------------------
|
| Admin + HR
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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

    Route::patch(
        '/admin/locations/{location}/toggle-status',
        [LocationController::class, 'toggleStatus']
    )->name('admin.locations.toggle-status');


    Route::prefix('admin/jenis-cuti')
    ->name('admin.leave-types.')
    ->middleware('role:admin')
    ->group(function () {
        Route::get('/', [LeaveTypeController::class, 'index'])
            ->name('index');

        Route::get('/create', [LeaveTypeController::class, 'create'])
            ->name('create');

        Route::post('/', [LeaveTypeController::class, 'store'])
            ->name('store');

        Route::get('/{leaveType}/edit', [LeaveTypeController::class, 'edit'])
            ->name('edit');

        Route::put('/{leaveType}', [LeaveTypeController::class, 'update'])
            ->name('update');

        Route::patch('/{leaveType}/toggle-status', [LeaveTypeController::class, 'toggleStatus'])
            ->name('toggle-status');

        Route::delete('/{leaveType}', [LeaveTypeController::class, 'destroy'])
            ->name('destroy');
    });


    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/hr/locations',
        LocationController::class
    )
        ->names('hr.locations')
        ->except([
            'show',
        ]);

    Route::patch(
        '/hr/locations/{location}/toggle-status',
        [LocationController::class, 'toggleStatus']
    )->name('hr.locations.toggle-status');

Route::prefix('hr/jenis-cuti')
    ->name('hr.leave-types.')
    ->middleware('role:hr')
    ->group(function () {
        Route::get('/', [LeaveTypeController::class, 'index'])
            ->name('index');

        Route::get('/create', [LeaveTypeController::class, 'create'])
            ->name('create');

        Route::post('/', [LeaveTypeController::class, 'store'])
            ->name('store');

        Route::get('/{leaveType}/edit', [LeaveTypeController::class, 'edit'])
            ->name('edit');

        Route::put('/{leaveType}', [LeaveTypeController::class, 'update'])
            ->name('update');

        Route::patch('/{leaveType}/toggle-status', [LeaveTypeController::class, 'toggleStatus'])
            ->name('toggle-status');

        Route::delete('/{leaveType}', [LeaveTypeController::class, 'destroy'])
            ->name('destroy');
    });

});


/*
|--------------------------------------------------------------------------
| GAJI KARYAWAN
|--------------------------------------------------------------------------
|
| Admin + HR
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/gaji-karyawan',
        [EmployeeSalaryController::class, 'index']
    )->name('hr.employee-salaries.index');

    Route::get(
        '/hr/gaji-karyawan/{employee}/edit',
        [EmployeeSalaryController::class, 'edit']
    )->name('hr.employee-salaries.edit');

    Route::put(
        '/hr/gaji-karyawan/{employee}',
        [EmployeeSalaryController::class, 'update']
    )->name('hr.employee-salaries.update');

});


/*
|--------------------------------------------------------------------------
| ATURAN LEMBUR
|--------------------------------------------------------------------------
|
| Admin + HR
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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
    | HR
    |--------------------------------------------------------------------------
    */

    Route::resource(
        '/hr/aturan-lembur',
        OvertimeRuleController::class
    )
        ->names('hr.overtime-rules')
        ->parameters([
            'aturan-lembur' => 'overtimeRule',
        ])
        ->except([
            'show',
        ]);

});


/*
|--------------------------------------------------------------------------
| PAYROLL - ADMIN + HR
|--------------------------------------------------------------------------
|
| Membuat periode
| Menghitung payroll
| Mengubah potongan
|
*/

Route::middleware([
    'auth',
    'role:admin,hr',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/periode',
        [PayrollController::class, 'storePeriod']
    )->name('admin.payroll.period.store');

    Route::post(
        '/admin/payroll/hitung',
        [PayrollController::class, 'calculate']
    )->name('admin.payroll.calculate');

    Route::put(
        '/admin/payroll/{payroll}/potongan',
        [PayrollController::class, 'updateDeduction']
    )->name('admin.payroll.deduction.update');

    Route::delete(
    '/admin/payroll/periode/{period}',
    [PayrollController::class, 'destroyPeriod']
)->name('admin.payroll.period.destroy');

Route::delete(
    '/hr/payroll/periode/{period}',
    [PayrollController::class, 'destroyPeriod']
)->name('hr.payroll.period.destroy');


    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/hr/payroll/periode',
        [PayrollController::class, 'storePeriod']
    )->name('hr.payroll.period.store');

    Route::post(
        '/hr/payroll/hitung',
        [PayrollController::class, 'calculate']
    )->name('hr.payroll.calculate');

    Route::put(
        '/hr/payroll/{payroll}/potongan',
        [PayrollController::class, 'updateDeduction']
    )->name('hr.payroll.deduction.update');

});


/*
|--------------------------------------------------------------------------
| PAYROLL - VIEW
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
| Owner
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager,owner',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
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
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/payroll',
        [PayrollController::class, 'index']
    )->name('hr.payroll.index');

    Route::get(
        '/hr/payroll/{payroll}',
        [PayrollController::class, 'show']
    )->name('hr.payroll.show');

    Route::get(
        '/hr/payroll/{payroll}/slip',
        [PayrollController::class, 'slip']
    )->name('hr.payroll.slip');


    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/manager/payroll',
        [PayrollController::class, 'index']
    )->name('manager.payroll.index');

    Route::get(
        '/manager/payroll/{payroll}',
        [PayrollController::class, 'show']
    )->name('manager.payroll.show');

    Route::get(
        '/manager/payroll/{payroll}/slip',
        [PayrollController::class, 'slip']
    )->name('manager.payroll.slip');


    /*
    |--------------------------------------------------------------------------
    | OWNER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/owner/payroll',
        [PayrollController::class, 'index']
    )->name('owner.payroll.index');

    Route::get(
        '/owner/payroll/{payroll}',
        [PayrollController::class, 'show']
    )->name('owner.payroll.show');

    Route::get(
        '/owner/payroll/{payroll}/slip',
        [PayrollController::class, 'slip']
    )->name('owner.payroll.slip');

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
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/payroll/approve',
        [PayrollController::class, 'approve']
    )->name('admin.payroll.approve');


    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/hr/payroll/approve',
        [PayrollController::class, 'approve']
    )->name('hr.payroll.approve');


    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/manager/payroll/approve',
        [PayrollController::class, 'approve']
    )->name('manager.payroll.approve');

});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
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
| CUTI
|--------------------------------------------------------------------------
|
| Admin + HR + Manager
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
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
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/cuti',
        [AdminLeaveController::class, 'index']
    )->name('hr.leave.index');

    Route::get(
        '/hr/cuti/{leaveRequest}',
        [AdminLeaveController::class, 'show']
    )->name('hr.leave.show');

    Route::post(
        '/hr/cuti/{leaveRequest}/approve',
        [AdminLeaveController::class, 'approve']
    )->name('hr.leave.approve');

    Route::post(
        '/hr/cuti/{leaveRequest}/reject',
        [AdminLeaveController::class, 'reject']
    )->name('hr.leave.reject');


    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/manager/cuti',
        [AdminLeaveController::class, 'index']
    )->name('manager.leave.index');

    Route::get(
        '/manager/cuti/{leaveRequest}',
        [AdminLeaveController::class, 'show']
    )->name('manager.leave.show');

    Route::post(
        '/manager/cuti/{leaveRequest}/approve',
        [AdminLeaveController::class, 'approve']
    )->name('manager.leave.approve');

    Route::post(
        '/manager/cuti/{leaveRequest}/reject',
        [AdminLeaveController::class, 'reject']
    )->name('manager.leave.reject');

});


/*
|--------------------------------------------------------------------------
| LEMBUR
|--------------------------------------------------------------------------
|
| Admin + HR + Manager
|
*/

Route::middleware([
    'auth',
    'role:admin,hr,manager',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN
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


Route::get(
    '/admin/lembur/{overtime}/edit',
    [OvertimeController::class, 'edit']
)->name('admin.overtime.edit');

Route::put(
    '/admin/lembur/{overtime}',
    [OvertimeController::class, 'update']
)->name('admin.overtime.update');


    /*
    |--------------------------------------------------------------------------
    | HR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/hr/lembur',
        [OvertimeController::class, 'index']
    )->name('hr.overtime.index');

    Route::get(
        '/hr/lembur/{overtime}',
        [OvertimeController::class, 'show']
    )->name('hr.overtime.show');

    Route::post(
        '/hr/lembur/{overtime}/approve',
        [OvertimeController::class, 'approve']
    )->name('hr.overtime.approve');

    Route::post(
        '/hr/lembur/{overtime}/reject',
        [OvertimeController::class, 'reject']
    )->name('hr.overtime.reject');

    Route::get(
    '/hr/lembur/{overtime}/edit',
    [OvertimeController::class, 'edit']
)->name('hr.overtime.edit');

Route::put(
    '/hr/lembur/{overtime}',
    [OvertimeController::class, 'update']
)->name('hr.overtime.update');


    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/manager/lembur',
        [OvertimeController::class, 'index']
    )->name('manager.overtime.index');

    Route::get(
        '/manager/lembur/{overtime}',
        [OvertimeController::class, 'show']
    )->name('manager.overtime.show');

    Route::post(
        '/manager/lembur/{overtime}/approve',
        [OvertimeController::class, 'approve']
    )->name('manager.overtime.approve');

    Route::post(
        '/manager/lembur/{overtime}/reject',
        [OvertimeController::class, 'reject']
    )->name('manager.overtime.reject');

    Route::get(
    '/manager/lembur/{overtime}/edit',
    [OvertimeController::class, 'edit']
)->name('manager.overtime.edit');

Route::put(
    '/manager/lembur/{overtime}',
    [OvertimeController::class, 'update']
)->name('manager.overtime.update');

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
| DASHBOARD MANAGER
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
| LAPORAN
|--------------------------------------------------------------------------
|
| Admin
| HR
| Manager
| Owner
|
*/


/*
|--------------------------------------------------------------------------
| ADMIN - LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('/admin/laporan')
    ->name('admin.reports.')
    ->middleware([
        'auth',
        'role:admin',
    ])
    ->group(function () {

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
| HR - LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('/hr/laporan')
    ->name('hr.reports.')
    ->middleware([
        'auth',
        'role:hr',
    ])
    ->group(function () {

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
| MANAGER - LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('/manager/laporan')
    ->name('manager.reports.')
    ->middleware([
        'auth',
        'role:manager',
    ])
    ->group(function () {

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
| OWNER - LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('/owner/laporan')
    ->name('owner.reports.')
    ->middleware([
        'auth',
        'role:owner',
    ])
    ->group(function () {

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


Route::post('/absensi/lembur/mulai', [
    \App\Http\Controllers\AttendanceController::class,
    'startOvertimeSession',
])->name('overtime.start');

Route::post('/absensi/lembur/selesai', [
    \App\Http\Controllers\AttendanceController::class,
    'finishOvertimeSession',
])->name('overtime.finish');

Route::get('/absensi/lembur/options', [
    \App\Http\Controllers\AttendanceController::class,
    'employeeOvertimeOptions',
])->name('overtime.options');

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
/*
     Route::get(
            '/payroll',
            [
                EmployeePayrollController::class,
                'index',
            ]
        )->name('payroll.index');

        Route::get(
            '/payroll/{payroll}',
            [
                EmployeePayrollController::class,
                'show',
            ]
        )->name('payroll.show');

        Route::get(
            '/payroll/{payroll}/slip',
            [
                EmployeePayrollController::class,
                'slip',
            ]
        )->name('payroll.slip');

     */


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

/*
|--------------------------------------------------------------------------
| JADWAL LEMBUR BARU — ADMIN DAN HR
|--------------------------------------------------------------------------
| Terpisah dari sistem lembur lama agar payroll tetap aman.
*/

Route::middleware(['auth', 'role:admin,hr'])
    ->prefix('admin/jadwal-lembur')
    ->name('admin.overtime-schedules.')
    ->controller(OvertimeScheduleController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/buat', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('/{overtimeSchedule}/publikasikan', 'publish')->name('publish');
        Route::get('/{overtimeSchedule}', 'show')->name('show');
    });
