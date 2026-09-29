@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>

        <a
            href="{{ route($routePrefix . '.index') }}"
            class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition mb-4"
        >
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Departemen
        </a>

        <h2 class="text-2xl font-bold text-slate-900">
            Tambah Departemen
        </h2>

        <p class="text-sm text-slate-500 mt-1">
            Tambahkan departemen baru ke dalam sistem.
        </p>

    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())

        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">

            <div class="flex items-start gap-3">

                <i data-lucide="circle-alert" class="w-5 h-5 flex-shrink-0"></i>

                <div>

                    <p class="text-sm font-semibold">
                        Terdapat kesalahan pada form.
                    </p>

                    <ul class="mt-2 text-sm list-disc list-inside space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif

    {{-- FORM --}}
    <form
        action="{{ route($routePrefix . '.store') }}"
        method="POST"
        class="bg-white rounded-2xl border border-slate-200 shadow-sm"
    >

        @csrf

        <div class="p-6 space-y-6">

            {{-- CODE --}}
            <div>

                <label
                    for="code"
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Kode Departemen
                    <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    placeholder="Contoh: PROD"
                    maxlength="20"
                    required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 uppercase focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"
                >

                <p class="text-xs text-slate-400 mt-2">
                    Gunakan kode singkat dan mudah dikenali.
                </p>

            </div>

            {{-- NAME --}}
            <div>

                <label
                    for="name"
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Nama Departemen
                    <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Produksi"
                    maxlength="255"
                    required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"
                >

            </div>

            {{-- DESCRIPTION --}}
            <div>

                <label
                    for="description"
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Deskripsi singkat mengenai departemen..."
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition resize-none"
                >{{ old('description') }}</textarea>

            </div>

            {{-- STATUS --}}
            <div>

                <label
                    for="status"
                    class="block text-sm font-semibold text-slate-700 mb-2"
                >
                    Status
                    <span class="text-red-500">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition"
                >

                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">

            <a
                href="{{ route($routePrefix . '.index') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-600 hover:bg-slate-50 transition"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition"
            >
                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Departemen
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const codeInput = document.getElementById('code');

    if (codeInput) {
        codeInput.addEventListener('input', function () {
            this.value = this.value
                .toUpperCase()
                .replace(/\s+/g, '');
        });
    }

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

});
</script>

@endsection
