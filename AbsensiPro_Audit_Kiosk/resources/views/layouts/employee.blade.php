<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Dashboard') - AbsensiPro
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- LUCIDE --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    [x-cloak] {
        display: none !important;
    }
</style>

</head>


<body class="min-h-screen bg-slate-50">


    {{-- =========================================================
         SIDEBAR
    ========================================================== --}}

    @include('employee.partials.sidebar')


    {{-- =========================================================
         MAIN WRAPPER
    ========================================================== --}}

    <div class="min-h-screen lg:ml-72">


        {{-- =====================================================
             TOPBAR
        ====================================================== --}}

        <header
            class="h-20
                   bg-white
                   border-b
                   border-slate-200
                   flex
                   items-center
                   justify-between
                   px-6
                   lg:px-8
                   sticky
                   top-0
                   z-30"
        >


            {{-- =================================================
                 TOPBAR LEFT
            ================================================== --}}

            <div
                class="flex
                       items-center
                       gap-5
                       min-w-0"
            >

                {{-- HAMBURGER --}}

       <button
    type="button"
    id="employeeMobileMenuButton"
    class="p-2
           text-slate-600
           hover:bg-slate-100
           rounded-lg
           transition"
    aria-label="Buka menu"
>
    <i
        data-lucide="menu"
        class="w-7 h-7"
    ></i>
</button>

                {{-- TITLE --}}

                <div class="min-w-0">

                    <h1
                        class="text-2xl
                               font-semibold
                               text-slate-900
                               truncate"
                    >

                        @yield(
                            'page_title',
                            'Dashboard'
                        )

                    </h1>


                    <p
                        class="text-base
                               text-slate-500
                               mt-0.5
                               truncate"
                    >

                        @yield(
                            'page_subtitle',
                            'Monitoring aktivitas dan kehadiran Anda'
                        )

                    </p>

                </div>

            </div>



            {{-- =================================================
                 TOPBAR RIGHT
            ================================================== --}}

            <div
                class="flex
                       items-center
                       gap-5
                       flex-shrink-0"
            >


                {{-- =================================================
                     NOTIFICATION
                ================================================== --}}

                @php

                    $notificationUser = auth()->user();

                    $notifications = $notificationUser
                        ? $notificationUser
                            ->notifications()
                            ->latest()
                            ->limit(10)
                            ->get()
                        : collect();

                    $unreadCount = $notificationUser
                        ? $notificationUser
                            ->unreadNotifications()
                            ->count()
                        : 0;

                @endphp


                <div class="relative">

                    <details class="group">


                        {{-- =================================================
                             NOTIFICATION BUTTON
                        ================================================== --}}

                        <summary
                            class="list-none
                                   cursor-pointer
                                   relative
                                   p-2.5
                                   text-slate-500
                                   hover:bg-slate-100
                                   hover:text-slate-700
                                   rounded-xl
                                   transition
                                   focus:outline-none
                                   [&::-webkit-details-marker]:hidden"
                        >

                            <i
                                data-lucide="bell"
                                class="w-6 h-6"
                            ></i>


                            {{-- BADGE UNREAD --}}

                            @if($unreadCount > 0)

                                <span
                                    class="absolute
                                           -top-0.5
                                           -right-0.5
                                           min-w-[18px]
                                           h-[18px]
                                           px-1
                                           bg-red-500
                                           text-white
                                           text-[10px]
                                           font-bold
                                           rounded-full
                                           flex
                                           items-center
                                           justify-center
                                           ring-2
                                           ring-white"
                                >

                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}

                                </span>

                            @endif

                        </summary>



                        {{-- =================================================
                             NOTIFICATION DROPDOWN
                        ================================================== --}}

                        <div
                            class="absolute
                                   right-0
                                   mt-3
                                   w-[calc(100vw-2rem)]
                                   sm:w-96
                                   bg-white
                                   border
                                   border-slate-200
                                   rounded-2xl
                                   shadow-xl
                                   shadow-slate-200/60
                                   overflow-hidden
                                   z-[999]"
                        >


                            {{-- =================================================
                                 HEADER
                            ================================================== --}}

                            <div
                                class="px-4
                                       py-4
                                       border-b
                                       border-slate-100
                                       bg-slate-50"
                            >

                                <div
                                    class="flex
                                           items-center
                                           justify-between
                                           gap-3"
                                >

                                    <div>

                                        <h3
                                            class="text-sm
                                                   font-semibold
                                                   text-slate-800"
                                        >

                                            Notifikasi

                                        </h3>

                                        <p
                                            class="text-xs
                                                   text-slate-500
                                                   mt-0.5"
                                        >

                                            Aktivitas terbaru akun Anda

                                        </p>

                                    </div>


                                    @if($unreadCount > 0)

                                        <form
                                            method="POST"
                                            action="{{ route('notifications.read-all') }}"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="text-xs
                                                       font-medium
                                                       text-blue-600
                                                       hover:text-blue-700
                                                       hover:underline"
                                            >

                                                Tandai semua dibaca

                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </div>



                            {{-- =================================================
                                 LIST NOTIFICATION
                            ================================================== --}}

                            <div
                                class="max-h-[420px]
                                       overflow-y-auto"
                            >

                                @forelse($notifications as $notification)

                                    @php

                                        $data = $notification->data ?? [];

                                        $title = $data['title'] ?? 'Notifikasi';

                                        $message = $data['message'] ?? '';

                                        $url = $data['url'] ?? '#';

                                        $isUnread = is_null(
                                            $notification->read_at
                                        );

                                    @endphp


                                    {{-- =================================================
                                         NOTIFICATION ITEM
                                    ================================================== --}}

                                    <a
                                        href="{{ $url }}"
                                        class="block
                                               px-4
                                               py-4
                                               border-b
                                               border-slate-100
                                               transition
                                               hover:bg-slate-50
                                               {{ $isUnread ? 'bg-blue-50/60' : 'bg-white' }}"
                                    >

                                        <div
                                            class="flex
                                                   gap-3"
                                        >


                                            {{-- ICON --}}

                                            <div
                                                class="flex-shrink-0
                                                       w-10
                                                       h-10
                                                       rounded-xl
                                                       flex
                                                       items-center
                                                       justify-center
                                                       {{ $isUnread
                                                           ? 'bg-blue-100 text-blue-600'
                                                           : 'bg-slate-100 text-slate-500'
                                                       }}"
                                            >

                                                @if(
                                                    ($data['type'] ?? '') === 'leave_approved'
                                                )

                                                    <i
                                                        data-lucide="circle-check"
                                                        class="w-5 h-5"
                                                    ></i>

                                                @elseif(
                                                    ($data['type'] ?? '') === 'leave_rejected'
                                                )

                                                    <i
                                                        data-lucide="circle-x"
                                                        class="w-5 h-5"
                                                    ></i>

                                                @elseif(
                                                    ($data['type'] ?? '') === 'leave_submitted'
                                                )

                                                    <i
                                                        data-lucide="file-text"
                                                        class="w-5 h-5"
                                                    ></i>

                                                @else

                                                    <i
                                                        data-lucide="bell"
                                                        class="w-5 h-5"
                                                    ></i>

                                                @endif

                                            </div>



                                            {{-- CONTENT --}}

                                            <div class="min-w-0 flex-1">

                                                <div
                                                    class="flex
                                                           items-start
                                                           justify-between
                                                           gap-2"
                                                >

                                                    <p
                                                        class="text-sm
                                                               {{ $isUnread
                                                                   ? 'font-semibold text-slate-800'
                                                                   : 'font-medium text-slate-700'
                                                               }}"
                                                    >

                                                        {{ $title }}

                                                    </p>


                                                    {{-- UNREAD DOT --}}

                                                    @if($isUnread)

                                                        <span
                                                            class="mt-1.5
                                                                   flex-shrink-0
                                                                   w-2
                                                                   h-2
                                                                   bg-blue-500
                                                                   rounded-full"
                                                        ></span>

                                                    @endif

                                                </div>


                                                <p
                                                    class="text-xs
                                                           text-slate-500
                                                           mt-1
                                                           leading-relaxed"
                                                >

                                                    {{ $message }}

                                                </p>


                                                <p
                                                    class="text-[11px]
                                                           text-slate-400
                                                           mt-2"
                                                >

                                                    {{ $notification->created_at?->diffForHumans() }}

                                                </p>

                                            </div>

                                        </div>

                                    </a>

                                @empty

                                    {{-- =================================================
                                         EMPTY NOTIFICATION
                                    ================================================== --}}

                                    <div
                                        class="px-6
                                               py-10
                                               text-center"
                                    >

                                        <div
                                            class="w-12
                                                   h-12
                                                   mx-auto
                                                   rounded-full
                                                   bg-slate-100
                                                   flex
                                                   items-center
                                                   justify-center"
                                        >

                                            <i
                                                data-lucide="bell-off"
                                                class="w-6 h-6
                                                       text-slate-400"
                                            ></i>

                                        </div>


                                        <p
                                            class="mt-3
                                                   text-sm
                                                   font-medium
                                                   text-slate-600"
                                        >

                                            Belum ada notifikasi

                                        </p>


                                        <p
                                            class="mt-1
                                                   text-xs
                                                   text-slate-400"
                                        >

                                            Notifikasi aktivitas Anda akan muncul di sini.

                                        </p>

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </details>

                </div>



                {{-- =================================================
                     DIVIDER
                ================================================== --}}

                <div
                    class="h-10
                           w-px
                           bg-slate-200"
                ></div>



                {{-- =================================================
                     PROFILE
                ================================================== --}}

                <details class="relative">

                    <summary
                        class="list-none
                               cursor-pointer
                               flex
                               items-center
                               gap-3
                               select-none"
                    >


                        {{-- AVATAR --}}

                        <div
                            class="w-11
                                   h-11
                                   rounded-full
                                   bg-blue-100
                                   text-blue-700
                                   flex
                                   items-center
                                   justify-center
                                   font-bold
                                   text-lg
                                   uppercase
                                   ring-4
                                   ring-blue-50"
                        >

                            {{ strtoupper(
                                substr(
                                    auth()->user()->name,
                                    0,
                                    1
                                )
                            ) }}

                        </div>



                        {{-- USER NAME --}}

                        <div class="hidden sm:block">

                            <div
                                class="text-base
                                       font-semibold
                                       text-slate-800"
                            >

                                {{ auth()->user()->name }}

                            </div>


                            <div
                                class="text-sm
                                       text-slate-500"
                            >

                                Karyawan

                            </div>

                        </div>



                        {{-- CHEVRON --}}

                        <i
                            data-lucide="chevron-down"
                            class="hidden sm:block
                                   w-5 h-5
                                   text-slate-400"
                        ></i>

                    </summary>



                    {{-- =================================================
                         PROFILE DROPDOWN
                    ================================================== --}}

                    <div
                        class="absolute
                               right-0
                               mt-3
                               w-60
                               bg-white
                               rounded-xl
                               shadow-xl
                               border
                               border-slate-200
                               overflow-hidden
                               z-50"
                    >


                        {{-- USER HEADER --}}

                        <div
                            class="px-4
                                   py-4
                                   bg-slate-50
                                   border-b
                                   border-slate-100"
                        >

                            <div
                                class="flex
                                       items-center
                                       gap-3"
                            >

                                <div
                                    class="w-11
                                           h-11
                                           rounded-full
                                           bg-blue-100
                                           text-blue-700
                                           flex
                                           items-center
                                           justify-center
                                           font-bold
                                           text-lg"
                                >

                                    {{ strtoupper(
                                        substr(
                                            auth()->user()->name,
                                            0,
                                            1
                                        )
                                    ) }}

                                </div>


                                <div class="min-w-0">

                                    <p
                                        class="text-sm
                                               font-semibold
                                               text-slate-800
                                               truncate"
                                    >

                                        {{ auth()->user()->name }}

                                    </p>


                                    <p
                                        class="text-xs
                                               text-slate-500"
                                    >

                                        Karyawan

                                    </p>

                                </div>

                            </div>

                        </div>



                        {{-- PROFIL --}}

                        <a
                            href="{{ route('employee.profile') }}"
                            class="flex
                                   items-center
                                   gap-3
                                   px-4
                                   py-3
                                   text-sm
                                   text-slate-700
                                   hover:bg-slate-50
                                   transition"
                        >

                            <i
                                data-lucide="user-round"
                                class="w-5 h-5
                                       text-slate-500"
                            ></i>

                            <span>
                                Profil Saya
                            </span>

                        </a>



                        {{-- DIVIDER --}}

                        <div
                            class="border-t
                                   border-slate-100"
                        ></div>



                        {{-- LOGOUT --}}

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="w-full
                                       flex
                                       items-center
                                       gap-3
                                       px-4
                                       py-3
                                       text-sm
                                       text-red-600
                                       hover:bg-red-50
                                       transition"
                            >

                                <i
                                    data-lucide="log-out"
                                    class="w-5 h-5"
                                ></i>

                                <span>
                                    Logout
                                </span>

                            </button>

                        </form>

                    </div>

                </details>

            </div>

        </header>



        {{-- =====================================================
             CONTENT
        ====================================================== --}}

        <main
            class="p-6
                   lg:p-8"
        >

            @yield('content')

        </main>


    </div>



    {{-- =========================================================
         LUCIDE
    ========================================================== --}}

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function () {

                if (
                    typeof lucide !== 'undefined'
                ) {

                    lucide.createIcons();

                }

            }
        );

    </script>


    {{-- PAGE SCRIPT --}}
    <script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * ============================================================
     * EMPLOYEE MOBILE SIDEBAR
     * Tidak bergantung pada Alpine.js
     * ============================================================
     */

    const menuButton =
        document.getElementById(
            'employeeMobileMenuButton'
        );

    const closeButton =
        document.getElementById(
            'employeeMobileCloseButton'
        );

    const drawer =
        document.getElementById(
            'employeeMobileDrawer'
        );

    const overlay =
        document.getElementById(
            'employeeMobileOverlay'
        );


    /*
     * Pastikan semua element tersedia
     */
    if (
        !menuButton ||
        !closeButton ||
        !drawer ||
        !overlay
    ) {

        console.warn(
            'Employee mobile sidebar: element tidak ditemukan.'
        );

        return;
    }


    /*
     * ============================================================
     * OPEN
     * ============================================================
     */

    function openEmployeeMobileSidebar() {

        drawer.classList.remove(
            '-translate-x-full'
        );

        drawer.classList.add(
            'translate-x-0'
        );

        overlay.classList.remove(
            'hidden'
        );

        document.body.classList.add(
            'overflow-hidden'
        );

    }


    /*
     * ============================================================
     * CLOSE
     * ============================================================
     */

    function closeEmployeeMobileSidebar() {

        drawer.classList.remove(
            'translate-x-0'
        );

        drawer.classList.add(
            '-translate-x-full'
        );

        overlay.classList.add(
            'hidden'
        );

        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    /*
     * ============================================================
     * BUTTON MENU
     * ============================================================
     */

    menuButton.addEventListener(
        'click',
        function (event) {

            event.preventDefault();

            openEmployeeMobileSidebar();

        }
    );


    /*
     * ============================================================
     * BUTTON CLOSE
     * ============================================================
     */

    closeButton.addEventListener(
        'click',
        function (event) {

            event.preventDefault();

            closeEmployeeMobileSidebar();

        }
    );


    /*
     * ============================================================
     * OVERLAY
     * ============================================================
     */

    overlay.addEventListener(
        'click',
        function () {

            closeEmployeeMobileSidebar();

        }
    );


    /*
     * ============================================================
     * ESC
     * ============================================================
     */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
            ) {

                closeEmployeeMobileSidebar();

            }

        }
    );


    /*
     * ============================================================
     * LINK MOBILE
     * ============================================================
     */

    drawer
        .querySelectorAll('a')
        .forEach(function (link) {

            link.addEventListener(
                'click',
                function () {

                    closeEmployeeMobileSidebar();

                }
            );

        });

});
</script>

    @stack('scripts')


</body>

</html>
