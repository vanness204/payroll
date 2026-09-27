<header
    class="h-20 bg-white border-b border-slate-200
           flex items-center justify-between
           px-4 sm:px-6 lg:px-8
           sticky top-0 z-30"
>

    {{-- =========================================================
        LEFT
    ========================================================== --}}
    <div>

        <h1 class="text-xl font-semibold text-slate-900">
            @yield('page_title', 'Dashboard')
        </h1>

        <p class="text-sm text-slate-500 mt-0.5">
            @yield(
                'page_subtitle',
                'Selamat datang di sistem AbsensiPro'
            )
        </p>

    </div>


    {{-- =========================================================
        RIGHT
    ========================================================== --}}
    <div class="flex items-center gap-4">


        {{-- =====================================================
            NOTIFICATION
        ====================================================== --}}
        <div
            class="relative"
            id="notificationWrapper"
        >

            {{-- BELL BUTTON --}}
            <button
                type="button"
                id="notificationButton"
                class="relative p-2.5
                       text-slate-500
                       hover:bg-slate-100
                       hover:text-slate-700
                       rounded-xl
                       transition
                       focus:outline-none"
                aria-label="Notifikasi"
            >

                <i
                    data-lucide="bell"
                    class="w-5 h-5"
                ></i>


                {{-- UNREAD BADGE --}}
                @php
                    $unreadNotificationCount =
                        auth()->user()
                            ->unreadNotifications()
                            ->count();
                @endphp


                @if($unreadNotificationCount > 0)

                    <span
                        id="notificationBadge"
                        class="absolute
                               -top-0.5
                               -right-0.5
                               min-w-[18px]
                               h-[18px]
                               px-1
                               flex items-center justify-center
                               bg-red-500
                               text-white
                               text-[10px]
                               font-bold
                               rounded-full
                               ring-2
                               ring-white"
                    >
                        {{ $unreadNotificationCount > 9
                            ? '9+'
                            : $unreadNotificationCount }}
                    </span>

                @endif

            </button>


            {{-- =================================================
                NOTIFICATION DROPDOWN
            ================================================== --}}
            <div
                id="notificationDropdown"
                class="hidden
                       absolute
                       right-0
                       mt-3
                       w-[calc(100vw-2rem)]
                       sm:w-[390px]
                       max-w-[390px]
                       bg-white
                       rounded-2xl
                       border
                       border-slate-200
                       shadow-xl
                       shadow-slate-200/60
                       overflow-hidden
                       z-[100]"
            >

                {{-- HEADER --}}
                <div
                    class="flex items-center justify-between
                           px-4 py-4
                           border-b border-slate-100"
                >

                    <div>

                        <h3
                            class="text-sm font-semibold
                                   text-slate-900"
                        >
                            Notifikasi
                        </h3>

                        <p
                            class="text-xs
                                   text-slate-500
                                   mt-0.5"
                        >
                            Pemberitahuan terbaru
                        </p>

                    </div>


                    @if($unreadNotificationCount > 0)

                        <form
                            method="POST"
                            action="{{ route('notifications.read-all') }}"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="text-xs
                                       font-medium
                                       text-indigo-600
                                       hover:text-indigo-700
                                       hover:underline"
                            >
                                Tandai semua dibaca
                            </button>

                        </form>

                    @endif

                </div>


                {{-- =================================================
                    NOTIFICATION LIST
                ================================================== --}}
                <div
                    class="max-h-[420px]
                           overflow-y-auto"
                >

                    @php
                        $notifications =
                            auth()->user()
                                ->notifications()
                                ->latest()
                                ->limit(10)
                                ->get();
                    @endphp


                    @forelse($notifications as $notification)

                        @php

                            $notificationData =
                                is_array($notification->data)
                                    ? $notification->data
                                    : [];

                            $type =
                                $notificationData['type']
                                ?? '';

                            $title =
                                $notificationData['title']
                                ?? 'Notifikasi';

                            $message =
                                $notificationData['message']
                                ?? '';

                            $url =
                                $notificationData['url']
                                ?? null;

                            /*
                             * Icon berdasarkan jenis notification.
                             */
                            if (
                                str_starts_with(
                                    $type,
                                    'payroll_'
                                )
                            ) {

                                $icon =
                                    'wallet-cards';

                                $iconBg =
                                    'bg-purple-100';

                                $iconColor =
                                    'text-purple-600';

                            } elseif (
                                str_starts_with(
                                    $type,
                                    'leave_'
                                )
                            ) {

                                $icon =
                                    'calendar-off';

                                $iconBg =
                                    'bg-amber-100';

                                $iconColor =
                                    'text-amber-600';

                            } elseif (
                                str_starts_with(
                                    $type,
                                    'overtime_'
                                )
                            ) {

                                $icon =
                                    'clock-3';

                                $iconBg =
                                    'bg-blue-100';

                                $iconColor =
                                    'text-blue-600';

                            } elseif (
                                str_starts_with(
                                    $type,
                                    'attendance_'
                                )
                            ) {

                                $icon =
                                    'calendar-check';

                                $iconBg =
                                    'bg-emerald-100';

                                $iconColor =
                                    'text-emerald-600';

                            } elseif (
                                str_starts_with(
                                    $type,
                                    'security_'
                                )
                            ) {

                                $icon =
                                    'shield-check';

                                $iconBg =
                                    'bg-red-100';

                                $iconColor =
                                    'text-red-600';

                            } else {

                                $icon =
                                    'bell';

                                $iconBg =
                                    'bg-slate-100';

                                $iconColor =
                                    'text-slate-600';
                            }

                        @endphp


                        {{-- NOTIFICATION ITEM --}}
                        <button
                            type="button"
                            class="notification-item
                                   w-full
                                   text-left
                                   flex
                                   items-start
                                   gap-3
                                   px-4
                                   py-3.5
                                   border-b
                                   border-slate-100
                                   transition
                                   hover:bg-slate-50
                                   {{ $notification->read_at
                                        ? 'bg-white'
                                        : 'bg-indigo-50/50' }}"
                            data-notification-id="{{ $notification->id }}"
                            data-url="{{ $url ?? '' }}"
                            data-read="{{ $notification->read_at ? '1' : '0' }}"
                        >

                            {{-- ICON --}}
                            <div
                                class="shrink-0
                                       w-10
                                       h-10
                                       rounded-xl
                                       {{ $iconBg }}
                                       flex
                                       items-center
                                       justify-center"
                            >

                                <i
                                    data-lucide="{{ $icon }}"
                                    class="w-5 h-5 {{ $iconColor }}"
                                ></i>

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
                                               {{ $notification->read_at
                                                    ? 'font-medium text-slate-700'
                                                    : 'font-semibold text-slate-900' }}"
                                    >
                                        {{ $title }}
                                    </p>


                                    {{-- UNREAD DOT --}}
                                    @if(!$notification->read_at)

                                        <span
                                            class="notification-unread-dot
                                                   shrink-0
                                                   mt-1.5
                                                   w-2
                                                   h-2
                                                   rounded-full
                                                   bg-indigo-600"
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
                                           mt-1.5"
                                >
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>

                            </div>

                        </button>

                    @empty

                        {{-- EMPTY --}}
                        <div
                            class="px-6
                                   py-12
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
                                    class="w-5 h-5
                                           text-slate-400"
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
                                Pemberitahuan akan muncul di sini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- =====================================================
            DIVIDER
        ====================================================== --}}
        <div class="h-8 w-px bg-slate-200"></div>


        {{-- =====================================================
            USER
        ====================================================== --}}
        <details class="relative group">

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
                    class="w-10
                           h-10
                           rounded-full
                           bg-blue-100
                           text-blue-700
                           flex
                           items-center
                           justify-center
                           font-bold"
                >

                    {{ strtoupper(
                        substr(
                            auth()->user()->name,
                            0,
                            1
                        )
                    ) }}

                </div>


                {{-- NAME --}}
                <div class="hidden sm:block">

                    <div
                        class="text-sm
                               font-semibold
                               text-slate-800"
                    >
                        {{ auth()->user()->name }}
                    </div>

                    <div
                        class="text-xs
                               text-slate-500"
                    >
                        Karyawan
                    </div>

                </div>


                {{-- ARROW --}}
                <i
                    data-lucide="chevron-down"
                    class="hidden sm:block
                           w-4 h-4
                           text-slate-400
                           transition-transform
                           group-open:rotate-180"
                ></i>

            </summary>


            {{-- =================================================
                USER DROPDOWN
            ================================================== --}}
            <div
                class="absolute
                       right-0
                       mt-3
                       w-56
                       bg-white
                       rounded-xl
                       shadow-xl
                       border
                       border-slate-200
                       overflow-hidden
                       z-50"
            >

                {{-- PROFILE HEADER --}}
                <div
                    class="px-4
                           py-4
                           bg-slate-50
                           border-b
                           border-slate-100"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="w-10
                                   h-10
                                   rounded-full
                                   bg-blue-100
                                   text-blue-700
                                   flex
                                   items-center
                                   justify-center
                                   font-bold"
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


                {{-- PROFILE --}}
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
                        class="w-4 h-4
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
                            class="w-4 h-4"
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


{{-- =============================================================
    NOTIFICATION JAVASCRIPT
============================================================= --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
     * =========================================================
     * ELEMENT
     * =========================================================
     */

    const notificationButton =
        document.getElementById(
            'notificationButton'
        );

    const notificationDropdown =
        document.getElementById(
            'notificationDropdown'
        );

    const notificationWrapper =
        document.getElementById(
            'notificationWrapper'
        );


    /*
     * =========================================================
     * OPEN / CLOSE NOTIFICATION
     * =========================================================
     */

    if (
        notificationButton &&
        notificationDropdown
    ) {

        notificationButton.addEventListener(
            'click',
            function (event) {

                event.stopPropagation();

                notificationDropdown
                    .classList
                    .toggle('hidden');

            }
        );

    }


    /*
     * =========================================================
     * CLICK OUTSIDE
     * =========================================================
     */

    document.addEventListener(
        'click',
        function (event) {

            if (
                notificationWrapper &&
                !notificationWrapper.contains(
                    event.target
                )
            ) {

                notificationDropdown
                    ?.classList
                    .add('hidden');

            }

        }
    );


    /*
     * =========================================================
     * ESC
     * =========================================================
     */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
            ) {

                notificationDropdown
                    ?.classList
                    .add('hidden');

            }

        }
    );


    /*
     * =========================================================
     * CLICK NOTIFICATION
     * =========================================================
     *
     * Alur:
     *
     * 1. Ambil notification ID
     * 2. Tandai sebagai sudah dibaca
     * 3. Ambil data-url
     * 4. Redirect ke halaman tujuan
     *
     * Untuk Payroll Dibayar:
     *
     * /employee/payroll/{id}
     *
     */

    const notificationItems =
        document.querySelectorAll(
            '.notification-item'
        );


    notificationItems.forEach(
        function (item) {

            item.addEventListener(
                'click',
                async function () {

                    const notificationId =
                        item.dataset.notificationId;

                    const url =
                        item.dataset.url;


                    /*
                     * Tandai notification
                     * sebagai sudah dibaca.
                     */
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
                                            ?.getAttribute(
                                                'content'
                                            )
                                },

                                body: JSON.stringify({
                                    notification_id:
                                        notificationId
                                })
                            }
                        );

                    } catch (error) {

                        console.error(
                            'Gagal menandai notification:',
                            error
                        );

                    }


                    /*
                     * Hapus style unread
                     * dari item yang diklik.
                     */
                    item.classList.remove(
                        'bg-indigo-50/50'
                    );

                    item.classList.add(
                        'bg-white'
                    );


                    /*
                     * Hapus titik unread.
                     */
                    const unreadDot =
                        item.querySelector(
                            '.notification-unread-dot'
                        );

                    if (unreadDot) {
                        unreadDot.remove();
                    }


                    /*
                     * Redirect.
                     */
                    if (url) {

                        window.location.href =
                            url;

                        return;
                    }

                }
            );

        }
    );

});


/*
 * =========================================================
 * LUCIDE
 * =========================================================
 */

if (
    typeof lucide !== 'undefined'
) {

    lucide.createIcons();

}

</script>
