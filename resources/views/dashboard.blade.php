@extends('layouts.admin')

@section('content')

<div class="space-y-6">

{{-- PAGE HEADER --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            Selamat datang, {{ auth()->user()->name }} 👋
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Berikut ringkasan aktivitas perusahaan hari ini.
        </p>

    </div>

    <div
        class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 rounded-xl"
    >

        <i
            data-lucide="calendar"
            class="w-4 h-4 text-slate-500"
        ></i>

        <span class="text-sm font-medium text-slate-700">
            {{ now()->translatedFormat('d F Y') }}
        </span>

    </div>

</div>


{{-- STATISTICS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    {{-- TOTAL KARYAWAN --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
    >

        <div class="flex items-start justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Total Karyawan
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    {{ $totalEmployees }}
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    {{ $activeEmployees }} karyawan aktif
                </p>

            </div>

            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
            >

                <i
                    data-lucide="users"
                    class="w-6 h-6"
                ></i>

            </div>

        </div>

    </div>


    {{-- HADIR --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
    >

        <div class="flex items-start justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Hadir Hari Ini
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    0
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Modul absensi belum tersedia
                </p>

            </div>

            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"
            >

                <i
                    data-lucide="user-check"
                    class="w-6 h-6"
                ></i>

            </div>

        </div>

    </div>


    {{-- TERLAMBAT --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
    >

        <div class="flex items-start justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Terlambat
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    0
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Modul absensi belum tersedia
                </p>

            </div>

            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"
            >

                <i
                    data-lucide="clock-alert"
                    class="w-6 h-6"
                ></i>

            </div>

        </div>

    </div>


    {{-- PENGAJUAN --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition"
    >

        <div class="flex items-start justify-between">

            <div>

                <p class="text-sm font-medium text-slate-500">
                    Pengajuan
                </p>

                <p class="text-3xl font-bold text-slate-900 mt-2">
                    0
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Modul cuti & izin belum tersedia
                </p>

            </div>

            <div
                class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"
            >

                <i
                    data-lucide="file-text"
                    class="w-6 h-6"
                ></i>

            </div>

        </div>

    </div>

</div>


{{-- MAIN CONTENT --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">


    {{-- ATTENDANCE --}}
    <div
        class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm"
    >

        <div
            class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
        >

            <div>

                <h3 class="font-semibold text-slate-900">
                    Kehadiran Hari Ini
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan kehadiran berdasarkan shift
                </p>

            </div>

            <span
                class="inline-flex items-center w-fit text-xs font-medium px-3 py-1.5 rounded-full bg-slate-100 text-slate-600"
            >
                Menunggu modul absensi
            </span>

        </div>


        <div class="p-6 space-y-6">


            {{-- SHIFT PAGI --}}
            <div>

                <div class="flex justify-between items-center mb-2">

                    <div class="flex items-center gap-2">

                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>

                        <span class="text-sm font-medium text-slate-700">
                            Shift Pagi
                        </span>

                    </div>

                    <span class="text-sm font-semibold text-slate-700">
                        0%
                    </span>

                </div>

                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div
                        class="h-full w-0 bg-blue-500 rounded-full"
                    ></div>

                </div>

            </div>


            {{-- SHIFT SIANG --}}
            <div>

                <div class="flex justify-between items-center mb-2">

                    <div class="flex items-center gap-2">

                        <div class="w-2 h-2 rounded-full bg-amber-500"></div>

                        <span class="text-sm font-medium text-slate-700">
                            Shift Siang
                        </span>

                    </div>

                    <span class="text-sm font-semibold text-slate-700">
                        0%
                    </span>

                </div>

                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div
                        class="h-full w-0 bg-amber-500 rounded-full"
                    ></div>

                </div>

            </div>


            {{-- SHIFT MALAM --}}
            <div>

                <div class="flex justify-between items-center mb-2">

                    <div class="flex items-center gap-2">

                        <div class="w-2 h-2 rounded-full bg-indigo-500"></div>

                        <span class="text-sm font-medium text-slate-700">
                            Shift Malam
                        </span>

                    </div>

                    <span class="text-sm font-semibold text-slate-700">
                        0%
                    </span>

                </div>

                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">

                    <div
                        class="h-full w-0 bg-indigo-500 rounded-full"
                    ></div>

                </div>

            </div>

        </div>

    </div>


    {{-- QUICK ACTION --}}
    <div
        class="bg-white rounded-2xl border border-slate-200 shadow-sm"
    >

        <div class="p-6 border-b border-slate-100">

            <h3 class="font-semibold text-slate-900">
                Akses Cepat
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Menu yang sering digunakan
            </p>

        </div>


        <div class="p-4 space-y-2">


            {{-- TAMBAH KARYAWAN --}}
            <a
                href="{{ route('admin.employees.create') }}"
                class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition"
            >

                <div
                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="user-plus"
                        class="w-5 h-5"
                    ></i>

                </div>

                <div>

                    <p class="text-sm font-semibold text-slate-800">
                        Tambah Karyawan
                    </p>

                    <p class="text-xs text-slate-400 mt-0.5">
                        Daftarkan karyawan baru
                    </p>

                </div>

            </a>


            {{-- DATA KARYAWAN --}}
            <a
                href="{{ route('admin.employees.index') }}"
                class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition"
            >

                <div
                    class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="users"
                        class="w-5 h-5"
                    ></i>

                </div>

                <div>

                    <p class="text-sm font-semibold text-slate-800">
                        Data Karyawan
                    </p>

                    <p class="text-xs text-slate-400 mt-0.5">
                        Kelola data karyawan
                    </p>

                </div>

            </a>


            {{-- JADWAL --}}
            <a
                href="#"
                class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition"
            >

                <div
                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="calendar-plus"
                        class="w-5 h-5"
                    ></i>

                </div>

                <div>

                    <p class="text-sm font-semibold text-slate-800">
                        Atur Jadwal
                    </p>

                    <p class="text-xs text-slate-400 mt-0.5">
                        Kelola jadwal kerja
                    </p>

                </div>

            </a>


            {{-- LAPORAN --}}
            <a
                href="#"
                class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition"
            >

                <div
                    class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center"
                >

                    <i
                        data-lucide="file-chart-column"
                        class="w-5 h-5"
                    ></i>

                </div>

                <div>

                    <p class="text-sm font-semibold text-slate-800">
                        Lihat Laporan
                    </p>

                    <p class="text-xs text-slate-400 mt-0.5">
                        Laporan operasional
                    </p>

                </div>

            </a>

        </div>

    </div>

</div>


{{-- RECENT ACTIVITY --}}
<div
    class="bg-white rounded-2xl border border-slate-200 shadow-sm"
>

    <div
        class="p-6 border-b border-slate-100"
    >

        <h3 class="font-semibold text-slate-900">
            Aktivitas Terbaru
        </h3>

        <p class="text-sm text-slate-500 mt-1">
            Aktivitas terbaru pada data karyawan
        </p>

    </div>


    @if ($recentEmployees->count() > 0)

        <div class="divide-y divide-slate-100">

            @foreach ($recentEmployees as $employee)

                @php
                    $isNew = $employee->created_at &&
                        $employee->updated_at &&
                        $employee->created_at->equalTo($employee->updated_at);
                @endphp

                <div class="p-5 flex items-center gap-4">

                    <div
                        class="w-10 h-10 rounded-xl
                        {{ $isNew
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-amber-50 text-amber-600'
                        }}
                        flex items-center justify-center flex-shrink-0"
                    >

                        <i
                            data-lucide="{{ $isNew ? 'user-plus' : 'user-pen' }}"
                            class="w-5 h-5"
                        ></i>

                    </div>


                    <div class="min-w-0 flex-1">

                        <p class="text-sm font-semibold text-slate-800">

                            {{ $isNew
                                ? 'Karyawan baru ditambahkan'
                                : 'Data karyawan diperbarui'
                            }}

                        </p>

                        <p class="text-sm text-slate-500 mt-0.5 truncate">

                            {{ $employee->name }}

                        </p>

                    </div>


                    <div class="text-right flex-shrink-0">

                        <p class="text-xs font-medium text-slate-500">

                            {{ $employee->updated_at
                                ? $employee->updated_at->diffForHumans()
                                : '-'
                            }}

                        </p>

                        <p class="text-xs text-slate-400 mt-0.5">

                            {{ $employee->updated_at
                                ? $employee->updated_at->format('d M Y, H:i')
                                : '-'
                            }}

                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="p-10 text-center">

            <div
                class="mx-auto w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center"
            >

                <i
                    data-lucide="inbox"
                    class="w-6 h-6 text-slate-400"
                ></i>

            </div>

            <p class="mt-4 text-sm font-semibold text-slate-700">
                Belum ada aktivitas
            </p>

            <p class="text-sm text-slate-400 mt-1">
                Aktivitas akan muncul setelah data karyawan mulai digunakan.
            </p>

        </div>

    @endif

</div>

</div>

@endsection
