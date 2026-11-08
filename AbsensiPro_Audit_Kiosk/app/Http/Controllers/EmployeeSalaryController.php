<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeeSalaryController extends Controller
{
    /**
     * Menentukan prefix route berdasarkan halaman yang sedang digunakan.
     *
     * HR  -> hr.employee-salaries
     * Admin -> admin.employee-salaries
     */
    private function salaryRoutePrefix(): string
    {
        return request()->routeIs('hr.employee-salaries.*')
            ? 'hr.employee-salaries'
            : 'admin.employee-salaries';
    }

    /**
     * Daftar gaji karyawan.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $employees = Employee::query()
            ->with('activeSalary')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employee-salaries.index', compact(
            'employees',
            'search'
        ));
    }

    /**
     * Form tambah/edit data gaji.
     */
    public function edit(Employee $employee)
    {
        $salary = $employee->activeSalary;

        return view('admin.employee-salaries.edit', compact(
            'employee',
            'salary'
        ));
    }

    /**
     * Simpan data gaji.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'basic_salary_daily' => [
                'required',
                'integer',
                'min:0',
            ],

            'meal_allowance_daily' => [
                'required',
                'integer',
                'min:0',
            ],

            /*
             * Tunjangan kesehatan dihitung sebagai
             * komponen gaji per hari sesuai struktur Excel.
             */
            'health_allowance' => [
                'required',
                'integer',
                'min:0',
            ],

            'sunday_meal_allowance' => [
                'required',
                'integer',
                'min:0',
            ],

            'bank_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'bank_account' => [
                'nullable',
                'string',
                'max:50',
            ],

            'account_holder' => [
                'nullable',
                'string',
                'max:150',
            ],

            'effective_date' => [
                'required',
                'date',
            ],

            'status' => [
                'required',
                'in:active,inactive',
            ],

            'note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        try {
            DB::transaction(function () use ($employee, $validated) {

                /*
                 * Jika salary baru disimpan sebagai aktif,
                 * salary aktif sebelumnya dinonaktifkan.
                 */
                if ($validated['status'] === EmployeeSalary::STATUS_ACTIVE) {
                    EmployeeSalary::where('employee_id', $employee->id)
                        ->where('status', EmployeeSalary::STATUS_ACTIVE)
                        ->update([
                            'status' => EmployeeSalary::STATUS_INACTIVE,
                        ]);
                }

                EmployeeSalary::create([
                    'employee_id' => $employee->id,

                    'basic_salary_daily' =>
                        $validated['basic_salary_daily'],

                    'meal_allowance_daily' =>
                        $validated['meal_allowance_daily'],

                    /*
                     * Tunjangan kesehatan per hari.
                     */
                    'health_allowance' =>
                        $validated['health_allowance'],

                    /*
                     * Kolom incentive sengaja tidak digunakan lagi.
                     * Payroll mengikuti struktur Excel:
                     *
                     * Gaji Pokok
                     * + Uang Makan
                     * + Tunjangan Kesehatan
                     */
                    'sunday_meal_allowance' =>
                        $validated['sunday_meal_allowance'],

                    'bank_name' =>
                        $validated['bank_name'] ?? null,

                    'bank_account' =>
                        $validated['bank_account'] ?? null,

                    'account_holder' =>
                        $validated['account_holder'] ?? null,

                    'effective_date' =>
                        $validated['effective_date'],

                    'status' =>
                        $validated['status'],

                    'note' =>
                        $validated['note'] ?? null,
                ]);
            });

            /*
             * Redirect mengikuti role/route yang digunakan.
             *
             * HR    -> /hr/gaji-karyawan
             * Admin -> /admin/gaji-karyawan
             */
            return redirect()
                ->route($this->salaryRoutePrefix() . '.index')
                ->with(
                    'success',
                    'Data gaji karyawan berhasil disimpan.'
                );

        } catch (\Throwable $e) {

            Log::error('EMPLOYEE SALARY UPDATE ERROR', [
                'employee_id' => $employee->id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan data gaji karyawan.'
                );
        }
    }
}