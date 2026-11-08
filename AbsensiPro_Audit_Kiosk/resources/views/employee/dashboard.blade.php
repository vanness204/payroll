@extends('layouts.employee')

@section('title', 'Dashboard Karyawan')

@section('page_title', 'Dashboard')

@section('page_subtitle', 'Monitoring aktivitas dan kehadiran Anda')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard Karyawan
        </h1>

        <p class="mt-1 text-slate-500">
            Selamat datang, {{ auth()->user()->name }} 👋
        </p>
    </div>


    {{-- MENU UTAMA --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- ABSENSI --}}
        <a href="{{ route('employee.attendance') }}"
           class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200
                  hover:shadow-md hover:border-blue-300 transition">

            <div class="w-12 h-12 rounded-xl bg-blue-100
                        flex items-center justify-center mb-4">

                <i data-lucide="camera"
                   class="w-6 h-6 text-blue-600"></i>

            </div>

            <h2 class="font-semibold text-lg text-slate-800">
                Absensi
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Lakukan absensi menggunakan wajah dan GPS.
            </p>

        </a>


        {{-- RIWAYAT ABSENSI --}}
        <a href="{{ route('employee.history') }}"
           class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200
                  hover:shadow-md hover:border-green-300 transition">

            <div class="w-12 h-12 rounded-xl bg-green-100
                        flex items-center justify-center mb-4">

                <i data-lucide="calendar-check"
                   class="w-6 h-6 text-green-600"></i>

            </div>

            <h2 class="font-semibold text-lg text-slate-800">
                Riwayat Absensi
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Lihat riwayat absensi dan kehadiran Anda.
            </p>

        </a>


        {{-- JADWAL --}}
        <a href="{{ route('employee.schedule') }}"
           class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200
                  hover:shadow-md hover:border-purple-300 transition">

            <div class="w-12 h-12 rounded-xl bg-purple-100
                        flex items-center justify-center mb-4">

                <i data-lucide="calendar-days"
                   class="w-6 h-6 text-purple-600"></i>

            </div>

            <h2 class="font-semibold text-lg text-slate-800">
                Jadwal Saya
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Lihat jadwal kerja dan shift Anda.
            </p>

        </a>

    </div>

</div>

@endsection
