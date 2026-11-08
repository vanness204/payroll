<header
    class="h-20 bg-white border-b border-slate-200
           flex items-center justify-between
           px-4 sm:px-6 lg:px-8
           sticky top-0 z-30"
>

    {{-- =========================================================
        LEFT
    ========================================================== --}}
    <div class="flex items-center gap-3">

        {{-- MOBILE MENU --}}
        <button
            type="button"
            onclick="openMobileSidebar()"
            class="lg:hidden
                   w-10 h-10
                   flex items-center justify-center
                   rounded-xl
                   text-slate-600
                   hover:bg-slate-100
                   transition"
            aria-label="Buka menu"
        >

            <i
                data-lucide="menu"
                class="w-6 h-6"
            ></i>

        </button>


        {{-- TITLE --}}
        <div>

            <h1 class="text-xl font-semibold text-slate-900">
                Dashboard
            </h1>

            <p class="hidden sm:block text-sm text-slate-500 mt-0.5">
                Monitoring operasional perusahaan
            </p>

        </div>

    </div>


    {{-- =========================================================
        RIGHT
    ========================================================== --}}
    <div class="flex items-center gap-2 sm:gap-4">

        @php
            /*
            |--------------------------------------------------------------------------
            | ROLE ROUTE
            |--------------------------------------------------------------------------
            | Admin   → admin.*
            | HR      → hr.*
            | Manager → manager.*
            | Owner   → owner.*
            */
            $roleRoute = match (auth()->user()->role) {
                'hr'      => 'hr',
                'manager' => 'manager',
                'owner'   => 'owner',
                default   => 'admin',
            };
        @endphp

        {{-- =====================================================
            NOTIFICATION
        ====================================================== --}}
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
                    aria-label="Notifikasi"
                >

                    <i
                        data-lucide="bell"
                        class="w-5 h-5"
                    ></i>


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

                    <div
                        class="px-4
                               py-4
                               border-b
                               border-slate-200
                               flex
                               items-center
                               justify-between
                               gap-3"
                    >

                        <div>

                            <h3 class="text-sm font-bold text-slate-900">
                                Notifikasi
                            </h3>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Pemberitahuan penting
                            </p>

                        </div>


                        @if($unreadCount > 0)

                            <span
                                class="shrink-0
                                       px-2
                                       py-1
                                       bg-red-50
                                       text-red-600
                                       text-[11px]
                                       font-semibold
                                       rounded-full"
                            >
                                {{ $unreadCount }} belum dibaca
                            </span>

                        @endif

                    </div>


                    <div class="max-h-[420px] overflow-y-auto">

                        @forelse($notifications as $notification)

                            @php

                                $data = is_array($notification->data)
                                    ? $notification->data
                                    : [];

                                $title =
                                    $data['title']
                                    ?? 'Notifikasi';

                                $message =
                                    $data['message']
                                    ?? 'Ada pemberitahuan baru.';

                                $url =
                                    $data['url']
                                    ?? '#';

                                $isUnread =
                                    is_null(
                                        $notification->read_at
                                    );

                                $notificationType =
                                    $data['type']
                                    ?? 'general';

                                $icon = match (true) {

                                    str_starts_with(
                                        $notificationType,
                                        'leave_'
                                    ) => 'calendar-days',

                                    str_starts_with(
                                        $notificationType,
                                        'payroll_'
                                    ) => 'wallet-cards',

                                    str_starts_with(
                                        $notificationType,
                                        'overtime_'
                                    ) => 'timer',

                                    str_starts_with(
                                        $notificationType,
                                        'attendance_'
                                    ) => 'clipboard-check',

                                    str_starts_with(
                                        $notificationType,
                                        'security_'
                                    ) => 'shield-check',

                                    default => 'bell',
                                };

                            @endphp


                            <a
                                href="{{ $url }}"
                                data-notification-id="{{ $notification->id }}"
                                data-notification-link
                                class="block
                                       px-4
                                       py-3
                                       border-b
                                       border-slate-100
                                       hover:bg-slate-50
                                       transition
                                       {{ $isUnread
                                            ? 'bg-blue-50/50'
                                            : '' }}"
                            >

                                <div class="flex gap-3">

                                    <div
                                        class="w-9
                                               h-9
                                               shrink-0
                                               rounded-xl
                                               flex
                                               items-center
                                               justify-center
                                               {{ $isUnread
                                                    ? 'bg-blue-100 text-blue-600'
                                                    : 'bg-slate-100 text-slate-500' }}"
                                    >

                                        <i
                                            data-lucide="{{ $icon }}"
                                            class="w-4 h-4"
                                        ></i>

                                    </div>


                                    <div class="flex-1 min-w-0">

                                        <div
                                            class="flex
                                                   items-start
                                                   gap-2"
                                        >

                                            <p
                                                class="text-sm
                                                       leading-snug
                                                       {{ $isUnread
                                                            ? 'font-semibold text-slate-900'
                                                            : 'font-medium text-slate-700' }}"
                                            >
                                                {{ $title }}
                                            </p>


                                            @if($isUnread)

                                                <span
                                                    class="mt-1.5
                                                           w-2
                                                           h-2
                                                           shrink-0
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
                                            class="text-[10px]
                                                   text-slate-400
                                                   mt-1.5"
                                        >
                                            {{ $notification->created_at?->diffForHumans() }}
                                        </p>

                                    </div>

                                </div>

                            </a>

                        @empty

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
                                        class="w-5 h-5 text-slate-400"
                                    ></i>

                                </div>

                                <p
                                    class="text-sm
                                           font-medium
                                           text-slate-600
                                           mt-3"
                                >
                                    Belum ada notifikasi
                                </p>

                                <p
                                    class="text-xs
                                           text-slate-400
                                           mt-1"
                                >
                                    Notifikasi penting akan muncul di sini.
                                </p>

                            </div>

                        @endforelse

                    </div>


                    <div
                        class="border-t
                               border-slate-200
                               px-4
                               py-3
                               bg-slate-50"
                    >

                        <div
                            class="flex
                                   items-center
                                   justify-between
                                   gap-3"
                        >

                            <span
                                class="text-xs
                                       text-slate-400"
                            >
                                Menampilkan
                                {{ $notifications->count() }}
                                terbaru
                            </span>


                            @if($unreadCount > 0)

                                <form
                                    method="POST"
                                    action="{{ route('notifications.read-all') }}"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="text-xs
                                               font-semibold
                                               text-indigo-600
                                               hover:text-indigo-800
                                               transition"
                                    >
                                        Tandai semua dibaca
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </div>

            </details>

        </div>


        {{-- DIVIDER --}}
        <div
            class="hidden
                   sm:block
                   h-8
                   w-px
                   bg-slate-200"
        ></div>


        {{-- =====================================================
            USER
        ====================================================== --}}
        <div class="relative">

            <button
                id="adminMenuButton"
                type="button"
                onclick="toggleAdminMenu(event)"
                class="flex
                       items-center
                       gap-2
                       sm:gap-3
                       rounded-xl
                       px-1.5
                       sm:px-2
                       py-1.5
                       hover:bg-slate-50
                       transition
                       focus:outline-none"
                aria-haspopup="true"
                aria-expanded="false"
            >

                {{-- AVATAR --}}
                <div
                    class="w-10
                           h-10
                           rounded-full
                           bg-blue-100
                           text-blue-700
                           flex
                           items-center
                           justify-center
                           font-bold
                           text-sm
                           ring-4
                           ring-blue-50"
                >
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>


                {{-- NAME --}}
                <div
                    class="hidden
                           sm:block
                           text-left"
                >

                    <div
                        class="text-sm
                               font-semibold
                               text-slate-800"
                    >
                        {{ auth()->user()->name }}
                    </div>

                    <div class="text-xs text-slate-500">
                        {{ ucfirst(auth()->user()->role ?? 'Administrator') }}
                    </div>

                </div>


                {{-- CHEVRON --}}
                <i
                    id="adminChevron"
                    data-lucide="chevron-down"
                    class="hidden
                           sm:block
                           w-4
                           h-4
                           text-slate-400
                           transition-transform
                           duration-200"
                ></i>

            </button>


            {{-- =================================================
                USER DROPDOWN
            ================================================== --}}
            <div
                id="adminMenu"
                class="hidden
                       absolute
                       right-0
                       mt-3
                       w-[calc(100vw-2rem)]
                       max-w-80
                       bg-white
                       border
                       border-slate-200
                       rounded-2xl
                       shadow-xl
                       shadow-slate-200/60
                       overflow-hidden
                       z-[100]"
            >

                <div class="p-2">

                    {{-- PROFIL --}}
                    <a
                        href="{{route($roleRoute . '.profile') }}"
                        class="group
                               flex
                               items-center
                               gap-3
                               px-3
                               py-3
                               rounded-xl
                               hover:bg-slate-50
                               transition"
                    >

                        <div
                            class="w-9
                                   h-9
                                   rounded-lg
                                   bg-slate-100
                                   group-hover:bg-blue-50
                                   flex
                                   items-center
                                   justify-center"
                        >

                            <i
                                data-lucide="user"
                                class="w-4
                                       h-4
                                       text-slate-500
                                       group-hover:text-blue-600"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <div
                                class="text-sm
                                       font-medium
                                       text-slate-700"
                            >
                                Profil Saya
                            </div>

                            <div
                                class="text-xs
                                       text-slate-400
                                       mt-0.5"
                            >
                                Kelola informasi profil
                            </div>

                        </div>


                        <i
                            data-lucide="chevron-right"
                            class="w-4 h-4 text-slate-300"
                        ></i>

                    </a>


                    {{-- PENGATURAN AKUN --}}
                    <a
                        href="{{ route($roleRoute . '.settings') }}"
                        class="group
                               flex
                               items-center
                               gap-3
                               px-3
                               py-3
                               rounded-xl
                               hover:bg-slate-50
                               transition"
                    >

                        <div
                            class="w-9
                                   h-9
                                   rounded-lg
                                   bg-indigo-50
                                   group-hover:bg-indigo-100
                                   flex
                                   items-center
                                   justify-center"
                        >

                            <i
                                data-lucide="settings"
                                class="w-4
                                       h-4
                                       text-indigo-500
                                       group-hover:text-indigo-600"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <div
                                class="text-sm
                                       font-medium
                                       text-slate-700"
                            >
                                Pengaturan Akun
                            </div>

                            <div
                                class="text-xs
                                       text-slate-400
                                       mt-0.5"
                            >
                                Kelola preferensi akun
                            </div>

                        </div>


                        <i
                            data-lucide="chevron-right"
                            class="w-4 h-4 text-slate-300"
                        ></i>

                    </a>


                    {{-- KEAMANAN AKUN --}}
                    <a
                        href="{{ route($roleRoute . '.security') }}"
                        class="group
                               flex
                               items-center
                               gap-3
                               px-3
                               py-3
                               rounded-xl
                               hover:bg-slate-50
                               transition"
                    >

                        <div
                            class="w-9
                                   h-9
                                   rounded-lg
                                   bg-emerald-50
                                   group-hover:bg-emerald-100
                                   flex
                                   items-center
                                   justify-center"
                        >

                            <i
                                data-lucide="shield-check"
                                class="w-4
                                       h-4
                                       text-emerald-500
                                       group-hover:text-emerald-600"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <div
                                class="text-sm
                                       font-medium
                                       text-slate-700"
                            >
                                Keamanan Akun
                            </div>

                            <div
                                class="text-xs
                                       text-slate-400
                                       mt-0.5"
                            >
                                Password dan keamanan akun
                            </div>

                        </div>


                        <i
                            data-lucide="chevron-right"
                            class="w-4 h-4 text-slate-300"
                        ></i>

                    </a>

                </div>


                {{-- LOGOUT --}}
                <div
                    class="border-t
                           border-slate-200
                           p-2"
                >

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="group
                                   w-full
                                   flex
                                   items-center
                                   gap-3
                                   px-3
                                   py-3
                                   rounded-xl
                                   hover:bg-red-50
                                   transition"
                        >

                            <div
                                class="w-9
                                       h-9
                                       rounded-lg
                                       bg-red-50
                                       group-hover:bg-red-100
                                       flex
                                       items-center
                                       justify-center"
                            >

                                <i
                                    data-lucide="log-out"
                                    class="w-4
                                           h-4
                                           text-red-500"
                                ></i>

                            </div>


                            <div class="text-left">

                                <div
                                    class="text-sm
                                           font-semibold
                                           text-slate-700
                                           group-hover:text-red-600"
                                >
                                    Logout
                                </div>

                                <div
                                    class="text-xs
                                           text-slate-400
                                           group-hover:text-red-400
                                           mt-0.5"
                                >
                                    Keluar dari akun
                                </div>

                            </div>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</header>


{{-- =============================================================
    JAVASCRIPT
============================================================== --}}
<script>

    /*
     * ============================================================
     * ADMIN DROPDOWN
     * ============================================================
     */

    function toggleAdminMenu(event) {

        if (event) {
            event.stopPropagation();
        }

        const menu =
            document.getElementById('adminMenu');

        const button =
            document.getElementById('adminMenuButton');

        const chevron =
            document.getElementById('adminChevron');

        if (!menu) {
            return;
        }

        const hidden =
            menu.classList.contains('hidden');

        if (hidden) {

            menu.classList.remove('hidden');

            if (button) {
                button.setAttribute(
                    'aria-expanded',
                    'true'
                );
            }

            if (chevron) {
                chevron.classList.add(
                    'rotate-180'
                );
            }

        } else {

            closeAdminMenu();

        }

    }


    function closeAdminMenu() {

        const menu =
            document.getElementById('adminMenu');

        const button =
            document.getElementById('adminMenuButton');

        const chevron =
            document.getElementById('adminChevron');

        if (menu) {
            menu.classList.add('hidden');
        }

        if (button) {

            button.setAttribute(
                'aria-expanded',
                'false'
            );

        }

        if (chevron) {

            chevron.classList.remove(
                'rotate-180'
            );

        }

    }


   /*
 * ============================================================
 * MOBILE SIDEBAR
 * ============================================================
 */

function openMobileSidebar() {

    const sidebarRoot =
        document.querySelector(
            '[x-data*="mobileSidebar"]'
        );

    if (!sidebarRoot) {
        console.warn(
            'Mobile sidebar tidak ditemukan.'
        );

        return;
    }

    /*
     * Jika Alpine tersedia dan sudah menginisialisasi
     * komponen sidebar
     */
    if (
        typeof Alpine !== 'undefined' &&
        sidebarRoot._x_dataStack
    ) {

        const data =
            Alpine.$data(sidebarRoot);

        if (data) {

            data.mobileSidebar = true;

            return;
        }
    }

    /*
     * Fallback:
     * dispatch event ke Alpine
     */
    sidebarRoot.dispatchEvent(
        new CustomEvent(
            'open-mobile-sidebar',
            {
                bubbles: true
            }
        )
    );

}

    /*
     * ============================================================
     * NOTIFICATION CLICK
     * ============================================================
     */

    document.addEventListener(
        'click',
        async function(event) {

            const notificationLink =
                event.target.closest(
                    '[data-notification-link]'
                );

            if (!notificationLink) {
                return;
            }

            const notificationId =
                notificationLink.dataset.notificationId;

            if (!notificationId) {
                return;
            }

            const targetUrl =
                notificationLink.getAttribute('href');

            if (
                !targetUrl ||
                targetUrl === '#'
            ) {
                return;
            }

            event.preventDefault();

            try {

                await fetch(
                    "{{ route('notifications.read') }}",
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type':
                                'application/json',

                            'Accept':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    ?.getAttribute('content')
                        },

                        body: JSON.stringify({
                            notification_id:
                                notificationId
                        })
                    }
                );

            } catch (error) {

                console.warn(
                    'Gagal menandai notifikasi sebagai dibaca.',
                    error
                );

            }

            window.location.href =
                targetUrl;

        }
    );


    /*
     * ============================================================
     * CLICK OUTSIDE
     * ============================================================
     */

    document.addEventListener(
        'click',
        function(event) {

            const menu =
                document.getElementById('adminMenu');

            const button =
                document.getElementById('adminMenuButton');

            if (!menu) {
                return;
            }

            const insideMenu =
                menu.contains(event.target);

            const insideButton =
                button &&
                button.contains(event.target);

            if (
                !insideMenu &&
                !insideButton
            ) {

                closeAdminMenu();

            }

        }
    );


    /*
     * ============================================================
     * ESC
     * ============================================================
     */

    document.addEventListener(
        'keydown',
        function(event) {

            if (event.key === 'Escape') {

                closeAdminMenu();

            }

        }
    );

</script>
