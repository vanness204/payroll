
@extends('layouts.admin')

@section('title', 'Buat Jadwal Lembur')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 p-6">
    <div>
        <a href="{{ route('admin.overtime-schedules.index') }}"
           class="text-sm text-indigo-600 hover:underline">
            ← Kembali ke jadwal
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Buat Jadwal Lembur
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Jadwal disimpan sebagai draft sampai Admin/HR mempublikasikannya.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.overtime-schedules.store') }}"
          class="space-y-6 rounded-xl border border-gray-200 bg-white p-6">
        @csrf

        <div>
            <label for="title" class="mb-1 block text-sm font-semibold text-gray-700">
                Nama jadwal
            </label>
            <input id="title" name="title" type="text" required maxlength="255"
                   value="{{ old('title') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5"
                   placeholder="Contoh: Lembur produksi Oktober">
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-semibold text-gray-700">
                Deskripsi
            </label>
            <textarea id="description" name="description" rows="2"
                      class="w-full rounded-lg border border-gray-300 px-3 py-2.5">{{ old('description') }}</textarea>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label for="start_date" class="mb-1 block text-sm font-semibold text-gray-700">
                    Tanggal mulai
                </label>
                <input id="start_date" name="start_date" type="date" required
                       value="{{ old('start_date') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5">
            </div>

            <div>
                <label for="start_time" class="mb-1 block text-sm font-semibold text-gray-700">
                    Jam mulai
                </label>
                <input id="start_time" name="start_time" type="time" required
                       value="{{ old('start_time') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5">
            </div>

            <div>
                <label for="end_date" class="mb-1 block text-sm font-semibold text-gray-700">
                    Tanggal selesai
                </label>
                <input id="end_date" name="end_date" type="date" required
                       value="{{ old('end_date') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5">
            </div>

            <div>
                <label for="end_time" class="mb-1 block text-sm font-semibold text-gray-700">
                    Jam selesai
                </label>
                <input id="end_time" name="end_time" type="time" required
                       value="{{ old('end_time') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5">
            </div>
        </div>

        <p class="text-xs text-gray-500">
            Untuk lembur lintas tengah malam, pilih tanggal selesai pada hari berikutnya.
        </p>

        <div>
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                <label class="text-sm font-semibold text-gray-700">
                    Pilih karyawan
                </label>

                <button type="button"
                        id="toggleEmployees"
                        class="text-sm font-medium text-indigo-600 hover:underline">
                    Pilih semua
                </button>
            </div>

            <input id="employeeSearch" type="search"
                   placeholder="Cari nama karyawan..."
                   class="mb-3 w-full rounded-lg border border-gray-300 px-3 py-2">

            <div id="employeeList"
                 class="grid max-h-72 gap-2 overflow-y-auto rounded-lg border border-gray-200 p-3 sm:grid-cols-2">
                @foreach($employees as $employee)
                    <label class="employee-option flex cursor-pointer items-center gap-3 rounded-lg p-2 hover:bg-gray-50">
                        <input type="checkbox"
                               name="employee_ids[]"
                               value="{{ $employee->id }}"
                               @checked(in_array((string) $employee->id, array_map('strval', old('employee_ids', [])), true))
                               class="employee-checkbox rounded border-gray-300 text-indigo-600">

                        <span class="min-w-0">
                            <span class="block truncate text-sm font-medium text-gray-800">
                                {{ $employee->name }}
                            </span>
                            <span class="block text-xs text-gray-500">
                                {{ $employee->nik ?? 'ID: '.$employee->id }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            <p class="mt-2 text-xs text-gray-500">
                Karyawan dipilih: <span id="selectedCount">0</span>
            </p>
        </div>

        <div>
            <label for="note" class="mb-1 block text-sm font-semibold text-gray-700">
                Catatan
            </label>
            <textarea id="note" name="note" rows="2"
                      class="w-full rounded-lg border border-gray-300 px-3 py-2.5">{{ old('note') }}</textarea>
        </div>

        <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-4">
            <a href="{{ route('admin.overtime-schedules.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700">
                Batal
            </a>

            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                Simpan Draft
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('employeeSearch');
    const list = document.getElementById('employeeList');
    const toggle = document.getElementById('toggleEmployees');
    const count = document.getElementById('selectedCount');

    function checkboxes() {
        return Array.from(list.querySelectorAll('.employee-checkbox'));
    }

    function updateCount() {
        count.textContent = checkboxes().filter(item => item.checked).length;
    }

    search.addEventListener('input', function () {
        const keyword = search.value.trim().toLowerCase();

        list.querySelectorAll('.employee-option').forEach(function (label) {
            label.hidden = !label.textContent.toLowerCase().includes(keyword);
        });
    });

    toggle.addEventListener('click', function () {
        const items = checkboxes().filter(function (item) {
            return !item.closest('.employee-option').hidden;
        });

        const selectAll = items.some(item => !item.checked);

        items.forEach(item => {
            item.checked = selectAll;
        });

        toggle.textContent = selectAll ? 'Batalkan pilihan terlihat' : 'Pilih semua';
        updateCount();
    });

    list.addEventListener('change', updateCount);
    updateCount();
});
</script>
@endsection
