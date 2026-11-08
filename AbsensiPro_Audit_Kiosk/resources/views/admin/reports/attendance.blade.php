@extends('layouts.admin')

@section('title', 'Laporan Absensi')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ROUTE LAPORAN BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */
    $userRole = auth()->user()->role ?? 'admin';

    $reportRoute = match ($userRole) {
        'hr'      => 'hr.reports',
        'manager' => 'manager.reports',
        'owner'   => 'owner.reports',
        default   => 'admin.reports',
    };

    /*
    |--------------------------------------------------------------------------
    | DATA FILTER DEFAULT
    |--------------------------------------------------------------------------
    */
    $selectedWorkSectionId = $workSectionId ?? request('work_section_id');
@endphp

<div class="space-y-6">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Laporan Absensi
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Rekap dan detail kehadiran karyawan berdasarkan periode.
            </p>
        </div>

        {{-- TOMBOL EXPORT --}}
        <div class="flex flex-wrap items-center gap-2">

            {{-- EXPORT EXCEL --}}
            <a
                href="{{ route($reportRoute . '.attendance.excel', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700 transition"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <path d="M8 13l2 2 4-4"/>
                </svg>

                Export Excel
            </a>

            {{-- EXPORT PDF --}}
            <a
                href="{{ route($reportRoute . '.attendance.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <path d="M16 13H8"/>
                    <path d="M16 17H8"/>
                </svg>

                Export PDF
            </a>

        </div>

    </div>


    {{-- =========================================================
         FILTER LAPORAN
    ========================================================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">

        <form
            method="GET"
            action="{{ route($reportRoute . '.attendance') }}"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4"
        >

            {{-- TANGGAL MULAI --}}
            <div>
                <label
                    for="start_date"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Dari Tanggal
                </label>

                <input
                    id="start_date"
                    type="date"
                    name="start_date"
                    value="{{ $startDate->format('Y-m-d') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            {{-- TANGGAL AKHIR --}}
            <div>
                <label
                    for="end_date"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Sampai Tanggal
                </label>

                <input
                    id="end_date"
                    type="date"
                    name="end_date"
                    value="{{ $endDate->format('Y-m-d') }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            {{-- DEPARTEMEN --}}
            <div>
                <label
                    for="department_id"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Departemen
                </label>

                <select
                    id="department_id"
                    name="department_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Departemen
                    </option>

                    @foreach($departments as $department)
                        <option
                            value="{{ $department->id }}"
                            @selected(($departmentId ?? '') == $department->id)
                        >
                            {{ $department->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- BAGIAN KERJA --}}
            <div>
                <label
                    for="work_section_id"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Bagian Kerja
                </label>

                <select
                    id="work_section_id"
                    name="work_section_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Bagian Kerja
                    </option>

                    @foreach(($workSections ?? collect()) as $section)
                        <option
                            value="{{ $section->id }}"
                            @selected($selectedWorkSectionId == $section->id)
                        >
                            {{ $section->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- KARYAWAN --}}
            <div>
                <label
                    for="employee_id"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Karyawan
                </label>

                <select
                    id="employee_id"
                    name="employee_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Karyawan
                    </option>

                    @foreach($employees as $employee)
                        <option
                            value="{{ $employee->id }}"
                            @selected(($employeeId ?? '') == $employee->id)
                        >
                            {{ $employee->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- SHIFT --}}
            <div>
                <label
                    for="shift_id"
                    class="block text-sm font-medium text-gray-700 mb-1"
                >
                    Shift
                </label>

                <select
                    id="shift_id"
                    name="shift_id"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="">
                        Semua Shift
                    </option>

                    @foreach($shifts as $shift)
                        <option
                            value="{{ $shift->id }}"
                            @selected(($shiftId ?? '') == $shift->id)
                        >
                            {{ $shift->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            {{-- TOMBOL FILTER --}}
            <div class="xl:col-span-6 flex flex-wrap justify-end gap-2">

                <a
                    href="{{ route($reportRoute . '.attendance') }}"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition"
                >
                    Reset
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition"
                >
                    Tampilkan Laporan
                </button>

            </div>

        </form>

    </div>


    {{-- =========================================================
         KARTU REKAP
    ========================================================== --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">

        {{-- TOTAL --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Total
            </p>

            <p class="text-2xl font-bold text-gray-800 mt-1">
                {{ $total }}
            </p>
        </div>

        {{-- HADIR --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Hadir
            </p>

            <p class="text-2xl font-bold text-green-600 mt-1">
                {{ $hadir }}
            </p>
        </div>

        {{-- TERLAMBAT --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Terlambat
            </p>

            <p class="text-2xl font-bold text-orange-500 mt-1">
                {{ $terlambat }}
            </p>
        </div>

        {{-- IZIN --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Izin
            </p>

            <p class="text-2xl font-bold text-blue-600 mt-1">
                {{ $izin }}
            </p>
        </div>

        {{-- CUTI --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Cuti
            </p>

            <p class="text-2xl font-bold text-purple-600 mt-1">
                {{ $cuti }}
            </p>
        </div>

        {{-- ALPHA --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <p class="text-sm text-gray-500">
                Alpha
            </p>

            <p class="text-2xl font-bold text-red-600 mt-1">
                {{ $alpha }}
            </p>
        </div>

    </div>


    {{-- =========================================================
         TOTAL KETERLAMBATAN DAN LEMBUR
    ========================================================== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- KETERLAMBATAN --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">

            <p class="text-sm text-gray-500">
                Total Keterlambatan
            </p>

            <p class="text-xl font-bold text-gray-800 mt-1">
                {{ intdiv((int) $totalLateMinutes, 60) }} jam
                {{ (int) $totalLateMinutes % 60 }} menit
            </p>

        </div>

        {{-- LEMBUR --}}
        <div class="bg-white rounded-xl border border-gray-200 p-4">

            <p class="text-sm text-gray-500">
                Total Lembur Disetujui
            </p>

            <p class="text-xl font-bold text-gray-800 mt-1">
                {{ intdiv((int) $totalOvertimeMinutes, 60) }} jam
                {{ (int) $totalOvertimeMinutes % 60 }} menit
            </p>

        </div>

    </div>


    {{-- =========================================================
         TABEL DETAIL ABSENSI
    ========================================================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- JUDUL TABEL --}}
        <div class="px-5 py-4 border-b border-gray-200">

            <h2 class="font-semibold text-gray-800">
                Detail Absensi
            </h2>

            <p class="text-xs text-gray-500 mt-1">
                Periode:
                {{ $startDate->format('d/m/Y') }}
                -
                {{ $endDate->format('d/m/Y') }}
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Tanggal
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Karyawan
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Departemen
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Bagian Kerja
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Shift
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Jam Masuk
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Jam Pulang
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Terlambat
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Lembur
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Status
                        </th>

                        <th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($attendances as $attendance)

                        @php
                            /*
                             * Penugasan harus sudah dilampirkan
                             * oleh ReportController.
                             */
                            $workAssignment = $attendance->workAssignment ?? null;

                            $workSectionName = data_get(
                                $workAssignment,
                                'workSection.name',
                                '-'
                            ) ?: '-';

                            $shiftName = data_get(
                                $workAssignment,
                                'shift.name'
                            ) ?: data_get(
                                $attendance,
                                'shift.name',
                                '-'
                            );

                            $late = (int) ($attendance->late_minutes ?? 0);

                            $overtime = (int) ($attendance->overtime_minutes ?? 0);

                            $status = strtolower(
                                trim($attendance->status ?? '')
                            );
                        @endphp

                        <tr class="hover:bg-gray-50">

                            {{-- TANGGAL --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                            </td>

                            {{-- KARYAWAN --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-medium text-gray-800">
                                    {{ data_get($attendance, 'employee.name', '-') ?: '-' }}
                                </span>
                            </td>

                            {{-- DEPARTEMEN --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ data_get($attendance, 'employee.departmentRelation.name', '-') ?: '-' }}
                            </td>

                            {{-- BAGIAN KERJA --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $workSectionName }}
                            </td>

                            {{-- SHIFT --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $shiftName ?: '-' }}
                            </td>

                            {{-- JAM MASUK --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($attendance->check_in)
                                    {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i:s') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- JAM PULANG --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($attendance->check_out)
                                    {{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i:s') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- TERLAMBAT --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($late > 0)

                                    @if(intdiv($late, 60) > 0)
                                        {{ intdiv($late, 60) }} jam
                                    @endif

                                    @if($late % 60 > 0)
                                        {{ $late % 60 }} menit
                                    @endif

                                @else
                                    -
                                @endif
                            </td>

                            {{-- LEMBUR --}}
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($overtime > 0)

                                    @if(intdiv($overtime, 60) > 0)
                                        {{ intdiv($overtime, 60) }} jam
                                    @endif

                                    @if($overtime % 60 > 0)
                                        {{ $overtime % 60 }} menit
                                    @endif

                                @else
                                    -
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-3 whitespace-nowrap">

                                @if($status === 'hadir')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Hadir
                                    </span>

                                @elseif($status === 'terlambat')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                        Terlambat
                                    </span>

                                @elseif($status === 'izin')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        Izin
                                    </span>

                                @elseif($status === 'cuti')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                                        Cuti
                                    </span>

                                @elseif($status === 'sakit')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                        Sakit
                                    </span>

                                @elseif($status === 'alpha')

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Alpha
                                    </span>

                                @else

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                        {{ ucfirst($attendance->status ?? '-') }}
                                    </span>

                                @endif

                            </td>

{{-- AKSI EDIT DETAIL ABSENSI --}}
<td class="px-4 py-3 whitespace-nowrap">
    @if(
        in_array(auth()->user()->role ?? '', ['admin', 'hr'], true)
        && in_array($status, ['hadir', 'terlambat'], true)
    )
        <a
            href="{{ route('admin.attendance.edit-details', $attendance->id) }}"
            class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
        >
            Edit
        </a>
    @else
        <span class="text-gray-400">-</span>
    @endif
</td>                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="11"
                                class="px-4 py-10 text-center text-gray-500"
                            >
                                Tidak ada data absensi pada periode yang dipilih.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>



{{-- MODAL EDIT DETAIL ABSENSI --}}
<div
    id="attendanceEditModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
>
    <div class="w-full max-w-lg rounded-xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Edit Detail Absensi
            </h2>

            <button
                type="button"
                onclick="closeAttendanceEditModal()"
                class="text-2xl text-gray-400 hover:text-gray-700"
                aria-label="Tutup"
            >
                &times;
            </button>
        </div>

        <form id="attendanceEditForm" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4 p-5">
                <div>
                    <label for="edit_check_in"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Jam Masuk
                    </label>
                    <input
                        id="edit_check_in"
                        name="check_in"
                        type="time"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label for="edit_check_out"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Jam Pulang
                    </label>
                    <input
                        id="edit_check_out"
                        name="check_out"
                        type="time"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    <p class="mt-1 text-xs text-gray-500">
                        Kosongkan jika belum ada jam pulang.
                    </p>
                </div>

                <div>
                    <label for="edit_note"
                        class="mb-1 block text-sm font-medium text-gray-700">
                        Catatan Koreksi
                    </label>
                    <textarea
                        id="edit_note"
                        name="note"
                        rows="3"
                        maxlength="2000"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Alasan koreksi absensi..."
                    ></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-gray-200 px-5 py-4">
                <button
                    type="button"
                    onclick="closeAttendanceEditModal()"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAttendanceEditModal(id, checkIn, checkOut, note) {
        const modal = document.getElementById('attendanceEditModal');
        const form = document.getElementById('attendanceEditForm');

        form.action = '/admin/attendance/' + id + '/update-details';

        document.getElementById('edit_check_in').value = checkIn || '';
        document.getElementById('edit_check_out').value = checkOut || '';
        document.getElementById('edit_note').value = note || '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAttendanceEditModal() {
        const modal = document.getElementById('attendanceEditModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('attendanceEditModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeAttendanceEditModal();
        }
    });
</script>

@endsection
