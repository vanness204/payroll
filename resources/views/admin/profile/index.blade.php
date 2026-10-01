@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="min-h-screen bg-slate-50 py-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        Profil Saya
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Kelola informasi profil dan data akun Anda.
                    </p>
                </div>

                <a
                    href="{{ url()->previous() }}"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>

                    Kembali
                </a>
            </div>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div
                class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-800"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="mt-0.5 h-5 w-5 flex-shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12l2 2 4-4"
                    />
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 22a10 10 0 100-20 10 10 0 000 20z"
                    />
                </svg>

                <div>
                    <p class="font-semibold">
                        Berhasil
                    </p>

                    <p class="mt-0.5 text-sm">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Alert Error --}}
        @if($errors->any())
            <div
                class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-red-800"
            >
                <div class="flex items-start gap-3">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="mt-0.5 h-5 w-5 flex-shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v4m0 4h.01"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
                        />
                    </svg>

                    <div>
                        <p class="font-semibold">
                            Terdapat kesalahan
                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- =========================
                 PROFILE CARD
            ========================== --}}
            <div class="lg:col-span-1">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    {{-- Profile Header --}}
                    <div class="bg-gradient-to-br from-indigo-600 via-indigo-600 to-violet-600 px-6 py-8">
                        <div class="flex flex-col items-center text-center">

                            {{-- Avatar --}}
                            <div class="flex h-24 w-24 items-center justify-center rounded-full bg-white/20 ring-4 ring-white/30 backdrop-blur-sm">
                                <span class="text-3xl font-bold text-white">
                                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-xl font-bold text-white">
                                {{ $user->name ?? 'Pengguna' }}
                            </h2>

                            <p class="mt-1 text-sm text-indigo-100">
                                {{ $user->email ?? '-' }}
                            </p>

                            {{-- Role --}}
                            <div class="mt-4">
                                @php
                                    $roleLabel = match($user->role ?? null) {
                                        'admin' => 'Administrator',
                                        'hr' => 'Human Resources',
                                        'manager' => 'Manager',
                                        'owner' => 'Owner',
                                        'employee' => 'Karyawan',
                                        default => ucfirst($user->role ?? 'Pengguna'),
                                    };
                                @endphp

                                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold text-white ring-1 ring-white/25">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Account Information --}}
                    <div class="px-6 py-6">

                        <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">
                            Informasi Akun
                        </h3>

                        <div class="mt-5 space-y-4">

                            {{-- Nama --}}
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                        />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-slate-400">
                                        Nama
                                    </p>

                                    <p class="mt-0.5 break-words text-sm font-semibold text-slate-800">
                                        {{ $user->name ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 8l9 6 9-6"
                                        />
                                        <rect
                                            width="18"
                                            height="14"
                                            x="3"
                                            y="5"
                                            rx="2"
                                        />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-slate-400">
                                        Email
                                    </p>

                                    <p class="mt-0.5 break-all text-sm font-semibold text-slate-800">
                                        {{ $user->email ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Role --}}
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 12l2 2 4-4"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 22a10 10 0 100-20 10 10 0 000 20z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-medium text-slate-400">
                                        Hak Akses
                                    </p>

                                    <p class="mt-0.5 text-sm font-semibold capitalize text-slate-800">
                                        {{ $roleLabel }}
                                    </p>
                                </div>
                            </div>

                            {{-- Employee ID --}}
                            @if(!empty($user->employee_id))
                                <div class="flex items-start gap-3">
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20 7h-9"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M20 17h-9"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M7 7l-3 3 3 3"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M7 17l-3-3 3-3"
                                            />
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-xs font-medium text-slate-400">
                                            ID Karyawan
                                        </p>

                                        <p class="mt-0.5 text-sm font-semibold text-slate-800">
                                            {{ $user->employee_id }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            {{-- =========================
                 EDIT PROFILE
            ========================== --}}
            <div class="lg:col-span-2">
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    {{-- Card Header --}}
                    <div class="border-b border-slate-100 px-6 py-5">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21H3v-3.5L16.732 3.732z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-slate-900">
                                    Informasi Profil
                                </h2>

                                <p class="mt-0.5 text-sm text-slate-500">
                                    Perbarui nama dan alamat email akun Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <form
                        action="{{ route($roleRoute . '.profile.update') }}"
                        method="POST"
                        class="px-6 py-6"
                    >
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">

                            {{-- Nama --}}
                            <div>
                                <label
                                    for="name"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Nama Lengkap
                                </label>

                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"
                                            />
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                            />
                                        </svg>
                                    </div>

                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name', $user->name) }}"
                                        required
                                        autocomplete="name"
                                        class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        placeholder="Masukkan nama lengkap"
                                    />
                                </div>

                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label
                                    for="email"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Alamat Email
                                </label>

                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 8l9 6 9-6"
                                            />
                                            <rect
                                                width="18"
                                                height="14"
                                                x="3"
                                                y="5"
                                                rx="2"
                                            />
                                        </svg>
                                    </div>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                        autocomplete="email"
                                        class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        placeholder="contoh@email.com"
                                    />
                                </div>

                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Role readonly --}}
                            <div>
                                <label
                                    for="role"
                                    class="mb-2 block text-sm font-semibold text-slate-700"
                                >
                                    Hak Akses
                                </label>

                                <div class="relative">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2zm10-9V7a4 4 0 00-8 0v3h8z"
                                            />
                                        </svg>
                                    </div>

                                    <input
                                        type="text"
                                        id="role"
                                        value="{{ $roleLabel }}"
                                        readonly
                                        class="block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium text-slate-500 outline-none"
                                    />
                                </div>

                                <p class="mt-2 text-xs text-slate-400">
                                    Hak akses akun tidak dapat diubah dari halaman profil.
                                </p>
                            </div>

                            {{-- Employee ID --}}
                            @if(!empty($user->employee_id))
                                <div>
                                    <label
                                        for="employee_id"
                                        class="mb-2 block text-sm font-semibold text-slate-700"
                                    >
                                        ID Karyawan
                                    </label>

                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M4 7h16M4 12h16M4 17h16"
                                                />
                                            </svg>
                                        </div>

                                        <input
                                            type="text"
                                            id="employee_id"
                                            value="{{ $user->employee_id }}"
                                            readonly
                                            class="block w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm font-medium text-slate-500 outline-none"
                                        />
                                    </div>
                                </div>
                            @endif

                        </div>

                        {{-- Form Footer --}}
                        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-end">

                            <button
                                type="reset"
                                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                Reset
                            </button>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M5 13l4 4L19 7"
                                    />
                                </svg>

                                Simpan Perubahan
                            </button>

                        </div>
                    </form>
                </div>

                {{-- =========================
                     ACCOUNT ACTIONS
                ========================== --}}
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- Settings --}}
                    <a
                        href="{{ route($roleRoute . '.settings') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md"
                    >
                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-100">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 000 3.35a1.724 1.724 0 001.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900">
                                    Pengaturan Akun
                                </h3>

                                <p class="mt-1 text-sm leading-5 text-slate-500">
                                    Atur zona waktu, format tanggal, dan notifikasi.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-1 text-sm font-semibold text-indigo-600">
                            Buka Pengaturan

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </div>
                    </a>

                    {{-- Security --}}
                    <a
                        href="{{ route($roleRoute . '.security') }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex items-start gap-4">

                            <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-100">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2zm10-9V7a4 4 0 00-8 0v3h8z"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-slate-900">
                                    Keamanan Akun
                                </h3>

                                <p class="mt-1 text-sm leading-5 text-slate-500">
                                    Kelola password dan keamanan akun Anda.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center gap-1 text-sm font-semibold text-emerald-600">
                            Buka Keamanan

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
