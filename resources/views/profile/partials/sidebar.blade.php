{{-- =========================================================
     SIDEBAR ADMIN - ABSENSIPRO
========================================================= --}}

{{-- =========================================================
     DESKTOP SIDEBAR
========================================================= --}}
<aside
    class="hidden lg:flex lg:flex-col
           w-72 min-h-screen
           bg-slate-950 text-white
           border-r border-slate-800"
>

    {{-- LOGO --}}
    <div class="h-20 flex items-center px-6 border-b border-slate-800">
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3"
        >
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

            <div>
                <h1 class="font-bold text-lg leading-tight">
                    AbsensiPro
                </h1>

                <p class="text-xs text-slate-400">
                    HR & Payroll System
                </p>
            </div>
        </a>
    </div>


    {{-- =====================================================
         MENU DESKTOP
    ====================================================== --}}
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto">

        {{-- DASHBOARD --}}
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.dashboard')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

            <span>
                Dashboard
            </span>
        </a>


        {{-- =================================================
             MASTER DATA
        ================================================== --}}
        <div class="pt-5 pb-2 px-3">
            <p
                class="text-[11px]
                       font-semibold
                       uppercase
                       tracking-wider
                       text-slate-500"
            >
                Master Data
            </p>
        </div>


        {{-- KARYAWAN --}}
        <div
            x-data="{
                open: {{ request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-faces.*') ? 'true' : 'false' }}
            }"
            class="mb-1"
        >
            <button
                type="button"
                @click="open = !open"
                class="w-full
                       flex items-center justify-between
                       gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-slate-300
                       hover:bg-slate-900
                       hover:text-white
                       transition
                       cursor-pointer"
            >
                <div class="flex items-center gap-3">
                    <i data-lucide="users" class="w-5 h-5"></i>

                    <span class="text-sm">
                        Karyawan
                    </span>
                </div>

                <i
                    data-lucide="chevron-down"
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                ></i>
            </button>

            <div
                x-show="open"
                x-transition
                class="ml-8 mt-1 space-y-1"
            >
                {{-- Data Karyawan --}}
                <a
                    href="{{ route('admin.employees.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.employees.*')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="user-round" class="w-4 h-4"></i>

                    <span>
                        Data Karyawan
                    </span>
                </a>

                {{-- Wajah Karyawan --}}
                <a
                    href="{{ route('admin.employee-faces.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.employee-faces.*')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="scan-face" class="w-4 h-4"></i>

                    <span>
                        Wajah Karyawan
                    </span>
                </a>
            </div>
        </div>


        {{-- DEPARTEMEN --}}
        <a
            href="{{ route('admin.departments.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.departments.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="building-2" class="w-5 h-5"></i>

            <span>
                Departemen
            </span>
        </a>

        {{-- SHIFT --}}
        <a
            href="{{ route('admin.shifts.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.shifts.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="clock-3" class="w-5 h-5"></i>

            <span>
                Shift
            </span>
        </a>


        {{-- JADWAL KARYAWAN --}}
        <a
            href="{{ route('admin.employee-schedules.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.employee-schedules.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="calendar-days" class="w-5 h-5"></i>

            <span>
                Jadwal Karyawan
            </span>
        </a>


        {{-- LOKASI --}}
        <a
            href="{{ route('admin.locations.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.locations.*')
                       ? 'bg-blue-600 text-white'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="map-pin" class="w-5 h-5"></i>

            <span>
                Lokasi
            </span>
        </a>


        {{-- =================================================
             ABSENSI
        ================================================== --}}
        <div
            x-data="{
                open: {{ request()->routeIs('admin.attendance.*') ? 'true' : 'false' }}
            }"
            class="mb-1"
        >
            <button
                type="button"
                @click="open = !open"
                class="w-full
                       flex items-center justify-between
                       gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-slate-300
                       hover:bg-slate-900
                       hover:text-white
                       transition
                       cursor-pointer"
            >
                <div class="flex items-center gap-3">
                    <i data-lucide="calendar-check" class="w-5 h-5"></i>

                    <span class="text-sm">
                        Absensi
                    </span>
                </div>

                <i
                    data-lucide="chevron-down"
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                ></i>
            </button>

            <div
                x-show="open"
                x-transition
                class="ml-8 mt-1 space-y-1"
            >
                {{-- Monitoring Absensi --}}
                <a
                    href="{{ route('admin.attendance.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.attendance.index')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>

                    <span>
                        Monitoring Absensi
                    </span>
                </a>

                {{-- Absensi Wajah --}}
                <a
                    href="{{ route('admin.attendance.face') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.attendance.face')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="scan-face" class="w-4 h-4"></i>

                    <span>
                        Absensi Wajah
                    </span>
                </a>
            </div>
        </div>


        {{-- =================================================
             HR & PAYROLL
        ================================================== --}}
        <div class="pt-5 pb-2 px-3">
            <p
                class="text-[11px]
                       font-semibold
                       uppercase
                       tracking-wider
                       text-slate-500"
            >
                HR & Payroll
            </p>
        </div>


        {{-- CUTI --}}
        <a
            href="{{ route('admin.leave.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.leave.*')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="calendar-off" class="w-5 h-5"></i>

            <span>
                Cuti
            </span>
        </a>


        {{-- LEMBUR --}}
        <a
            href="{{ route('admin.overtime.index') }}"
            class="flex items-center gap-3
                   px-3 py-2.5
                   rounded-xl
                   text-sm
                   transition
                   {{ request()->routeIs('admin.overtime.*')
                       ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                       : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
        >
            <i data-lucide="timer" class="w-5 h-5"></i>

            <span>
                Lembur
            </span>
        </a>


        {{-- PAYROLL --}}
        <div
            x-data="{
                open: {{ request()->routeIs('admin.employee-salaries.*')
                    || request()->routeIs('admin.overtime-rules.*')
                    || request()->routeIs('admin.payroll.*')
                    ? 'true'
                    : 'false' }}
            }"
            class="mb-1"
        >
            <button
                type="button"
                @click="open = !open"
                class="w-full
                       flex items-center justify-between
                       gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-slate-300
                       hover:bg-slate-900
                       hover:text-white
                       transition
                       cursor-pointer"
            >
                <div class="flex items-center gap-3">
                    <i data-lucide="wallet-cards" class="w-5 h-5"></i>

                    <span class="text-sm">
                        Payroll
                    </span>
                </div>

                <i
                    data-lucide="chevron-down"
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                ></i>
            </button>

            <div
                x-show="open"
                x-transition
                class="ml-8 mt-1 space-y-1"
            >
                {{-- Gaji Karyawan --}}
                <a
                    href="{{ route('admin.employee-salaries.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.employee-salaries.*')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>

                    <span>
                        Gaji Karyawan
                    </span>
                </a>

                {{-- Aturan Lembur --}}
                <a
                    href="{{ route('admin.overtime-rules.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.overtime-rules.*')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="settings-2" class="w-4 h-4"></i>

                    <span>
                        Aturan Lembur
                    </span>
                </a>

                {{-- Perhitungan Gaji --}}
                <a
                    href="{{ route('admin.payroll.index') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.payroll.*')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="calculator" class="w-4 h-4"></i>

                    <span>
                        Perhitungan Gaji
                    </span>
                </a>
            </div>
        </div>


        {{-- =================================================
             LAPORAN
        ================================================== --}}
        <div
            x-data="{
                open: {{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}
            }"
            class="mb-1"
        >
            <button
                type="button"
                @click="open = !open"
                class="w-full
                       flex items-center justify-between
                       gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('admin.reports.*')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <div class="flex items-center gap-3">
                    <i data-lucide="file-chart-column" class="w-5 h-5"></i>

                    <span>
                        Laporan
                    </span>
                </div>

                <i
                    data-lucide="chevron-down"
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                ></i>
            </button>

            <div
                x-show="open"
                x-transition
                class="ml-8 mt-1 space-y-1"
            >
                {{-- Laporan Absensi --}}
                <a
                    href="{{ route('admin.reports.attendance') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.attendance')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>

                    <span>
                        Laporan Absensi
                    </span>
                </a>

                {{-- Keterlambatan --}}
                <a
                    href="{{ route('admin.reports.lateness') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.lateness')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="clock-alert" class="w-4 h-4"></i>

                    <span>
                        Keterlambatan
                    </span>
                </a>

                {{-- Laporan Lembur --}}
                <a
                    href="{{ route('admin.reports.overtime') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.overtime')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="timer-reset" class="w-4 h-4"></i>

                    <span>
                        Laporan Lembur
                    </span>
                </a>

                {{-- Laporan Payroll --}}
                <a
                    href="{{ route('admin.reports.payroll') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.payroll')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="wallet-cards" class="w-4 h-4"></i>

                    <span>
                        Laporan Payroll
                    </span>
                </a>

                {{-- Rekap Kehadiran --}}
                <a
                    href="{{ route('admin.reports.attendance.recap') }}"
                    class="flex items-center gap-3
                           px-3 py-2
                           rounded-lg
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.attendance.recap')
                               ? 'bg-blue-600 text-white'
                               : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                >
                    <i data-lucide="chart-no-axes-column" class="w-4 h-4"></i>

                    <span>
                        Rekap Kehadiran
                    </span>
                </a>
            </div>
        </div>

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

    {{-- OVERLAY --}}
    <div
        x-show="mobileSidebar"
        x-transition.opacity
        @click="mobileSidebar = false"
        class="fixed inset-0 bg-black/60 z-40"
    ></div>


    {{-- MOBILE DRAWER --}}
    <aside
        x-show="mobileSidebar"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed
               inset-y-0 left-0
               z-50
               w-72
               bg-slate-950
               text-white
               shadow-2xl
               flex flex-col"
    >

        {{-- MOBILE HEADER --}}
        <div
            class="h-20
                   flex items-center justify-between
                   px-5
                   border-b border-slate-800"
        >
            <a
                href="{{ route('admin.dashboard') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3"
            >
                <div
                    class="w-10 h-10
                           rounded-xl
                           bg-blue-600
                           flex items-center justify-center"
                >
                    <i
                        data-lucide="scan-face"
                        class="w-6 h-6"
                    ></i>
                </div>

                <div>
                    <h1 class="font-bold text-lg">
                        AbsensiPro
                    </h1>

                    <p class="text-xs text-slate-400">
                        HR & Payroll System
                    </p>
                </div>
            </a>

            {{-- CLOSE --}}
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
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>


        {{-- MOBILE MENU --}}
        <nav
            class="flex-1
                   px-4 py-5
                   space-y-1
                   overflow-y-auto"
        >

            {{-- DASHBOARD --}}
            <a
                href="{{ route('admin.dashboard') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('admin.dashboard')
                           ? 'bg-blue-600 text-white'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

                <span>
                    Dashboard
                </span>
            </a>


            {{-- MASTER DATA --}}
            <div class="pt-5 pb-2 px-3">
                <p
                    class="text-[11px]
                           font-semibold
                           uppercase
                           tracking-wider
                           text-slate-500"
                >
                    Master Data
                </p>
            </div>


            {{-- KARYAWAN --}}
            <div
                x-data="{
                    open: {{ request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-faces.*') ? 'true' : 'false' }}
                }"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="w-full
                           flex items-center justify-between
                           gap-3
                           px-3 py-2.5
                           rounded-xl
                           text-slate-300
                           hover:bg-slate-900
                           hover:text-white"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="users" class="w-5 h-5"></i>

                        <span class="text-sm">
                            Karyawan
                        </span>
                    </div>

                    <i
                        data-lucide="chevron-down"
                        class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': open }"
                    ></i>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="ml-8 mt-1 space-y-1"
                >
                    {{-- Data Karyawan --}}
                    <a
                        href="{{ route('admin.employees.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               {{ request()->routeIs('admin.employees.*')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="user-round" class="w-4 h-4"></i>

                        <span>
                            Data Karyawan
                        </span>
                    </a>

                    {{-- Wajah Karyawan --}}
                    <a
                        href="{{ route('admin.employee-faces.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               {{ request()->routeIs('admin.employee-faces.*')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="scan-face" class="w-4 h-4"></i>

                        <span>
                            Wajah Karyawan
                        </span>
                    </a>
                </div>
            </div>


            {{-- DEPARTEMEN --}}
            <a
                href="{{ route('admin.departments.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       {{ request()->routeIs('admin.departments.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="building-2" class="w-5 h-5"></i>

                <span>
                    Departemen
                </span>
            </a>

            {{-- SHIFT --}}
            <a
                href="{{ route('admin.shifts.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       {{ request()->routeIs('admin.shifts.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="clock-3" class="w-5 h-5"></i>

                <span>
                    Shift
                </span>
            </a>


            {{-- JADWAL KARYAWAN --}}
            <a
                href="{{ route('admin.employee-schedules.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       {{ request()->routeIs('admin.employee-schedules.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="calendar-days" class="w-5 h-5"></i>

                <span>
                    Jadwal Karyawan
                </span>
            </a>


            {{-- LOKASI --}}
            <a
                href="{{ route('admin.locations.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       {{ request()->routeIs('admin.locations.*')
                           ? 'bg-blue-600 text-white'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="map-pin" class="w-5 h-5"></i>

                <span>
                    Lokasi
                </span>
            </a>


            {{-- ABSENSI --}}
            <div
                x-data="{
                    open: {{ request()->routeIs('admin.attendance.*') ? 'true' : 'false' }}
                }"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="w-full
                           flex items-center justify-between
                           gap-3
                           px-3 py-2.5
                           rounded-xl
                           text-slate-300
                           hover:bg-slate-900
                           hover:text-white"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="calendar-check" class="w-5 h-5"></i>

                        <span class="text-sm">
                            Absensi
                        </span>
                    </div>

                    <i
                        data-lucide="chevron-down"
                        class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': open }"
                    ></i>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="ml-8 mt-1 space-y-1"
                >
                    {{-- Monitoring --}}
                    <a
                        href="{{ route('admin.attendance.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               {{ request()->routeIs('admin.attendance.index')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="clipboard-check" class="w-4 h-4"></i>

                        <span>
                            Monitoring Absensi
                        </span>
                    </a>

                    {{-- Absensi Wajah --}}
                    <a
                        href="{{ route('admin.attendance.face') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               {{ request()->routeIs('admin.attendance.face')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="scan-face" class="w-4 h-4"></i>

                        <span>
                            Absensi Wajah
                        </span>
                    </a>
                </div>
            </div>


            {{-- HR & PAYROLL --}}
            <div class="pt-5 pb-2 px-3">
                <p
                    class="text-[11px]
                           font-semibold
                           uppercase
                           tracking-wider
                           text-slate-500"
                >
                    HR & Payroll
                </p>
            </div>


            {{-- CUTI --}}
            <a
                href="{{ route('admin.leave.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('admin.leave.*')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="calendar-off" class="w-5 h-5"></i>

                <span>
                    Cuti
                </span>
            </a>


            {{-- LEMBUR --}}
            <a
                href="{{ route('admin.overtime.index') }}"
                @click="mobileSidebar = false"
                class="flex items-center gap-3
                       px-3 py-2.5
                       rounded-xl
                       text-sm
                       transition
                       {{ request()->routeIs('admin.overtime.*')
                           ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                           : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
            >
                <i data-lucide="timer" class="w-5 h-5"></i>

                <span>
                    Lembur
                </span>
            </a>


            {{-- PAYROLL --}}
            <div
                x-data="{
                    open: {{ request()->routeIs('admin.employee-salaries.*')
                        || request()->routeIs('admin.overtime-rules.*')
                        || request()->routeIs('admin.payroll.*')
                        ? 'true'
                        : 'false' }}
                }"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="w-full
                           flex items-center justify-between
                           gap-3
                           px-3 py-2.5
                           rounded-xl
                           text-slate-300
                           hover:bg-slate-900
                           hover:text-white
                           transition"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="wallet-cards" class="w-5 h-5"></i>

                        <span class="text-sm">
                            Payroll
                        </span>
                    </div>

                    <i
                        data-lucide="chevron-down"
                        class="w-4 h-4 transition-transform duration-200"
                        :class="{ 'rotate-180': open }"
                    ></i>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="ml-8 mt-1 space-y-1"
                >
                    {{-- Gaji Karyawan --}}
                    <a
                        href="{{ route('admin.employee-salaries.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.employee-salaries.*')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="badge-dollar-sign" class="w-4 h-4"></i>

                        <span>
                            Gaji Karyawan
                        </span>
                    </a>

                    {{-- Aturan Lembur --}}
                    <a
                        href="{{ route('admin.overtime-rules.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.overtime-rules.*')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="settings-2" class="w-4 h-4"></i>

                        <span>
                            Aturan Lembur
                        </span>
                    </a>

                    {{-- Perhitungan Gaji --}}
                    <a
                        href="{{ route('admin.payroll.index') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.payroll.*')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="calculator" class="w-4 h-4"></i>

                        <span>
                            Perhitungan Gaji
                        </span>
                    </a>
                </div>
            </div>


            {{-- LAPORAN --}}
            <div
                x-data="{
                    open: {{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}
                }"
            >
                <button
                    type="button"
                    @click="open = !open"
                    class="w-full
                           flex items-center justify-between
                           gap-3
                           px-3 py-2.5
                           rounded-xl
                           text-sm
                           transition
                           {{ request()->routeIs('admin.reports.*')
                               ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                               : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}"
                >
                    <div class="flex items-center gap-3">
                        <i data-lucide="file-chart-column" class="w-5 h-5"></i>

                        <span>
                            Laporan
                        </span>
                    </div>

                    <i
                        data-lucide="chevron-down"
                        class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': open }"
                    ></i>
                </button>

                <div
                    x-show="open"
                    x-transition
                    class="ml-8 mt-1 space-y-1"
                >
                    {{-- Laporan Absensi --}}
                    <a
                        href="{{ route('admin.reports.attendance') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.reports.attendance')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>

                        <span>
                            Laporan Absensi
                        </span>
                    </a>

                    {{-- Keterlambatan --}}
                    <a
                        href="{{ route('admin.reports.lateness') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.reports.lateness')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="clock-alert" class="w-4 h-4"></i>

                        <span>
                            Keterlambatan
                        </span>
                    </a>

                    {{-- Laporan Lembur --}}
                    <a
                        href="{{ route('admin.reports.overtime') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.reports.overtime')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="timer-reset" class="w-4 h-4"></i>

                        <span>
                            Laporan Lembur
                        </span>
                    </a>

                    {{-- Laporan Payroll --}}
                    <a
                        href="{{ route('admin.reports.payroll') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.reports.payroll')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="wallet-cards" class="w-4 h-4"></i>

                        <span>
                            Laporan Payroll
                        </span>
                    </a>

                    {{-- Rekap Kehadiran --}}
                    <a
                        href="{{ route('admin.reports.attendance.recap') }}"
                        @click="mobileSidebar = false"
                        class="flex items-center gap-3
                               px-3 py-2
                               rounded-lg
                               text-sm
                               transition
                               {{ request()->routeIs('admin.reports.attendance.recap')
                                   ? 'bg-blue-600 text-white'
                                   : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}"
                    >
                        <i data-lucide="chart-no-axes-column" class="w-4 h-4"></i>

                        <span>
                            Rekap Kehadiran
                        </span>
                    </a>
                </div>
            </div>

        </nav>

    </aside>

</div>
