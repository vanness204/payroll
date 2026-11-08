<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OvertimeRuleController extends Controller
{
    /**
     * Route Aturan Lembur berdasarkan role user.
     *
     * HR    -> hr.overtime-rules
     * Admin -> admin.overtime-rules
     */
    private function overtimeRuleRoutePrefix(): string
    {
        return auth()->user()->role === 'hr'
            ? 'hr.overtime-rules'
            : 'admin.overtime-rules';
    }

    /**
     * =========================================================
     * DAFTAR ATURAN LEMBUR
     * =========================================================
     */
    public function index()
    {
        $rules = OvertimeRule::query()
            ->orderByRaw("
                CASE day_type
                    WHEN 'normal' THEN 1
                    WHEN 'sunday' THEN 2
                    WHEN 'holiday' THEN 3
                    WHEN 'major_holiday' THEN 4
                    ELSE 5
                END
            ")
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->get();

        /*
         * View tetap berada di:
         * resources/views/admin/overtime-rules/index.blade.php
         */
        return view(
            'admin.overtime-rules.index',
            compact('rules')
        );
    }

    /**
     * =========================================================
     * FORM TAMBAH ATURAN LEMBUR
     * =========================================================
     */
    public function create()
    {
        /*
         * View tetap berada di:
         * resources/views/admin/overtime-rules/create.blade.php
         */
        return view('admin.overtime-rules.create');
    }

    /**
     * =========================================================
     * SIMPAN ATURAN LEMBUR
     * =========================================================
     */
    public function store(Request $request)
    {
        $validated = $this->validateRule($request);

        /*
         * Jika status tidak dikirim, aturan dibuat aktif.
         */
        $validated['status'] =
            $validated['status'] ?? OvertimeRule::STATUS_ACTIVE;

        OvertimeRule::create($validated);

        /*
         * Redirect mengikuti role user.
         *
         * HR    -> /hr/aturan-lembur
         * Admin -> /admin/aturan-lembur
         */
        return redirect()
            ->route($this->overtimeRuleRoutePrefix() . '.index')
            ->with(
                'success',
                'Aturan lembur berhasil ditambahkan.'
            );
    }

    /**
     * =========================================================
     * FORM EDIT ATURAN LEMBUR
     * =========================================================
     */
    public function edit(OvertimeRule $overtimeRule)
    {
        /*
         * View tetap berada di:
         * resources/views/admin/overtime-rules/edit.blade.php
         */
        return view(
            'admin.overtime-rules.edit',
            compact('overtimeRule')
        );
    }

    /**
     * =========================================================
     * UPDATE ATURAN LEMBUR
     * =========================================================
     */
    public function update(
        Request $request,
        OvertimeRule $overtimeRule
    ) {
        $validated = $this->validateRule(
            $request,
            $overtimeRule
        );

        $validated['status'] =
            $validated['status'] ?? OvertimeRule::STATUS_ACTIVE;

        $overtimeRule->update($validated);

        /*
         * Redirect mengikuti role user.
         *
         * HR    -> /hr/aturan-lembur
         * Admin -> /admin/aturan-lembur
         */
        return redirect()
            ->route($this->overtimeRuleRoutePrefix() . '.index')
            ->with(
                'success',
                'Aturan lembur berhasil diperbarui.'
            );
    }

    /**
     * =========================================================
     * HAPUS / NONAKTIFKAN ATURAN LEMBUR
     * =========================================================
     *
     * Aturan tidak dihapus secara permanen karena mungkin
     * sudah digunakan dalam histori perhitungan payroll.
     */
    public function destroy(
        OvertimeRule $overtimeRule
    ) {
        $overtimeRule->update([
            'status' => OvertimeRule::STATUS_INACTIVE,
        ]);

        /*
         * Redirect mengikuti role user.
         */
        return redirect()
            ->route($this->overtimeRuleRoutePrefix() . '.index')
            ->with(
                'success',
                'Aturan lembur berhasil dinonaktifkan.'
            );
    }

    /**
     * =========================================================
     * VALIDASI ATURAN LEMBUR
     * =========================================================
     */
    private function validateRule(
        Request $request,
        ?OvertimeRule $overtimeRule = null
    ): array {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'day_type' => [
                'required',
                'string',
                Rule::in([
                    OvertimeRule::DAY_NORMAL,
                    OvertimeRule::DAY_SUNDAY,
                    OvertimeRule::DAY_HOLIDAY,
                    OvertimeRule::DAY_MAJOR_HOLIDAY,
                ]),
            ],

            'first_hour_multiplier' => [
                'required',
                'numeric',
                'min:0',
                'max:10',
            ],

            'next_hour_multiplier' => [
                'required',
                'numeric',
                'min:0',
                'max:10',
            ],

            'status' => [
                'nullable',
                'string',
                Rule::in([
                    OvertimeRule::STATUS_ACTIVE,
                    OvertimeRule::STATUS_INACTIVE,
                ]),
            ],

            'effective_date' => [
                'required',
                'date',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'name.required' =>
                'Nama aturan lembur wajib diisi.',

            'name.max' =>
                'Nama aturan lembur maksimal 255 karakter.',

            'day_type.required' =>
                'Jenis hari wajib dipilih.',

            'day_type.in' =>
                'Jenis hari tidak valid.',

            'first_hour_multiplier.required' =>
                'Pengali jam pertama wajib diisi.',

            'first_hour_multiplier.numeric' =>
                'Pengali jam pertama harus berupa angka.',

            'first_hour_multiplier.min' =>
                'Pengali jam pertama tidak boleh kurang dari 0.',

            'first_hour_multiplier.max' =>
                'Pengali jam pertama maksimal 10.',

            'next_hour_multiplier.required' =>
                'Pengali jam berikutnya wajib diisi.',

            'next_hour_multiplier.numeric' =>
                'Pengali jam berikutnya harus berupa angka.',

            'next_hour_multiplier.min' =>
                'Pengali jam berikutnya tidak boleh kurang dari 0.',

            'next_hour_multiplier.max' =>
                'Pengali jam berikutnya maksimal 10.',

            'effective_date.required' =>
                'Tanggal berlaku wajib diisi.',

            'effective_date.date' =>
                'Tanggal berlaku tidak valid.',

            'description.max' =>
                'Deskripsi maksimal 2.000 karakter.',
        ]);
    }
}
