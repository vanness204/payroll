@extends('layouts.admin')

@section('title', 'Tambah Karyawan')

@section('content')

<div class="max-w-5xl mx-auto space-y-6">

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
                    <i data-lucide="circle-alert" class="w-5 h-5"></i>
                </div>

                <div>
                    <h3 class="font-semibold text-red-800">
                        Terdapat kesalahan
                    </h3>

                    <ul class="mt-2 list-disc list-inside text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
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
        action="{{ route('admin.employees.store') }}"
        method="POST"
        x-data="employeeForm()"
        class="space-y-6"
    >

        @csrf


        {{-- ===================================================== --}}
        {{-- DATA KARYAWAN --}}
        {{-- ===================================================== --}}

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Header Card --}}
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


            {{-- Form Fields --}}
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
                        >*</span>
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
                                {{ old('department_id') == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->name }}
                            </option>

                        @endforeach

                    </select>

                    <p class="mt-1 text-xs text-gray-500">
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

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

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
                        {{ old('create_account') ? 'checked' : '' }}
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
                    x-transition
                    class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5"
                >

                    {{-- Email Login --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email Login
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="email"
                            x-bind:value="document.querySelector('input[name=email]')?.value"
                            readonly
                            class="w-full rounded-xl border-gray-300 bg-gray-50 text-gray-700"
                        >

                        <p class="mt-1 text-xs text-gray-500">
                            Email login mengikuti email karyawan di atas.
                        </p>

                    </div>


                    {{-- Password --}}
                    <div>

                        <label
                            for="password"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Password Awal
                            <span class="text-red-500">*</span>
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


                    {{-- Confirm Password --}}
                    <div>

                        <label
                            for="password_confirmation"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Konfirmasi Password
                            <span class="text-red-500">*</span>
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


                    {{-- Information --}}
                    <div class="md:col-span-2">

                        <div class="flex gap-3 rounded-xl bg-blue-50 border border-blue-200 p-4">

                            <i
                                data-lucide="info"
                                class="w-5 h-5 text-blue-600 flex-shrink-0"
                            ></i>

                            <div class="text-sm text-blue-800">

                                <p class="font-semibold">
                                    Informasi akun
                                </p>

                                <p class="mt-1">
                                    Akun yang dibuat akan otomatis menggunakan role
                                    <strong>employee</strong>.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- BUTTON --}}
        {{-- ========================================================= --}}

        <div class="flex items-center justify-end gap-3">

            <a
                href="{{ route('admin.employees.index') }}"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50 transition"
            >
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-sm"
            >
                <i data-lucide="save" class="w-4 h-4"></i>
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

        createAccount: {{ old('create_account') ? 'true' : 'false' }},

    }

}
</script>

@endsection
