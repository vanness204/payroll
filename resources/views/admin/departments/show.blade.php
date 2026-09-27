@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

{{-- HEADER --}}
<div>

    <a
        href="{{ route('admin.departments.index') }}"
        class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 transition mb-4"
    >
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Departemen
    </a>

    <h2 class="text-2xl font-bold text-slate-900">
        Detail Departemen
    </h2>

    <p class="text-sm text-slate-500 mt-1">
        Informasi lengkap departemen.
    </p>

</div>


{{-- DETAIL CARD --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

    <div class="p-6">

        <div class="flex items-start justify-between gap-4">

            <div>

                <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-sm font-bold">
                    {{ $department->code }}
                </div>

                <h3 class="text-2xl font-bold text-slate-900 mt-4">
                    {{ $department->name }}
                </h3>

            </div>


            @if ($department->status === 'active')

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">

                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>

                    Aktif

                </span>

            @else

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">

                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>

                    Nonaktif

                </span>

            @endif

        </div>


        <div class="mt-8 pt-6 border-t border-slate-100">

            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                Deskripsi
            </p>

            <p class="text-sm text-slate-600 mt-2 leading-relaxed">

                {{ $department->description ?: 'Belum ada deskripsi untuk departemen ini.' }}

            </p>

        </div>


        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="p-4 rounded-xl bg-slate-50">

                <p class="text-xs font-medium text-slate-400">
                    Dibuat
                </p>

                <p class="text-sm font-semibold text-slate-700 mt-1">
                    {{ $department->created_at?->format('d F Y H:i') }}
                </p>

            </div>


            <div class="p-4 rounded-xl bg-slate-50">

                <p class="text-xs font-medium text-slate-400">
                    Terakhir diperbarui
                </p>

                <p class="text-sm font-semibold text-slate-700 mt-1">
                    {{ $department->updated_at?->format('d F Y H:i') }}
                </p>

            </div>

        </div>

    </div>


    {{-- FOOTER --}}
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">

        <a
            href="{{ route('admin.departments.edit', $department->id) }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition"
        >

            <i data-lucide="pencil" class="w-4 h-4"></i>

            Edit Departemen

        </a>

    </div>

</div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function ()
{ if (typeof lucide !== 'undefined') { lucide.createIcons(); }
});

</script>

@endsection
