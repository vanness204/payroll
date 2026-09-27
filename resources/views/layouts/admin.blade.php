<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ $title ?? 'Dashboard' }} - AbsensiPro
    </title>


    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    {{-- Lucide --}}
    <script src="https://unpkg.com/lucide@latest"></script>


    <style>

        [x-cloak] {
            display: none !important;
        }

    </style>

</head>


<body class="bg-slate-50 text-slate-800">

    <div class="min-h-screen flex">


        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}

        @include('profile.partials.sidebar')


        {{-- =====================================================
             MAIN
        ====================================================== --}}

        <div class="flex-1 min-w-0">


            {{-- TOPBAR --}}

            @include('layouts.partials.topbar')


            {{-- CONTENT --}}

            <main class="p-4 sm:p-6 lg:p-8">

                @yield('content')

            </main>


        </div>

    </div>


    {{-- =====================================================
         LUCIDE
    ====================================================== --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                if (window.lucide) {

                    window.lucide.createIcons();

                }

            }
        );

    </script>


    {{-- =====================================================
         PAGE-SPECIFIC SCRIPTS
    ====================================================== --}}

    @stack('scripts')

</body>

</html>
