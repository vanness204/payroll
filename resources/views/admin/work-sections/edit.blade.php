@extends('layouts.admin')

@section('content')
<div class="p-4 md:p-6">
    <div class="max-w-3xl mx-auto space-y-6">

        <div>
            <a href="{{ route(
                request()->routeIs('hr.*')
                    ? 'hr.work-sections.index'
                    : 'admin.work-sections.index'
            ) }}"
               class="text-sm text-indigo-600 hover:text-indigo-800">
                &larr; Kembali ke Master Bagian Kerja
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-800">
                Edit Bagian Kerja
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi bagian kerja yang dipilih.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-gray-200 bg-white p-5 md:p-6">
            <form
                method="POST"
                action="{{ route(
                    request()->routeIs('hr.*')
                        ? 'hr.work-sections.update'
                        : 'admin.work-sections.update',
                    $workSection
                ) }}"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="code" class="mb-1 block text-sm font-medium text-gray-700">
                        Kode Bagian Kerja <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $workSection->code) }}"
                        maxlength="30"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">
                        Nama Bagian Kerja <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $workSection->name) }}"
                        maxlength="100"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">
                        Keterangan
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        maxlength="2000"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('description', $workSection->description) }}</textarea>
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Status <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="active" @selected(old('status', $workSection->status) === 'active')>
                            Aktif
                        </option>
                        <option value="inactive" @selected(old('status', $workSection->status) === 'inactive')>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route(
                            request()->routeIs('hr.*')
                                ? 'hr.work-sections.index'
                                : 'admin.work-sections.index'
                        ) }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
