@extends('layouts.admin')

@section('title', 'Edit Karyawan')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <div>

        <h1 class="text-2xl font-bold text-gray-900">
            Edit Karyawan
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui data karyawan dan akun login.
        </p>

    </div>


    {{-- ========================================================= --}}
    {{-- ERROR VALIDATION --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex gap-3">

                <div class="text-red-500 flex-shrink-0">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86l-8.82 15a2 2 0 001.72 2.14h17.62a2 2 0 001.72-2.14l-8.82-15a2 2 0 00-3.44 0z"
                        />
                    </svg>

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
        class="space-y-6"
    >

        @csrf
        @method('PUT')


        {{-- ===================================================== --}}
        {{-- DATA KARYAWAN --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            {{-- Header --}}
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


            {{-- Fields --}}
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
                        <span class="text-red-500">*</span>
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
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $employee->email) }}"
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="contoh@email.com"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Email karyawan. Jika memiliki akun login, email ini dapat digunakan sebagai email login.
                    </p>

                    @error('email')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- ================================================= --}}
                {{-- TELEPON --}}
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


                {{-- ================================================= --}}
                {{-- DEPARTEMEN / BAGIAN --}}
                {{-- ================================================= --}}

                <div>

                    <label
                        for="department_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Departemen / Bagian
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="department_id"
                        name="department_id"
                        required
                        class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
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

                    <p class="mt-1 text-xs text-gray-500">
                        Bagian tempat karyawan bekerja.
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


        {{-- ========================================================= --}}
        {{-- AKUN LOGIN --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            {{-- Header --}}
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
                            Kelola akun yang digunakan karyawan untuk masuk ke sistem.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">


                {{-- ================================================= --}}
                {{-- SUDAH ADA AKUN --}}
                {{-- ================================================= --}}

                @if ($employee->user)

                    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4">

                        <div class="flex items-start gap-3">

                            <div class="mt-0.5 text-green-600">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 13l4 4L19 7"
                                    />
                                </svg>

                            </div>

                            <div>

                                <p class="font-semibold text-green-800">
                                    Karyawan sudah memiliki akun login
                                </p>

                                <p class="text-sm text-green-700 mt-1">
                                    Email login dapat diubah dan password dapat diganti jika diperlukan.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- EMAIL LOGIN --}}
                    {{-- ================================================= --}}

                    <div class="mb-6">

                        <label
                            for="login_email"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Email Login
                        </label>

                        <input
                            type="email"
                            id="login_email"
                            name="login_email"
                            value="{{ old('login_email', $employee->user->email) }}"
                            maxlength="255"
                            autocomplete="email"
                            class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Email untuk login"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Email yang digunakan karyawan saat login.
                        </p>

                        @error('login_email')

                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- GANTI PASSWORD --}}
                    {{-- ================================================= --}}

                    <div class="border-t border-gray-200 pt-6">

                        <h3 class="text-sm font-semibold text-gray-800 mb-1">
                            Ganti Password
                        </h3>

                        <p class="text-xs text-gray-500 mb-4">
                            Kosongkan jika password tidak ingin diubah.
                        </p>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                            {{-- PASSWORD --}}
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


                            {{-- CONFIRM PASSWORD --}}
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
                {{-- BELUM ADA AKUN --}}
                {{-- ================================================= --}}

                @else

                    <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 mb-6">

                        <div class="flex items-start gap-3">

                            <div class="text-yellow-600 mt-0.5">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 9v2m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z"
                                    />
                                </svg>

                            </div>

                            <div>

                                <p class="font-semibold text-yellow-800">
                                    Karyawan belum memiliki akun login
                                </p>

                                <p class="text-sm text-yellow-700 mt-1">
                                    Anda dapat membuat akun login untuk karyawan ini.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- CREATE ACCOUNT --}}
                    <div class="flex items-start gap-3">

                        <input
                            type="checkbox"
                            id="create_account"
                            name="create_account"
                            value="1"
                            {{ old('create_account') ? 'checked' : '' }}
                            class="mt-1 w-5 h-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >

                        <div>

                            <label
                                for="create_account"
                                class="font-medium text-gray-800 cursor-pointer"
                            >
                                Buat akun login untuk karyawan ini
                            </label>

                            <p class="text-sm text-gray-500 mt-1">
                                Email karyawan akan digunakan sebagai email login.
                            </p>

                        </div>

                    </div>


                    {{-- PASSWORD ACCOUNT BARU --}}
                    <div
                        id="new-account-fields"
                        class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6"
                        style="{{ old('create_account') ? '' : 'display:none;' }}"
                    >

                        {{-- Password --}}
                        <div>

                            <label
                                for="new_password"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                id="new_password"
                                name="password"
                                autocomplete="new-password"
                                minlength="8"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Masukkan password"
                            >

                            @error('password')

                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- Confirm Password --}}
                        <div>

                            <label
                                for="new_password_confirmation"
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                Konfirmasi Password
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="password"
                                id="new_password_confirmation"
                                name="password_confirmation"
                                autocomplete="new-password"
                                minlength="8"
                                class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ulangi password"
                            >

                        </div>

                    </div>

                @endif

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- ACTION --}}
        {{-- ========================================================= --}}

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

            <a
                href="{{ route('admin.employees.index') }}"
                class="inline-flex justify-center items-center px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50 transition"
            >
                <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex justify-center items-center px-5 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-sm"
            >
                <i data-lucide="save" class="w-5 h-5 mr-2"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>


{{-- =============================================================== --}}
{{-- JAVASCRIPT --}}
{{-- =============================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const createAccount = document.getElementById('create_account');
    const newAccountFields = document.getElementById('new-account-fields');

    if (createAccount && newAccountFields) {

        function toggleAccountFields() {

            if (createAccount.checked) {

                newAccountFields.style.display = '';

            } else {

                newAccountFields.style.display = 'none';

                const password =
                    document.getElementById('new_password');

                const passwordConfirmation =
                    document.getElementById('new_password_confirmation');

                if (password) {
                    password.value = '';
                }

                if (passwordConfirmation) {
                    passwordConfirmation.value = '';
                }

            }

        }

        createAccount.addEventListener(
            'change',
            toggleAccountFields
        );

        toggleAccountFields();
    }

});
</script>

@endsection
