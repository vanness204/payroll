@extends('layouts.admin')

@section('content')

@php
    $isEdit = $workSchedule->exists;

    $days = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    $existingDays = $workSchedule->days
        ? $workSchedule->days->keyBy('day_of_week')
        : collect();
@endphp


<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="flex items-center gap-4 mb-6">

        <a
            href="{{ route('admin.work-schedules.index') }}"
            class="w-10 h-10 rounded-xl
                   border border-slate-200
                   bg-white
                   flex items-center justify-center
                   text-slate-500
                   hover:bg-slate-50
                   hover:text-slate-700
                   transition"
        >
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                {{ $title }}
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                {{ $description }}
            </p>
        </div>

    </div>


    {{-- ERROR --}}
    @if($errors->any())

        <div class="mb-6 rounded-xl
                    border border-red-200
                    bg-red-50
                    px-4 py-4">

            <div class="flex items-start gap-3">

                <i
                    data-lucide="circle-alert"
                    class="w-5 h-5 text-red-500 mt-0.5"
                ></i>

                <div>

                    <p class="text-sm font-semibold text-red-700 mb-1">
                        Terdapat kesalahan pada form.
                    </p>

                    <ul class="text-xs text-red-600 space-y-1">

                        @foreach($errors->all() as $error)

                            <li>
                                • {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif


    {{-- FORM --}}
    <form
        method="POST"
        action="{{
            $isEdit
                ? route('admin.work-schedules.update', $workSchedule)
                : route('admin.work-schedules.store')
        }}"
    >

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif


        {{-- INFORMASI JADWAL --}}
        <div class="bg-white
                    border border-slate-200
                    rounded-2xl
                    overflow-hidden
                    mb-6">

            <div class="px-6 py-5 border-b border-slate-200">

                <h2 class="font-semibold text-slate-800">
                    Informasi Jadwal
                </h2>

                <p class="text-xs text-slate-400 mt-1">
                    Tentukan identitas dan jenis jadwal kerja.
                </p>

            </div>


            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                {{-- NAMA --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Jadwal
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $workSchedule->name) }}"
                        placeholder="Contoh: Office Regular"
                        class="w-full px-4 py-3
                               border border-slate-200
                               rounded-xl
                               text-sm
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                        required
                    >

                </div>


                {{-- TIPE --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tipe Jadwal
                        <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="type"
                        id="scheduleType"
                        class="w-full px-4 py-3
                               border border-slate-200
                               rounded-xl
                               text-sm
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                        required
                    >

                        <option
                            value="regular"
                            {{ old('type', $workSchedule->type ?? 'regular') === 'regular' ? 'selected' : '' }}
                        >
                            Reguler
                        </option>

                        <option
                            value="shift"
                            {{ old('type', $workSchedule->type) === 'shift' ? 'selected' : '' }}
                        >
                            Shift
                        </option>

                    </select>

                </div>


                {{-- DESKRIPSI --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Contoh: Jadwal kerja staff kantor Senin sampai Jumat."
                        class="w-full px-4 py-3
                               border border-slate-200
                               rounded-xl
                               text-sm
                               resize-none
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                    >{{ old('description', $workSchedule->description) }}</textarea>

                </div>


                {{-- STATUS --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full px-4 py-3
                               border border-slate-200
                               rounded-xl
                               text-sm
                               focus:outline-none
                               focus:ring-2 focus:ring-blue-500/20
                               focus:border-blue-500"
                    >

                        <option
                            value="active"
                            {{ old('status', $workSchedule->status ?? 'active') === 'active' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="inactive"
                            {{ old('status', $workSchedule->status) === 'inactive' ? 'selected' : '' }}
                        >
                            Tidak Aktif
                        </option>

                    </select>

                </div>

            </div>

        </div>


        {{-- JADWAL HARIAN --}}
        <div class="bg-white
                    border border-slate-200
                    rounded-2xl
                    overflow-hidden
                    mb-6">

            <div class="px-6 py-5 border-b border-slate-200">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl
                                bg-blue-50
                                flex items-center justify-center">

                        <i
                            data-lucide="calendar-days"
                            class="w-5 h-5 text-blue-600"
                        ></i>

                    </div>

                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Jadwal Mingguan
                        </h2>

                        <p class="text-xs text-slate-400 mt-1">
                            Atur jam kerja untuk setiap hari.
                        </p>

                    </div>

                </div>

            </div>


            <div class="divide-y divide-slate-100">

                @foreach($days as $dayNumber => $dayName)

                    @php
                        $day = $existingDays->get($dayNumber);

                        $dayType = old(
                            "days.$dayNumber.day_type",
                            $day?->day_type ?? ($dayNumber <= 5 ? 'work' : 'off')
                        );

                        $startTime = old(
                            "days.$dayNumber.start_time",
                            $day?->start_time ? substr($day->start_time, 0, 5) : '08:00'
                        );

                        $endTime = old(
                            "days.$dayNumber.end_time",
                            $day?->end_time ? substr($day->end_time, 0, 5) : '17:00'
                        );

                        $breakStart = old(
                            "days.$dayNumber.break_start",
                            $day?->break_start ? substr($day->break_start, 0, 5) : '12:00'
                        );

                        $breakEnd = old(
                            "days.$dayNumber.break_end",
                            $day?->break_end ? substr($day->break_end, 0, 5) : '13:00'
                        );

                        $lateTolerance = old(
                            "days.$dayNumber.late_tolerance",
                            $day?->late_tolerance ?? 15
                        );

                        $selectedShift = old(
                            "days.$dayNumber.shift_id",
                            $day?->shift_id
                        );
                    @endphp


                    <div
                        class="p-6 day-row"
                        data-day="{{ $dayNumber }}"
                    >

                        {{-- DAY HEADER --}}
                        <div class="flex items-center justify-between gap-4 mb-4">

                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-lg
                                            bg-slate-100
                                            flex items-center justify-center">

                                    <span class="text-sm font-bold text-slate-600">
                                        {{ $dayNumber }}
                                    </span>

                                </div>

                                <div>

                                    <h3 class="font-semibold text-slate-800">
                                        {{ $dayName }}
                                    </h3>

                                    <p class="text-xs text-slate-400">
                                        Pengaturan hari kerja
                                    </p>

                                </div>

                            </div>


                            {{-- DAY TYPE --}}
                            <div class="flex items-center gap-2">

                                <label class="cursor-pointer">

                                    <input
                                        type="radio"
                                        name="days[{{ $dayNumber }}][day_type]"
                                        value="work"
                                        class="day-type-radio sr-only"
                                        data-day="{{ $dayNumber }}"
                                        {{ $dayType === 'work' ? 'checked' : '' }}
                                    >

                                    <span
                                        class="work-label inline-flex items-center gap-2
                                               px-3 py-2 rounded-lg
                                               text-xs font-semibold
                                               border border-slate-200
                                               text-slate-500
                                               hover:bg-slate-50
                                               transition"
                                    >
                                        <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                                        Hari Kerja
                                    </span>

                                </label>


                                <label class="cursor-pointer">

                                    <input
                                        type="radio"
                                        name="days[{{ $dayNumber }}][day_type]"
                                        value="off"
                                        class="day-type-radio sr-only"
                                        data-day="{{ $dayNumber }}"
                                        {{ $dayType === 'off' ? 'checked' : '' }}
                                    >

                                    <span
                                        class="off-label inline-flex items-center gap-2
                                               px-3 py-2 rounded-lg
                                               text-xs font-semibold
                                               border border-slate-200
                                               text-slate-500
                                               hover:bg-slate-50
                                               transition"
                                    >
                                        <i data-lucide="coffee" class="w-3.5 h-3.5"></i>
                                        Libur
                                    </span>

                                </label>

                            </div>

                        </div>


                        {{-- WORK SETTINGS --}}
                        <div class="work-settings ml-12">

                            {{-- SHIFT --}}
                            <div
                                class="shift-fields mb-4"
                                style="{{ old('type', $workSchedule->type ?? 'regular') === 'shift' ? '' : 'display:none;' }}"
                            >

                                <label class="block text-xs font-semibold text-slate-600 mb-2">
                                    Shift
                                </label>

                                <select
                                    name="days[{{ $dayNumber }}][shift_id]"
                                    class="w-full px-4 py-3
                                           border border-slate-200
                                           rounded-xl
                                           text-sm
                                           focus:outline-none
                                           focus:ring-2 focus:ring-blue-500/20
                                           focus:border-blue-500"
                                >

                                    <option value="">
                                        Pilih Shift
                                    </option>

                                    @foreach($shifts as $shift)

                                        <option
                                            value="{{ $shift->id }}"
                                            {{ (string) $selectedShift === (string) $shift->id ? 'selected' : '' }}
                                        >
                                            {{ $shift->name }}
                                            ({{ substr($shift->start_time, 0, 5) }} -
                                            {{ substr($shift->end_time, 0, 5) }})
                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            {{-- REGULAR --}}
                            <div
                                class="regular-fields"
                                style="{{ old('type', $workSchedule->type ?? 'regular') === 'regular' ? '' : 'display:none;' }}"
                            >

                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                                    {{-- MASUK --}}
                                    <div>

                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Jam Masuk
                                        </label>

                                        <input
                                            type="time"
                                            name="days[{{ $dayNumber }}][start_time]"
                                            value="{{ $startTime }}"
                                            class="w-full px-3 py-2.5
                                                   border border-slate-200
                                                   rounded-xl
                                                   text-sm
                                                   focus:outline-none
                                                   focus:ring-2 focus:ring-blue-500/20
                                                   focus:border-blue-500"
                                        >

                                    </div>


                                    {{-- PULANG --}}
                                    <div>

                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Jam Pulang
                                        </label>

                                        <input
                                            type="time"
                                            name="days[{{ $dayNumber }}][end_time]"
                                            value="{{ $endTime }}"
                                            class="w-full px-3 py-2.5
                                                   border border-slate-200
                                                   rounded-xl
                                                   text-sm
                                                   focus:outline-none
                                                   focus:ring-2 focus:ring-blue-500/20
                                                   focus:border-blue-500"
                                        >

                                    </div>


                                    {{-- ISTIRAHAT --}}
                                    <div>

                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Istirahat
                                        </label>

                                        <div class="flex items-center gap-2">

                                            <input
                                                type="time"
                                                name="days[{{ $dayNumber }}][break_start]"
                                                value="{{ $breakStart }}"
                                                class="w-full px-2 py-2.5
                                                       border border-slate-200
                                                       rounded-xl
                                                       text-sm
                                                       focus:outline-none
                                                       focus:ring-2 focus:ring-blue-500/20
                                                       focus:border-blue-500"
                                            >

                                            <span class="text-slate-400">
                                                -
                                            </span>

                                            <input
                                                type="time"
                                                name="days[{{ $dayNumber }}][break_end]"
                                                value="{{ $breakEnd }}"
                                                class="w-full px-2 py-2.5
                                                       border border-slate-200
                                                       rounded-xl
                                                       text-sm
                                                       focus:outline-none
                                                       focus:ring-2 focus:ring-blue-500/20
                                                       focus:border-blue-500"
                                            >

                                        </div>

                                    </div>


                                    {{-- TOLERANSI --}}
                                    <div>

                                        <label class="block text-xs font-semibold text-slate-600 mb-2">
                                            Toleransi
                                        </label>

                                        <div class="relative">

                                            <input
                                                type="number"
                                                name="days[{{ $dayNumber }}][late_tolerance]"
                                                value="{{ $lateTolerance }}"
                                                min="0"
                                                max="180"
                                                class="w-full px-3 py-2.5 pr-14
                                                       border border-slate-200
                                                       rounded-xl
                                                       text-sm
                                                       focus:outline-none
                                                       focus:ring-2 focus:ring-blue-500/20
                                                       focus:border-blue-500"
                                            >

                                            <span
                                                class="absolute right-3 top-1/2
                                                       -translate-y-1/2
                                                       text-xs text-slate-400"
                                            >
                                                menit
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- BUTTON --}}
        <div class="flex items-center justify-end gap-3">

            <a
                href="{{ route('admin.work-schedules.index') }}"
                class="px-5 py-2.5 rounded-xl
                       border border-slate-200
                       bg-white
                       text-slate-600
                       text-sm font-semibold
                       hover:bg-slate-50
                       transition"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center gap-2
                       px-5 py-2.5 rounded-xl
                       bg-blue-600
                       text-white
                       text-sm font-semibold
                       hover:bg-blue-700
                       transition"
            >

                <i data-lucide="save" class="w-4 h-4"></i>

                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}

            </button>

        </div>

    </form>

</div>


{{-- JAVASCRIPT --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const scheduleType = document.getElementById('scheduleType');

    function updateScheduleType() {

        const type = scheduleType.value;

        document.querySelectorAll('.day-row').forEach(function (row) {

            const regularFields = row.querySelector('.regular-fields');
            const shiftFields = row.querySelector('.shift-fields');

            if (type === 'shift') {

                regularFields.style.display = 'none';
                shiftFields.style.display = '';

            } else {

                regularFields.style.display = '';
                shiftFields.style.display = 'none';

            }

        });
    }


    scheduleType.addEventListener('change', updateScheduleType);


    document.querySelectorAll('.day-row').forEach(function (row) {

        const radios = row.querySelectorAll('.day-type-radio');
        const workSettings = row.querySelector('.work-settings');

        function updateDayType() {

            const selected = row.querySelector(
                '.day-type-radio:checked'
            );

            if (!selected) {
                return;
            }

            if (selected.value === 'off') {

                workSettings.style.display = 'none';

            } else {

                workSettings.style.display = '';

            }

            /*
            |--------------------------------------------------------------------------
            | Refresh style tombol
            |--------------------------------------------------------------------------
            */

            const workLabel = row.querySelector('.work-label');
            const offLabel = row.querySelector('.off-label');

            if (selected.value === 'work') {

                workLabel.classList.add(
                    'bg-blue-50',
                    'border-blue-200',
                    'text-blue-700'
                );

                offLabel.classList.remove(
                    'bg-slate-100',
                    'border-slate-300',
                    'text-slate-700'
                );

            } else {

                offLabel.classList.add(
                    'bg-slate-100',
                    'border-slate-300',
                    'text-slate-700'
                );

                workLabel.classList.remove(
                    'bg-blue-50',
                    'border-blue-200',
                    'text-blue-700'
                );

            }

        }


        radios.forEach(function (radio) {
            radio.addEventListener('change', updateDayType);
        });


        updateDayType();

    });


    updateScheduleType();

});

</script>

@endsection
