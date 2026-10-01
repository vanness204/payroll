@extends('layouts.admin')

@section('title', 'Pengaturan Akun')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | ROLE USER
    |--------------------------------------------------------------------------
    */

    $currentRole = auth()->user()->role ?? 'admin';


    /*
    |--------------------------------------------------------------------------
    | ROUTE AKUN
    |--------------------------------------------------------------------------
    */

    if ($currentRole === 'hr') {

        $profileRoute = 'hr.profile';
        $settingsUpdateRoute = 'hr.settings.update';
        $securityRoute = 'hr.security';

    } elseif ($currentRole === 'manager') {

        $profileRoute = 'manager.profile';
        $settingsUpdateRoute = 'manager.settings.update';
        $securityRoute = 'manager.security';

    } elseif ($currentRole === 'owner') {

        $profileRoute = 'owner.profile';
        $settingsUpdateRoute = 'owner.settings.update';
        $securityRoute = 'owner.security';

    } else {

        $profileRoute = 'admin.profile';
        $settingsUpdateRoute = 'admin.settings.update';
        $securityRoute = 'admin.security';

    }


    /*
    |--------------------------------------------------------------------------
    | ROLE LABEL
    |--------------------------------------------------------------------------
    */

    if ($currentRole === 'admin') {

        $roleLabel = 'Administrator';

    } elseif ($currentRole === 'hr') {

        $roleLabel = 'Human Resources';

    } elseif ($currentRole === 'manager') {

        $roleLabel = 'Manager';

    } elseif ($currentRole === 'owner') {

        $roleLabel = 'Owner';

    } else {

        $roleLabel = ucfirst($currentRole);

    }


    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */

    $settings = session('admin_settings', [
        'timezone' => 'Asia/Jakarta',
        'date_format' => 'd/m/Y',
        'notification_enabled' => true,
    ]);

@endphp


<div class="max-w-5xl mx-auto space-y-6">


    {{-- =========================================================
        HEADER
    ========================================================== --}}

    <div>

        <div class="flex items-center gap-3">

            <div
                class="w-11
                       h-11
                       rounded-xl
                       bg-indigo-100
                       text-indigo-600
                       flex
                       items-center
                       justify-center"
            >

                <i
                    data-lucide="settings"
                    class="w-5 h-5"
                ></i>

            </div>


            <div>

                <h1
                    class="text-2xl
                           font-bold
                           text-slate-900"
                >
                    Pengaturan Akun
                </h1>


                <p
                    class="text-sm
                           text-slate-500
                           mt-1"
                >
                    Atur preferensi penggunaan aplikasi
                    untuk akun {{ $roleLabel }}.
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
        SUCCESS
    ========================================================== --}}

    @if(session('success'))

        <div
            class="flex
                   items-start
                   gap-3
                   p-4
                   rounded-2xl
                   bg-emerald-50
                   border
                   border-emerald-200
                   text-emerald-700"
        >

            <i
                data-lucide="circle-check"
                class="w-5 h-5 shrink-0"
            ></i>


            <div>

                <p class="font-semibold text-sm">
                    Berhasil
                </p>

                <p class="text-sm mt-0.5">
                    {{ session('success') }}
                </p>

            </div>

        </div>

    @endif


    {{-- =========================================================
        VALIDATION ERROR
    ========================================================== --}}

    @if($errors->any())

        <div
            class="p-4
                   rounded-2xl
                   bg-red-50
                   border
                   border-red-200
                   text-red-700"
        >

            <div class="flex gap-3">

                <i
                    data-lucide="circle-alert"
                    class="w-5 h-5 shrink-0"
                ></i>


                <div>

                    <p class="font-semibold text-sm">
                        Pengaturan belum disimpan
                    </p>


                    <ul
                        class="mt-2
                               text-sm
                               list-disc
                               list-inside
                               space-y-1"
                    >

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


    {{-- =========================================================
        SETTINGS FORM
    ========================================================== --}}

    <form
        method="POST"
        action="{{ route($settingsUpdateRoute) }}"
        class="space-y-6"
    >

        @csrf

        @method('PUT')


        {{-- =====================================================
            GENERAL
        ====================================================== --}}

        <div
            class="bg-white
                   border
                   border-slate-200
                   rounded-2xl
                   shadow-sm
                   overflow-hidden"
        >

            <div
                class="px-6
                       py-5
                       border-b
                       border-slate-200"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="w-9
                               h-9
                               rounded-lg
                               bg-blue-50
                               text-blue-600
                               flex
                               items-center
                               justify-center"
                    >

                        <i
                            data-lucide="sliders-horizontal"
                            class="w-4 h-4"
                        ></i>

                    </div>


                    <div>

                        <h2
                            class="text-base
                                   font-bold
                                   text-slate-900"
                        >
                            Preferensi Umum
                        </h2>


                        <p
                            class="text-xs
                                   text-slate-500
                                   mt-0.5"
                        >
                            Pengaturan dasar tampilan data aplikasi.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6 space-y-6">


                {{-- TIMEZONE --}}

                <div>

                    <label
                        for="timezone"
                        class="block
                               text-sm
                               font-semibold
                               text-slate-700
                               mb-2"
                    >
                        Zona Waktu
                    </label>


                    <select
                        name="timezone"
                        id="timezone"
                        class="w-full
                               rounded-xl
                               border
                               border-slate-300
                               px-4
                               py-3
                               text-sm
                               bg-white
                               focus:border-blue-500
                               focus:ring-2
                               focus:ring-blue-100
                               outline-none"
                    >

                        <option
                            value="Asia/Jakarta"
                            @selected(
                                ($settings['timezone'] ?? 'Asia/Jakarta') === 'Asia/Jakarta'
                            )
                        >
                            WIB — Asia/Jakarta
                        </option>


                        <option
                            value="Asia/Makassar"
                            @selected(
                                ($settings['timezone'] ?? '') === 'Asia/Makassar'
                            )
                        >
                            WITA — Asia/Makassar
                        </option>


                        <option
                            value="Asia/Jayapura"
                            @selected(
                                ($settings['timezone'] ?? '') === 'Asia/Jayapura'
                            )
                        >
                            WIT — Asia/Jayapura
                        </option>

                    </select>


                    <p
                        class="text-xs
                               text-slate-400
                               mt-2"
                    >
                        Zona waktu yang digunakan pada preferensi akun.
                    </p>

                </div>


                {{-- DATE FORMAT --}}

                <div>

                    <label
                        for="date_format"
                        class="block
                               text-sm
                               font-semibold
                               text-slate-700
                               mb-2"
                    >
                        Format Tanggal
                    </label>


                    <select
                        name="date_format"
                        id="date_format"
                        class="w-full
                               rounded-xl
                               border
                               border-slate-300
                               px-4
                               py-3
                               text-sm
                               bg-white
                               focus:border-blue-500
                               focus:ring-2
                               focus:ring-blue-100
                               outline-none"
                    >

                        <option
                            value="d/m/Y"
                            @selected(
                                ($settings['date_format'] ?? 'd/m/Y') === 'd/m/Y'
                            )
                        >
                            24/09/2026
                        </option>


                        <option
                            value="Y-m-d"
                            @selected(
                                ($settings['date_format'] ?? '') === 'Y-m-d'
                            )
                        >
                            2026-09-24
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- =========================================================
            NOTIFICATION
        ========================================================== --}}

        <div
            class="bg-white
                   border
                   border-slate-200
                   rounded-2xl
                   shadow-sm
                   overflow-hidden"
        >

            <div
                class="px-6
                       py-5
                       border-b
                       border-slate-200"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="w-9
                               h-9
                               rounded-lg
                               bg-amber-50
                               text-amber-600
                               flex
                               items-center
                               justify-center"
                    >

                        <i
                            data-lucide="bell"
                            class="w-4 h-4"
                        ></i>

                    </div>


                    <div>

                        <h2
                            class="text-base
                                   font-bold
                                   text-slate-900"
                        >
                            Notifikasi
                        </h2>


                        <p
                            class="text-xs
                                   text-slate-500
                                   mt-0.5"
                        >
                            Atur preferensi pemberitahuan akun.
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6">

                <label
                    class="flex
                           items-center
                           justify-between
                           gap-5
                           cursor-pointer"
                >

                    <div>

                        <p
                            class="text-sm
                                   font-semibold
                                   text-slate-800"
                        >
                            Aktifkan notifikasi
                        </p>


                        <p
                            class="text-xs
                                   text-slate-500
                                   mt-1"
                        >
                            Tampilkan pemberitahuan penting seperti
                            payroll dan aktivitas sistem.
                        </p>

                    </div>


                    <div class="relative">

                        <input
                            type="checkbox"
                            name="notification_enabled"
                            value="1"
                            class="peer sr-only"
                            @checked(
                                $settings['notification_enabled'] ?? true
                            )
                        >


                        <div
                            class="w-12
                                   h-7
                                   rounded-full
                                   bg-slate-300
                                   peer-checked:bg-blue-600
                                   transition"
                        ></div>


                        <div
                            class="absolute
                                   left-1
                                   top-1
                                   w-5
                                   h-5
                                   rounded-full
                                   bg-white
                                   shadow
                                   transition
                                   peer-checked:translate-x-5"
                        ></div>

                    </div>

                </label>

            </div>

        </div>


        {{-- =========================================================
            BUTTON
        ========================================================== --}}

        <div
            class="flex
                   items-center
                   justify-end
                   gap-3"
        >

            <a
                href="{{ route($profileRoute) }}"
                class="px-5
                       py-3
                       rounded-xl
                       border
                       border-slate-300
                       text-sm
                       font-semibold
                       text-slate-600
                       hover:bg-slate-50
                       transition"
            >
                Kembali
            </a>


            <button
                type="submit"
                class="inline-flex
                       items-center
                       gap-2
                       px-5
                       py-3
                       rounded-xl
                       bg-indigo-600
                       text-white
                       text-sm
                       font-semibold
                       hover:bg-indigo-700
                       transition
                       shadow-sm"
            >

                <i
                    data-lucide="save"
                    class="w-4 h-4"
                ></i>

                Simpan Pengaturan

            </button>

        </div>

    </form>

</div>

@endsection
