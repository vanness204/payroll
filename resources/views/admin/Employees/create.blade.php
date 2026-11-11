@extends('layouts.admin')

@section('title', 'Tambah Karyawan')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE PREFIX
    |--------------------------------------------------------------------------
    | Jika halaman dibuka dari HR:
    |   hr.employees.*
    |
    | Jika halaman dibuka dari Admin:
    |   admin.employees.*
    |
    */

    $routePrefix = $routePrefix ?? (
        request()->routeIs('hr.employees.*')
            ? 'hr.employees'
            : 'admin.employees'
    );
@endphp


<div
    class="max-w-5xl mx-auto space-y-6"
    x-data="employeeForm()"
>

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div>

        <h1 class="text-2xl font-bold text-gray-900">
            Tambah Karyawan
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan data karyawan dan, jika diperlukan, buat akun login sekaligus.
        </p>

    </div>


    {{-- ========================================================= --}}
    {{-- ERROR --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex gap-3">

                <div class="text-red-500 flex-shrink-0">

                    <i
                        data-lucide="circle-alert"
                        class="w-5 h-5"
                    ></i>

                </div>


                <div>

                    <h3 class="font-semibold text-red-800">
                        Terdapat kesalahan
                    </h3>


                    <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">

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


    {{-- ========================================================= --}}
    {{-- FORM --}}
    {{-- ========================================================= --}}

    <form
        action="{{ route($routePrefix . '.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        {{-- ===================================================== --}}
        {{-- DATA KARYAWAN --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">


            {{-- HEADER CARD --}}

            <div class="px-6 py-5 border-b border-gray-200">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">

                        <i
                            data-lucide="user-round"
                            class="w-5 h-5 text-indigo-600"
                        ></i>

                    </div>


                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Data Karyawan
                        </h2>

                        <p class="text-sm text-gray-500">
                            Informasi dasar karyawan.
                        </p>

                    </div>

                </div>

            </div>


            {{-- FORM FIELDS --}}

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">


                {{-- ================================================= --}}
                {{-- NIK --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="nik"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        NIK
                        <span class="text-red-500">*</span>
                    </label>


                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        required
                        maxlength="50"
                        autocomplete="off"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Masukkan NIK"
                    >


                    @error('nik')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- NAMA --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="name"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Nama Lengkap
                        <span class="text-red-500">*</span>
                    </label>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        autocomplete="name"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Masukkan nama lengkap"
                    >


                    @error('name')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- EMAIL --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="email"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >

                        Email

                        <span
                            class="text-red-500"
                            x-show="createAccount"
                            x-cloak
                        >
                            *
                        </span>

                    </label>


                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        :required="createAccount"
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="contoh@email.com"
                    >


                    <p class="mt-1 text-xs text-gray-500">
                        Email digunakan sebagai email login jika akun dibuat.
                    </p>


                    @error('email')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- NO HP --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="phone"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        No. HP
                    </label>


                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="30"
                        autocomplete="tel"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="08xxxxxxxxxx"
                    >


                    @error('phone')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                {{-- ALAMAT DOMISILI SAAT INI --}}
                <div class="md:col-span-2">

                    <label
                        for="domicile_address"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Alamat Domisili Saat Ini
                    </label>

                    <textarea
                        id="domicile_address"
                        name="domicile_address"
                        rows="3"
                        maxlength="5000"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Masukkan alamat domisili saat ini"
                    >{{ old('domicile_address') }}</textarea>

                    @error('domicile_address')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- FOTO KTP KARYAWAN --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="ktp_photo_upload"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Foto KTP
                    </label>

                    <input
                        type="file"
                        id="ktp_photo_upload"
                        name="ktp_photo_upload"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="w-full rounded-xl border border-gray-300 p-2 focus:border-indigo-500 focus:ring-indigo-500"
                        onchange="previewKtpPhoto(event)"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Format JPG atau PNG. Maksimal 5 MB.
                    </p>

                    <div id="ktpPreviewContainer" class="hidden mt-3">
                        <p class="text-sm font-medium text-gray-700 mb-2">
                            Pratinjau Foto KTP
                        </p>

                        <img
                            id="ktpPreview"
                            src=""
                            alt="Pratinjau Foto KTP"
                            class="max-w-sm w-full rounded-xl border border-gray-200 shadow-sm"
                        >
                    </div>

                    @error('ktp_photo_upload')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- ================================================= --}}
                {{-- DEPARTEMEN --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="department_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >

                        Departemen / Bagian

                        <span
                            class="text-red-500"
                            x-show="departmentRequired"
                            x-cloak
                        >
                            *
                        </span>

                    </label>


                    <select
                        id="department_id"
                        name="department_id"
                        :required="departmentRequired"
                        :disabled="isGlobalRole"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 disabled:bg-gray-100 disabled:text-gray-500"
                    >

                        <option value="">
                            -- Pilih Departemen / Bagian --
                        </option>


                        @foreach ($departments as $department)

                            <option
                                value="{{ $department->id }}"
                                {{ old('department_id') == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->name }}
                            </option>

                        @endforeach

                    </select>


                    {{-- KETERANGAN GLOBAL ROLE --}}

                    <p
                        x-show="isGlobalRole"
                        x-cloak
                        class="mt-2 text-xs text-blue-600"
                    >

                        <i
                            data-lucide="info"
                            class="inline w-3.5 h-3.5"
                        ></i>

                        Role
                        <strong x-text="roleLabel"></strong>
                        memiliki cakupan seluruh perusahaan sehingga tidak memerlukan departemen khusus.

                    </p>


                    {{-- KETERANGAN ROLE BIASA --}}

                    <p
                        x-show="!isGlobalRole"
                        x-cloak
                        class="mt-1 text-xs text-gray-500"
                    >
                        Tentukan bagian atau departemen tempat karyawan bekerja.
                    </p>


                    @error('department_id')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- TANGGAL MASUK --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="join_date"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Tanggal Masuk
                    </label>


                    <input
                        type="date"
                        id="join_date"
                        name="join_date"
                        value="{{ old('join_date') }}"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >


                    @error('join_date')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- STATUS --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="status"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Status
                        <span class="text-red-500">*</span>
                    </label>


                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option
                            value="active"
                            {{ old('status', 'active') === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>


                        <option
                            value="inactive"
                            {{ old('status') === 'inactive' ? 'selected' : '' }}
                        >
                            Tidak Aktif
                        </option>

                    </select>


                    @error('status')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- AKUN LOGIN --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mt-6">


            {{-- HEADER --}}

            <div class="px-6 py-5 border-b border-gray-200">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">

                        <i
                            data-lucide="key-round"
                            class="w-5 h-5 text-emerald-600"
                        ></i>

                    </div>


                    <div>

                        <h2 class="text-lg font-semibold text-gray-900">
                            Akun Login
                        </h2>

                        <p class="text-sm text-gray-500">
                            Opsional. Aktifkan jika karyawan membutuhkan akses ke sistem.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">


                {{-- ================================================= --}}
                {{-- CHECKBOX AKUN --}}
                {{-- ================================================= --}}

                <label
                    class="flex items-start gap-4 p-4 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer transition"
                >

                    <input
                        type="checkbox"
                        id="create_account"
                        name="create_account"
                        value="1"
                        x-model="createAccount"
                        class="mt-1 w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >


                    <div>

                        <div class="font-semibold text-gray-900">
                            Buat akun login untuk karyawan ini
                        </div>

                        <div class="mt-1 text-sm text-gray-500">
                            Karyawan dapat login menggunakan email dan password yang dibuat di bawah.
                        </div>

                    </div>

                </label>


                {{-- ================================================= --}}
                {{-- ACCOUNT FIELDS --}}
                {{-- ================================================= --}}

                <div
                    x-show="createAccount"
                    x-cloak
                    x-transition
                    class="mt-5 space-y-5"
                >


                    {{-- ================================================= --}}
                    {{-- ROLE --}}
                    {{-- ================================================= --}}

                    <div>

                        <label
                            for="role"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >

                            Role / Hak Akses

                            <span class="text-red-500">
                                *
                            </span>

                        </label>


                        <select
                            id="role"
                            name="role"
                            x-model="role"
                            :required="createAccount"
                            class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >

                            <option value="">
                                -- Pilih Role --
                            </option>


                            @foreach ($roles as $availableRole)

                                <option
                                    value="{{ $availableRole }}"
                                >

                                    @switch($availableRole)

                                        @case('admin')
                                            Admin
                                            @break

                                        @case('hr')
                                            HR
                                            @break

                                        @case('owner')
                                            Owner
                                            @break

                                        @case('manager')
                                            Manager / GM
                                            @break

                                        @case('employee')
                                            Employee
                                            @break

                                        @default
                                            {{ ucfirst($availableRole) }}

                                    @endswitch

                                </option>

                            @endforeach

                        </select>


                        <p class="mt-2 text-xs text-gray-500">
                            Role menentukan halaman dan hak akses setelah login.
                        </p>


                        @error('role')

                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- ROLE INFORMATION --}}
                    {{-- ================================================= --}}

                    <div
                        x-show="role"
                        x-cloak
                        class="rounded-xl border p-4"
                        :class="{
                            'bg-purple-50 border-purple-200 text-purple-800': role === 'admin',
                            'bg-blue-50 border-blue-200 text-blue-800': role === 'hr',
                            'bg-amber-50 border-amber-200 text-amber-800': role === 'owner',
                            'bg-indigo-50 border-indigo-200 text-indigo-800': role === 'manager',
                            'bg-emerald-50 border-emerald-200 text-emerald-800': role === 'employee'
                        }"
                    >

                        <div class="flex gap-3">

                            <i
                                data-lucide="shield-check"
                                class="w-5 h-5 flex-shrink-0"
                            ></i>


                            <div class="text-sm">

                                <p class="font-semibold">
                                    <span x-text="roleLabel"></span>
                                </p>


                                <p
                                    class="mt-1"
                                    x-text="roleDescription"
                                ></p>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- PASSWORD --}}
                    {{-- ================================================= --}}

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        {{-- PASSWORD --}}

                        <div>

                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >

                                Password Awal

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <input
                                type="password"
                                id="password"
                                name="password"
                                x-bind:required="createAccount"
                                minlength="8"
                                autocomplete="new-password"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Minimal 8 karakter"
                            >


                            @error('password')

                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- CONFIRM PASSWORD --}}

                        <div>

                            <label
                                for="password_confirmation"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >

                                Konfirmasi Password

                                <span class="text-red-500">
                                    *
                                </span>

                            </label>


                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                x-bind:required="createAccount"
                                minlength="8"
                                autocomplete="new-password"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ulangi password"
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- EMAIL LOGIN --}}
                    {{-- ================================================= --}}

                    <div>

                        <label
                            for="login_email_preview"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Email Login
                        </label>


                        <input
                            type="text"
                            id="login_email_preview"
                            readonly
                            :value="loginEmail"
                            class="w-full rounded-xl border-gray-300 bg-gray-50 text-gray-700"
                        >


                        <p class="mt-1 text-xs text-gray-500">
                            Email login mengikuti email karyawan di atas.
                        </p>

                    </div>


                    {{-- ================================================= --}}
                    {{-- INFO --}}
                    {{-- ================================================= --}}

                    <div class="flex gap-3 rounded-xl bg-blue-50 border border-blue-200 p-4">

                        <i
                            data-lucide="info"
                            class="w-5 h-5 text-blue-600 flex-shrink-0"
                        ></i>


                        <div class="text-sm text-blue-800">

                            <p class="font-semibold">
                                Pengaturan akses
                            </p>


                            <p class="mt-1">
                                Setelah login, sistem akan otomatis mengarahkan pengguna
                                ke dashboard sesuai role yang dipilih.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- BUTTON --}}
        {{-- ========================================================= --}}

        <div class="flex items-center justify-end gap-3 mt-6">


            {{-- BATAL --}}

            <a
                href="{{ route($routePrefix . '.index') }}"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50 transition"
            >

                <i
                    data-lucide="arrow-left"
                    class="w-4 h-4"
                ></i>

                Batal

            </a>


            {{-- SIMPAN --}}

            <button
                type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-sm"
            >

                <i
                    data-lucide="save"
                    class="w-4 h-4"
                ></i>

                Simpan Karyawan

            </button>

        </div>


    </form>

</div>


{{-- =============================================================== --}}
{{-- JAVASCRIPT --}}
{{-- =============================================================== --}}

<script>

function employeeForm() {

    return {

        /*
        |--------------------------------------------------------------------------
        | CREATE ACCOUNT
        |--------------------------------------------------------------------------
        */

        createAccount: @json((bool) old('create_account')),


        /*
        |--------------------------------------------------------------------------
        | ROLE
        |--------------------------------------------------------------------------
        */

        role: @json(old('role', 'employee')),


        /*
        |--------------------------------------------------------------------------
        | GLOBAL ROLE
        |--------------------------------------------------------------------------
        */

        get isGlobalRole() {

            return [
                'admin',
                'owner',
                'manager'
            ].includes(this.role);

        },


        /*
        |--------------------------------------------------------------------------
        | DEPARTMENT REQUIRED
        |--------------------------------------------------------------------------
        */

        get departmentRequired() {

            /*
             * Jika tidak membuat akun,
             * departemen tetap wajib.
             */

            if (!this.createAccount) {

                return true;

            }


            /*
             * Admin / Owner / Manager
             * merupakan role global.
             */

            if (this.isGlobalRole) {

                return false;

            }


            /*
             * HR / Employee
             * wajib memiliki departemen.
             */

            return true;

        },


        /*
        |--------------------------------------------------------------------------
        | ROLE LABEL
        |--------------------------------------------------------------------------
        */

        get roleLabel() {

            const labels = {

                admin: 'Admin',

                hr: 'HR',

                owner: 'Owner',

                manager: 'Manager / GM',

                employee: 'Employee'

            };

            return labels[this.role] || 'Role';

        },


        /*
        |--------------------------------------------------------------------------
        | ROLE DESCRIPTION
        |--------------------------------------------------------------------------
        */

        get roleDescription() {

            const descriptions = {

                admin:
                    'Memiliki akses administrasi sistem sesuai hak akses Admin.',

                hr:
                    'Mengelola data HR, karyawan, absensi, cuti, lembur, dan proses payroll sesuai hak akses HR.',

                owner:
                    'Memiliki akses pemantauan dan laporan perusahaan sesuai hak akses Owner.',

                manager:
                    'Manager / GM dapat memantau dan menangani kebutuhan operasional seluruh bagian perusahaan.',

                employee:
                    'Karyawan dapat mengakses absensi, riwayat, jadwal, pengajuan, dan informasi payroll miliknya sendiri.'

            };

            return descriptions[this.role] || '';

        },


        /*
        |--------------------------------------------------------------------------
        | LOGIN EMAIL PREVIEW
        |--------------------------------------------------------------------------
        */

        get loginEmail() {

            const emailInput =
                document.getElementById('email');

            return emailInput
                ? emailInput.value
                : '';

        }

    };

}


function previewKtpPhoto(event) {
    const file = event.target.files[0];

    const preview = document.getElementById('ktpPreview');
    const container = document.getElementById('ktpPreviewContainer');

    if (!file) {
        preview.src = '';
        container.classList.add('hidden');
        return;
    }

    if (!['image/jpeg', 'image/png'].includes(file.type)) {
        alert('Foto KTP harus berformat JPG atau PNG.');
        event.target.value = '';
        preview.src = '';
        container.classList.add('hidden');
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert('Ukuran foto KTP maksimal 5 MB.');
        event.target.value = '';
        preview.src = '';
        container.classList.add('hidden');
        return;
    }

    preview.src = URL.createObjectURL(file);
    container.classList.remove('hidden');
}

</script>


<style>

[x-cloak] {
    display: none !important;
}

</style>

@endsection
