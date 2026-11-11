<?php

namespace App\Models;

use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\EmployeeSalary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';


    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'nik',
        'name',
        'email',
        'phone',
        'domicile_address',

        /*
         * Kolom department lama tetap dipertahankan
         * untuk kompatibilitas data lama.
         */
        'department',

        /*
         * Departemen utama karyawan.
         */
        'department_id',

        /*
         * Jadwal kerja.
         */
        'work_schedule_id',

        /*
         * Lokasi absensi.
         */
        'location_id',

        /*
         * Data kepegawaian.
         */
        'join_date',
        'status',

        /*
         * Foto.
         */
        'photo',
        'photo_data',
        'ktp_photo_path',
    ];


    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'join_date' => 'date',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relasi User / Akun Login
    |--------------------------------------------------------------------------
    |
    | employees.id -> users.employee_id
    |
    */

    public function user(): HasOne
    {
        return $this->hasOne(
            User::class,
            'employee_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi Departemen
    |--------------------------------------------------------------------------
    */

    public function departmentRelation(): BelongsTo
    {
        return $this->belongsTo(
            Department::class,
            'department_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi Work Schedule
    |--------------------------------------------------------------------------
    */

    public function workSchedule(): BelongsTo
    {
        return $this->belongsTo(
            WorkSchedule::class,
            'work_schedule_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi Employee Schedules
    |--------------------------------------------------------------------------
    */

    public function employeeSchedules(): HasMany
    {
        return $this->hasMany(
            EmployeeSchedule::class,
            'employee_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Relasi Location Lama
    |--------------------------------------------------------------------------
    |
    | Tetap dipertahankan agar sistem lama tidak langsung rusak.
    |
    */

    public function location(): BelongsTo
    {
        return $this->belongsTo(
            Location::class,
            'location_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Lokasi Absensi yang Diizinkan
    |--------------------------------------------------------------------------
    |
    | Satu karyawan dapat memiliki lebih dari satu lokasi absensi.
    |
    */

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(
            Location::class,
            'employee_locations',
            'employee_id',
            'location_id'
        )->withTimestamps();
    }


    /*
    |--------------------------------------------------------------------------
    | Semua Data Wajah
    |--------------------------------------------------------------------------
    */

    public function faces(): HasMany
    {
        return $this->hasMany(
            EmployeeFace::class,
            'employee_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Data Wajah Aktif
    |--------------------------------------------------------------------------
    */

    public function activeFaces(): HasMany
    {
        return $this->hasMany(
            EmployeeFace::class,
            'employee_id'
        )->where(
            'status',
            'active'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Salary
    |--------------------------------------------------------------------------
    */

    public function salaries(): HasMany
    {
        return $this->hasMany(
            EmployeeSalary::class,
            'employee_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Active Salary
    |--------------------------------------------------------------------------
    */

    public function activeSalary(): HasOne
    {
        return $this->hasOne(
            EmployeeSalary::class,
            'employee_id'
        )
        ->where(
            'status',
            EmployeeSalary::STATUS_ACTIVE
        )
        ->latestOfMany('effective_date');
    }


    /*
    |--------------------------------------------------------------------------
    | Attendances
    |--------------------------------------------------------------------------
    */

    public function attendances(): HasMany
    {
        return $this->hasMany(
            Attendance::class,
            'employee_id'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Payrolls
    |--------------------------------------------------------------------------
    */

    public function payrolls(): HasMany
    {
        return $this->hasMany(
            Payroll::class,
            'employee_id'
        );
    }
}
