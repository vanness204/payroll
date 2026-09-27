@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Edit Lokasi
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Perbarui informasi lokasi, geofence, dan karyawan yang diizinkan.
            </p>

        </div>


        <a
            href="{{ route('admin.locations.index') }}"
            class="inline-flex items-center justify-center gap-2
                   px-4 py-2
                   bg-white border border-slate-200
                   text-slate-700 text-sm font-semibold
                   rounded-lg shadow-sm
                   hover:bg-slate-50 transition"
        >

            <i data-lucide="arrow-left" class="w-4 h-4"></i>

            Kembali

        </a>

    </div>


    {{-- Error --}}
    @if ($errors->any())

        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">

            <div class="flex items-start gap-3">

                <i
                    data-lucide="circle-alert"
                    class="w-5 h-5 text-red-600 mt-0.5"
                ></i>

                <div>

                    <p class="font-semibold text-red-700">
                        Terdapat kesalahan
                    </p>

                    <ul class="mt-2 text-sm text-red-600 list-disc list-inside">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- Form --}}
    <form
        action="{{ route('admin.locations.update', $location) }}"
        method="POST"
        id="location-form"
    >

        @csrf
        @method('PUT')


        {{-- Informasi Lokasi --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-slate-200">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-blue-50
                                flex items-center justify-center">

                        <i
                            data-lucide="map-pin"
                            class="w-5 h-5 text-blue-600"
                        ></i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Informasi Lokasi
                        </h2>

                        <p class="text-xs text-slate-500">
                            Data dasar lokasi kerja
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- Nama --}}
                    <div>

                        <label
                            for="name"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Nama Lokasi
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $location->name) }}"
                            required
                            placeholder="Contoh: Pabrik Utama"
                            class="w-full rounded-lg border border-slate-300
                                   px-3 py-2.5 text-sm
                                   focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-100
                                   outline-none"
                        >

                    </div>


                    {{-- Status --}}
                    <div>

                        <label
                            for="status"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Status
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full rounded-lg border border-slate-300
                                   px-3 py-2.5 text-sm
                                   focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-100
                                   outline-none"
                        >

                            <option
                                value="active"
                                {{ old('status', $location->status) === 'active' ? 'selected' : '' }}
                            >
                                Aktif
                            </option>

                            <option
                                value="inactive"
                                {{ old('status', $location->status) === 'inactive' ? 'selected' : '' }}
                            >
                                Tidak Aktif
                            </option>

                        </select>

                    </div>


                    {{-- Alamat --}}
                    <div class="md:col-span-2">

                        <label
                            for="address"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Alamat
                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Masukkan alamat lengkap lokasi..."
                            class="w-full rounded-lg border border-slate-300
                                   px-3 py-2.5 text-sm
                                   focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-100
                                   outline-none"
                        >{{ old('address', $location->address) }}</textarea>

                    </div>

                </div>

            </div>

        </div>


        {{-- Karyawan --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-slate-200">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-emerald-50
                                flex items-center justify-center">

                        <i
                            data-lucide="users"
                            class="w-5 h-5 text-emerald-600"
                        ></i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Karyawan yang Diizinkan Absen
                        </h2>

                        <p class="text-xs text-slate-500">
                            Tentukan karyawan yang dapat melakukan absensi di lokasi ini.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">

                {{-- Search --}}
                <div class="relative mb-4">

                    <i
                        data-lucide="search"
                        class="w-4 h-4 text-slate-400
                               absolute left-3 top-1/2
                               -translate-y-1/2"
                    ></i>

                    <input
                        type="text"
                        id="employee-search"
                        placeholder="Cari nama atau NIK karyawan..."
                        class="w-full rounded-lg border border-slate-300
                               pl-10 pr-3 py-2.5 text-sm
                               focus:border-blue-500
                               focus:ring-2 focus:ring-blue-100
                               outline-none"
                    >

                </div>


                {{-- Select All --}}
                <div class="flex items-center justify-between mb-3">

                    <label class="inline-flex items-center gap-2 cursor-pointer">

                        <input
                            type="checkbox"
                            id="select-all-employees"
                            class="rounded border-slate-300 text-indigo-600
                                   focus:ring-indigo-500"
                        >

                        <span class="text-sm font-medium text-slate-700">
                            Pilih Semua
                        </span>

                    </label>


                    <span
                        id="selected-count"
                        class="text-xs text-slate-500"
                    >
                        0 karyawan dipilih
                    </span>

                </div>


                {{-- Employee List --}}
                <div
                    id="employee-list"
                    class="border border-slate-200 rounded-lg
                           divide-y divide-slate-100
                           max-h-80 overflow-y-auto"
                >

                    @forelse ($employees as $employee)

                        <label
                            class="employee-item flex items-center gap-3
                                   px-4 py-3 cursor-pointer
                                   hover:bg-slate-50 transition"
                            data-search="{{ strtolower($employee->name . ' ' . ($employee->nik ?? '')) }}"
                        >

                            <input
                                type="checkbox"
                                name="employee_ids[]"
                                value="{{ $employee->id }}"
                                class="employee-checkbox rounded
                                       border-slate-300 text-indigo-600
                                       focus:ring-indigo-500"
                                {{ in_array($employee->id, $selectedEmployeeIds) ? 'checked' : '' }}
                            >


                            <div
                                class="w-9 h-9 rounded-full
                                       bg-slate-100
                                       flex items-center justify-center
                                       text-sm font-semibold text-slate-600"
                            >
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>


                            <div class="flex-1 min-w-0">

                                <p class="text-sm font-semibold text-slate-800">
                                    {{ $employee->name }}
                                </p>

                                <p class="text-xs text-slate-500">

                                    {{ $employee->nik ?: 'NIK belum tersedia' }}

                                    @if ($employee->departmentRelation)

                                        · {{ $employee->departmentRelation->name }}

                                    @endif

                                </p>

                            </div>

                        </label>

                    @empty

                        <div class="px-4 py-8 text-center text-sm text-slate-500">

                            Belum ada karyawan aktif.

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- Geofence --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-slate-200">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-purple-50
                                flex items-center justify-center">

                        <i
                            data-lucide="locate-fixed"
                            class="w-5 h-5 text-purple-600"
                        ></i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Pengaturan Geofence
                        </h2>

                        <p class="text-xs text-slate-500">
                            Tentukan koordinat dan radius lokasi absensi.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    {{-- Latitude --}}
                    <div>

                        <label
                            for="latitude"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Latitude
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            step="any"
                            id="latitude"
                            name="latitude"
                            value="{{ old('latitude', $location->latitude) }}"
                            required
                            placeholder="-2.9039661"
                            class="w-full rounded-lg border border-slate-300
                                   px-3 py-2.5 text-sm
                                   focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-100
                                   outline-none"
                        >

                        <p class="text-xs text-slate-400 mt-1">
                            Nilai antara -90 sampai 90.
                        </p>

                    </div>


                    {{-- Longitude --}}
                    <div>

                        <label
                            for="longitude"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Longitude
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            step="any"
                            id="longitude"
                            name="longitude"
                            value="{{ old('longitude', $location->longitude) }}"
                            required
                            placeholder="104.6438747"
                            class="w-full rounded-lg border border-slate-300
                                   px-3 py-2.5 text-sm
                                   focus:border-blue-500
                                   focus:ring-2 focus:ring-blue-100
                                   outline-none"
                        >

                        <p class="text-xs text-slate-400 mt-1">
                            Nilai antara -180 sampai 180.
                        </p>

                    </div>


                    {{-- Radius --}}
                    <div>

                        <label
                            for="radius"
                            class="block text-sm font-medium text-slate-700 mb-2"
                        >
                            Radius Geofence
                            <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                id="radius"
                                name="radius"
                                value="{{ old('radius', $location->radius) }}"
                                min="1"
                                max="10000"
                                required
                                class="w-full rounded-lg border border-slate-300
                                       px-3 py-2.5 pr-16 text-sm
                                       focus:border-blue-500
                                       focus:ring-2 focus:ring-blue-100
                                       outline-none"
                            >

                            <span
                                class="absolute right-3 top-1/2
                                       -translate-y-1/2
                                       text-sm text-slate-400"
                            >
                                meter
                            </span>

                        </div>

                        <p class="text-xs text-slate-400 mt-1">
                            Maksimal 10.000 meter.
                        </p>

                    </div>

                </div>


                {{-- Koordinat Saat Ini --}}
                <div class="mt-6 rounded-lg bg-slate-50 border border-slate-200 p-4">

                    <div class="flex items-start gap-3">

                        <i
                            data-lucide="crosshair"
                            class="w-5 h-5 text-slate-500 mt-0.5"
                        ></i>

                        <div>

                            <p class="text-sm font-semibold text-slate-700">
                                Koordinat Saat Ini
                            </p>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $location->latitude }},
                                {{ $location->longitude }}

                            </p>

                            <p class="text-xs text-slate-400 mt-1">

                                Radius:
                                {{ number_format($location->radius) }}
                                meter

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Info --}}
                <div class="mt-4 rounded-lg bg-blue-50 border border-blue-100 p-4">

                    <div class="flex items-start gap-3">

                        <i
                            data-lucide="info"
                            class="w-5 h-5 text-blue-600 mt-0.5"
                        ></i>

                        <div class="text-sm text-blue-700">

                            <p class="font-semibold mb-1">
                                Cara kerja Geofence
                            </p>

                            <p class="text-blue-600 leading-relaxed">
                                Karyawan hanya dapat melakukan absensi apabila
                                berada dalam radius lokasi dan karyawan tersebut
                                sudah diizinkan untuk menggunakan lokasi ini.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Deskripsi --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">

            <div class="px-6 py-4 border-b border-slate-200">

                <h2 class="font-semibold text-slate-800">
                    Keterangan
                </h2>

            </div>


            <div class="p-6">

                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Tambahkan keterangan lokasi jika diperlukan..."
                    class="w-full rounded-lg border border-slate-300
                           px-3 py-2.5 text-sm
                           focus:border-blue-500
                           focus:ring-2 focus:ring-blue-100
                           outline-none"
                >{{ old('description', $location->description) }}</textarea>

            </div>

        </div>


        {{-- Button --}}
        <div class="flex items-center justify-end gap-3">

            <a
                href="{{ route('admin.locations.index') }}"
                class="inline-flex items-center gap-2
                       px-4 py-2.5
                       bg-white border border-slate-300
                       text-slate-700 text-sm font-semibold
                       rounded-lg
                       hover:bg-slate-50 transition"
            >
                Batal
            </a>


            <button
                type="submit"
                id="update-location-button"
                class="inline-flex items-center gap-2
                       px-4 py-2.5
                       text-white text-sm font-semibold
                       rounded-lg shadow-sm
                       transition hover:opacity-90"
                style="background-color: #4f46e5;"
            >

                <i
                    data-lucide="save"
                    class="w-4 h-4"
                ></i>

                <span id="update-location-text">
                    Simpan Perubahan
                </span>

            </button>

        </div>

    </form>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }


    /*
    |--------------------------------------------------------------------------
    | Form Submit
    |--------------------------------------------------------------------------
    */

    const form =
        document.getElementById('location-form');

    const button =
        document.getElementById('update-location-button');

    const text =
        document.getElementById('update-location-text');


    if (form && button && text) {

        form.addEventListener('submit', function () {

            button.disabled = true;
            button.style.opacity = '0.7';

            text.textContent = 'Menyimpan...';

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Employee Selection
    |--------------------------------------------------------------------------
    */

    const searchInput =
        document.getElementById('employee-search');

    const selectAll =
        document.getElementById('select-all-employees');

    const selectedCount =
        document.getElementById('selected-count');


    function updateEmployeeCount() {

        const checkboxes =
            document.querySelectorAll(
                '.employee-checkbox'
            );

        const selected =
            document.querySelectorAll(
                '.employee-checkbox:checked'
            );


        if (selectedCount) {

            selectedCount.textContent =
                `${selected.length} karyawan dipilih`;

        }


        if (selectAll) {

            selectAll.checked =
                checkboxes.length > 0 &&
                selected.length === checkboxes.length;

            selectAll.indeterminate =
                selected.length > 0 &&
                selected.length < checkboxes.length;

        }

    }


    document
        .querySelectorAll('.employee-checkbox')
        .forEach(function (checkbox) {

            checkbox.addEventListener(
                'change',
                updateEmployeeCount
            );

        });


    if (selectAll) {

        selectAll.addEventListener(
            'change',
            function () {

                document
                    .querySelectorAll('.employee-checkbox')
                    .forEach(function (checkbox) {

                        checkbox.checked =
                            selectAll.checked;

                    });

                updateEmployeeCount();

            }
        );

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            function () {

                const keyword =
                    this.value
                        .toLowerCase()
                        .trim();


                document
                    .querySelectorAll('.employee-item')
                    .forEach(function (item) {

                        const searchText =
                            item.dataset.search || '';

                        item.style.display =
                            searchText.includes(keyword)
                                ? ''
                                : 'none';

                    });

            }
        );

    }


    updateEmployeeCount();

});
</script>

@endsection
