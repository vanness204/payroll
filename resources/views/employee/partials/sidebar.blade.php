{{-- =========================================================
     SIDEBAR EMPLOYEE - ABSENSIPRO
     KHUSUS FITUR KARYAWAN
========================================================= --}}


{{-- =========================================================
     DESKTOP SIDEBAR
========================================================= --}}

<aside
    class="hidden lg:flex lg:flex-col
           fixed inset-y-0 left-0 z-40
           w-72
           bg-slate-950 text-white
           border-r border-slate-800"
>

    {{-- =====================================================
         LOGO
    ====================================================== --}}
    <div class="h-20 flex items-center px-6 border-b border-slate-800">

        <a
            href="{{ route('employee.dashboard') }}"
            class="flex items-center gap-3"
        >

            {{-- Logo Icon --}}
            <div
                class="w-10 h-10 rounded-xl
                       bg-blue-600
                       flex items-center justify-center
                       shadow-lg shadow-blue-600/20"
            >
                <i
                    data-lucide="scan-face"
                    class="w-6 h-6 text-white"
                ></i>
            </div>

            {{-- Logo Text --}}
            <div>
                <h1 class="font-bold text-lg leading-tight">
                    AbsensiPro
                </h1>

                <p class="text-xs text-slate-400">
                    Karyawan Absensi
                </p>
            </div>

        </a>

    </div>


    {{-- =====================================================
         MENU NAVIGASI
    ====================================================== --}}
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">


        {{-- =================================================
             UTAMA
        ================================================== --}}
        <div class="px-3 pb-2">

            <p
                class="text-[11px]
                       font-semibold
                       uppercase
                       tracking-wider
                       text-slate-500"
            >
                Utama
            </p>

        </div>


        {{-- =================================================
             DASHBOARD
        ================================================== --}}
        <a
            href="{{ route('employee.dashboard') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.dashboard')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="layout-dashboard"
                class="w-5 h-5"
            ></i>

            <span>
                Dashboard
            </span>

        </a>


        {{-- =================================================
             KEHADIRAN
        ================================================== --}}
        <div class="pt-5 pb-2 px-3">

            <p
                class="text-[11px]
                       font-semibold
                       uppercase
                       tracking-wider
                       text-slate-500"
            >
                Kehadiran
            </p>

        </div>


        {{-- =================================================
             ABSENSI
        ================================================== --}}
        <a
            href="{{ route('employee.attendance') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.attendance')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="scan-face"
                class="w-5 h-5"
            ></i>

            <span>
                Absensi
            </span>

        </a>


        {{-- =================================================
             RIWAYAT ABSENSI
        ================================================== --}}
        <a
            href="{{ route('employee.history') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.history')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="clipboard-check"
                class="w-5 h-5"
            ></i>

            <span>
                Riwayat Absensi
            </span>

        </a>


        {{-- =================================================
             JADWAL SAYA
        ================================================== --}}
        <a
            href="{{ route('employee.schedule') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.schedule')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="calendar-days"
                class="w-5 h-5"
            ></i>

            <span>
                Jadwal Saya
            </span>

        </a>


        {{-- =================================================
             CUTI
        ================================================== --}}
        <a
            href="{{ route('employee.leave.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.leave.*')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="calendar-off"
                class="w-5 h-5"
            ></i>

            <span>
                Cuti
            </span>

        </a>


        {{-- =================================================
             PAYROLL SAYA
        ================================================== --}}
        <a
            href="{{ route('employee.payroll.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('employee.payroll.*')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >

            <i
                data-lucide="wallet-cards"
                class="w-5 h-5"
            ></i>

            <span>
                Payroll Saya
            </span>

        </a>

    </nav>

</aside>



{{-- =========================================================
     MOBILE SIDEBAR
========================================================= --}}

<div
    x-data="{ mobileSidebar: false }"
    x-cloak
    class="lg:hidden"
>


    {{-- =====================================================
         OVERLAY
    ====================================================== --}}
    <div
        x-show="mobileSidebar"
        x-transition.opacity
        @click="mobileSidebar = false"
        class="fixed inset-0 bg-black/60 z-40"
    ></div>



    {{-- =====================================================
         MOBILE DRAWER
    ====================================================== --}}
    <aside
        x-show="mobileSidebar"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 z-50 w-72
               bg-slate-950 text-white shadow-2xl
               flex flex-col"
    >


        {{-- =================================================
             MOBILE HEADER
        ================================================== --}}
        <div
            class="h-20 flex items-center justify-between
                   px-5 border-b border-slate-800"
        >

            <a
                href="{{ route('employee.dashboard') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3"
            >

                {{-- Logo --}}
                <div
                    class="w-10 h-10 rounded-xl
                           bg-blue-600
                           flex items-center justify-center
                           shadow-lg shadow-blue-600/20"
                >

                    <i
                        data-lucide="scan-face"
                        class="w-6 h-6 text-white"
                    ></i>

                </div>


                {{-- Brand --}}
                <div>

                    <h1 class="font-bold text-lg leading-tight">
                        AbsensiPro
                    </h1>

                    <p class="text-xs text-slate-400">
                        Karyawan Absensi
                    </p>

                </div>

            </a>


            {{-- Close Button --}}
            <button
                type="button"
                @click="mobileSidebar = false"
                class="w-9 h-9
                       rounded-lg
                       flex items-center justify-center
                       text-slate-400
                       hover:bg-slate-900
                       hover:text-white
                       transition"
            >

                <i
                    data-lucide="x"
                    class="w-5 h-5"
                ></i>

            </button>

        </div>



        {{-- =================================================
             MOBILE MENU
        ================================================== --}}
        <nav
            class="flex-1
                   px-4
                   py-5
                   space-y-1
                   overflow-y-auto"
        >


            {{-- =================================================
                 UTAMA
            ================================================== --}}
            <div class="px-3 pb-2">

                <p
                    class="text-[11px]
                           font-semibold
                           uppercase
                           tracking-wider
                           text-slate-500"
                >
                    Utama
                </p>

            </div>


            {{-- =================================================
                 DASHBOARD
            ================================================== --}}
            <a
                href="{{ route('employee.dashboard') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.dashboard')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="layout-dashboard"
                    class="w-5 h-5"
                ></i>

                <span>
                    Dashboard
                </span>

            </a>



            {{-- =================================================
                 KEHADIRAN
            ================================================== --}}
            <div class="pt-5 pb-2 px-3">

                <p
                    class="text-[11px]
                           font-semibold
                           uppercase
                           tracking-wider
                           text-slate-500"
                >
                    Kehadiran
                </p>

            </div>


            {{-- =================================================
                 ABSENSI
            ================================================== --}}
            <a
                href="{{ route('employee.attendance') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.attendance')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="scan-face"
                    class="w-5 h-5"
                ></i>

                <span>
                    Absensi
                </span>

            </a>


            {{-- =================================================
                 RIWAYAT ABSENSI
            ================================================== --}}
            <a
                href="{{ route('employee.history') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.history')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="clipboard-check"
                    class="w-5 h-5"
                ></i>

                <span>
                    Riwayat Absensi
                </span>

            </a>


            {{-- =================================================
                 JADWAL SAYA
            ================================================== --}}
            <a
                href="{{ route('employee.schedule') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.schedule')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="calendar-days"
                    class="w-5 h-5"
                ></i>

                <span>
                    Jadwal Saya
                </span>

            </a>


            {{-- =================================================
                 CUTI
            ================================================== --}}
            <a
                href="{{ route('employee.leave.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.leave.*')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="calendar-off"
                    class="w-5 h-5"
                ></i>

                <span>
                    Cuti
                </span>

            </a>


            {{-- =================================================
                 PAYROLL SAYA
            ================================================== --}}
            <a
                href="{{ route('employee.payroll.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('employee.payroll.*')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >

                <i
                    data-lucide="wallet-cards"
                    class="w-5 h-5"
                ></i>

                <span>
                    Payroll Saya
                </span>

            </a>

        </nav>

    </aside>

</div>
