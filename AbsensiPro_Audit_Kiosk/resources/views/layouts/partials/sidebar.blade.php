<aside
    class="hidden lg:flex
           fixed
           inset-y-0
           left-0
           z-40
           w-72
           bg-slate-950
           text-white
           flex-col
           border-r
           border-slate-800"
>

    {{-- =========================================================
         LOGO
    ========================================================== --}}
    <div
        class="h-20
               flex
               items-center
               px-6
               border-b
               border-slate-800
               flex-shrink-0"
    >

        <div
            class="w-10
                   h-10
                   rounded-xl
                   bg-blue-600
                   flex
                   items-center
                   justify-center
                   shadow-lg
                   shadow-blue-600/20"
        >

            <i
                data-lucide="factory"
                class="w-5 h-5"
            ></i>

        </div>


        <div class="ml-3">

            <div
                class="font-bold
                       text-lg
                       tracking-tight"
            >
                AbsensiPro
            </div>

            <div
                class="text-xs
                       text-slate-400"
            >
                HR & Payroll System
            </div>

        </div>

    </div>


    {{-- =========================================================
         NAVIGATION
    ========================================================== --}}
    <nav
        class="flex-1
               px-4
               py-6
               overflow-y-auto"
    >

        {{-- =====================================================
             UTAMA
        ====================================================== --}}
        <div
            class="text-[11px]
                   uppercase
                   tracking-wider
                   font-semibold
                   text-slate-500
                   px-3
                   mb-3"
        >
            Utama
        </div>


        {{-- =====================================================
             DASHBOARD
        ====================================================== --}}
        <a
            href="{{ route('employee.dashboard') }}"
            class="
                flex
                items-center
                gap-3
                px-3
                py-2.5
                rounded-xl
                mb-1
                transition

                {{ request()->routeIs('employee.dashboard')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                    : 'text-slate-300 hover:bg-slate-900 hover:text-white'
                }}
            "
        >

            <i
                data-lucide="layout-dashboard"
                class="w-5 h-5"
            ></i>

            <span
                class="text-sm
                       font-medium"
            >
                Dashboard
            </span>

        </a>


        {{-- =====================================================
             KEHADIRAN
        ====================================================== --}}
        <div
            class="text-[11px]
                   uppercase
                   tracking-wider
                   font-semibold
                   text-slate-500
                   px-3
                   pt-7
                   mb-3"
        >
            Kehadiran
        </div>


        {{-- ABSENSI --}}
        <a
            href="{{ route('employee.attendance') }}"
            class="
                flex
                items-center
                gap-3
                px-3
                py-2.5
                rounded-xl
                mb-1
                transition

                {{ request()->routeIs('employee.attendance')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                    : 'text-slate-300 hover:bg-slate-900 hover:text-white'
                }}
            "
        >

            <i
                data-lucide="scan-face"
                class="w-5 h-5"
            ></i>

            <span class="text-sm">
                Absensi
            </span>

        </a>


        {{-- RIWAYAT ABSENSI --}}
        <a
            href="{{ route('employee.history') }}"
            class="
                flex
                items-center
                gap-3
                px-3
                py-2.5
                rounded-xl
                mb-1
                transition

                {{ request()->routeIs('employee.history')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                    : 'text-slate-300 hover:bg-slate-900 hover:text-white'
                }}
            "
        >

            <i
                data-lucide="clipboard-check"
                class="w-5 h-5"
            ></i>

            <span class="text-sm">
                Riwayat Absensi
            </span>

        </a>


        {{-- JADWAL SAYA --}}
        <a
            href="{{ route('employee.schedule') }}"
            class="
                flex
                items-center
                gap-3
                px-3
                py-2.5
                rounded-xl
                mb-1
                transition

                {{ request()->routeIs('employee.schedule')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                    : 'text-slate-300 hover:bg-slate-900 hover:text-white'
                }}
            "
        >

            <i
                data-lucide="calendar-days"
                class="w-5 h-5"
            ></i>

            <span class="text-sm">
                Jadwal Saya
            </span>

        </a>


        {{-- =====================================================
             AKUN
        ====================================================== --}}
        <div
            class="text-[11px]
                   uppercase
                   tracking-wider
                   font-semibold
                   text-slate-500
                   px-3
                   pt-7
                   mb-3"
        >
            Akun
        </div>


        {{-- PROFIL --}}
        <a
            href="{{ route('employee.profile') }}"
            class="
                flex
                items-center
                gap-3
                px-3
                py-2.5
                rounded-xl
                mb-1
                transition

                {{ request()->routeIs('employee.profile')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                    : 'text-slate-300 hover:bg-slate-900 hover:text-white'
                }}
            "
        >

            <i
                data-lucide="user-round"
                class="w-5 h-5"
            ></i>

            <span class="text-sm">
                Profil Saya
            </span>

        </a>

    </nav>


    {{-- =========================================================
         USER FOOTER
    ========================================================== --}}
    <div
        class="p-4
               border-t
               border-slate-800
               flex-shrink-0"
    >

        <div
            class="flex
                   items-center
                   gap-3
                   px-3
                   py-3
                   rounded-xl
                   bg-slate-900"
        >

            {{-- USER ICON --}}
            <div
                class="w-10
                       h-10
                       rounded-full
                       bg-blue-600
                       flex
                       items-center
                       justify-center
                       flex-shrink-0"
            >

                <i
                    data-lucide="user-check"
                    class="w-5 h-5"
                ></i>

            </div>


            {{-- USER INFO --}}
            <div
                class="min-w-0"
            >

                <p
                    class="text-sm
                           font-semibold
                           text-white
                           truncate"
                >
                    {{ auth()->user()->name }}
                </p>

                <p
                    class="text-xs
                           text-slate-400"
                >
                    Karyawan
                </p>

            </div>

        </div>

    </div>

</aside>
