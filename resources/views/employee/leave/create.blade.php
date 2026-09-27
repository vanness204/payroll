@extends('layouts.employee')

@section('title', 'Ajukan Cuti')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center gap-3">

        <a
            href="{{ route('employee.leave.index') }}"
            class="rounded-xl border border-gray-200 bg-white p-2.5 text-gray-600 shadow-sm hover:bg-gray-50"
        >
            <i data-lucide="arrow-left" class="h-5 w-5"></i>
        </a>

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Ajukan Cuti
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Isi formulir pengajuan cuti dengan lengkap.
            </p>
        </div>

    </div>


    {{-- ERROR --}}
    @if($errors->any())

        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">

            <div class="flex items-center gap-2 font-semibold">
                <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                Pengajuan belum dapat dikirim
            </div>

            <ul class="mt-2 list-disc space-y-1 pl-6 text-sm">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- FORM --}}
    <form
        action="{{ route('employee.leave.store') }}"
        method="POST"
        enctype="multipart/form-data"
        x-data="leaveForm()"
        class="space-y-6"
    >

        @csrf


        {{-- INFORMASI --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-4">

                <h2 class="font-semibold text-gray-800">
                    Informasi Pengajuan
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Tentukan jenis dan periode cuti.
                </p>

            </div>


            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                {{-- JENIS CUTI --}}
                <div class="md:col-span-2">

                    <label
                        for="leave_type_id"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Jenis Cuti
                    </label>

                    <select
                        id="leave_type_id"
                        name="leave_type_id"
                        required
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            -- Pilih Jenis Cuti --
                        </option>

                        @foreach($leaveTypes as $leaveType)

                            <option
                                value="{{ $leaveType->id }}"
                                @selected(old('leave_type_id') == $leaveType->id)
                            >
                                {{ $leaveType->name }}
                                ({{ $leaveType->default_quota }} hari)
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- MULAI --}}
                <div>

                    <label
                        for="start_date"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ old('start_date') }}"
                        min="{{ now()->format('Y-m-d') }}"
                        required
                        x-model="startDate"
                        @change="calculateDays()"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- SELESAI --}}
                <div>

                    <label
                        for="end_date"
                        class="mb-2 block text-sm font-medium text-gray-700"
                    >
                        Tanggal Selesai
                    </label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ old('end_date') }}"
                        min="{{ now()->format('Y-m-d') }}"
                        required
                        x-model="endDate"
                        @change="calculateDays()"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- TOTAL HARI --}}
                <div class="md:col-span-2">

                    <div class="rounded-xl bg-indigo-50 p-4">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-indigo-700">
                                    Total Hari Cuti
                                </p>

                                <p class="mt-1 text-xs text-indigo-500">
                                    Perhitungan sementara berdasarkan tanggal.
                                </p>

                            </div>

                            <div class="text-right">

                                <span
                                    x-text="totalDays"
                                    class="text-3xl font-bold text-indigo-700"
                                >
                                    0
                                </span>

                                <span class="text-sm font-medium text-indigo-600">
                                    hari
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ALASAN --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-4">

                <h2 class="font-semibold text-gray-800">
                    Alasan Cuti
                </h2>

            </div>


            <div class="p-6">

                <label
                    for="reason"
                    class="mb-2 block text-sm font-medium text-gray-700"
                >
                    Alasan
                </label>

                <textarea
                    id="reason"
                    name="reason"
                    rows="5"
                    required
                    minlength="5"
                    maxlength="2000"
                    placeholder="Tuliskan alasan pengajuan cuti..."
                    class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                >{{ old('reason') }}</textarea>

                <p class="mt-2 text-xs text-gray-400">
                    Minimal 5 karakter.
                </p>

            </div>

        </div>


        {{-- LAMPIRAN --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-4">

                <h2 class="font-semibold text-gray-800">
                    Lampiran
                    <span class="font-normal text-gray-400">
                        (Opsional)
                    </span>
                </h2>

            </div>


            <div class="p-6">

                <input
                    type="file"
                    name="attachment"
                    accept=".jpg,.jpeg,.png,.pdf"
                    class="block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-indigo-50 file:px-4 file:py-3 file:font-medium file:text-indigo-700 hover:file:bg-indigo-100"
                >

                <p class="mt-2 text-xs text-gray-400">
                    Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                </p>

            </div>

        </div>


        {{-- ACTION --}}
        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

            <a
                href="{{ route('employee.leave.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700"
            >
                <i data-lucide="send" class="h-5 w-5"></i>
                Ajukan Cuti
            </button>

        </div>

    </form>

</div>


@push('scripts')

<script>
function leaveForm() {

    return {

        startDate: @json(old('start_date', '')),
        endDate: @json(old('end_date', '')),
        totalDays: 0,

        calculateDays() {

            if (!this.startDate || !this.endDate) {
                this.totalDays = 0;
                return;
            }

            const start = new Date(this.startDate);
            const end = new Date(this.endDate);

            if (end < start) {
                this.totalDays = 0;
                return;
            }

            const difference =
                end.getTime() - start.getTime();

            this.totalDays =
                Math.floor(
                    difference / (1000 * 60 * 60 * 24)
                ) + 1;
        },

        init() {
            this.calculateDays();
        }

    };
}


document.addEventListener('DOMContentLoaded', function () {

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});

</script>

@endpush

@endsection
