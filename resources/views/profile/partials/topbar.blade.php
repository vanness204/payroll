<header
    class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-30"
>

    {{-- LEFT --}}
    <div>
        <h1 class="text-xl font-semibold text-slate-900">
            Dashboard
        </h1>

        <p class="text-sm text-slate-500 mt-0.5">
            Monitoring operasional perusahaan
        </p>
    </div>


    {{-- RIGHT --}}
    <div class="flex items-center gap-4">

        {{-- ========================================================= --}}
        {{-- NOTIFICATION --}}
        {{-- ========================================================= --}}

        <div
            class="relative"
            id="notification-container"
        >

            {{-- BELL BUTTON --}}
            <button
                type="button"
                id="notification-button"
                class="relative p-2.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700 rounded-xl transition focus:outline-none"
                aria-label="Notifikasi"
                aria-expanded="false"
            >

                <i
                    data-lucide="bell"
                    class="w-5 h-5"
                ></i>


                {{-- UNREAD BADGE --}}
                @php
                    $unreadNotifications = auth()->user()
                        ->unreadNotifications()
                        ->latest()
                        ->get();

                    $unreadCount = $unreadNotifications->count();
                @endphp

                @if($unreadCount > 0)

                    <span
                        id="notification-badge"
                        class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white"
                    >
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>

                @endif

            </button>


            {{-- ===================================================== --}}
            {{-- NOTIFICATION DROPDOWN --}}
            {{-- ===================================================== --}}

            <div
                id="notification-dropdown"
                class="hidden absolute right-0 mt-3 w-[360px] max-w-[calc(100vw-2rem)] bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden z-[100]"
            >

                {{-- HEADER --}}
                <div
                    class="px-4 py-3 border-b border-slate-200 flex items-center justify-between"
                >

                    <div>

                        <h3 class="text-sm font-semibold text-slate-900">
                            Notifikasi
                        </h3>

                        <p class="text-xs text-slate-500 mt-0.5">
                            Pemberitahuan terbaru
                        </p>

                    </div>


                    @if($unreadCount > 0)

                        <button
                            type="button"
                            id="mark-all-read-button"
                            class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline"
                        >
                            Tandai semua dibaca
                        </button>

                    @endif

                </div>


                {{-- NOTIFICATION LIST --}}
                <div
                    id="notification-list"
                    class="max-h-[420px] overflow-y-auto"
                >

                    @forelse(
                        auth()->user()
                            ->notifications()
                            ->latest()
                            ->limit(10)
                            ->get()
                        as $notification
                    )

                        @php
                            $data = $notification->data ?? [];

                            $title = $data['title'] ?? 'Notifikasi';

                            $message = $data['message']
                                ?? 'Anda memiliki notifikasi baru.';

                            $url = $data['url'] ?? '#';

                            $isUnread = is_null($notification->read_at);
                        @endphp


                        <a
                            href="{{ $url }}"
                            class="notification-item block px-4 py-3 border-b border-slate-100 hover:bg-slate-50 transition {{ $isUnread ? 'bg-blue-50/60' : 'bg-white' }}"
                            data-notification-id="{{ $notification->id }}"
                        >

                            <div class="flex gap-3">

                                {{-- ICON --}}
                                <div
                                    class="flex-shrink-0 w-9 h-9 rounded-xl flex items-center justify-center {{ $isUnread ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-500' }}"
                                >

                                    @if(($data['type'] ?? '') === 'leave_submitted')

                                        <i
                                            data-lucide="file-clock"
                                            class="w-4 h-4"
                                        ></i>

                                    @elseif(($data['type'] ?? '') === 'leave_approved')

                                        <i
                                            data-lucide="circle-check"
                                            class="w-4 h-4"
                                        ></i>

                                    @elseif(($data['type'] ?? '') === 'leave_rejected')

                                        <i
                                            data-lucide="circle-x"
                                            class="w-4 h-4"
                                        ></i>

                                    @else

                                        <i
                                            data-lucide="bell"
                                            class="w-4 h-4"
                                        ></i>

                                    @endif

                                </div>


                                {{-- CONTENT --}}
                                <div class="flex-1 min-w-0">

                                    <div class="flex items-start justify-between gap-2">

                                        <p
                                            class="text-sm {{ $isUnread ? 'font-semibold text-slate-900' : 'font-medium text-slate-700' }}"
                                        >
                                            {{ $title }}
                                        </p>


                                        @if($isUnread)

                                            <span
                                                class="flex-shrink-0 w-2 h-2 mt-1.5 bg-blue-600 rounded-full"
                                            ></span>

                                        @endif

                                    </div>


                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                        {{ $message }}
                                    </p>


                                    <p class="text-[11px] text-slate-400 mt-1.5">
                                        {{ $notification->created_at?->diffForHumans() }}
                                    </p>

                                </div>

                            </div>

                        </a>

                    @empty

                        {{-- EMPTY --}}
                        <div
                            class="px-6 py-10 text-center"
                        >

                            <div
                                class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400"
                            >

                                <i
                                    data-lucide="bell-off"
                                    class="w-5 h-5"
                                ></i>

                            </div>


                            <p class="text-sm font-medium text-slate-700 mt-3">
                                Tidak ada notifikasi
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Belum ada pemberitahuan untuk Anda.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- DIVIDER --}}
        <div class="h-8 w-px bg-slate-200"></div>


        {{-- ========================================================= --}}
        {{-- USER --}}
        {{-- ========================================================= --}}

        <div class="flex items-center gap-3">

            <div
                class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold"
            >

                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

            </div>


            <div class="hidden sm:block">

                <div class="text-sm font-semibold text-slate-800">
                    {{ auth()->user()->name }}
                </div>

                <div class="text-xs text-slate-500">
                    {{ ucfirst(auth()->user()->role ?? 'User') }}
                </div>

            </div>


            <i
                data-lucide="chevron-down"
                class="hidden sm:block w-4 h-4 text-slate-400"
            ></i>

        </div>

    </div>

</header>


{{-- ================================================================ --}}
{{-- NOTIFICATION JAVASCRIPT --}}
{{-- ================================================================ --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const notificationButton =
        document.getElementById('notification-button');

    const notificationDropdown =
        document.getElementById('notification-dropdown');

    const notificationContainer =
        document.getElementById('notification-container');

    const markAllReadButton =
        document.getElementById('mark-all-read-button');


    /*
    |--------------------------------------------------------------------------
    | Pastikan elemen tersedia
    |--------------------------------------------------------------------------
    */

    if (!notificationButton || !notificationDropdown) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | Buka / tutup dropdown
    |--------------------------------------------------------------------------
    */

    notificationButton.addEventListener('click', function (event) {

        event.stopPropagation();

        const isHidden =
            notificationDropdown.classList.contains('hidden');

        notificationDropdown.classList.toggle('hidden');

        notificationButton.setAttribute(
            'aria-expanded',
            isHidden ? 'true' : 'false'
        );


        /*
        | Refresh icon Lucide
        */

        if (window.lucide) {
            window.lucide.createIcons();
        }

    });


    /*
    |--------------------------------------------------------------------------
    | Klik di luar dropdown
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        if (
            notificationContainer &&
            !notificationContainer.contains(event.target)
        ) {

            notificationDropdown.classList.add('hidden');

            notificationButton.setAttribute(
                'aria-expanded',
                'false'
            );
        }

    });


    /*
    |--------------------------------------------------------------------------
    | Jangan tutup ketika klik di dalam dropdown
    |--------------------------------------------------------------------------
    */

    notificationDropdown.addEventListener(
        'click',
        function (event) {
            event.stopPropagation();
        }
    );


    /*
    |--------------------------------------------------------------------------
    | Tandai semua notifikasi sudah dibaca
    |--------------------------------------------------------------------------
    */

    if (markAllReadButton) {

        markAllReadButton.addEventListener(
            'click',
            async function () {

                try {

                    const response = await fetch(
                        '{{ route("notifications.read-all") }}',
                        {
                            method: 'POST',

                            headers: {
                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute('content'),

                                'Accept':
                                    'application/json',

                                'Content-Type':
                                    'application/json',
                            },

                            credentials: 'same-origin',
                        }
                    );


                    if (!response.ok) {
                        throw new Error(
                            'Gagal menandai notifikasi.'
                        );
                    }


                    /*
                    | Hilangkan badge
                    */

                    const badge =
                        document.getElementById(
                            'notification-badge'
                        );

                    if (badge) {
                        badge.remove();
                    }


                    /*
                    | Hilangkan titik unread
                    */

                    document
                        .querySelectorAll(
                            '.notification-item'
                        )
                        .forEach(function (item) {

                            item.classList.remove(
                                'bg-blue-50/60'
                            );

                            item.classList.add(
                                'bg-white'
                            );

                            const unreadDot =
                                item.querySelector(
                                    '.bg-blue-600'
                                );

                            if (unreadDot) {
                                unreadDot.remove();
                            }

                        });


                    /*
                    | Reload supaya tampilan benar-benar sinkron
                    */

                    window.location.reload();

                } catch (error) {

                    console.error(
                        'Notification error:',
                        error
                    );

                    alert(
                        'Gagal menandai semua notifikasi sebagai sudah dibaca.'
                    );
                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Klik notification
    |--------------------------------------------------------------------------
    |
    | Ketika notification dibuka:
    | 1. Tandai sebagai read
    | 2. Lanjut ke URL notification
    |
    */

    document
        .querySelectorAll('.notification-item')
        .forEach(function (item) {

            item.addEventListener(
                'click',
                async function (event) {

                    const notificationId =
                        item.dataset.notificationId;

                    if (!notificationId) {
                        return;
                    }


                    /*
                    | Kirim request mark as read
                    | sebelum pindah halaman.
                    */

                    try {

                        await fetch(
                            '{{ route("notifications.read") }}',
                            {
                                method: 'POST',

                                headers: {
                                    'X-CSRF-TOKEN':
                                        document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            .getAttribute('content'),

                                    'Accept':
                                        'application/json',

                                    'Content-Type':
                                        'application/json',
                                },

                                body: JSON.stringify({
                                    notification_id:
                                        notificationId
                                }),

                                credentials:
                                    'same-origin',
                            }
                        );

                    } catch (error) {

                        /*
                        | Jangan blokir user.
                        | Tetap lanjut ke halaman tujuan.
                        */

                        console.error(
                            'Gagal menandai notification:',
                            error
                        );

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Lucide icons
    |--------------------------------------------------------------------------
    */

    if (window.lucide) {
        window.lucide.createIcons();
    }

});
</script>
