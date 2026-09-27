@extends('layouts.admin')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | TANGGAL DASHBOARD
    |--------------------------------------------------------------------------
    */

    $dashboardDate =
        $selectedDate ?? now()->startOfDay();

    $dashboardToday =
        $today ?? now()->startOfDay();


    /*
    |--------------------------------------------------------------------------
    | STATUS HARI
    |--------------------------------------------------------------------------
    */

    $isDashboardToday =
        $dashboardDate->isSameDay(
            $dashboardToday
        );


    /*
    |--------------------------------------------------------------------------
    | LABEL TANGGAL
    |--------------------------------------------------------------------------
    */

    $dashboardDateLabel =
        $dashboardDate->translatedFormat(
            'l, d F Y'
        );


    /*
    |--------------------------------------------------------------------------
    | DATA DEFAULT
    |--------------------------------------------------------------------------
    */

    $totalEmployees =
        $totalEmployees ?? 0;

    $activeEmployees =
        $activeEmployees ?? 0;

    $totalPresentToday =
        $totalPresentToday ?? 0;

    $lateToday =
        $lateToday ?? 0;

    $totalWorkToday =
        $totalWorkToday ?? 0;

    $attendancePercentage =
        $attendancePercentage ?? 0;

    $belumAbsenToday =
        $belumAbsenToday ?? 0;

    $izinToday =
        $izinToday ?? 0;

    $sakitToday =
        $sakitToday ?? 0;

    $pendingRequestCount =
        $pendingRequestCount ?? 0;


    /*
    |--------------------------------------------------------------------------
    | COLLECTION DEFAULT
    |--------------------------------------------------------------------------
    */

    $employees =
        $employees ?? collect();

    $shiftSummary =
        $shiftSummary ?? collect();

    $todayAttendances =
        $todayAttendances ?? collect();

    $lateAttendances =
        $lateAttendances ?? collect();

    $pendingRequests =
        $pendingRequests ?? collect();

    $recentEmployees =
        $recentEmployees ?? collect();


    /*
    |--------------------------------------------------------------------------
    | CALENDAR
    |--------------------------------------------------------------------------
    */

    $calendarMonth =
        $calendarMonth
        ??
        $dashboardDate
            ->copy()
            ->startOfMonth();

    $previousMonth =
        $previousMonth
        ??
        $calendarMonth
            ->copy()
            ->subMonth()
            ->startOfMonth();

    $nextMonth =
        $nextMonth
        ??
        $calendarMonth
            ->copy()
            ->addMonth()
            ->startOfMonth();

    $calendarDays =
        $calendarDays ?? collect();

    $calendarAttendanceCounts =
        $calendarAttendanceCounts ?? collect();

    $calendarWorkCounts =
        $calendarWorkCounts ?? collect();

@endphp


{{-- ========================================================= --}}
{{-- PAGE --}}
{{-- ========================================================= --}}

<div
    class="space-y-6"
    x-data="dashboardPage()"
>


    {{-- ===================================================== --}}
    {{-- HEADER --}}
    {{-- ===================================================== --}}

    <div
        class="
            flex flex-col gap-4
            lg:flex-row
            lg:items-center
            lg:justify-between
        "
    >

        {{-- LEFT --}}

        <div>

            <h2
                class="
                    text-2xl
                    font-bold
                    text-slate-900
                "
            >

                Selamat datang,
                {{ auth()->user()->name }}
                👋

            </h2>


            <p
                class="
                    mt-1
                    text-sm
                    text-slate-500
                "
            >

                Control center absensi dan operasional perusahaan.

            </p>

        </div>


        {{-- ================================================= --}}
        {{-- DATE SELECTOR --}}
        {{-- ================================================= --}}

        <div
            class="relative"
            x-data="{ openCalendar: false }"
        >

            <button
                type="button"
                @click="openCalendar = !openCalendar"
                class="
                    flex
                    w-full
                    items-center
                    gap-3
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-4
                    py-3
                    text-left
                    shadow-sm
                    transition
                    hover:border-blue-300
                    hover:shadow-md
                    sm:w-auto
                "
            >

                <div
                    class="
                        flex
                        h-11
                        w-11
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-blue-50
                    "
                >

                    <i
                        data-lucide="calendar-days"
                        class="h-5 w-5 text-blue-600"
                    ></i>

                </div>


                <div class="min-w-0">

                    <p
                        class="
                            text-xs
                            font-medium
                            text-slate-400
                        "
                    >
                        Tanggal Dashboard
                    </p>


                    <p
                        class="
                            truncate
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        {{ $dashboardDateLabel }}

                    </p>

                </div>


                <i
                    data-lucide="chevron-down"
                    class="
                        ml-2
                        h-4
                        w-4
                        flex-shrink-0
                        text-slate-400
                        transition
                    "
                    :class="{
                        'rotate-180': openCalendar
                    }"
                ></i>

            </button>


            {{-- ================================================= --}}
            {{-- CALENDAR POPUP --}}
            {{-- ================================================= --}}

            <div
                x-cloak
                x-show="openCalendar"
                x-transition
                @click.outside="openCalendar = false"
                class="
                    absolute
                    right-0
                    top-full
                    z-50
                    mt-3
                    w-[350px]
                    max-w-[calc(100vw-24px)]
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    p-4
                    shadow-2xl
                "
            >

                {{-- CALENDAR HEADER --}}

                <div
                    class="
                        mb-4
                        flex
                        items-center
                        justify-between
                    "
                >

                    {{-- PREVIOUS --}}

                    <a
                        href="{{ route('admin.dashboard', [
                            'date' => $previousMonth->toDateString(),
                            'month' => $previousMonth->format('Y-m')
                        ]) }}"
                        class="
                            flex
                            h-9
                            w-9
                            items-center
                            justify-center
                            rounded-lg
                            border
                            border-slate-200
                            text-slate-600
                            transition
                            hover:bg-slate-50
                        "
                    >

                        <i
                            data-lucide="chevron-left"
                            class="h-4 w-4"
                        ></i>

                    </a>


                    {{-- MONTH --}}

                    <div class="text-center">

                        <p
                            class="
                                text-sm
                                font-bold
                                text-slate-800
                            "
                        >

                            {{ $calendarMonth->translatedFormat('F Y') }}

                        </p>


                        <p
                            class="
                                mt-0.5
                                text-[10px]
                                text-slate-400
                            "
                        >

                            Klik tanggal untuk melihat absensi

                        </p>

                    </div>


                    {{-- NEXT --}}

                    @if(
                        $nextMonth->lessThanOrEqualTo(
                            $dashboardToday
                                ->copy()
                                ->startOfMonth()
                        )
                    )

                        <a
                            href="{{ route('admin.dashboard', [
                                'date' => $nextMonth->toDateString(),
                                'month' => $nextMonth->format('Y-m')
                            ]) }}"
                            class="
                                flex
                                h-9
                                w-9
                                items-center
                                justify-center
                                rounded-lg
                                border
                                border-slate-200
                                text-slate-600
                                transition
                                hover:bg-slate-50
                            "
                        >

                            <i
                                data-lucide="chevron-right"
                                class="h-4 w-4"
                            ></i>

                        </a>

                    @else

                        <div class="h-9 w-9"></div>

                    @endif

                </div>


                {{-- WEEK DAY --}}

                <div
                    class="
                        mb-2
                        grid
                        grid-cols-7
                    "
                >

                    @foreach([
                        'MIN',
                        'SEN',
                        'SEL',
                        'RAB',
                        'KAM',
                        'JUM',
                        'SAB'
                    ] as $dayName)

                        <div
                            class="
                                py-2
                                text-center
                                text-[10px]
                                font-bold
                                text-slate-400
                            "
                        >

                            {{ $dayName }}

                        </div>

                    @endforeach

                </div>


                {{-- ================================================= --}}
                {{-- CALENDAR DAYS --}}
                {{-- ================================================= --}}

                <div
                    class="
                        grid
                        grid-cols-7
                        gap-1
                    "
                >

                    @foreach($calendarDays as $day)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | PENTING
                            |--------------------------------------------------------------------------
                            | Pastikan $day adalah Carbon.
                            | Controller baru selalu mengirim Carbon object.
                            */

                            if ($day instanceof \Carbon\CarbonInterface) {

                                $carbonDay =
                                    $day->copy();

                            } elseif (is_string($day)) {

                                $carbonDay =
                                    \Carbon\Carbon::parse($day);

                            } elseif (is_array($day)) {

                                /*
                                | Fallback jika data lama masih array.
                                */

                                $rawDate =
                                    $day['date']
                                    ??
                                    $day['day']
                                    ??
                                    $day['value']
                                    ??
                                    null;

                                $carbonDay =
                                    $rawDate
                                        ? \Carbon\Carbon::parse($rawDate)
                                        : null;

                            } else {

                                $carbonDay = null;

                            }


                            if (!$carbonDay) {
                                continue;
                            }


                            $dateKey =
                                $carbonDay->toDateString();


                            $isCurrentMonth =
                                $carbonDay->month ===
                                    $calendarMonth->month
                                &&
                                $carbonDay->year ===
                                    $calendarMonth->year;


                            $isSelected =
                                $carbonDay->isSameDay(
                                    $dashboardDate
                                );


                            $isToday =
                                $carbonDay->isSameDay(
                                    $dashboardToday
                                );


                            $isFuture =
                                $carbonDay->greaterThan(
                                    $dashboardToday
                                );


                            $attendanceCount =
                                $calendarAttendanceCounts[$dateKey]
                                ?? 0;


                            $workCount =
                                $calendarWorkCounts[$dateKey]
                                ?? 0;

                        @endphp


                        {{-- FUTURE --}}

                        @if($isFuture)

                            <div
                                class="
                                    relative
                                    flex
                                    h-11
                                    items-center
                                    justify-center
                                    rounded-lg
                                    text-xs
                                    text-slate-300
                                "
                            >

                                {{ $carbonDay->day }}

                            </div>


                        {{-- AVAILABLE --}}

                        @else

                            <a
                                href="{{ route('admin.dashboard', [
                                    'date' => $dateKey,
                                    'month' => $calendarMonth->format('Y-m')
                                ]) }}"
                                class="
                                    group
                                    relative
                                    flex
                                    h-11
                                    flex-col
                                    items-center
                                    justify-center
                                    rounded-lg
                                    text-xs
                                    font-medium
                                    transition

                                    {{ $isSelected
                                        ? 'bg-blue-600 text-white shadow-sm'
                                        : (
                                            $isCurrentMonth
                                                ? 'text-slate-700 hover:bg-blue-50'
                                                : 'text-slate-300 hover:bg-slate-50'
                                        )
                                    }}
                                "
                                @click="openCalendar = false"
                            >

                                {{-- DAY --}}

                                <span
                                    class="
                                        leading-none
                                    "
                                >

                                    {{ $carbonDay->day }}

                                </span>


                                {{-- ATTENDANCE COUNT --}}

                                @if($attendanceCount > 0)

                                    <span
                                        class="
                                            mt-1
                                            text-[8px]
                                            font-bold

                                            {{ $isSelected
                                                ? 'text-blue-100'
                                                : 'text-emerald-600'
                                            }}
                                        "
                                    >

                                        {{ $attendanceCount }}

                                    </span>

                                @endif


                                {{-- TODAY DOT --}}

                                @if($isToday && !$isSelected)

                                    <span
                                        class="
                                            absolute
                                            right-1
                                            top-1
                                            h-1.5
                                            w-1.5
                                            rounded-full
                                            bg-blue-600
                                        "
                                    ></span>

                                @endif

                            </a>

                        @endif

                    @endforeach

                </div>


                {{-- LEGEND --}}

                <div
                    class="
                        mt-4
                        flex
                        items-center
                        justify-between
                        border-t
                        border-slate-100
                        pt-3
                    "
                >

                    <div
                        class="
                            flex
                            items-center
                            gap-2
                        "
                    >

                        <span
                            class="
                                h-2
                                w-2
                                rounded-full
                                bg-emerald-500
                            "
                        ></span>

                        <span
                            class="
                                text-[11px]
                                text-slate-400
                            "
                        >

                            Jumlah absensi

                        </span>

                    </div>


                    <a
                        href="{{ route('admin.dashboard', [
                            'date' => $dashboardToday->toDateString(),
                            'month' => $dashboardToday->format('Y-m')
                        ]) }}"
                        @click="openCalendar = false"
                        class="
                            rounded-lg
                            bg-blue-50
                            px-3
                            py-1.5
                            text-[11px]
                            font-semibold
                            text-blue-600
                            transition
                            hover:bg-blue-100
                        "
                    >

                        Hari ini

                    </a>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- SELECTED DATE NOTICE --}}
    {{-- ========================================================= --}}

    @if(!$isDashboardToday)

        <div
            class="
                flex
                items-center
                gap-3
                rounded-2xl
                border
                border-blue-100
                bg-blue-50
                px-4
                py-3
            "
        >

            <div
                class="
                    flex
                    h-10
                    w-10
                    flex-shrink-0
                    items-center
                    justify-center
                    rounded-xl
                    bg-white
                "
            >

                <i
                    data-lucide="calendar-check"
                    class="h-5 w-5 text-blue-600"
                ></i>

            </div>


            <div class="min-w-0">

                <p
                    class="
                        text-sm
                        font-semibold
                        text-blue-800
                    "
                >

                    Melihat data tanggal
                    {{ $dashboardDateLabel }}

                </p>


                <p
                    class="
                        mt-0.5
                        text-xs
                        text-blue-600
                    "
                >

                    Dashboard sedang menampilkan data tanggal yang dipilih.

                </p>

            </div>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- STATISTICS --}}
    {{-- ========================================================= --}}

    <div
        class="
            grid
            grid-cols-1
            gap-5
            sm:grid-cols-2
            xl:grid-cols-4
        "
    >

        {{-- TOTAL KARYAWAN --}}

        <a
            href="{{ route('admin.employees.index') }}"
            class="
                group
                rounded-2xl
                border
                border-slate-200
                bg-white
                p-5
                shadow-sm
                transition
                hover:-translate-y-0.5
                hover:border-blue-200
                hover:shadow-md
            "
        >

            <div
                class="
                    flex
                    items-start
                    justify-between
                "
            >

                <div>

                    <p
                        class="
                            text-sm
                            font-medium
                            text-slate-500
                        "
                    >
                        Total Karyawan
                    </p>


                    <p
                        class="
                            mt-2
                            text-3xl
                            font-bold
                            text-slate-900
                        "
                    >

                        {{ $totalEmployees }}

                    </p>


                    <p
                        class="
                            mt-2
                            text-xs
                            text-slate-400
                        "
                    >

                        {{ $activeEmployees }}
                        karyawan aktif

                    </p>

                </div>


                <div
                    class="
                        flex
                        h-12
                        w-12
                        items-center
                        justify-center
                        rounded-xl
                        bg-blue-50
                        text-blue-600
                    "
                >

                    <i
                        data-lucide="users"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>


            <p
                class="
                    mt-4
                    text-xs
                    font-semibold
                    text-blue-600
                "
            >

                Kelola data karyawan →

            </p>

        </a>


        {{-- HADIR --}}

        <div
            class="
                rounded-2xl
                border
                border-slate-200
                bg-white
                p-5
                shadow-sm
            "
        >

            <div
                class="
                    flex
                    items-start
                    justify-between
                "
            >

                <div>

                    <p
                        class="
                            text-sm
                            font-medium
                            text-slate-500
                        "
                    >

                        @if($isDashboardToday)

                            Hadir Hari Ini

                        @else

                            Hadir

                        @endif

                    </p>


                    <p
                        class="
                            mt-2
                            text-3xl
                            font-bold
                            text-slate-900
                        "
                    >

                        {{ $totalPresentToday }}

                    </p>


                    <p
                        class="
                            mt-2
                            text-xs
                            text-slate-400
                        "
                    >

                        dari
                        {{ $totalWorkToday }}
                        karyawan terjadwal

                    </p>

                </div>


                <div
                    class="
                        flex
                        h-12
                        w-12
                        items-center
                        justify-center
                        rounded-xl
                        bg-emerald-50
                        text-emerald-600
                    "
                >

                    <i
                        data-lucide="user-check"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>


            {{-- PROGRESS --}}

            <div class="mt-4">

                <div
                    class="
                        mb-1.5
                        flex
                        items-center
                        justify-between
                    "
                >

                    <span
                        class="
                            text-xs
                            text-slate-400
                        "
                    >
                        Kehadiran
                    </span>


                    <span
                        class="
                            text-xs
                            font-bold
                            text-emerald-600
                        "
                    >

                        {{ $attendancePercentage }}%

                    </span>

                </div>


                <div
                    class="
                        h-2
                        overflow-hidden
                        rounded-full
                        bg-slate-100
                    "
                >

                    <div
                        class="
                            h-full
                            rounded-full
                            bg-emerald-500
                            transition-all
                            duration-500
                        "
                        style="
                            width:
                            {{ min(
                                100,
                                max(
                                    0,
                                    $attendancePercentage
                                )
                            ) }}%
                        "
                    ></div>

                </div>

            </div>

        </div>


        {{-- TERLAMBAT --}}

        <div
            class="
                rounded-2xl
                border
                border-slate-200
                bg-white
                p-5
                shadow-sm
            "
        >

            <div
                class="
                    flex
                    items-start
                    justify-between
                "
            >

                <div>

                    <p
                        class="
                            text-sm
                            font-medium
                            text-slate-500
                        "
                    >
                        Terlambat
                    </p>


                    <p
                        class="
                            mt-2
                            text-3xl
                            font-bold
                            text-slate-900
                        "
                    >

                        {{ $lateToday }}

                    </p>


                    <p
                        class="
                            mt-2
                            text-xs
                            text-slate-400
                        "
                    >

                        karyawan terlambat

                    </p>

                </div>


                <div
                    class="
                        flex
                        h-12
                        w-12
                        items-center
                        justify-center
                        rounded-xl
                        bg-amber-50
                        text-amber-600
                    "
                >

                    <i
                        data-lucide="clock-alert"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>


            <p
                class="
                    mt-4
                    text-xs
                    font-semibold
                    text-amber-600
                "
            >

                @if($lateToday > 0)

                    Perlu diperhatikan

                @else

                    Tidak ada keterlambatan

                @endif

            </p>

        </div>


        {{-- PENGAJUAN --}}

        <div
            class="
                rounded-2xl
                border
                border-slate-200
                bg-white
                p-5
                shadow-sm
            "
        >

            <div
                class="
                    flex
                    items-start
                    justify-between
                "
            >

                <div>

                    <p
                        class="
                            text-sm
                            font-medium
                            text-slate-500
                        "
                    >
                        Pengajuan
                    </p>


                    <p
                        class="
                            mt-2
                            text-3xl
                            font-bold
                            text-slate-900
                        "
                    >

                        {{ $pendingRequestCount }}

                    </p>


                    <p
                        class="
                            mt-2
                            text-xs
                            text-slate-400
                        "
                    >
                        Menunggu diproses
                    </p>

                </div>


                <div
                    class="
                        flex
                        h-12
                        w-12
                        items-center
                        justify-center
                        rounded-xl
                        bg-purple-50
                        text-purple-600
                    "
                >

                    <i
                        data-lucide="file-text"
                        class="h-6 w-6"
                    ></i>

                </div>

            </div>


            <p
                class="
                    mt-4
                    text-xs
                    font-semibold
                    text-purple-600
                "
            >

                @if($pendingRequestCount > 0)

                    Ada pengajuan baru

                @else

                    Tidak ada pengajuan

                @endif

            </p>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- KEHADIRAN --}}
    {{-- ===================================================== --}}

    <div
        class="
            xl:col-span-2
            rounded-2xl
            border
            border-slate-200
            bg-white
            shadow-sm
        "
    >

        {{-- HEADER --}}

        <div
            class="
                flex
                flex-col
                gap-3
                border-b
                border-slate-100
                p-6
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            <div>

                <h3
                    class="
                        font-semibold
                        text-slate-900
                    "
                >

                    @if($isDashboardToday)

                        Kehadiran Hari Ini

                    @else

                        Kehadiran
                        {{ $dashboardDate->translatedFormat('d F Y') }}

                    @endif

                </h3>


                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-500
                    "
                >

                    Ringkasan Office, Shift 1,
                    Shift 2, dan Shift 3.

                </p>

            </div>


            <div
                class="
                    flex
                    flex-wrap
                    items-center
                    gap-2
                "
            >

                <span
                    class="
                        inline-flex
                        items-center
                        gap-1.5
                        rounded-full
                        bg-emerald-50
                        px-3
                        py-1.5
                        text-xs
                        font-semibold
                        text-emerald-700
                    "
                >

                    <span
                        class="
                            h-1.5
                            w-1.5
                            rounded-full
                            bg-emerald-500
                        "
                    ></span>

                    {{ $totalPresentToday }}
                    Hadir

                </span>


                <span
                    class="
                        inline-flex
                        items-center
                        gap-1.5
                        rounded-full
                        bg-amber-50
                        px-3
                        py-1.5
                        text-xs
                        font-semibold
                        text-amber-700
                    "
                >

                    <span
                        class="
                            h-1.5
                            w-1.5
                            rounded-full
                            bg-amber-500
                        "
                    ></span>

                    {{ $lateToday }}
                    Terlambat

                </span>

            </div>

        </div>


        {{-- SHIFT CARDS --}}

        <div class="p-6">

            <div
                class="
                    grid
                    grid-cols-1
                    gap-4
                    md:grid-cols-2
                "
            >

                @foreach($shiftSummary as $shift)

                    @php

                        $shiftLabel =
                            $shift->label ?? '-';

                        $shiftTotal =
                            $shift->total ?? 0;

                        $shiftPresent =
                            $shift->present ?? 0;

                        $shiftLate =
                            $shift->late ?? 0;

                        $shiftPercentage =
                            $shift->percentage ?? 0;

                        $isOffice =
                            strtolower(
                                $shiftLabel
                            ) === 'office';

                    @endphp


                    <div
                        class="
                            rounded-2xl
                            border
                            border-slate-200
                            bg-slate-50/60
                            p-5
                        "
                    >

                        <div
                            class="
                                flex
                                items-start
                                justify-between
                                gap-4
                            "
                        >

                            <div
                                class="
                                    flex
                                    items-center
                                    gap-3
                                "
                            >

                                <div
                                    class="
                                        flex
                                        h-11
                                        w-11
                                        items-center
                                        justify-center
                                        rounded-xl

                                        {{
                                            $isOffice
                                                ? 'bg-purple-50 text-purple-600'
                                                : 'bg-blue-50 text-blue-600'
                                        }}
                                    "
                                >

                                    <i
                                        data-lucide="{{
                                            $isOffice
                                                ? 'briefcase-business'
                                                : 'clock-3'
                                        }}"
                                        class="h-5 w-5"
                                    ></i>

                                </div>


                                <div>

                                    <p
                                        class="
                                            text-sm
                                            font-bold
                                            text-slate-800
                                        "
                                    >

                                        {{ $shiftLabel }}

                                    </p>


                                    <p
                                        class="
                                            mt-0.5
                                            text-xs
                                            text-slate-400
                                        "
                                    >

                                        {{ $shiftTotal }}
                                        karyawan terjadwal

                                    </p>

                                </div>

                            </div>


                            <div class="text-right">

                                <p
                                    class="
                                        text-lg
                                        font-bold
                                        text-slate-900
                                    "
                                >

                                    {{ $shiftPresent }}
                                    /
                                    {{ $shiftTotal }}

                                </p>


                                <p
                                    class="
                                        text-xs
                                        font-semibold

                                        {{
                                            $shiftPercentage >= 80
                                                ? 'text-emerald-600'
                                                : (
                                                    $shiftPercentage > 0
                                                        ? 'text-amber-600'
                                                        : 'text-slate-400'
                                                )
                                        }}
                                    "
                                >

                                    {{ $shiftPercentage }}%

                                </p>

                            </div>

                        </div>


                        {{-- PROGRESS --}}

                        <div
                            class="
                                mt-4
                                h-2
                                overflow-hidden
                                rounded-full
                                bg-slate-200
                            "
                        >

                            <div
                                class="
                                    h-full
                                    rounded-full
                                    transition-all
                                    duration-500

                                    {{
                                        $shiftPercentage >= 80
                                            ? 'bg-emerald-500'
                                            : (
                                                $shiftPercentage > 0
                                                    ? 'bg-amber-500'
                                                    : 'bg-slate-300'
                                            )
                                    }}
                                "
                                style="
                                    width:
                                    {{ min(
                                        100,
                                        max(
                                            0,
                                            $shiftPercentage
                                        )
                                    ) }}%
                                "
                            ></div>

                        </div>


                        {{-- FOOTER --}}

                        <div
                            class="
                                mt-3
                                flex
                                items-center
                                justify-between
                            "
                        >

                            <span
                                class="
                                    text-[11px]
                                    text-slate-400
                                "
                            >

                                Persentase kehadiran

                            </span>


                            @if($shiftLate > 0)

                                <span
                                    class="
                                        text-[11px]
                                        font-semibold
                                        text-amber-600
                                    "
                                >

                                    {{ $shiftLate }}
                                    terlambat

                                </span>

                            @else

                                <span
                                    class="
                                        text-[11px]
                                        font-semibold
                                        text-emerald-600
                                    "
                                >

                                    Tidak ada terlambat

                                </span>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- DETAIL ABSENSI --}}
    {{-- ========================================================= --}}

    <div
        class="
            rounded-2xl
            border
            border-slate-200
            bg-white
            shadow-sm
        "
    >

        {{-- HEADER --}}

        <div
            class="
                flex
                flex-col
                gap-3
                border-b
                border-slate-100
                p-6
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            <div>

                <h3
                    class="
                        font-semibold
                        text-slate-900
                    "
                >

                    Detail Absensi

                </h3>


                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-500
                    "
                >

                    Data absensi
                    {{ $dashboardDateLabel }}.

                </p>

            </div>


            <a
                href="{{ route('admin.attendance.index') }}"
                class="
                    inline-flex
                    w-fit
                    items-center
                    gap-2
                    rounded-xl
                    bg-blue-600
                    px-4
                    py-2
                    text-xs
                    font-semibold
                    text-white
                    transition
                    hover:bg-blue-700
                "
            >

                <i
                    data-lucide="monitor-check"
                    class="h-4 w-4"
                ></i>

                Monitoring Absensi

            </a>

        </div>


        @if($todayAttendances->count() > 0)

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead
                        class="
                            bg-slate-50
                        "
                    >

                        <tr>

                            <th
                                class="
                                    px-6
                                    py-3
                                    text-left
                                    text-[10px]
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Karyawan
                            </th>


                            <th
                                class="
                                    px-6
                                    py-3
                                    text-left
                                    text-[10px]
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Shift
                            </th>


                            <th
                                class="
                                    px-6
                                    py-3
                                    text-left
                                    text-[10px]
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Masuk
                            </th>


                            <th
                                class="
                                    px-6
                                    py-3
                                    text-left
                                    text-[10px]
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Pulang
                            </th>


                            <th
                                class="
                                    px-6
                                    py-3
                                    text-left
                                    text-[10px]
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-slate-400
                                "
                            >
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody
                        class="
                            divide-y
                            divide-slate-100
                        "
                    >

                        @foreach(
                            $todayAttendances
                            as $attendance
                        )

                            @php

                                $employee =
                                    $attendance->employee;


                                $shiftName =
                                    $attendance->shift?->name
                                    ??
                                    $attendance
                                        ->employeeSchedule
                                        ?->shift
                                        ?->name
                                    ??
                                    '-';


                                if (
                                    str_contains(
                                        strtolower(
                                            trim(
                                                $shiftName
                                            )
                                        ),
                                        'kantor'
                                    )
                                    ||
                                    str_contains(
                                        strtolower(
                                            trim(
                                                $shiftName
                                            )
                                        ),
                                        'office'
                                    )
                                ) {

                                    $shiftName =
                                        'Office';

                                }


                                $status =
                                    strtolower(
                                        trim(
                                            $attendance
                                                ->status
                                                ?? ''
                                        )
                                    );

                            @endphp


                            <tr
                                class="
                                    transition
                                    hover:bg-slate-50
                                "
                            >

                                {{-- EMPLOYEE --}}

                                <td
                                    class="
                                        px-6
                                        py-4
                                    "
                                >

                                    <div
                                        class="
                                            flex
                                            items-center
                                            gap-3
                                        "
                                    >

                                        <div
                                            class="
                                                flex
                                                h-9
                                                w-9
                                                flex-shrink-0
                                                items-center
                                                justify-center
                                                rounded-full
                                                bg-blue-50
                                                text-xs
                                                font-bold
                                                text-blue-600
                                            "
                                        >

                                            {{
                                                strtoupper(
                                                    substr(
                                                        $employee?->name
                                                        ?? '?',
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}

                                        </div>


                                        <div
                                            class="
                                                min-w-0
                                            "
                                        >

                                            <p
                                                class="
                                                    truncate
                                                    text-sm
                                                    font-semibold
                                                    text-slate-800
                                                "
                                            >

                                                {{
                                                    $employee?->name
                                                    ?? '-'
                                                }}

                                            </p>


                                            <p
                                                class="
                                                    mt-0.5
                                                    text-xs
                                                    text-slate-400
                                                "
                                            >

                                                {{
                                                    $employee
                                                        ?->departmentRelation
                                                        ?->name
                                                    ?? '-'
                                                }}

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- SHIFT --}}

                                <td
                                    class="
                                        whitespace-nowrap
                                        px-6
                                        py-4
                                        text-sm
                                        text-slate-600
                                    "
                                >

                                    {{ $shiftName }}

                                </td>


                                {{-- CHECK IN --}}

                                <td
                                    class="
                                        whitespace-nowrap
                                        px-6
                                        py-4
                                        text-sm
                                        font-medium
                                        text-slate-700
                                    "
                                >

                                    {{
                                        $attendance->check_in
                                            ? $attendance
                                                ->check_in
                                                ->format('H:i:s')
                                            : '-'
                                    }}

                                </td>


                                {{-- CHECK OUT --}}

                                <td
                                    class="
                                        whitespace-nowrap
                                        px-6
                                        py-4
                                        text-sm
                                        font-medium
                                        text-slate-700
                                    "
                                >

                                    {{
                                        $attendance->check_out
                                            ? $attendance
                                                ->check_out
                                                ->format('H:i:s')
                                            : '-'
                                    }}

                                </td>


                                {{-- STATUS --}}

                                <td
                                    class="
                                        px-6
                                        py-4
                                    "
                                >

                                    @if($status === 'hadir')

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                rounded-full
                                                bg-emerald-50
                                                px-3
                                                py-1
                                                text-xs
                                                font-semibold
                                                text-emerald-700
                                            "
                                        >

                                            Hadir

                                        </span>

                                    @elseif(
                                        $status === 'terlambat'
                                    )

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                rounded-full
                                                bg-amber-50
                                                px-3
                                                py-1
                                                text-xs
                                                font-semibold
                                                text-amber-700
                                            "
                                        >

                                            Terlambat

                                        </span>

                                    @elseif(
                                        $status === 'izin'
                                    )

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                rounded-full
                                                bg-blue-50
                                                px-3
                                                py-1
                                                text-xs
                                                font-semibold
                                                text-blue-700
                                            "
                                        >

                                            Izin

                                        </span>

                                    @elseif(
                                        $status === 'sakit'
                                    )

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                rounded-full
                                                bg-purple-50
                                                px-3
                                                py-1
                                                text-xs
                                                font-semibold
                                                text-purple-700
                                            "
                                        >

                                            Sakit

                                        </span>

                                    @else

                                        <span
                                            class="
                                                inline-flex
                                                items-center
                                                rounded-full
                                                bg-slate-100
                                                px-3
                                                py-1
                                                text-xs
                                                font-semibold
                                                text-slate-600
                                            "
                                        >

                                            {{
                                                ucfirst(
                                                    $attendance->status
                                                    ?? '-'
                                                )
                                            }}

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div
                class="
                    p-10
                    text-center
                "
            >

                <div
                    class="
                        mx-auto
                        flex
                        h-14
                        w-14
                        items-center
                        justify-center
                        rounded-full
                        bg-slate-100
                    "
                >

                    <i
                        data-lucide="calendar-x"
                        class="
                            h-6
                            w-6
                            text-slate-400
                        "
                    ></i>

                </div>


                <p
                    class="
                        mt-4
                        text-sm
                        font-semibold
                        text-slate-700
                    "
                >

                    Belum ada data absensi

                </p>


                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-400
                    "
                >

                    Tidak terdapat absensi pada
                    {{ $dashboardDateLabel }}.

                </p>

            </div>

        @endif

    </div>


    {{-- ========================================================= --}}
    {{-- QUICK ACCESS --}}
    {{-- ========================================================= --}}

    <div
        class="
            rounded-2xl
            border
            border-slate-200
            bg-white
            shadow-sm
        "
    >

        <div
            class="
                border-b
                border-slate-100
                p-6
            "
        >

            <h3
                class="
                    font-semibold
                    text-slate-900
                "
            >

                Akses Cepat

            </h3>


            <p
                class="
                    mt-1
                    text-sm
                    text-slate-500
                "
            >

                Menu operasional yang sering digunakan.

            </p>

        </div>


        <div
            class="
                grid
                grid-cols-1
                gap-2
                p-4
                sm:grid-cols-2
                xl:grid-cols-3
            "
        >

            {{-- TAMBAH KARYAWAN --}}

            <a
                href="{{ route('admin.employees.create') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-blue-50
                        text-blue-600
                    "
                >

                    <i
                        data-lucide="user-plus"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Tambah Karyawan

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Daftarkan karyawan baru

                    </p>

                </div>

            </a>


            {{-- DATA KARYAWAN --}}

            <a
                href="{{ route('admin.employees.index') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-cyan-50
                        text-cyan-600
                    "
                >

                    <i
                        data-lucide="users"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Data Karyawan

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Kelola data karyawan

                    </p>

                </div>

            </a>


            {{-- JADWAL --}}

            <a
                href="{{ route('admin.employee-schedules.index') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-emerald-50
                        text-emerald-600
                    "
                >

                    <i
                        data-lucide="calendar-plus"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Atur Jadwal

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Kelola jadwal kerja

                    </p>

                </div>

            </a>


            {{-- ABSENSI --}}

            <a
                href="{{ route('admin.attendance.index') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-indigo-50
                        text-indigo-600
                    "
                >

                    <i
                        data-lucide="scan-face"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Monitoring Absensi

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Pantau absensi karyawan

                    </p>

                </div>

            </a>


            {{-- PAYROLL --}}

            <a
                href="{{ route('admin.payroll.index') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-amber-50
                        text-amber-600
                    "
                >

                    <i
                        data-lucide="wallet-cards"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Payroll

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Kelola penggajian

                    </p>

                </div>

            </a>


            {{-- LAPORAN --}}

            <a
                href="{{ route('admin.reports.attendance') }}"
                class="
                    group
                    flex
                    items-center
                    gap-3
                    rounded-xl
                    p-3
                    transition
                    hover:bg-slate-50
                "
            >

                <div
                    class="
                        flex
                        h-10
                        w-10
                        flex-shrink-0
                        items-center
                        justify-center
                        rounded-xl
                        bg-purple-50
                        text-purple-600
                    "
                >

                    <i
                        data-lucide="file-chart-column"
                        class="h-5 w-5"
                    ></i>

                </div>


                <div>

                    <p
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    >

                        Lihat Laporan

                    </p>


                    <p
                        class="
                            mt-0.5
                            text-xs
                            text-slate-400
                        "
                    >

                        Laporan operasional

                    </p>

                </div>

            </a>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- AKTIVITAS TERBARU --}}
    {{-- ========================================================= --}}

    <div
        class="
            rounded-2xl
            border
            border-slate-200
            bg-white
            shadow-sm
        "
    >

        <div
            class="
                border-b
                border-slate-100
                p-6
            "
        >

            <h3
                class="
                    font-semibold
                    text-slate-900
                "
            >

                Aktivitas Terbaru

            </h3>


            <p
                class="
                    mt-1
                    text-sm
                    text-slate-500
                "
            >

                Perubahan terbaru pada data karyawan.

            </p>

        </div>


        @if($recentEmployees->count() > 0)

            <div
                class="
                    divide-y
                    divide-slate-100
                "
            >

                @foreach(
                    $recentEmployees
                    as $employee
                )

                    @php

                        $isNew =
                            $employee->created_at
                            &&
                            $employee->updated_at
                            &&
                            $employee
                                ->created_at
                                ->equalTo(
                                    $employee->updated_at
                                );

                    @endphp


                    <div
                        class="
                            flex
                            items-center
                            gap-4
                            p-5
                            transition
                            hover:bg-slate-50
                        "
                    >

                        <div
                            class="
                                flex
                                h-10
                                w-10
                                flex-shrink-0
                                items-center
                                justify-center
                                rounded-xl

                                {{
                                    $isNew
                                        ? 'bg-blue-50 text-blue-600'
                                        : 'bg-amber-50 text-amber-600'
                                }}
                            "
                        >

                            <i
                                data-lucide="{{
                                    $isNew
                                        ? 'user-plus'
                                        : 'user-pen'
                                }}"
                                class="h-5 w-5"
                            ></i>

                        </div>


                        <div
                            class="
                                min-w-0
                                flex-1
                            "
                        >

                            <p
                                class="
                                    text-sm
                                    font-semibold
                                    text-slate-800
                                "
                            >

                                {{
                                    $isNew
                                        ? 'Karyawan baru ditambahkan'
                                        : 'Data karyawan diperbarui'
                                }}

                            </p>


                            <p
                                class="
                                    mt-0.5
                                    truncate
                                    text-sm
                                    text-slate-500
                                "
                            >

                                {{ $employee->name }}

                            </p>

                        </div>


                        <div
                            class="
                                flex-shrink-0
                                text-right
                            "
                        >

                            <p
                                class="
                                    text-xs
                                    font-medium
                                    text-slate-500
                                "
                            >

                                {{
                                    $employee->updated_at
                                        ? $employee
                                            ->updated_at
                                            ->diffForHumans()
                                        : '-'
                                }}

                            </p>


                            <p
                                class="
                                    mt-0.5
                                    text-xs
                                    text-slate-400
                                "
                            >

                                {{
                                    $employee->updated_at
                                        ? $employee
                                            ->updated_at
                                            ->format(
                                                'd M Y, H:i'
                                            )
                                        : '-'
                                }}

                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div
                class="
                    p-10
                    text-center
                "
            >

                <div
                    class="
                        mx-auto
                        flex
                        h-14
                        w-14
                        items-center
                        justify-center
                        rounded-full
                        bg-slate-100
                    "
                >

                    <i
                        data-lucide="inbox"
                        class="
                            h-6
                            w-6
                            text-slate-400
                        "
                    ></i>

                </div>


                <p
                    class="
                        mt-4
                        text-sm
                        font-semibold
                        text-slate-700
                    "
                >

                    Belum ada aktivitas

                </p>


                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-400
                    "
                >

                    Aktivitas akan muncul setelah data karyawan digunakan.

                </p>

            </div>

        @endif

    </div>


</div>


{{-- ========================================================= --}}
{{-- ALPINE --}}
{{-- ========================================================= --}}

<script>

    function dashboardPage() {

        return {

            init() {

                /*
                |--------------------------------------------------------------------------
                | LUCIDE
                |--------------------------------------------------------------------------
                */

                if (
                    typeof lucide !== 'undefined'
                ) {

                    lucide.createIcons();

                }

            }

        };

    }

</script>

@endsection
