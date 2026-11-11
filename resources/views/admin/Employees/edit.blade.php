@extends('layouts.admin')

@section('title', 'Edit Karyawan')

@section('content')

<div
    class="max-w-6xl mx-auto space-y-6"
    x-data="employeeEditForm()"
>

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div>

        <h1 class="text-2xl font-bold text-gray-900">
            Edit Karyawan
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui data karyawan dan pengaturan akun login.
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

                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">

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
        action="{{ route('admin.employees.update', $employee->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-6"
    >

        @csrf

        @method('PUT')


        {{-- ===================================================== --}}
        {{-- DATA KARYAWAN --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            {{-- HEADER --}}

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

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi dasar karyawan.
                        </p>

                    </div>

                </div>

            </div>


            {{-- FIELDS --}}

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">


                {{-- ================================================= --}}
                {{-- NIK --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="nik"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >

                        NIK

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik', $employee->nik) }}"
                        required
                        maxlength="50"
                        autocomplete="off"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Masukkan NIK karyawan"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Nomor identitas karyawan di perusahaan.
                    </p>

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

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $employee->name) }}"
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
                            x-show="requiresAccount"
                            x-cloak
                        >
                            *
                        </span>

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $employee->email) }}"
                        :required="requiresAccount"
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="contoh@email.com"
                    >

                    <p class="mt-1 text-xs text-gray-500">

                        <span x-show="hasAccount" x-cloak>
                            Email ini digunakan untuk login karyawan.
                        </span>

                        <span x-show="!hasAccount" x-cloak>
                            Email wajib diisi jika karyawan memiliki akun login.
                        </span>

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
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $employee->phone) }}"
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
    >{{ old('domicile_address', $employee->domicile_address) }}</textarea>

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

                    @if ($employee->ktp_photo_path)

                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                Foto KTP saat ini:
                            </p>

                            <img
                                src="{{ route('employees.ktp-photo', $employee->id) }}"
                                alt="Foto KTP Karyawan"
                                class="max-w-sm w-full rounded-xl border border-gray-200 shadow-sm"
                            >
                        </div>

                    @else

                        <p class="text-sm text-gray-500 mb-3">
                            Belum ada foto KTP yang diunggah.
                        </p>

                    @endif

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
                            Pratinjau Foto KTP Baru
                        </p>

                        <img
                            id="ktpPreview"
                            src=""
                            alt="Pratinjau Foto KTP Baru"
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
                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->name }}
                            </option>

                        @endforeach

                    </select>


                    {{-- GLOBAL ROLE INFO --}}

                    <div
                        x-show="isGlobalRole"
                        x-cloak
                        class="mt-2 flex items-start gap-2 text-xs text-blue-600"
                    >

                        <i
                            data-lucide="info"
                            class="w-4 h-4 flex-shrink-0 mt-0.5"
                        ></i>

                        <p>
                            Role
                            <strong x-text="roleLabel"></strong>
                            memiliki cakupan seluruh perusahaan sehingga tidak memerlukan departemen khusus.
                        </p>

                    </div>


                    {{-- NORMAL ROLE INFO --}}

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
                {{-- TANGGAL BERGABUNG --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="join_date"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Tanggal Bergabung
                    </label>

                    <input
                        type="date"
                        id="join_date"
                        name="join_date"
                        value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}"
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

                        Status Karyawan

                        <span class="text-red-500">
                            *
                        </span>

                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option
                            value="active"
                            {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}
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


        {{-- ===================================================== --}}
        {{-- AKUN LOGIN --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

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

                        <p class="text-sm text-gray-500 mt-1">
                            Kelola akun dan hak akses karyawan.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">


                {{-- ================================================= --}}
                {{-- JIKA SUDAH ADA AKUN --}}
                {{-- ================================================= --}}

                @if ($employee->user)

                    <div class="rounded-xl border border-green-200 bg-green-50 p-4">

                        <div class="flex items-start gap-3">

                            <div class="text-green-600 flex-shrink-0">

                                <i
                                    data-lucide="circle-check"
                                    class="w-5 h-5"
                                ></i>

                            </div>

                            <div>

                                <p class="font-semibold text-green-800">
                                    Karyawan sudah memiliki akun login
                                </p>

                                <p class="text-sm text-green-700 mt-1">
                                    Role dan password akun dapat diubah dari halaman ini.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- ROLE --}}
                    {{-- ================================================= --}}

                    <div class="mt-6">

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
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >

                            <option value="">
                                -- Pilih Role --
                            </option>

                            @foreach ($roles as $availableRole)

                                <option value="{{ $availableRole }}">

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
                            Role menentukan halaman dan hak akses pengguna setelah login.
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
                        class="mt-5 rounded-xl border p-4"
                        :class="roleInfoClass"
                    >

                        <div class="flex items-start gap-3">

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
                    {{-- GANTI PASSWORD --}}
                    {{-- ================================================= --}}

                    <div class="mt-6 border-t border-gray-200 pt-6">

                        <h3 class="text-sm font-semibold text-gray-800">
                            Ganti Password
                        </h3>

                        <p class="text-xs text-gray-500 mt-1 mb-4">
                            Kosongkan jika password tidak ingin diubah.
                        </p>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                            {{-- PASSWORD BARU --}}

                            <div>

                                <label
                                    for="password"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >
                                    Password Baru
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    autocomplete="new-password"
                                    minlength="8"
                                    class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Kosongkan jika tidak diubah"
                                >

                                @error('password')

                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </div>


                            {{-- KONFIRMASI --}}

                            <div>

                                <label
                                    for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >
                                    Konfirmasi Password Baru
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                    minlength="8"
                                    class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Ulangi password baru"
                                >

                            </div>

                        </div>

                    </div>


                {{-- ================================================= --}}
                {{-- JIKA BELUM ADA AKUN --}}
                {{-- ================================================= --}}

                @else

                    <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4">

                        <div class="flex items-start gap-3">

                            <div class="text-yellow-600 flex-shrink-0">

                                <i
                                    data-lucide="circle-alert"
                                    class="w-5 h-5"
                                ></i>

                            </div>

                            <div>

                                <p class="font-semibold text-yellow-800">
                                    Karyawan belum memiliki akun login
                                </p>

                                <p class="text-sm text-yellow-700 mt-1">
                                    Jika karyawan membutuhkan akses sistem, aktifkan pembuatan akun di bawah.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- CHECKBOX CREATE ACCOUNT --}}
                    {{-- ================================================= --}}

                    <label
                        class="mt-6 flex items-start gap-4 p-4 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer transition"
                    >

                        <input
                            type="checkbox"
                            id="create_account"
                            name="create_account"
                            value="1"
                            x-model="createAccount"
                            {{ old('create_account') ? 'checked' : '' }}
                            class="mt-1 w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >

                        <div>

                            <div class="font-semibold text-gray-900">
                                Buat akun login untuk karyawan ini
                            </div>

                            <div class="mt-1 text-sm text-gray-500">
                                Karyawan akan dapat login menggunakan email dan password yang dibuat.
                            </div>

                        </div>

                    </label>


                    {{-- ================================================= --}}
                    {{-- NEW ACCOUNT FIELDS --}}
                    {{-- ================================================= --}}

                    <div
                        x-show="createAccount"
                        x-cloak
                        x-transition
                        class="mt-6 space-y-6"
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

                                    <option value="{{ $availableRole }}">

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
                                Tentukan hak akses yang akan diberikan kepada akun ini.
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
                            :class="roleInfoClass"
                        >

                            <div class="flex items-start gap-3">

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

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                            {{-- PASSWORD --}}

                            <div>

                                <label
                                    for="new_password"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >

                                    Password Awal

                                    <span class="text-red-500">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="password"
                                    id="new_password"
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


                            {{-- KONFIRMASI --}}

                            <div>

                                <label
                                    for="new_password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-2"
                                >

                                    Konfirmasi Password

                                    <span class="text-red-500">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="password"
                                    id="new_password_confirmation"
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
                        {{-- INFO EMAIL --}}
                        {{-- ================================================= --}}

                        <div class="flex gap-3 rounded-xl bg-blue-50 border border-blue-200 p-4">

                            <i
                                data-lucide="info"
                                class="w-5 h-5 text-blue-600 flex-shrink-0"
                            ></i>

                            <div class="text-sm text-blue-800">

                                <p class="font-semibold">
                                    Email Login
                                </p>

                                <p class="mt-1">
                                    Akun login akan menggunakan email karyawan yang berada pada bagian Data Karyawan.
                                </p>

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ACTION BUTTON --}}
        {{-- ========================================================= --}}

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a
                href="{{ route('admin.employees.index') }}"
                class="inline-flex justify-center items-center px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50 transition"
            >

                <i
                    data-lucide="arrow-left"
                    class="w-4 h-4 mr-2"
                ></i>

                Batal

            </a>


            <button
                type="submit"
                class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-sm"
            >

                <i
                    data-lucide="save"
                    class="w-5 h-5 mr-2"
                ></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>


{{-- =============================================================== --}}
{{-- JAVASCRIPT / ALPINE --}}
{{-- =============================================================== --}}

<script>

function employeeEditForm() {

    return {

        /*
         * Apakah employee sudah memiliki akun?
         */
        hasAccount: {{ $employee->user ? 'true' : 'false' }},


        /*
         * Apakah sedang membuat akun baru?
         */
        createAccount: {{ old('create_account') ? 'true' : 'false' }},


        /*
         * Role saat ini.
         *
         * Kalau sudah punya akun:
         * ambil role dari users.role
         *
         * Kalau belum:
         * ambil old('role'), default kosong.
         */
        role: @json(
            old(
                'role',
                $employee->user?->role ?? ''
            )
        ),


        /*
         * Apakah akun diperlukan?
         *
         * Existing account = true
         * New account checkbox = true
         */
        get requiresAccount() {

            return this.hasAccount || this.createAccount;

        },


        /*
         * Role yang tidak terikat
         * pada departemen tertentu.
         */
        get isGlobalRole() {

            return [
                'admin',
                'owner',
                'manager'
            ].includes(this.role);

        },


        /*
         * Apakah departemen wajib?
         */
        get departmentRequired() {

            /*
             * Kalau role global,
             * department_id harus NULL.
             */
            if (this.isGlobalRole) {

                return false;

            }


            /*
             * HR dan Employee
             * membutuhkan departemen.
             *
             * Kalau belum membuat akun pun
             * department tetap wajib.
             */
            return true;

        },


        /*
         * Nama role untuk ditampilkan.
         */
        get roleLabel() {

            const labels = {

                admin: 'Admin',

                hr: 'HR',

                owner: 'Owner',

                manager: 'Manager / GM',

                employee: 'Employee',

            };

            return labels[this.role] || 'Role';

        },


        /*
         * Deskripsi role.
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
                    'Karyawan dapat mengakses absensi, riwayat, jadwal, pengajuan, dan informasi payroll miliknya sendiri.',

            };

            return descriptions[this.role] || '';

        },


        /*
         * Warna kotak informasi role.
         */
        get roleInfoClass() {

            switch (this.role) {

                case 'admin':
                    return 'bg-purple-50 border-purple-200 text-purple-800';

                case 'hr':
                    return 'bg-blue-50 border-blue-200 text-blue-800';

                case 'owner':
                    return 'bg-amber-50 border-amber-200 text-amber-800';

                case 'manager':
                    return 'bg-indigo-50 border-indigo-200 text-indigo-800';

                case 'employee':
                    return 'bg-emerald-50 border-emerald-200 text-emerald-800';

                default:
                    return 'bg-gray-50 border-gray-200 text-gray-700';

            }

        }

    }

}

    }

}


// =========================================================
// PREVIEW FOTO KTP
// =========================================================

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


{{-- =============================================================== --}}
{{-- ALPINE CLOAK --}}
{{-- =============================================================== --}}

<style>

[x-cloak] {
    display: none !important;
}

</style>

@endsection
