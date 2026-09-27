@extends('layouts.admin')

@section('content')

<div class="p-6">

    {{-- Header --}}
    <div class="mb-6">

        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">

            <a
                href="{{ route('admin.users.index') }}"
                class="hover:text-indigo-600"
            >
                Manajemen Pengguna
            </a>

            <span>/</span>

            <span class="text-gray-700">
                Tambah Pengguna
            </span>

        </div>

        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Pengguna
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Buat akun login untuk Admin, HR, Owner, Manager, atau Employee.
        </p>

    </div>


    {{-- Validation Error --}}
    @if($errors->any())

        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

            <div class="flex items-start gap-3">

                <div class="text-red-600 text-lg">
                    !
                </div>

                <div>

                    <h3 class="font-semibold text-red-700">
                        Terdapat kesalahan
                    </h3>

                    <ul class="mt-2 list-disc pl-5 text-sm text-red-600">

                        @foreach($errors->all() as $error)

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
    <div class="max-w-4xl">

        <div class="rounded-xl bg-white shadow-sm border border-gray-100">

            <div class="border-b border-gray-100 px-6 py-5">

                <h2 class="text-lg font-semibold text-gray-800">
                    Informasi Akun
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Isi data akun yang akan digunakan untuk login.
                </p>

            </div>


            <form
                action="{{ route('admin.users.store') }}"
                method="POST"
                class="p-6"
            >

                @csrf


                {{-- Nama --}}
                <div class="mb-5">

                    <label
                        for="name"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Nama
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Masukkan nama pengguna"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none"
                    >

                </div>


                {{-- Email --}}
                <div class="mb-5">

                    <label
                        for="email"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Email
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="contoh@perusahaan.com"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none"
                    >

                </div>


                {{-- Role --}}
                <div class="mb-5">

                    <label
                        for="role"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Role
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="role"
                        name="role"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none bg-white"
                    >

                        <option value="">
                            -- Pilih Role --
                        </option>

                        <option
                            value="employee"
                            {{ old('role') === 'employee' ? 'selected' : '' }}
                        >
                            Employee
                        </option>

                        <option
                            value="manager"
                            {{ old('role') === 'manager' ? 'selected' : '' }}
                        >
                            Manager
                        </option>

                        <option
                            value="hr"
                            {{ old('role') === 'hr' ? 'selected' : '' }}
                        >
                            HR
                        </option>

                        <option
                            value="owner"
                            {{ old('role') === 'owner' ? 'selected' : '' }}
                        >
                            Owner
                        </option>

                        <option
                            value="admin"
                            {{ old('role') === 'admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                    </select>

                    <p class="mt-2 text-xs text-gray-500">
                        Role menentukan hak akses pengguna di dalam sistem.
                    </p>

                </div>


                {{-- Karyawan --}}
                <div class="mb-5">

                    <label
                        for="employee_id"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Karyawan
                    </label>

                    <select
                        id="employee_id"
                        name="employee_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none bg-white"
                    >

                        <option value="">
                            -- Tidak terhubung dengan karyawan --
                        </option>

                        @foreach($employees as $employee)

                            <option
                                value="{{ $employee->id }}"
                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}
                            >

                                {{ $employee->name }}

                                @if($employee->departmentRelation)
                                    — {{ $employee->departmentRelation->name }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                    <p class="mt-2 text-xs text-gray-500">
                        Untuk HR, Owner, Manager, dan Employee,
                        akun harus dihubungkan dengan data karyawan.
                    </p>

                </div>


                {{-- Password --}}
                <div class="mb-5">

                    <label
                        for="password"
                        class="block text-sm font-medium text-gray-700 mb-2"
                    >
                        Password
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none"
                    >

                </div>


                {{-- Konfirmasi Password --}}
                <div class="mb-8">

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
                        required
                        minlength="8"
                        placeholder="Ulangi password"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100
                               outline-none"
                    >

                </div>


                {{-- Button --}}
                <div class="flex items-center justify-end gap-3">

                    <a
                        href="{{ route('admin.users.index') }}"
                        class="rounded-lg border border-gray-300 bg-white px-5 py-2.5
                               text-sm font-medium text-gray-700
                               hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5
                               text-sm font-medium text-white
                               hover:bg-indigo-700
                               focus:outline-none focus:ring-2
                               focus:ring-indigo-300"
                    >
                        Simpan Pengguna
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
