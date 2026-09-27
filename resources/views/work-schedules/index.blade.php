@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Jadwal Kerja
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Atur jadwal kerja kantor dan jadwal shift karyawan.
            </p>
        </div>

        <a
            href="{{ route('admin.work-schedules.create') }}"
            class="inline-flex items-center justify-center gap-2
                   px-4 py-2.5 rounded-xl
                   bg-blue-600 text-white
                   text-sm font-semibold
                   hover:bg-blue-700
                   transition"
        >
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Jadwal
        </a>

    </div>


    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50
                    px-4 py-3 text-sm text-emerald-700">

            <div class="flex items-center gap-2">
                <i data-lucide="circle-check" class="w-5 h-5"></i>

                <span>
                    {{ session('success') }}
                </span>
            </div>

        </div>
    @endif


    {{-- FILTER --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-4 mb-5">

        <form
            method="GET"
            action="{{ route('admin.work-schedules.index') }}"
            class="grid grid-cols-1 md:grid-cols-4 gap-3"
        >

            {{-- SEARCH --}}
            <div class="md:col-span-2 relative">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari jadwal kerja..."
                    class="w-full pl-10 pr-4 py-2.5
                           border border-slate-200 rounded-xl
                           text-sm
                           focus:outline-none
                           focus:ring-2 focus:ring-blue-500/20
                           focus:border-blue-500"
                >

            </div>


            {{-- TYPE --}}
            <select
                name="type"
                class="w-full px-4 py-2.5
                       border border-slate-200 rounded-xl
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-blue-500/20
                       focus:border-blue-500"
            >

                <option value="">
                    Semua Tipe
                </option>

                <option
                    value="regular"
                    {{ request('type') === 'regular' ? 'selected' : '' }}
                >
                    Reguler
                </option>

                <option
                    value="shift"
                    {{ request('type') === 'shift' ? 'selected' : '' }}
                >
                    Shift
                </option>

            </select>


            {{-- STATUS --}}
            <select
                name="status"
                class="w-full px-4 py-2.5
                       border border-slate-200 rounded-xl
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-blue-500/20
                       focus:border-blue-500"
            >

                <option value="">
                    Semua Status
                </option>

                <option
                    value="active"
                    {{ request('status') === 'active' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="inactive"
                    {{ request('status') === 'inactive' ? 'selected' : '' }}
                >
                    Tidak Aktif
                </option>

            </select>

        </form>

    </div>


    {{-- TABLE --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50 border-b border-slate-200">

                    <tr>

                        <th class="px-6 py-4 text-left text-xs font-semibold
                                   text-slate-500 uppercase tracking-wider">
                            Jadwal
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold
                                   text-slate-500 uppercase tracking-wider">
                            Tipe
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold
                                   text-slate-500 uppercase tracking-wider">
                            Hari Kerja
                        </th>

                        <th class="px-6 py-4 text-left text-xs font-semibold
                                   text-slate-500 uppercase tracking-wider">
                            Status
                        </th>

                        <th class="px-6 py-4 text-right text-xs font-semibold
                                   text-slate-500 uppercase tracking-wider">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($workSchedules as $workSchedule)

                        <tr class="hover:bg-slate-50 transition">

                            {{-- NAME --}}
                            <td class="px-6 py-4">

                                <div class="font-semibold text-slate-800">
                                    {{ $workSchedule->name }}
                                </div>

                                @if($workSchedule->description)
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $workSchedule->description }}
                                    </div>
                                @endif

                            </td>


                            {{-- TYPE --}}
                            <td class="px-6 py-4">

                                @if($workSchedule->type === 'shift')

                                    <span class="inline-flex items-center gap-1.5
                                                 px-2.5 py-1 rounded-lg
                                                 bg-blue-50 text-blue-700
                                                 text-xs font-semibold">

                                        <i data-lucide="clock-3" class="w-3.5 h-3.5"></i>

                                        Shift

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5
                                                 px-2.5 py-1 rounded-lg
                                                 bg-slate-100 text-slate-700
                                                 text-xs font-semibold">

                                        <i data-lucide="briefcase-business" class="w-3.5 h-3.5"></i>

                                        Reguler

                                    </span>

                                @endif

                            </td>


                            {{-- DAYS --}}
                            <td class="px-6 py-4">

                                <span class="text-sm text-slate-600">
                                    {{ $workSchedule->days->where('day_type', 'work')->count() }} hari
                                </span>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                @if($workSchedule->status === 'active')

                                    <span class="inline-flex items-center gap-1.5
                                                 px-2.5 py-1 rounded-lg
                                                 bg-emerald-50 text-emerald-700
                                                 text-xs font-semibold">

                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>

                                        Aktif

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5
                                                 px-2.5 py-1 rounded-lg
                                                 bg-slate-100 text-slate-500
                                                 text-xs font-semibold">

                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>

                                        Tidak Aktif

                                    </span>

                                @endif

                            </td>


                            {{-- ACTION --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-end gap-2">

                                    <a
                                        href="{{ route('admin.work-schedules.edit', $workSchedule) }}"
                                        class="p-2 rounded-lg
                                               text-slate-500
                                               hover:bg-blue-50
                                               hover:text-blue-600
                                               transition"
                                        title="Edit"
                                    >
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.work-schedules.destroy', $workSchedule) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="p-2 rounded-lg
                                                   text-slate-500
                                                   hover:bg-red-50
                                                   hover:text-red-600
                                                   transition"
                                            title="Hapus"
                                        >
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="px-6 py-14 text-center"
                            >

                                <div class="flex flex-col items-center">

                                    <div class="w-14 h-14 rounded-2xl
                                                bg-slate-100
                                                flex items-center justify-center
                                                mb-4">

                                        <i
                                            data-lucide="calendar-clock"
                                            class="w-7 h-7 text-slate-400"
                                        ></i>

                                    </div>

                                    <h3 class="text-sm font-semibold text-slate-700">
                                        Belum ada jadwal kerja
                                    </h3>

                                    <p class="text-xs text-slate-400 mt-1 mb-4">
                                        Tambahkan jadwal kerja untuk mulai mengatur jam kerja karyawan.
                                    </p>

                                    <a
                                        href="{{ route('admin.work-schedules.create') }}"
                                        class="inline-flex items-center gap-2
                                               px-4 py-2
                                               rounded-xl
                                               bg-blue-600
                                               text-white
                                               text-sm font-semibold
                                               hover:bg-blue-700
                                               transition"
                                    >
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                        Tambah Jadwal
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($workSchedules->hasPages())

            <div class="px-6 py-4 border-t border-slate-200">
                {{ $workSchedules->links() }}
            </div>

        @endif

    </div>

</div>

@endsection
