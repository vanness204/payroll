@extends('layouts.employee')

@section('title', 'Profil Saya')

@section('content')

<div class="space-y-6">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Profil Saya
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Informasi pribadi, data kepegawaian, dan keamanan akun Anda.
        </p>
    </div>


    {{-- =====================================================
         FLASH MESSAGE
    ====================================================== --}}

    @if(session('password_success'))

        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">

            <svg class="mt-0.5 h-5 w-5 shrink-0"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 13l4 4L19 7"/>

            </svg>

            <div>

                <p class="font-semibold">
                    Berhasil
                </p>

                <p class="text-sm">
                    {{ session('password_success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =====================================================
         VALIDATION ERROR
    ====================================================== --}}

    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">

            <div class="flex gap-3">

                <svg class="mt-0.5 h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A2 2 0 004.52 20h14.96a2 2 0 001.73-3.14l-7.5-13a2 2 0 00-3.42 0z"/>

                </svg>

                <div>

                    <p class="font-semibold">
                        Terjadi kesalahan
                    </p>

                    <ul class="mt-1 list-disc pl-5 text-sm">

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


    {{-- =====================================================
         PROFILE HEADER
    ====================================================== --}}

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- COVER --}}

        <div class="h-32 bg-gradient-to-r from-indigo-600 via-indigo-500 to-violet-500">
        </div>


        <div class="px-6 pb-6">

            <div class="-mt-16 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">


                {{-- =================================================
                     FOTO + NAMA
                ================================================== --}}

                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-end">


                    {{-- FOTO --}}

                    <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-md">

                        @if($employee->photo)

                            <img
                                src="{{ asset('storage/' . $employee->photo) }}"
                                alt="Foto {{ $employee->name }}"
                                class="h-full w-full object-cover"
                            >

                        @else

                            <div class="flex h-full w-full items-center justify-center bg-indigo-100 text-4xl font-bold text-indigo-600">

                                {{ strtoupper(substr($employee->name, 0, 1)) }}

                            </div>

                        @endif

                    </div>


                    {{-- NAMA --}}

                    <div class="pb-1">

                        <h2 class="text-2xl font-bold text-slate-800">
                            {{ $employee->name }}
                        </h2>


                        <div class="mt-1 flex flex-wrap items-center gap-2">

                            {{-- DEPARTMENT --}}

                            <span class="text-sm text-slate-500">

                                {{ $employee->departmentRelation->name ?? $employee->department ?? 'Karyawan' }}

                            </span>


                            <span class="text-slate-300">
                                •
                            </span>


                            {{-- STATUS --}}

                            @if($employee->status === 'active')

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                    Aktif

                                </span>

                            @else

                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">

                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>

                                    {{ ucfirst($employee->status ?? 'Tidak aktif') }}

                                </span>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     ROLE
                ================================================== --}}

                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">

                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Role Akun
                    </p>

                    <p class="mt-1 font-semibold text-slate-700">
                        Karyawan
                    </p>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">


        {{-- =================================================
             DATA PRIBADI
        ================================================== --}}

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600">

                        <svg class="h-5 w-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-bold text-slate-800">
                            Data Pribadi
                        </h3>

                        <p class="text-xs text-slate-500">
                            Informasi dasar karyawan
                        </p>

                    </div>

                </div>

            </div>


            <div class="divide-y divide-slate-100 px-6">


                {{-- NAMA --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Nama Lengkap
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">
                        {{ $employee->name }}
                    </span>

                </div>


                {{-- NIK --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        NIK
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">
                        {{ $employee->nik ?: '-' }}
                    </span>

                </div>


                {{-- EMAIL --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Email
                    </span>

                    <span class="break-all font-medium text-slate-800 sm:text-right">
                        {{ $employee->email ?: $user->email }}
                    </span>

                </div>


                {{-- PHONE --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        No. HP
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">
                        {{ $employee->phone ?: '-' }}
                    </span>

                </div>

            </div>

        </div>



        {{-- =================================================
             DATA KEPEGAWAIAN
        ================================================== --}}

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-violet-600">

                        <svg class="h-5 w-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.617-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v10a2 2 0 002 2z"/>

                        </svg>

                    </div>

                    <div>

                        <h3 class="font-bold text-slate-800">
                            Data Kepegawaian
                        </h3>

                        <p class="text-xs text-slate-500">
                            Informasi pekerjaan Anda
                        </p>

                    </div>

                </div>

            </div>


            <div class="divide-y divide-slate-100 px-6">


                {{-- DEPARTMENT --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Departemen
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">

                        {{ $employee->departmentRelation->name ?? $employee->department ?? '-' }}

                    </span>

                </div>


                {{-- LOCATION --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Lokasi Kerja
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">

                        {{ $employee->location->name ?? '-' }}

                    </span>

                </div>


                {{-- JOIN DATE --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Tanggal Bergabung
                    </span>

                    <span class="font-medium text-slate-800 sm:text-right">

                        @if($employee->join_date)

                            {{ \Carbon\Carbon::parse($employee->join_date)->translatedFormat('d F Y') }}

                        @else

                            -

                        @endif

                    </span>

                </div>


                {{-- STATUS --}}

                <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">

                    <span class="text-sm text-slate-500">
                        Status Karyawan
                    </span>


                    @if($employee->status === 'active')

                        <span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 sm:ml-auto">
                            Aktif
                        </span>

                    @else

                        <span class="inline-flex w-fit rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 sm:ml-auto">
                            {{ ucfirst($employee->status ?? 'Tidak aktif') }}
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
         AKUN / KEAMANAN
    ====================================================== --}}

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-600">

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2zm10-9V7a4 4 0 10-8 0v3h8z"/>

                    </svg>

                </div>

                <div>

                    <h3 class="font-bold text-slate-800">
                        Keamanan Akun
                    </h3>

                    <p class="text-xs text-slate-500">
                        Kelola password akun Anda
                    </p>

                </div>

            </div>

        </div>


        <div class="p-6">

            <form
                method="POST"
                action="{{ route('employee.profile.password') }}"
                class="space-y-5"
            >

                @csrf
                @method('PUT')


                {{-- CURRENT PASSWORD --}}

                <div>

                    <label
                        for="current_password"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Password Saat Ini
                    </label>

                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Masukkan password saat ini"
                    >

                </div>


                {{-- NEW PASSWORD --}}

                <div>

                    <label
                        for="password"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Password Baru
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Masukkan password baru"
                    >

                    <p class="mt-2 text-xs text-slate-500">
                        Gunakan password yang kuat dan mudah Anda ingat.
                    </p>

                </div>


                {{-- CONFIRM PASSWORD --}}

                <div>

                    <label
                        for="password_confirmation"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Konfirmasi Password Baru
                    </label>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        placeholder="Ulangi password baru"
                    >

                </div>


                {{-- BUTTON --}}

                <div class="flex justify-end pt-2">

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >

                        <svg class="h-4 w-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M15 7a2 2 0 11-4 0 2 2 0 014 0zM12 9v4m0 0v3m0-3h3m-3 0H9"/>

                        </svg>

                        Ubah Password

                    </button>

                </div>

            </form>

        </div>

    </div>



    {{-- =====================================================
         INFORMASI PROFIL
    ====================================================== --}}

    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5">

        <div class="flex gap-3">

            <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 100-20 10 10 0 000 20z"/>

            </svg>

            <div>

                <p class="font-semibold text-blue-800">
                    Informasi Profil
                </p>

                <p class="mt-1 text-sm leading-6 text-blue-700">
                    Data seperti NIK, departemen, lokasi kerja,
                    dan status karyawan dikelola oleh Admin/HR.
                    Jika terdapat kesalahan data, silakan hubungi Admin/HR.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
