@extends('layouts.admin')

@section('title', 'Keamanan Akun')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROLE & ROUTE AKUN
    |--------------------------------------------------------------------------
    | Route otomatis menyesuaikan role user yang sedang login.
    |--------------------------------------------------------------------------
    */

    $currentRole = auth()->user()->role ?? 'admin';

    $accountRoutes = match ($currentRole) {

        'hr' => [
            'profile'         => 'hr.profile',
            'settings'        => 'hr.settings',
            'security'        => 'hr.security',
            'password_update' => 'hr.password.update',
        ],

        'manager' => [
            'profile'         => 'manager.profile',
            'settings'        => 'manager.settings',
            'security'        => 'manager.security',
            'password_update' => 'manager.password.update',
        ],

        'owner' => [
            'profile'         => 'owner.profile',
            'settings'        => 'owner.settings',
            'security'        => 'owner.security',
            'password_update' => 'owner.password.update',
        ],

        default => [
            'profile'         => 'admin.profile',
            'settings'        => 'admin.settings',
            'security'        => 'admin.security',
            'password_update' => 'admin.password.update',
        ],
    };


    /*
    |--------------------------------------------------------------------------
    | LABEL ROLE
    |--------------------------------------------------------------------------
    */

    $roleLabel = match ($currentRole) {

        'admin'   => 'Administrator',
        'hr'      => 'Human Resources',
        'manager' => 'Manager',
        'owner'   => 'Owner',

        default => ucfirst($currentRole),

    };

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
                       bg-emerald-100
                       text-emerald-600
                       flex
                       items-center
                       justify-center"
            >

                <i
                    data-lucide="shield-check"
                    class="w-5 h-5"
                ></i>

            </div>


            <div>

                <h1
                    class="text-2xl
                           font-bold
                           text-slate-900"
                >
                    Keamanan Akun
                </h1>


                <p
                    class="text-sm
                           text-slate-500
                           mt-1"
                >
                    Kelola password dan keamanan akun
                    {{ $roleLabel }}.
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
        ERROR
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
                        Password belum diperbarui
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
        SECURITY STATUS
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

            <h2
                class="text-base
                       font-bold
                       text-slate-900"
            >
                Status Keamanan
            </h2>


            <p
                class="text-sm
                       text-slate-500
                       mt-1"
            >
                Ringkasan keamanan akun
                {{ $roleLabel }}.
            </p>

        </div>



        <div class="p-6">

            <div
                class="flex
                       items-center
                       gap-4
                       p-4
                       rounded-2xl
                       bg-emerald-50
                       border
                       border-emerald-200"
            >

                <div
                    class="w-11
                           h-11
                           rounded-xl
                           bg-emerald-100
                           text-emerald-600
                           flex
                           items-center
                           justify-center"
                >

                    <i
                        data-lucide="shield-check"
                        class="w-5 h-5"
                    ></i>

                </div>



                <div>

                    <p
                        class="text-sm
                               font-bold
                               text-emerald-800"
                    >
                        Akun Terlindungi
                    </p>


                    <p
                        class="text-xs
                               text-emerald-700
                               mt-1"
                    >
                        Gunakan password yang kuat dan jangan
                        membagikan password kepada orang lain.
                    </p>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
        CHANGE PASSWORD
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
                           bg-blue-50
                           text-blue-600
                           flex
                           items-center
                           justify-center"
                >

                    <i
                        data-lucide="key-round"
                        class="w-4 h-4"
                    ></i>

                </div>


                <div>

                    <h2
                        class="text-base
                               font-bold
                               text-slate-900"
                    >
                        Ubah Password
                    </h2>


                    <p
                        class="text-xs
                               text-slate-500
                               mt-0.5"
                    >
                        Perbarui password untuk menjaga
                        keamanan akun.
                    </p>

                </div>

            </div>

        </div>



        {{-- =====================================================
            PASSWORD FORM
        ====================================================== --}}

        <form
            method="POST"
            action="{{ route($accountRoutes['password_update']) }}"
            class="p-6 space-y-6"
        >

            @csrf

            @method('PUT')



            {{-- =================================================
                CURRENT PASSWORD
            ================================================== --}}

            <div>

                <label
                    for="current_password"
                    class="block
                           text-sm
                           font-semibold
                           text-slate-700
                           mb-2"
                >
                    Password Saat Ini
                </label>


                <div class="relative">

                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        autocomplete="current-password"
                        class="w-full
                               rounded-xl
                               border
                               border-slate-300
                               px-4
                               py-3
                               pr-12
                               text-sm
                               focus:border-blue-500
                               focus:ring-2
                               focus:ring-blue-100
                               outline-none"
                        required
                    >


                    <button
                        type="button"
                        onclick="togglePassword('current_password', this)"
                        class="absolute
                               right-3
                               top-1/2
                               -translate-y-1/2
                               text-slate-400
                               hover:text-slate-600
                               transition"
                        tabindex="-1"
                        aria-label="Tampilkan password"
                    >

                        <i
                            data-lucide="eye"
                            class="w-4 h-4"
                        ></i>

                    </button>

                </div>

            </div>



            {{-- =================================================
                NEW PASSWORD
            ================================================== --}}

            <div>

                <label
                    for="password"
                    class="block
                           text-sm
                           font-semibold
                           text-slate-700
                           mb-2"
                >
                    Password Baru
                </label>


                <div class="relative">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        autocomplete="new-password"
                        minlength="8"
                        class="w-full
                               rounded-xl
                               border
                               border-slate-300
                               px-4
                               py-3
                               pr-12
                               text-sm
                               focus:border-blue-500
                               focus:ring-2
                               focus:ring-blue-100
                               outline-none"
                        required
                    >


                    <button
                        type="button"
                        onclick="togglePassword('password', this)"
                        class="absolute
                               right-3
                               top-1/2
                               -translate-y-1/2
                               text-slate-400
                               hover:text-slate-600
                               transition"
                        tabindex="-1"
                        aria-label="Tampilkan password"
                    >

                        <i
                            data-lucide="eye"
                            class="w-4 h-4"
                        ></i>

                    </button>

                </div>


                <p
                    class="text-xs
                           text-slate-400
                           mt-2"
                >
                    Minimal 8 karakter.
                </p>

            </div>



            {{-- =================================================
                CONFIRM PASSWORD
            ================================================== --}}

            <div>

                <label
                    for="password_confirmation"
                    class="block
                           text-sm
                           font-semibold
                           text-slate-700
                           mb-2"
                >
                    Konfirmasi Password Baru
                </label>


                <div class="relative">

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        autocomplete="new-password"
                        minlength="8"
                        class="w-full
                               rounded-xl
                               border
                               border-slate-300
                               px-4
                               py-3
                               pr-12
                               text-sm
                               focus:border-blue-500
                               focus:ring-2
                               focus:ring-blue-100
                               outline-none"
                        required
                    >


                    <button
                        type="button"
                        onclick="togglePassword('password_confirmation', this)"
                        class="absolute
                               right-3
                               top-1/2
                               -translate-y-1/2
                               text-slate-400
                               hover:text-slate-600
                               transition"
                        tabindex="-1"
                        aria-label="Tampilkan password"
                    >

                        <i
                            data-lucide="eye"
                            class="w-4 h-4"
                        ></i>

                    </button>

                </div>

            </div>



            {{-- =================================================
                BUTTON
            ================================================== --}}

            <div
                class="pt-5
                       border-t
                       border-slate-200
                       flex
                       justify-end"
            >

                <button
                    type="submit"
                    class="inline-flex
                           items-center
                           gap-2
                           px-5
                           py-3
                           rounded-xl
                           bg-emerald-600
                           text-white
                           text-sm
                           font-semibold
                           hover:bg-emerald-700
                           transition
                           shadow-sm"
                >

                    <i
                        data-lucide="shield-check"
                        class="w-4 h-4"
                    ></i>

                    Perbarui Password

                </button>

            </div>

        </form>

    </div>



    {{-- =========================================================
        BACK TO PROFILE
    ========================================================== --}}

    <div>

        <a
            href="{{ route($accountRoutes['profile']) }}"
            class="inline-flex
                   items-center
                   gap-2
                   text-sm
                   font-semibold
                   text-slate-500
                   hover:text-blue-600
                   transition"
        >

            <i
                data-lucide="arrow-left"
                class="w-4 h-4"
            ></i>

            Kembali ke Profil

        </a>

    </div>

</div>



{{-- =============================================================
    PASSWORD TOGGLE SCRIPT
============================================================== --}}

<script>

    function togglePassword(id, button) {

        const input =
            document.getElementById(id);

        if (!input) {
            return;
        }


        const icon =
            button.querySelector('i');


        if (input.type === 'password') {

            input.type = 'text';


            if (icon) {

                icon.setAttribute(
                    'data-lucide',
                    'eye-off'
                );

            }

        } else {

            input.type = 'password';


            if (icon) {

                icon.setAttribute(
                    'data-lucide',
                    'eye'
                );

            }

        }


        if (
            typeof lucide !== 'undefined'
        ) {

            lucide.createIcons();

        }

    }

</script>

@endsection
