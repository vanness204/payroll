<?php

namespace App\Http\Controllers;

use App\Models\WorkSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkSectionController extends Controller
{
    /**
     * Menentukan halaman daftar sesuai rute Admin atau HR.
     */
    private function indexRoute(Request $request): string
    {
        return $request->routeIs('hr.*')
            ? 'hr.work-sections.index'
            : 'admin.work-sections.index';
    }

    /**
     * Menampilkan daftar master bagian kerja.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', '');

        $workSections = WorkSection::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, ['active', 'inactive'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.work-sections.index', compact(
            'workSections',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan formulir tambah bagian kerja.
     */
    public function create(): View
    {
        return view('admin.work-sections.create');
    }

    /**
     * Menyimpan bagian kerja baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:work_sections,code',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:work_sections,name',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], [
            'code.required' => 'Kode bagian kerja wajib diisi.',
            'code.unique' => 'Kode bagian kerja sudah digunakan.',
            'name.required' => 'Nama bagian kerja wajib diisi.',
            'name.unique' => 'Nama bagian kerja sudah terdaftar.',
            'status.required' => 'Status bagian kerja wajib dipilih.',
            'status.in' => 'Status bagian kerja tidak valid.',
        ]);

        WorkSection::create($validated);

        return redirect()
            ->route($this->indexRoute($request))
            ->with('success', 'Bagian kerja berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit bagian kerja.
     */
    public function edit(WorkSection $workSection): View
    {
        return view('admin.work-sections.edit', compact('workSection'));
    }

    /**
     * Memperbarui bagian kerja.
     */
    public function update(
        Request $request,
        WorkSection $workSection
    ): RedirectResponse {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('work_sections', 'code')
                    ->ignore($workSection->id),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('work_sections', 'name')
                    ->ignore($workSection->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], [
            'code.required' => 'Kode bagian kerja wajib diisi.',
            'code.unique' => 'Kode bagian kerja sudah digunakan.',
            'name.required' => 'Nama bagian kerja wajib diisi.',
            'name.unique' => 'Nama bagian kerja sudah terdaftar.',
            'status.required' => 'Status bagian kerja wajib dipilih.',
            'status.in' => 'Status bagian kerja tidak valid.',
        ]);

        $workSection->update($validated);

        return redirect()
            ->route($this->indexRoute($request))
            ->with('success', 'Bagian kerja berhasil diperbarui.');
    }

    /**
     * Menghapus bagian kerja yang belum pernah digunakan.
     */
    public function destroy(
        Request $request,
        WorkSection $workSection
    ): RedirectResponse {
        $indexRoute = $this->indexRoute($request);

        if ($workSection->assignments()->exists()) {
            return redirect()
                ->route($indexRoute)
                ->with(
                    'error',
                    'Bagian kerja tidak dapat dihapus karena sudah memiliki riwayat penugasan. Ubah statusnya menjadi tidak aktif.'
                );
        }

        $workSection->delete();

        return redirect()
            ->route($indexRoute)
            ->with('success', 'Bagian kerja berhasil dihapus.');
    }
}
