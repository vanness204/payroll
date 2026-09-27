@extends('layouts.admin')

@section('content')

{{-- ============================================================
     NOTIFIKASI
============================================================ --}}

@if (session('success'))
    <div
        id="success-alert"
        class="mb-5 flex items-center gap-3 rounded-xl
               border border-emerald-200 bg-emerald-50
               px-4 py-3 text-sm font-medium text-emerald-700"
    >
        <div
            class="flex h-9 w-9 shrink-0 items-center justify-center
                   rounded-full bg-emerald-100"
        >
            <i
                data-lucide="check-circle"
                class="w-5 h-5 text-emerald-600"
            ></i>
        </div>

        <div class="flex-1">
            <div class="font-semibold">
                Berhasil!
            </div>

            <div class="text-emerald-600">
                {{ session('success') }}
            </div>
        </div>

        <button
            type="button"
            onclick="closeSuccessAlert()"
            class="text-emerald-500 hover:text-emerald-700"
        >
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
@endif


@if (session('error'))
    <div
        id="error-alert"
        class="mb-5 flex items-center gap-3 rounded-xl
               border border-red-200 bg-red-50
               px-4 py-3 text-sm font-medium text-red-700"
    >
        <div
            class="flex h-9 w-9 shrink-0 items-center justify-center
                   rounded-full bg-red-100"
        >
            <i
                data-lucide="circle-alert"
                class="w-5 h-5 text-red-600"
            ></i>
        </div>

        <div class="flex-1">
            <div class="font-semibold">
                Gagal!
            </div>

            <div class="text-red-600">
                {{ session('error') }}
            </div>
        </div>

        <button
            type="button"
            onclick="closeErrorAlert()"
            class="text-red-500 hover:text-red-700"
        >
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
@endif


{{-- ============================================================
     CONTENT
============================================================ --}}

<div class="py-6">

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ====================================================
             HEADER
        ==================================================== --}}

        <div
            class="flex flex-col md:flex-row
                   md:items-center md:justify-between
                   gap-4 mb-6"
        >

            <div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Lokasi & Geofence
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola lokasi kerja dan batas area absensi karyawan
                </p>

            </div>


            {{-- =================================================
                 TOMBOL TAMBAH LOKASI
            ================================================== --}}

            <a
                href="{{ route('admin.locations.create') }}"
                style="
                    background-color: #4f46e5;
                    color: white;
                    width: fit-content;
                    display: inline-flex;
                "
                class="items-center gap-2
                       px-4 py-2.5
                       text-sm font-semibold
                       rounded-lg shadow-sm
                       transition hover:opacity-90"
            >

                <i
                    data-lucide="plus"
                    class="w-4 h-4"
                ></i>

                <span>
                    Tambah Lokasi
                </span>

            </a>

        </div>


        {{-- ====================================================
             RINGKASAN
        ==================================================== --}}

        <div
            class="grid grid-cols-1 sm:grid-cols-3
                   gap-4 mb-6"
        >

            {{-- TOTAL LOKASI --}}

            <div
                class="bg-white rounded-2xl
                       border border-gray-200
                       shadow-sm p-5"
            >

                <div class="flex items-center gap-4">

                    <div
                        class="w-11 h-11 rounded-xl
                               bg-indigo-50
                               flex items-center justify-center"
                    >

                        <i
                            data-lucide="map-pin"
                            class="w-5 h-5 text-indigo-600"
                        ></i>

                    </div>

                    <div>

                        <div class="text-sm text-gray-500">
                            Total Lokasi
                        </div>

                        <div
                            class="text-2xl font-bold
                                   text-gray-800"
                        >
                            {{ $locations->count() }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- LOKASI AKTIF --}}

            <div
                class="bg-white rounded-2xl
                       border border-gray-200
                       shadow-sm p-5"
            >

                <div class="flex items-center gap-4">

                    <div
                        class="w-11 h-11 rounded-xl
                               bg-emerald-50
                               flex items-center justify-center"
                    >

                        <i
                            data-lucide="circle-check"
                            class="w-5 h-5 text-emerald-600"
                        ></i>

                    </div>

                    <div>

                        <div class="text-sm text-gray-500">
                            Lokasi Aktif
                        </div>

                        <div
                            class="text-2xl font-bold
                                   text-gray-800"
                        >
                            {{
                                $locations
                                    ->where('status', 'active')
                                    ->count()
                            }}
                        </div>

                    </div>

                </div>

            </div>


            {{-- KARYAWAN TERHUBUNG --}}

            <div
                class="bg-white rounded-2xl
                       border border-gray-200
                       shadow-sm p-5"
            >

                <div class="flex items-center gap-4">

                    <div
                        class="w-11 h-11 rounded-xl
                               bg-amber-50
                               flex items-center justify-center"
                    >

                        <i
                            data-lucide="users"
                            class="w-5 h-5 text-amber-600"
                        ></i>

                    </div>

                    <div>

                        <div class="text-sm text-gray-500">
                            Karyawan Terhubung
                        </div>

                        <div
                            class="text-2xl font-bold
                                   text-gray-800"
                        >
                            {{ $locations->sum('employees_count') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ====================================================
             TABEL LOKASI
        ==================================================== --}}

        <div
            class="bg-white rounded-2xl
                   border border-gray-200
                   shadow-sm overflow-hidden"
        >

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1000px]">

                    <thead>

                        <tr
                            class="bg-gray-50
                                   border-b border-gray-200"
                        >

                            <th
                                class="px-5 py-4
                                       text-left text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Lokasi
                            </th>

                            <th
                                class="px-5 py-4
                                       text-left text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Koordinat
                            </th>

                            <th
                                class="px-5 py-4
                                       text-center text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Radius
                            </th>

                            <th
                                class="px-5 py-4
                                       text-center text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Karyawan
                            </th>

                            <th
                                class="px-5 py-4
                                       text-center text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Status
                            </th>

                            <th
                                class="px-5 py-4
                                       text-right text-xs
                                       font-bold text-gray-600
                                       uppercase tracking-wide"
                            >
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($locations as $location)

                            <tr
                                class="hover:bg-gray-50
                                       transition"
                            >

                                {{-- LOKASI --}}

                                <td class="px-5 py-4">

                                    <div
                                        class="flex items-center gap-3"
                                    >

                                        <div
                                            class="w-10 h-10
                                                   rounded-xl
                                                   bg-indigo-50
                                                   flex items-center
                                                   justify-center
                                                   shrink-0"
                                        >

                                            <i
                                                data-lucide="map-pin"
                                                class="w-5 h-5
                                                       text-indigo-600"
                                            ></i>

                                        </div>

                                        <div>

                                            <div
                                                class="font-semibold
                                                       text-gray-800"
                                            >
                                                {{ $location->name }}
                                            </div>

                                            @if($location->address)

                                                <div
                                                    class="text-xs
                                                           text-gray-500
                                                           mt-1
                                                           max-w-[350px]
                                                           truncate"
                                                >
                                                    {{ $location->address }}
                                                </div>

                                            @else

                                                <div
                                                    class="text-xs
                                                           text-gray-400
                                                           mt-1"
                                                >
                                                    Alamat belum diisi
                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- KOORDINAT --}}

                                <td class="px-5 py-4">

                                    <div
                                        class="font-mono text-sm
                                               text-gray-700"
                                    >
                                        {{ $location->latitude }}
                                    </div>

                                    <div
                                        class="font-mono text-xs
                                               text-gray-400 mt-1"
                                    >
                                        {{ $location->longitude }}
                                    </div>

                                </td>


                                {{-- RADIUS --}}

                                <td
                                    class="px-5 py-4
                                           text-center"
                                >

                                    <span
                                        class="inline-flex
                                               items-center gap-1
                                               rounded-lg
                                               bg-indigo-50
                                               px-3 py-1.5
                                               text-sm font-semibold
                                               text-indigo-700"
                                    >

                                        <i
                                            data-lucide="circle-dot"
                                            class="w-4 h-4"
                                        ></i>

                                        {{ number_format($location->radius) }} m

                                    </span>

                                </td>


                                {{-- KARYAWAN --}}

                                <td
                                    class="px-5 py-4
                                           text-center"
                                >

                                    <span
                                        class="inline-flex
                                               items-center gap-1.5
                                               text-sm
                                               font-semibold
                                               text-gray-700"
                                    >

                                        <i
                                            data-lucide="users"
                                            class="w-4 h-4
                                                   text-gray-400"
                                        ></i>

                                        {{ $location->employees_count }}

                                    </span>

                                </td>


                                {{-- STATUS --}}

                                <td
                                    class="px-5 py-4
                                           text-center"
                                >

                                    @if($location->status === 'active')

                                        <span
                                            class="inline-flex
                                                   items-center gap-1.5
                                                   rounded-full
                                                   bg-emerald-50
                                                   px-3 py-1.5
                                                   text-xs font-semibold
                                                   text-emerald-700"
                                        >

                                            <span
                                                class="w-1.5 h-1.5
                                                       rounded-full
                                                       bg-emerald-500"
                                            ></span>

                                            Aktif

                                        </span>

                                    @else

                                        <span
                                            class="inline-flex
                                                   items-center gap-1.5
                                                   rounded-full
                                                   bg-gray-100
                                                   px-3 py-1.5
                                                   text-xs font-semibold
                                                   text-gray-500"
                                        >

                                            <span
                                                class="w-1.5 h-1.5
                                                       rounded-full
                                                       bg-gray-400"
                                            ></span>

                                            Nonaktif

                                        </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}

                                <td
                                    class="px-5 py-4
                                           text-right"
                                >

                                    <div
                                        class="flex items-center
                                               justify-end gap-2"
                                    >

                                        {{-- TOGGLE STATUS --}}

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'admin.locations.toggle-status',
                                                $location
                                            ) }}"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                title="{{
                                                    $location->status === 'active'
                                                        ? 'Nonaktifkan'
                                                        : 'Aktifkan'
                                                }}"
                                                class="w-9 h-9
                                                       rounded-lg
                                                       flex items-center
                                                       justify-center
                                                       transition
                                                       {{
                                                            $location->status === 'active'
                                                                ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'
                                                                : 'bg-gray-100 text-gray-500 hover:bg-gray-200'
                                                       }}"
                                            >

                                                <i
                                                    data-lucide="{{
                                                        $location->status === 'active'
                                                            ? 'power'
                                                            : 'power-off'
                                                    }}"
                                                    class="w-4 h-4"
                                                ></i>

                                            </button>

                                        </form>


                                        {{-- EDIT --}}

                                        <a
                                            href="{{ route(
                                                'admin.locations.edit',
                                                $location
                                            ) }}"
                                            title="Edit"
                                            class="w-9 h-9
                                                   rounded-lg
                                                   bg-indigo-50
                                                   text-indigo-600
                                                   flex items-center
                                                   justify-center
                                                   hover:bg-indigo-100
                                                   transition"
                                        >

                                            <i
                                                data-lucide="pencil"
                                                class="w-4 h-4"
                                            ></i>

                                        </a>


                                        {{-- DELETE --}}

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'admin.locations.destroy',
                                                $location
                                            ) }}"
                                            onsubmit="
                                                return confirm(
                                                    'Yakin ingin menghapus lokasi ini?'
                                                );
                                            "
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                title="Hapus"
                                                class="w-9 h-9
                                                       rounded-lg
                                                       bg-red-50
                                                       text-red-600
                                                       flex items-center
                                                       justify-center
                                                       hover:bg-red-100
                                                       transition"
                                            >

                                                <i
                                                    data-lucide="trash-2"
                                                    class="w-4 h-4"
                                                ></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6 py-14
                                           text-center"
                                >

                                    <div
                                        class="flex flex-col
                                               items-center"
                                    >

                                        <div
                                            class="w-14 h-14
                                                   rounded-2xl
                                                   bg-gray-100
                                                   flex items-center
                                                   justify-center
                                                   mb-4"
                                        >

                                            <i
                                                data-lucide="map-pin-off"
                                                class="w-7 h-7
                                                       text-gray-400"
                                            ></i>

                                        </div>

                                        <div
                                            class="font-semibold
                                                   text-gray-600"
                                        >
                                            Belum ada lokasi
                                        </div>

                                        <div
                                            class="text-sm
                                                   text-gray-400
                                                   mt-1 mb-4"
                                        >
                                            Tambahkan lokasi kerja
                                            pertama Anda.
                                        </div>

                                        <a
                                            href="{{ route(
                                                'admin.locations.create'
                                            ) }}"
                                            style="
                                                background-color: #4f46e5;
                                                color: white;
                                            "
                                            class="inline-flex
                                                   items-center gap-2
                                                   px-4 py-2.5
                                                   rounded-lg
                                                   text-sm font-semibold
                                                   hover:opacity-90"
                                        >

                                            <i
                                                data-lucide="plus"
                                                class="w-4 h-4"
                                            ></i>

                                            Tambah Lokasi

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- ====================================================
                 FOOTER
            ==================================================== --}}

            @if($locations->count() > 0)

                <div
                    class="px-5 py-4
                           border-t border-gray-200
                           bg-gray-50"
                >

                    <div class="text-sm text-gray-500">

                        Menampilkan

                        <span
                            class="font-semibold text-gray-700"
                        >
                            {{ $locations->count() }}
                        </span>

                        lokasi

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>


{{-- ============================================================
     JAVASCRIPT
============================================================ --}}

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            const successAlert =
                document.getElementById(
                    'success-alert'
                );

            if (successAlert) {

                setTimeout(
                    function () {
                        closeSuccessAlert();
                    },
                    3000
                );

            }

            const errorAlert =
                document.getElementById(
                    'error-alert'
                );

            if (errorAlert) {

                setTimeout(
                    function () {
                        closeErrorAlert();
                    },
                    5000
                );

            }

        }
    );


    function closeSuccessAlert() {

        const alert =
            document.getElementById(
                'success-alert'
            );

        if (alert) {

            alert.style.transition =
                'opacity 0.4s ease';

            alert.style.opacity = '0';

            setTimeout(
                function () {
                    alert.remove();
                },
                400
            );

        }

    }


    function closeErrorAlert() {

        const alert =
            document.getElementById(
                'error-alert'
            );

        if (alert) {

            alert.style.transition =
                'opacity 0.4s ease';

            alert.style.opacity = '0';

            setTimeout(
                function () {
                    alert.remove();
                },
                400
            );

        }

    }

</script>


@endsection
