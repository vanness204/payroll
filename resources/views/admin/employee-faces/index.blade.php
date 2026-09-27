    @extends('layouts.admin')

    @section('content')

    <div
        x-data="faceRegistration()"
        x-init="init()"
        class="space-y-5"
    >

        {{-- =========================================================
            HEADER
        ========================================================== --}}
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                Registrasi Wajah
            </h1>

            <div class="flex items-center gap-2 mt-2 text-sm text-slate-500">
                <span>Karyawan</span>

                <i
                    data-lucide="chevron-right"
                    class="w-4 h-4"
                ></i>

                <span class="font-medium text-slate-700">
                    Registrasi Wajah
                </span>
            </div>
        </div>


        {{-- =========================================================
            FLASH SUCCESS
        ========================================================== --}}
        @if(session('success'))
            <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">

                <i
                    data-lucide="circle-check"
                    class="w-5 h-5 mt-0.5 flex-shrink-0"
                ></i>

                <div class="text-sm font-medium">
                    {{ session('success') }}
                </div>

            </div>
        @endif


        {{-- =========================================================
            FLASH ERROR
        ========================================================== --}}
        @if(session('error'))
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800">

                <i
                    data-lucide="circle-alert"
                    class="w-5 h-5 mt-0.5 flex-shrink-0"
                ></i>

                <div class="text-sm font-medium">
                    {{ session('error') }}
                </div>

            </div>
        @endif


        {{-- =========================================================
            STEP INDICATOR
        ========================================================== --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">

            <div class="relative">

                <div
                    class="hidden md:block absolute top-5 left-[12%] right-[12%] h-px bg-slate-200"
                ></div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-5 relative">

                    {{-- STEP 1 --}}
                    <div class="flex items-start gap-3">

                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                            :class="
                                step >= 1
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                    : 'bg-slate-100 text-slate-500'
                            "
                        >

                            <template x-if="step > 1">
                                <i
                                    data-lucide="check"
                                    class="w-5 h-5"
                                ></i>
                            </template>

                            <template x-if="step <= 1">
                                <span class="text-sm font-bold">1</span>
                            </template>

                        </div>

                        <div>
                            <p class="font-semibold text-sm text-slate-900">
                                Pilih Karyawan
                            </p>

                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Pilih karyawan yang akan diregistrasi wajahnya
                            </p>
                        </div>

                    </div>


                    {{-- STEP 2 --}}
                    <div class="flex items-start gap-3">

                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                            :class="
                                step >= 2
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                    : 'bg-slate-100 text-slate-500'
                            "
                        >

                            <template x-if="step > 2">
                                <i
                                    data-lucide="check"
                                    class="w-5 h-5"
                                ></i>
                            </template>

                            <template x-if="step <= 2">
                                <span class="text-sm font-bold">2</span>
                            </template>

                        </div>

                        <div>
                            <p class="font-semibold text-sm text-slate-900">
                                Ambil Wajah
                            </p>

                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Ambil foto wajah menggunakan kamera
                            </p>
                        </div>

                    </div>


                    {{-- STEP 3 --}}
                    <div class="flex items-start gap-3">

                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                            :class="
                                step >= 3
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                    : 'bg-slate-100 text-slate-500'
                            "
                        >

                            <template x-if="step > 3">
                                <i
                                    data-lucide="check"
                                    class="w-5 h-5"
                                ></i>
                            </template>

                            <template x-if="step <= 3">
                                <span class="text-sm font-bold">3</span>
                            </template>

                        </div>

                        <div>
                            <p class="font-semibold text-sm text-slate-900">
                                Verifikasi
                            </p>

                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Pastikan kualitas wajah sudah bagus
                            </p>
                        </div>

                    </div>


                    {{-- STEP 4 --}}
                    <div class="flex items-start gap-3">

                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 transition-all duration-300"
                            :class="
                                step >= 4
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                    : 'bg-slate-100 text-slate-500'
                            "
                        >

                            <template x-if="step >= 4">
                                <i
                                    data-lucide="check"
                                    class="w-5 h-5"
                                ></i>
                            </template>

                            <template x-if="step < 4">
                                <span class="text-sm font-bold">4</span>
                            </template>

                        </div>

                        <div>
                            <p class="font-semibold text-sm text-slate-900">
                                Simpan
                            </p>

                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                Simpan data wajah ke dalam sistem
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
            MAIN 3 COLUMN
        ========================================================== --}}
        <div class="face-main-grid">


            {{-- =====================================================
                LEFT : DATA KARYAWAN
            ====================================================== --}}
            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden"
            >

                <div class="px-5 py-4 border-b border-slate-100">

                    <div class="flex items-center gap-3">

                        <div
                            class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
                        >
                            <i
                                data-lucide="users"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>
                            <h2 class="font-bold text-base text-slate-900">
                                Data Karyawan
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Pilih karyawan untuk registrasi
                            </p>
                        </div>

                    </div>

                </div>


                {{-- SEARCH --}}
                <div class="p-4">

                    <div class="relative">

                        <i
                            data-lucide="search"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
                        ></i>

                        <input
                            type="text"
                            x-model="search"
                            placeholder="Cari nama atau NIK..."
                            class="w-full h-10 rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs text-slate-700 placeholder:text-slate-400 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >

                    </div>

                </div>


                {{-- EMPLOYEE LIST --}}
                <div class="px-3 pb-3">

                    <div class="space-y-1 max-h-[500px] overflow-y-auto pr-1 employee-scroll">

                        @forelse($employees ?? [] as $employee)

                            @php

                                $hasFace = $employee
                                    ->faces()
                                    ->where('is_active', true)
                                    ->exists();

                                $departmentName =
                                    optional($employee->departmentRelation)->name
                                    ?? $employee->department
                                    ?? '-';

                                $employeePhoto = $employee->photo
                                    ? asset('storage/' . $employee->photo)
                                    : null;

                            @endphp


                            <button
                                type="button"

                                x-show="
                                    '{{ strtolower($employee->name) }}'.includes(search.toLowerCase())
                                    ||
                                    '{{ strtolower($employee->nik) }}'.includes(search.toLowerCase())
                                "

                                @click="selectEmployee({
                                    id: {{ $employee->id }},
                                    name: @js($employee->name),
                                    nik: @js($employee->nik),
                                    department: @js($departmentName),
                                    photo: @js($employeePhoto),
                                    registered: {{ $hasFace ? 'true' : 'false' }}
                                })"

                                class="w-full text-left p-2.5 rounded-xl border transition-all duration-200 group"

                                :class="
                                    selectedEmployee &&
                                    selectedEmployee.id === {{ $employee->id }}
                                        ? 'bg-blue-50 border-blue-200 shadow-sm'
                                        : 'border-transparent hover:bg-slate-50 hover:border-slate-100'
                                "
                            >

                                <div class="flex items-center gap-3">

                                    {{-- PHOTO --}}
                                    <div
                                        class="w-11 h-11 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200"
                                    >

                                        @if($employee->photo)

                                            <img
                                                src="{{ asset('storage/'.$employee->photo) }}"
                                                alt="{{ $employee->name }}"
                                                class="w-full h-full object-cover"
                                            >

                                        @else

                                            <div
                                                class="w-full h-full flex items-center justify-center text-slate-400"
                                            >
                                                <i
                                                    data-lucide="user"
                                                    class="w-5 h-5"
                                                ></i>
                                            </div>

                                        @endif

                                    </div>


                                    {{-- INFO --}}
                                    <div class="min-w-0 flex-1">

                                        <p
                                            class="font-semibold text-xs text-slate-900 truncate"
                                        >
                                            {{ $employee->name }}
                                        </p>

                                        <p
                                            class="text-[11px] text-slate-500 mt-0.5"
                                        >
                                            {{ $employee->nik }}
                                        </p>

                                        <p
                                            class="text-[10px] text-slate-400 mt-0.5 truncate"
                                        >
                                            {{ $departmentName }}
                                        </p>

                                    </div>


                                    {{-- STATUS --}}
                                    <div class="flex-shrink-0">

                                        @if($hasFace)

                                            <div
                                                class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center"
                                                title="Wajah sudah terdaftar"
                                            >
                                                <i
                                                    data-lucide="check"
                                                    class="w-4 h-4"
                                                ></i>
                                            </div>

                                        @else

                                            <div
                                                class="w-7 h-7 rounded-full border border-slate-200 text-slate-300 flex items-center justify-center"
                                                title="Belum terdaftar"
                                            >
                                                <span
                                                    class="w-2.5 h-2.5 rounded-full border border-slate-300"
                                                ></span>
                                            </div>

                                        @endif

                                    </div>

                                </div>


                                @if($hasFace)

                                    <div
                                        class="mt-2 ml-14 inline-flex items-center gap-1.5 text-[10px] font-medium text-emerald-600"
                                    >

                                        <i
                                            data-lucide="shield-check"
                                            class="w-3 h-3"
                                        ></i>

                                        Wajah sudah terdaftar

                                    </div>

                                @endif

                            </button>

                        @empty

                            <div class="py-12 text-center">

                                <div
                                    class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400"
                                >
                                    <i
                                        data-lucide="users"
                                        class="w-7 h-7"
                                    ></i>
                                </div>

                                <p
                                    class="text-sm font-semibold text-slate-700 mt-4"
                                >
                                    Belum ada karyawan
                                </p>

                                <p
                                    class="text-xs text-slate-400 mt-1"
                                >
                                    Tambahkan data karyawan terlebih dahulu.
                                </p>

                            </div>

                        @endforelse

                    </div>


                    @if(($employees ?? collect())->count() > 0)

                        <button
                            type="button"
                            class="w-full mt-3 h-10 rounded-xl border border-slate-200 text-xs font-semibold text-blue-600 hover:bg-blue-50 transition flex items-center justify-center gap-2"
                        >

                            Lihat Semua Karyawan

                            <i
                                data-lucide="arrow-right"
                                class="w-4 h-4"
                            ></i>

                        </button>

                    @endif

                </div>

            </div>


            {{-- =====================================================
                CENTER : CAMERA
            ====================================================== --}}
            <div
                class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden"
            >

                {{-- CAMERA HEADER --}}
                <div
                    class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
                        >
                            <i
                                data-lucide="scan-face"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="font-bold text-lg text-slate-900">
                                Ambil Wajah
                            </h2>

                            <p class="text-xs text-slate-500 mt-0.5">
                                Posisikan wajah di dalam oval
                            </p>

                        </div>

                    </div>


                    {{-- CAMERA STATUS --}}
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium flex-shrink-0"
                        :class="
                            cameraActive
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'bg-red-50 text-red-700'
                        "
                    >

                        <span
                            class="w-2 h-2 rounded-full"
                            :class="
                                cameraActive
                                    ? 'bg-emerald-500 animate-pulse'
                                    : 'bg-red-500'
                            "
                        ></span>

                        <span
                            x-text="
                                cameraActive
                                    ? 'Kamera Aktif'
                                    : 'Kamera Tidak Aktif'
                            "
                        >
                            Kamera Tidak Aktif
                        </span>

                    </div>

                </div>


                <div class="p-5">

                    {{-- =================================================
                        CAMERA BOX
                        UKURAN SEDANG
                    ================================================== --}}
                    <div class="camera-wrapper">

                        <div class="camera-box">

                            {{-- VIDEO --}}
                            <video
                                x-ref="video"
                                autoplay
                                playsinline
                                muted
                                class="camera-video"
                            ></video>


                            {{-- CAPTURED IMAGE --}}
                            <img
                                x-show="capturedImage"
                                x-cloak
                                :src="capturedImage"
                                alt="Foto hasil capture"
                                class="camera-video"
                            >


                            {{-- OVERLAY --}}
                            <div
                                class="absolute inset-0 pointer-events-none camera-overlay"
                            ></div>


                            {{-- FACE GUIDE --}}
                            <div
                                class="absolute inset-0 flex items-center justify-center pointer-events-none"
                            >

                                <div
                                    class="face-guide"
                                    :class="
                                        faceInsideFrame
                                            ? 'face-guide-success'
                                            : ''
                                    "
                                >

                                    <span class="corner corner-tl"></span>
                                    <span class="corner corner-tr"></span>
                                    <span class="corner corner-bl"></span>
                                    <span class="corner corner-br"></span>

                                    <div
                                        class="face-oval"
                                        :class="
                                            faceInsideFrame
                                                ? 'face-oval-success'
                                                : ''
                                        "
                                    ></div>

                                </div>

                            </div>


                            {{-- SELECT EMPLOYEE --}}
                            <div
                                x-show="!selectedEmployee && !cameraError"
                                x-cloak
                                class="absolute bottom-5 left-1/2 -translate-x-1/2"
                            >

                                <div
                                    class="px-4 py-2 rounded-full bg-slate-950/70 backdrop-blur-md text-white text-xs font-medium whitespace-nowrap shadow-lg"
                                >
                                    Pilih karyawan terlebih dahulu
                                </div>

                            </div>


                            {{-- FACE DETECTION STATUS --}}
                            <div
                                x-show="selectedEmployee && cameraActive && !capturedImage && !cameraError"
                                x-cloak
                                class="absolute bottom-5 left-1/2 -translate-x-1/2"
                            >

                                <div
                                    class="px-4 py-2 rounded-full backdrop-blur-md text-xs font-semibold whitespace-nowrap shadow-lg transition-all duration-300"
                                    :class="
                                        faceInsideFrame
                                            ? 'bg-emerald-500/90 text-white'
                                            : faceDetected
                                                ? 'bg-amber-500/90 text-white'
                                                : 'bg-slate-950/75 text-white'
                                    "
                                >

                                    <span x-text="detectionMessage">
                                        Mencari wajah...
                                    </span>

                                </div>

                            </div>


                            {{-- CAPTURE SUCCESS --}}
                            <div
                                x-show="capturedImage"
                                x-cloak
                                class="absolute bottom-4 left-4 right-4 z-20"
                            >

                                <div
                                    class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-slate-950/80 backdrop-blur-md border border-white/10 shadow-2xl"
                                >

                                    <div class="flex items-center gap-3 min-w-0">

                                        <div
                                            class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0"
                                        >

                                            <i
                                                data-lucide="check"
                                                class="w-5 h-5"
                                            ></i>

                                        </div>

                                        <div class="min-w-0">

                                            <p
                                                class="text-sm font-bold text-white leading-tight"
                                            >
                                                Foto berhasil diambil
                                            </p>

                                            <p
                                                class="text-[10px] text-emerald-300 mt-0.5"
                                            >
                                                Wajah berhasil ditangkap
                                            </p>

                                        </div>

                                    </div>


                                    <div
                                        class="h-10 w-px bg-white/15 flex-shrink-0"
                                    ></div>


                                    <div
                                        x-show="selectedEmployee"
                                        class="flex items-center gap-2 min-w-0"
                                    >

                                        <div
                                            class="w-9 h-9 rounded-full bg-white/10 border border-white/10 text-white flex items-center justify-center flex-shrink-0"
                                        >

                                            <i
                                                data-lucide="user"
                                                class="w-4 h-4"
                                            ></i>

                                        </div>

                                        <div class="min-w-0">

                                            <p
                                                class="text-[9px] uppercase tracking-wider text-slate-400"
                                            >
                                                Karyawan
                                            </p>

                                            <p
                                                class="text-sm font-bold text-white truncate max-w-[150px]"
                                                x-text="selectedEmployee ? selectedEmployee.name : ''"
                                            ></p>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- CAMERA ERROR --}}
                            <div
                                x-show="cameraError"
                                x-cloak
                                class="absolute inset-0 flex items-center justify-center bg-slate-950/95 p-6 z-30"
                            >

                                <div
                                    class="text-center text-white max-w-sm"
                                >

                                    <div
                                        class="w-16 h-16 mx-auto rounded-2xl bg-red-500/10 flex items-center justify-center"
                                    >
                                        <i
                                            data-lucide="camera-off"
                                            class="w-8 h-8 text-red-400"
                                        ></i>
                                    </div>

                                    <p class="font-semibold mt-4">
                                        Kamera tidak dapat digunakan
                                    </p>

                                    <p
                                        class="text-sm text-slate-300 mt-2"
                                        x-text="cameraError"
                                    ></p>

                                    <button
                                        type="button"
                                        @click="startCamera()"
                                        class="mt-5 px-4 py-2 rounded-lg bg-white text-slate-800 text-xs font-semibold"
                                    >
                                        Aktifkan Kamera
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- DETECTION STATUS --}}
                    <div
                        class="mt-4 rounded-xl border px-4 py-3 transition-all duration-300"
                        :class="
                            faceInsideFrame
                                ? 'border-emerald-200 bg-emerald-50'
                                : faceDetected
                                    ? 'border-amber-200 bg-amber-50'
                                    : 'border-slate-200 bg-slate-50'
                        "
                    >

                        <div class="flex items-center gap-3">

                            <div
                                class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0"
                                :class="
                                    faceInsideFrame
                                        ? 'bg-emerald-100 text-emerald-600'
                                        : faceDetected
                                            ? 'bg-amber-100 text-amber-600'
                                            : 'bg-slate-200 text-slate-500'
                                "
                            >

                                <i
                                    :data-lucide="
                                        faceInsideFrame
                                            ? 'scan-face'
                                            : faceDetected
                                                ? 'move'
                                                : 'scan'
                                    "
                                    class="w-4 h-4"
                                ></i>

                            </div>

                            <div class="min-w-0">

                                <p
                                    class="text-xs font-semibold"
                                    :class="
                                        faceInsideFrame
                                            ? 'text-emerald-800'
                                            : faceDetected
                                                ? 'text-amber-800'
                                                : 'text-slate-700'
                                    "
                                    x-text="detectionTitle"
                                >
                                    Deteksi wajah
                                </p>

                                <p
                                    class="text-[11px] mt-0.5"
                                    :class="
                                        faceInsideFrame
                                            ? 'text-emerald-700'
                                            : faceDetected
                                                ? 'text-amber-700'
                                                : 'text-slate-500'
                                    "
                                    x-text="detectionDetail"
                                >
                                    Sistem akan mendeteksi wajah secara otomatis.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- CAMERA BUTTONS --}}
                    <div class="grid grid-cols-2 gap-3 mt-4">

                        <button
                            type="button"
                            @click="capturePhoto(true)"
                            :disabled="
                                !selectedEmployee ||
                                !cameraActive ||
                                saving
                            "
                            class="h-11 rounded-xl bg-blue-600 text-white font-semibold text-sm flex items-center justify-center gap-2 transition hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed"
                        >

                            <i
                                data-lucide="camera"
                                class="w-4 h-4"
                            ></i>

                            Ambil Foto

                        </button>


                        <button
                            type="button"
                            @click="resetCamera()"
                            :disabled="saving"
                            class="h-11 rounded-xl border border-slate-200 bg-white text-slate-700 font-semibold text-sm flex items-center justify-center gap-2 transition hover:bg-slate-50 hover:border-slate-300 disabled:opacity-50"
                        >

                            <i
                                data-lucide="rotate-ccw"
                                class="w-4 h-4"
                            ></i>

                            Reset Kamera

                        </button>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                RIGHT : PANDUAN + QUALITY
            ====================================================== --}}
            <div class="space-y-4">


                {{-- PANDUAN --}}
                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4"
                >

                    <div class="flex items-center justify-between">

                        <h3 class="font-semibold text-sm text-slate-900">
                            Panduan
                        </h3>

                        <span
                            class="text-[10px] font-medium text-slate-400"
                        >
                            Wajib diperhatikan
                        </span>

                    </div>


                    <div class="space-y-4 mt-4">

                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0"
                            >
                                <i
                                    data-lucide="user-round"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>
                            </div>

                            <p
                                class="text-xs text-slate-600 leading-relaxed pt-1.5"
                            >
                                Pastikan wajah menghadap lurus ke kamera
                            </p>

                        </div>


                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0"
                            >
                                <i
                                    data-lucide="sun"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>
                            </div>

                            <p
                                class="text-xs text-slate-600 leading-relaxed pt-1.5"
                            >
                                Pastikan pencahayaan cukup
                            </p>

                        </div>


                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0"
                            >
                                <i
                                    data-lucide="glasses"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>
                            </div>

                            <p
                                class="text-xs text-slate-600 leading-relaxed pt-1.5"
                            >
                                Jangan memakai kacamata
                            </p>

                        </div>


                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0"
                            >
                                <i
                                    data-lucide="shield-check"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>
                            </div>

                            <p
                                class="text-xs text-slate-600 leading-relaxed pt-1.5"
                            >
                                Jangan memakai masker
                            </p>

                        </div>


                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0"
                            >
                                <i
                                    data-lucide="move-horizontal"
                                    class="w-4 h-4 text-emerald-600"
                                ></i>
                            </div>

                            <p
                                class="text-xs text-slate-600 leading-relaxed pt-1.5"
                            >
                                Jarak ideal sekitar 50–80 cm
                            </p>

                        </div>

                    </div>

                </div>


                {{-- QUALITY --}}
                <div
                    class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4"
                >

                    <div class="flex items-center justify-between">

                        <h3 class="font-semibold text-sm text-slate-900">
                            Kualitas
                        </h3>

                        <span
                            class="text-xs font-bold"
                            :class="
                                quality >= 85
                                    ? 'text-emerald-600'
                                    : quality >= 60
                                        ? 'text-amber-600'
                                        : 'text-slate-400'
                            "
                            x-text="
                                quality >= 85
                                    ? 'Sangat Bagus'
                                    : quality >= 60
                                        ? 'Cukup'
                                        : 'Belum Siap'
                            "
                        >
                            Belum Siap
                        </span>

                    </div>


                    <div
                        class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden mt-4"
                    >

                        <div
                            class="h-full rounded-full transition-all duration-300"
                            :class="
                                quality >= 85
                                    ? 'bg-emerald-500'
                                    : quality >= 60
                                        ? 'bg-amber-500'
                                        : 'bg-slate-300'
                            "
                            :style="'width:' + quality + '%'"
                        ></div>

                    </div>


                    <div class="flex items-center justify-between mt-2">

                        <span class="text-[10px] text-slate-400">
                            0%
                        </span>

                        <span
                            class="text-xs font-bold text-slate-600"
                            x-text="quality + '%'"
                        >
                            0%
                        </span>

                        <span class="text-[10px] text-slate-400">
                            100%
                        </span>

                    </div>


                    <p
                        class="text-xs text-slate-500 mt-3 leading-relaxed"
                        x-text="qualityMessage"
                    >
                        Pilih karyawan terlebih dahulu.
                    </p>

                </div>


                {{-- SELECTED EMPLOYEE --}}
                <div
                    x-show="selectedEmployee"
                    x-cloak
                    class="rounded-2xl border border-blue-100 bg-blue-50 p-4"
                >

                    <p
                        class="text-[10px] font-bold uppercase tracking-wider text-blue-600"
                    >
                        Karyawan Dipilih
                    </p>

                    <div class="flex items-center gap-3 mt-3">

                        <div
                            class="w-12 h-12 rounded-xl overflow-hidden bg-white border border-blue-100 flex-shrink-0"
                        >

                            <template x-if="selectedEmployee?.photo">

                                <img
                                    :src="selectedEmployee.photo"
                                    class="w-full h-full object-cover"
                                    alt="Foto karyawan"
                                >

                            </template>

                            <template x-if="!selectedEmployee?.photo">

                                <div
                                    class="w-full h-full flex items-center justify-center text-slate-400"
                                >
                                    <i
                                        data-lucide="user"
                                        class="w-5 h-5"
                                    ></i>
                                </div>

                            </template>

                        </div>

                        <div class="min-w-0">

                            <p
                                class="font-bold text-sm text-slate-900 truncate"
                                x-text="selectedEmployee?.name"
                            ></p>

                            <p
                                class="text-xs text-slate-500 mt-1 truncate"
                                x-text="
                                    (selectedEmployee?.nik || '-') +
                                    ' • ' +
                                    (selectedEmployee?.department || '-')
                                "
                            ></p>

                        </div>

                    </div>


                    <div
                        x-show="selectedEmployee?.registered"
                        class="mt-3 pt-3 border-t border-blue-100"
                    >

                        <div class="flex items-start gap-2">

                            <i
                                data-lucide="shield-check"
                                class="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5"
                            ></i>

                            <p
                                class="text-[11px] text-blue-700 leading-relaxed"
                            >
                                Wajah karyawan sudah terdaftar. Registrasi baru
                                akan menggantikan data wajah aktif sebelumnya.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================================================
            BOTTOM ACTION
        ========================================================== --}}
        <div
            class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4"
        >

            <div class="flex items-start gap-3">

                <div
                    class="w-9 h-9 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0"
                >
                    <i
                        data-lucide="info"
                        class="w-5 h-5 text-amber-600"
                    ></i>
                </div>

                <div>

                    <p class="font-semibold text-sm text-amber-900">
                        Perhatian
                    </p>

                    <p
                        class="text-xs text-amber-700 mt-1 leading-relaxed"
                    >
                        Sistem akan mendeteksi wajah secara otomatis. Pastikan
                        wajah berada di dalam oval dan pencahayaan cukup sebelum
                        foto diambil.
                    </p>

                </div>

            </div>


            <button
                type="button"
                @click="goToVerification()"
                :disabled="
                    !selectedEmployee ||
                    !capturedImage ||
                    saving
                "
                class="h-11 px-5 rounded-xl font-semibold text-sm flex items-center justify-center gap-2 transition-all whitespace-nowrap bg-blue-600 text-white hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none disabled:cursor-not-allowed"
            >

                Lanjut ke Verifikasi

                <i
                    data-lucide="arrow-right"
                    class="w-4 h-4"
                ></i>

            </button>

        </div>


        {{-- =========================================================
            VERIFICATION MODAL
        ========================================================== --}}
        <div
            x-show="showVerification"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            @keydown.escape.window="closeVerification()"
        >

            {{-- BACKDROP --}}
            <div
                class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"
                @click="closeVerification()"
            ></div>


            {{-- MODAL --}}
            <div
                 class="relative w-full max-w-xl max-h-[90vh] overflow-y-auto bg-white rounded-2xl shadow-2xl modal-scroll"
>

                {{-- HEADER --}}
                <div
                    class="px-6 py-5 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"
                        >
                            <i
                                data-lucide="scan-face"
                                class="w-5 h-5"
                            ></i>
                        </div>

                        <div>

                            <h2 class="text-lg font-bold text-slate-900">
                                Verifikasi Wajah
                            </h2>

                            <p class="text-xs text-slate-500 mt-1">
                                Periksa kembali foto sebelum disimpan.
                            </p>

                        </div>

                    </div>


                    <button
                        type="button"
                        @click="closeVerification()"
                        class="w-9 h-9 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center transition"
                    >
                        <i
                            data-lucide="x"
                            class="w-5 h-5"
                        ></i>
                    </button>

                </div>


                {{-- BODY --}}
                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- PHOTO --}}
                        <div>

                            <p
                                class="text-xs font-semibold text-slate-700 mb-2"
                            >
                                Foto Wajah
                            </p>

                           <div
                            class="w-full max-h-[320px] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 flex items-center justify-center"
                                >

                                <img
                                    :src="capturedImage"
                                    alt="Foto wajah"
                                    class="max-w-full max-h-[320px] w-auto h-auto object-contain"
                                >

                            </div>

                        </div>


                        {{-- INFO --}}
                        <div class="space-y-4">

                            <div
                                class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="w-11 h-11 rounded-full bg-emerald-100 flex items-center justify-center"
                                    >
                                        <i
                                            data-lucide="scan-face"
                                            class="w-5 h-5 text-emerald-600"
                                        ></i>
                                    </div>

                                    <div>

                                        <p
                                            class="font-semibold text-sm text-emerald-900"
                                        >
                                            Wajah terdeteksi
                                        </p>

                                        <p
                                            class="text-xs text-emerald-700 mt-1"
                                        >
                                            Foto siap untuk disimpan.
                                        </p>

                                    </div>

                                </div>

                            </div>


                            <div
                                class="rounded-2xl border border-slate-200 divide-y divide-slate-100"
                            >

                                <div
                                    class="px-4 py-3 flex items-center justify-between gap-4"
                                >

                                    <span class="text-xs text-slate-500">
                                        Karyawan
                                    </span>

                                    <span
                                        class="text-xs font-semibold text-slate-900 text-right"
                                        x-text="selectedEmployee?.name"
                                    ></span>

                                </div>


                                <div
                                    class="px-4 py-3 flex items-center justify-between gap-4"
                                >

                                    <span class="text-xs text-slate-500">
                                        NIK
                                    </span>

                                    <span
                                        class="text-xs font-semibold text-slate-900"
                                        x-text="selectedEmployee?.nik"
                                    ></span>

                                </div>


                                <div
                                    class="px-4 py-3 flex items-center justify-between gap-4"
                                >

                                    <span class="text-xs text-slate-500">
                                        Kualitas
                                    </span>

                                    <span
                                        class="text-xs font-bold text-emerald-600"
                                        x-text="quality + '%'"
                                    ></span>

                                </div>


                                <div
                                    class="px-4 py-3 flex items-center justify-between gap-4"
                                >

                                    <span class="text-xs text-slate-500">
                                        Deteksi
                                    </span>

                                    <span
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600"
                                    >

                                        <span
                                            class="w-2 h-2 rounded-full bg-emerald-500"
                                        ></span>

                                        Wajah valid

                                    </span>

                                </div>

                            </div>


                            <div
                                class="rounded-xl border border-amber-200 bg-amber-50 p-3"
                            >

                                <div class="flex items-start gap-2">

                                    <i
                                        data-lucide="triangle-alert"
                                        class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5"
                                    ></i>

                                    <p
                                        class="text-[11px] text-amber-700 leading-relaxed"
                                    >
                                        Pastikan foto merupakan wajah karyawan
                                        yang benar sebelum menyimpan data
                                        registrasi.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- FOOTER --}}
                <div
                    class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-3 bg-slate-50/50"
                >

                    <button
                        type="button"
                        @click="retakePhoto()"
                        :disabled="saving"
                        class="h-11 px-5 rounded-xl border border-slate-200 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 transition disabled:opacity-50"
                    >

                        <span class="flex items-center gap-2">

                            <i
                                data-lucide="camera"
                                class="w-4 h-4"
                            ></i>

                            Ambil Ulang

                        </span>

                    </button>


                    <button
                        type="button"
                        @click="saveRegistration()"
                        :disabled="saving"
                        class="h-11 px-5 rounded-xl bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 disabled:bg-blue-300 transition flex items-center justify-center gap-2"
                    >

                        <i
                            x-show="!saving"
                            data-lucide="save"
                            class="w-4 h-4"
                        ></i>

                        <i
                            x-show="saving"
                            data-lucide="loader-circle"
                            class="w-4 h-4 animate-spin"
                        ></i>

                        <span
                            x-text="
                                saving
                                    ? 'Menyimpan...'
                                    : 'Simpan Registrasi'
                            "
                        >
                            Simpan Registrasi
                        </span>

                    </button>

                </div>

            </div>

        </div>


        {{-- CANVAS --}}
        <canvas
            x-ref="canvas"
            class="hidden"
        ></canvas>

    </div>


    {{-- =============================================================
        FACE API
    ============================================================== --}}
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>


    <script>

    function faceRegistration() {

        return {

            /* =====================================================
            STATE
            ====================================================== */

            step: 1,

            search: '',

            selectedEmployee: null,

            cameraStream: null,

            cameraActive: false,

            cameraError: '',

            capturedImage: null,

            quality: 0,

            qualityMessage:
                'Pilih karyawan terlebih dahulu.',

            showVerification: false,

            saving: false,


            /* FACE DETECTION */

            faceApiReady: false,

            detecting: false,

            detectionTimer: null,

            faceDetected: false,

            faceInsideFrame: false,

            detectionMessage:
                'Pilih karyawan terlebih dahulu.',

            detectionTitle:
                'Deteksi wajah',

            detectionDetail:
                'Sistem akan mendeteksi wajah secara otomatis.',

            autoCaptureLocked: false,

            stableFrames: 0,


            /* =====================================================
            INIT
            ====================================================== */

            async init() {

                this.refreshIcons();

                /*
                * PENTING:
                * Kamera dijalankan terlebih dahulu.
                * Jangan menunggu face-api selesai.
                */

                await this.startCamera();

                /*
                * Face API dimuat setelah kamera.
                */

                await this.loadFaceApi();

                /*
                * Kalau kamera sudah aktif,
                * mulai deteksi.
                */

                if (
                    this.cameraActive &&
                    this.faceApiReady
                ) {

                    this.startFaceDetection();

                }

                this.refreshIcons();

            },


            /* =====================================================
            REFRESH ICON
            ====================================================== */

            refreshIcons() {

                this.$nextTick(() => {

                    if (
                        typeof lucide !== 'undefined'
                    ) {

                        lucide.createIcons();

                    }

                });

            },


            /* =====================================================
            LOAD FACE API
            ====================================================== */

            async loadFaceApi() {

                try {

                    if (
                        typeof faceapi === 'undefined'
                    ) {

                        throw new Error(
                            'Library face detection gagal dimuat.'
                        );

                    }


                    this.detectionMessage =
                        'Memuat sistem deteksi wajah...';

                    this.detectionTitle =
                        'Menyiapkan deteksi';

                    this.detectionDetail =
                        'Sistem sedang menyiapkan pendeteksi wajah.';


                    const MODEL_URL =
                        'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';


                    await faceapi.nets.tinyFaceDetector.loadFromUri(
                        MODEL_URL
                    );


                    this.faceApiReady =
                        true;


                    this.detectionMessage =
                        this.selectedEmployee
                            ? 'Mencari wajah...'
                            : 'Pilih karyawan terlebih dahulu.';


                    this.detectionTitle =
                        this.selectedEmployee
                            ? 'Mencari wajah'
                            : 'Deteksi wajah siap';


                    this.detectionDetail =
                        this.selectedEmployee
                            ? 'Arahkan wajah ke dalam oval hijau.'
                            : 'Pilih karyawan lalu posisikan wajah di dalam oval.';


                    if (this.cameraActive) {

                        this.startFaceDetection();

                    }


                    this.refreshIcons();

                }

                catch (error) {

                    console.error(
                        'Face API error:',
                        error
                    );


                    this.faceApiReady =
                        false;


                    this.detectionMessage =
                        'Deteksi wajah tidak tersedia';


                    this.detectionTitle =
                        'Deteksi otomatis gagal';


                    this.detectionDetail =
                        'Kamera tetap dapat digunakan. Face detection otomatis tidak tersedia.';


                    this.qualityMessage =
                        'Sistem deteksi wajah gagal dimuat.';


                    this.refreshIcons();

                }

            },


            /* =====================================================
            START CAMERA
            ====================================================== */

            async startCamera() {

                this.cameraError = '';


                try {

                    /*
                    * Browser check
                    */

                    if (
                        !navigator.mediaDevices ||
                        !navigator.mediaDevices.getUserMedia
                    ) {

                        throw new Error(
                            'Browser tidak mendukung akses kamera.'
                        );

                    }


                    /*
                    * Stop kamera lama
                    */

                    if (this.cameraStream) {

                        this.stopCamera();

                    }


                    /*
                    * REQUEST CAMERA
                    */

                    const stream =
                        await navigator.mediaDevices.getUserMedia({

                            video: {

                                facingMode: {
                                    ideal: 'user'
                                },

                                width: {
                                    ideal: 1280
                                },

                                height: {
                                    ideal: 720
                                }

                            },

                            audio: false

                        });


                    this.cameraStream =
                        stream;


                    const video =
                        this.$refs.video;


                    if (!video) {

                        throw new Error(
                            'Elemen kamera tidak ditemukan.'
                        );

                    }


                    video.srcObject =
                        stream;


                    video.muted =
                        true;


                    video.autoplay =
                        true;


                    video.playsInline =
                        true;


                    /*
                    * Tunggu video siap
                    */

                    await new Promise(
                        (resolve, reject) => {

                            let timeout =
                                setTimeout(
                                    () => {

                                        reject(
                                            new Error(
                                                'Kamera terlalu lama untuk siap.'
                                            )
                                        );

                                    },
                                    10000
                                );


                            if (
                                video.readyState >= 1
                            ) {

                                clearTimeout(
                                    timeout
                                );

                                resolve();

                                return;

                            }


                            video.onloadedmetadata =
                                () => {

                                    clearTimeout(
                                        timeout
                                    );

                                    resolve();

                                };

                        }
                    );


                    /*
                    * Play video
                    */

                    try {

                        await video.play();

                    }

                    catch (playError) {

                        console.warn(
                            'Video play warning:',
                            playError
                        );

                    }


                    /*
                    * Status aktif
                    */

                    this.cameraActive =
                        true;


                    this.cameraError =
                        '';


                    this.quality =
                        0;


                    this.faceDetected =
                        false;


                    this.faceInsideFrame =
                        false;


                    this.autoCaptureLocked =
                        false;


                    this.stableFrames =
                        0;


                    this.detectionMessage =
                        this.selectedEmployee
                            ? (
                                this.faceApiReady
                                    ? 'Mencari wajah...'
                                    : 'Kamera aktif'
                            )
                            : 'Pilih karyawan terlebih dahulu.';


                    this.detectionTitle =
                        this.selectedEmployee
                            ? 'Mencari wajah'
                            : 'Deteksi wajah';


                    this.detectionDetail =
                        this.selectedEmployee
                            ? 'Arahkan wajah ke dalam oval hijau.'
                            : 'Pilih karyawan lalu posisikan wajah.';


                    /*
                    * Mulai deteksi kalau API sudah siap
                    */

                    if (
                        this.faceApiReady
                    ) {

                        this.startFaceDetection();

                    }


                    this.refreshIcons();

                }

                catch (error) {

                    console.error(
                        'Camera error:',
                        error
                    );


                    this.cameraActive =
                        false;


                    this.cameraError =
                        this.getCameraErrorMessage(
                            error
                        );


                    this.stopFaceDetection();


                    if (this.cameraStream) {

                        this.cameraStream
                            .getTracks()
                            .forEach(
                                track =>
                                    track.stop()
                            );

                        this.cameraStream =
                            null;

                    }


                    this.refreshIcons();

                }

            },


            /* =====================================================
            CAMERA ERROR
            ====================================================== */

            getCameraErrorMessage(error) {

                if (!error) {

                    return 'Kamera tidak dapat digunakan.';

                }


                if (
                    error.name ===
                    'NotAllowedError'
                ) {

                    return 'Akses kamera ditolak. Izinkan kamera pada Chrome lalu klik Aktifkan Kamera.';

                }


                if (
                    error.name ===
                    'PermissionDeniedError'
                ) {

                    return 'Akses kamera ditolak. Izinkan kamera pada Chrome lalu coba lagi.';

                }


                if (
                    error.name ===
                    'NotFoundError'
                ) {

                    return 'Kamera tidak ditemukan pada perangkat ini.';

                }


                if (
                    error.name ===
                    'DevicesNotFoundError'
                ) {

                    return 'Perangkat kamera tidak ditemukan.';

                }


                if (
                    error.name ===
                    'NotReadableError'
                ) {

                    return 'Kamera sedang digunakan oleh aplikasi lain. Tutup aplikasi seperti Zoom, Teams, WhatsApp, atau aplikasi kamera lain.';

                }


                if (
                    error.name ===
                    'TrackStartError'
                ) {

                    return 'Kamera tidak dapat dimulai. Pastikan kamera tidak digunakan aplikasi lain.';

                }


                if (
                    error.name ===
                    'SecurityError'
                ) {

                    return 'Browser memblokir akses kamera karena alasan keamanan.';

                }


                return error.message ||
                    'Kamera tidak dapat digunakan.';

            },


            /* =====================================================
            SELECT EMPLOYEE
            ====================================================== */

            selectEmployee(employee) {

                this.selectedEmployee =
                    employee;


                this.step =
                    1;


                this.capturedImage =
                    null;


                this.showVerification =
                    false;


                this.autoCaptureLocked =
                    false;


                this.stableFrames =
                    0;


                this.faceDetected =
                    false;


                this.faceInsideFrame =
                    false;


                this.quality =
                    0;


                this.qualityMessage =
                    employee.registered
                        ? 'Wajah sudah terdaftar. Registrasi ulang dapat dilakukan.'
                        : 'Posisikan wajah di dalam oval.';


                this.detectionMessage =
                    this.cameraActive
                        ? (
                            this.faceApiReady
                                ? 'Mencari wajah...'
                                : 'Kamera aktif'
                        )
                        : 'Kamera belum aktif.';


                this.detectionTitle =
                    this.cameraActive
                        ? 'Mencari wajah'
                        : 'Kamera tidak aktif';


                this.detectionDetail =
                    this.cameraActive
                        ? 'Arahkan wajah ke dalam oval hijau.'
                        : 'Aktifkan kamera terlebih dahulu.';


                if (
                    this.cameraActive &&
                    this.faceApiReady
                ) {

                    this.startFaceDetection();

                }


                this.refreshIcons();

            },


            /* =====================================================
            FACE DETECTION LOOP
            ====================================================== */

            startFaceDetection() {

                this.stopFaceDetection();


                if (
                    !this.faceApiReady ||
                    !this.cameraActive
                ) {

                    return;

                }


                this.detectionTimer =
                    setInterval(
                        () => {

                            this.detectFace();

                        },
                        300
                    );

            },


            stopFaceDetection() {

                if (
                    this.detectionTimer
                ) {

                    clearInterval(
                        this.detectionTimer
                    );

                    this.detectionTimer =
                        null;

                }

            },


            /* =====================================================
            DETECT FACE
            ====================================================== */

            async detectFace() {

                if (
                    this.detecting ||
                    !this.faceApiReady ||
                    !this.cameraActive ||
                    !this.selectedEmployee ||
                    this.capturedImage ||
                    this.autoCaptureLocked
                ) {

                    return;

                }


                const video =
                    this.$refs.video;


                if (
                    !video ||
                    video.readyState < 2 ||
                    !video.videoWidth ||
                    !video.videoHeight
                ) {

                    return;

                }


                this.detecting =
                    true;


                try {

                    const detection =
                        await faceapi.detectSingleFace(

                            video,

                            new faceapi.TinyFaceDetectorOptions({

                                inputSize: 320,

                                scoreThreshold: 0.45

                            })

                        );


                    if (!detection) {

                        this.faceDetected =
                            false;


                        this.faceInsideFrame =
                            false;


                        this.stableFrames =
                            0;


                        this.quality =
                            20;


                        this.qualityMessage =
                            'Wajah belum terdeteksi. Posisikan wajah di dalam oval.';


                        this.detectionMessage =
                            'Arahkan wajah ke oval';


                        this.detectionTitle =
                            'Wajah belum terdeteksi';


                        this.detectionDetail =
                            'Pastikan wajah terlihat jelas di kamera.';


                        this.refreshIcons();

                        return;

                    }


                    this.faceDetected =
                        true;


                    const box =
                        detection.box;


                    const videoWidth =
                        video.videoWidth;


                    const videoHeight =
                        video.videoHeight;


                    const faceCenterX =
                        box.x +
                        (box.width / 2);


                    const faceCenterY =
                        box.y +
                        (box.height / 2);


                    const centerX =
                        videoWidth / 2;


                    const centerY =
                        videoHeight / 2;


                    const xDistance =
                        Math.abs(
                            faceCenterX -
                            centerX
                        ) /
                        videoWidth;


                    const yDistance =
                        Math.abs(
                            faceCenterY -
                            centerY
                        ) /
                        videoHeight;


                    const faceWidthRatio =
                        box.width /
                        videoWidth;


                    const faceHeightRatio =
                        box.height /
                        videoHeight;


                    const correctSize =
                        faceWidthRatio >= 0.13 &&
                        faceHeightRatio >= 0.18 &&
                        faceWidthRatio <= 0.65 &&
                        faceHeightRatio <= 0.80;


                    const correctPosition =
                        xDistance <= 0.14 &&
                        yDistance <= 0.16;


                    this.faceInsideFrame =
                        correctPosition &&
                        correctSize;


                    /* QUALITY */

                    let positionScore =
                        Math.max(
                            0,
                            100 -
                            (
                                (xDistance * 250) +
                                (yDistance * 250)
                            )
                        );


                    let sizeScore =
                        0;


                    if (
                        faceWidthRatio >= 0.18 &&
                        faceWidthRatio <= 0.45
                    ) {

                        sizeScore =
                            100;

                    }

                    else if (
                        faceWidthRatio >= 0.13 &&
                        faceWidthRatio <= 0.60
                    ) {

                        sizeScore =
                            75;

                    }

                    else {

                        sizeScore =
                            45;

                    }


                    let detectionScore =
                        Math.min(
                            100,
                            detection.score * 100
                        );


                    this.quality =
                        Math.round(
                            (
                                positionScore * 0.40
                            ) +
                            (
                                sizeScore * 0.35
                            ) +
                            (
                                detectionScore * 0.25
                            )
                        );


                    if (
                        this.faceInsideFrame
                    ) {

                        this.quality =
                            Math.max(
                                this.quality,
                                85
                            );


                        this.detectionMessage =
                            'Wajah pas — mengambil foto...';


                        this.detectionTitle =
                            'Wajah berada di posisi yang tepat';


                        this.detectionDetail =
                            'Tahan posisi sebentar. Foto akan diambil otomatis.';


                        this.qualityMessage =
                            'Posisi wajah sudah tepat dan kualitas cukup baik.';


                        this.stableFrames++;


                        if (
                            this.stableFrames >= 3
                        ) {

                            this.capturePhoto(false);

                        }

                    }

                    else {

                        this.stableFrames =
                            0;


                        if (
                            !correctPosition
                        ) {

                            this.detectionMessage =
                                'Geser wajah ke tengah';


                            this.detectionTitle =
                                'Posisi wajah belum tepat';


                            this.detectionDetail =
                                'Geser wajah perlahan sampai berada di tengah oval.';


                            this.qualityMessage =
                                'Posisikan wajah tepat di tengah frame.';

                        }

                        else if (
                            !correctSize
                        ) {

                            this.detectionMessage =
                                'Atur jarak wajah';


                            this.detectionTitle =
                                'Atur jarak ke kamera';


                            this.detectionDetail =
                                'Maju atau mundur sedikit agar wajah memenuhi oval.';


                            this.qualityMessage =
                                'Atur jarak sekitar 50–80 cm dari kamera.';

                        }

                    }


                    this.refreshIcons();

                }

                catch (error) {

                    console.error(
                        'Face detection error:',
                        error
                    );

                }

                finally {

                    this.detecting =
                        false;

                }

            },


            /* =====================================================
            CAPTURE PHOTO
            ====================================================== */

            capturePhoto(manual = false) {

                if (
                    !this.selectedEmployee
                ) {

                    alert(
                        'Silakan pilih karyawan terlebih dahulu.'
                    );

                    return;

                }


                if (
                    !this.cameraActive
                ) {

                    alert(
                        'Kamera belum aktif.'
                    );

                    return;

                }


                const video =
                    this.$refs.video;


                const canvas =
                    this.$refs.canvas;


                if (
                    !video ||
                    !canvas ||
                    !video.videoWidth ||
                    !video.videoHeight
                ) {

                    alert(
                        'Kamera belum siap. Tunggu beberapa saat.'
                    );

                    return;

                }


                if (
                    !manual &&
                    !this.faceInsideFrame
                ) {

                    return;

                }


                this.autoCaptureLocked =
                    true;


                this.stopFaceDetection();


                canvas.width =
                    video.videoWidth;


                canvas.height =
                    video.videoHeight;


                const context =
                    canvas.getContext(
                        '2d'
                    );


                context.drawImage(

                    video,

                    0,

                    0,

                    canvas.width,

                    canvas.height

                );


                this.capturedImage =
                    canvas.toDataURL(
                        'image/jpeg',
                        0.90
                    );


                if (
                    manual &&
                    !this.faceDetected
                ) {

                    this.quality =
                        50;


                    this.qualityMessage =
                        'Foto diambil manual. Pastikan wajah terlihat jelas sebelum verifikasi.';

                }

                else {

                    this.quality =
                        Math.max(
                            this.quality,
                            85
                        );


                    this.qualityMessage =
                        'Wajah terdeteksi dengan posisi yang baik. Foto siap diverifikasi.';

                }


                this.faceDetected =
                    true;


                this.faceInsideFrame =
                    true;


                this.detectionMessage =
                    'Foto berhasil diambil';


                this.detectionTitle =
                    'Wajah berhasil ditangkap';


                this.detectionDetail =
                    'Silakan lanjut ke tahap verifikasi.';


                this.step =
                    2;


                this.refreshIcons();

            },


            /* =====================================================
            GO VERIFICATION
            ====================================================== */

            goToVerification() {

                if (
                    !this.selectedEmployee
                ) {

                    alert(
                        'Silakan pilih karyawan terlebih dahulu.'
                    );

                    return;

                }


                if (
                    !this.capturedImage
                ) {

                    alert(
                        'Silakan ambil foto wajah terlebih dahulu.'
                    );

                    return;

                }


                this.step =
                    3;


                this.showVerification =
                    true;


                this.refreshIcons();

            },


            /* =====================================================
            CLOSE VERIFICATION
            ====================================================== */

            closeVerification() {

                this.showVerification =
                    false;


                this.refreshIcons();

            },


            /* =====================================================
            RETAKE
            ====================================================== */

            retakePhoto() {

                this.showVerification =
                    false;


                this.capturedImage =
                    null;


                this.step =
                    2;


                this.quality =
                    0;


                this.faceDetected =
                    false;


                this.faceInsideFrame =
                    false;


                this.autoCaptureLocked =
                    false;


                this.stableFrames =
                    0;


                this.detectionMessage =
                    'Mencari wajah...';


                this.detectionTitle =
                    'Mencari wajah';


                this.detectionDetail =
                    'Arahkan wajah ke dalam oval hijau.';


                this.qualityMessage =
                    'Posisikan wajah di dalam oval.';


                if (
                    this.cameraActive &&
                    this.faceApiReady
                ) {

                    this.startFaceDetection();

                }


                this.refreshIcons();

            },


            /* =====================================================
            RESET CAMERA
            ====================================================== */

            async resetCamera() {

                this.capturedImage =
                    null;


                this.quality =
                    0;


                this.faceDetected =
                    false;


                this.faceInsideFrame =
                    false;


                this.autoCaptureLocked =
                    false;


                this.stableFrames =
                    0;


                this.step =
                    1;


                this.showVerification =
                    false;


                this.detectionMessage =
                    this.selectedEmployee
                        ? 'Mencari wajah...'
                        : 'Pilih karyawan terlebih dahulu.';


                this.detectionTitle =
                    this.selectedEmployee
                        ? 'Mencari wajah'
                        : 'Deteksi wajah';


                this.detectionDetail =
                    this.selectedEmployee
                        ? 'Arahkan wajah ke dalam oval hijau.'
                        : 'Pilih karyawan lalu posisikan wajah.';


                this.qualityMessage =
                    this.selectedEmployee
                        ? 'Posisikan wajah di dalam oval.'
                        : 'Pilih karyawan terlebih dahulu.';


                this.stopFaceDetection();

                this.stopCamera();

                await this.startCamera();

                this.refreshIcons();

            },


            /* =====================================================
            STOP CAMERA
            ====================================================== */

            stopCamera() {

                this.stopFaceDetection();


                if (
                    !this.cameraStream
                ) {

                    this.cameraActive =
                        false;

                    return;

                }


                this.cameraStream
                    .getTracks()
                    .forEach(
                        track => {

                            track.stop();

                        }
                    );


                this.cameraStream =
                    null;


                this.cameraActive =
                    false;

            },


            /* =====================================================
            SAVE REGISTRATION
            ====================================================== */

            async saveRegistration() {

                if (
                    !this.selectedEmployee
                ) {

                    alert(
                        'Karyawan belum dipilih.'
                    );

                    return;

                }


                if (
                    !this.capturedImage
                ) {

                    alert(
                        'Foto wajah belum diambil.'
                    );

                    return;

                }


                this.saving =
                    true;


                this.step =
                    4;


                try {

                    /*
                    * CSRF langsung dari Laravel.
                    * Tidak bergantung pada meta tag layout.
                    */

                    const csrfToken =
                        @js(csrf_token());


                    const response =
                        await fetch(
                            '{{ route('admin.employee-faces.store') }}',
                            {

                                method: 'POST',

                                headers: {

                                    'Content-Type':
                                        'application/json',

                                    'Accept':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrfToken,

                                    'X-Requested-With':
                                        'XMLHttpRequest',

                                },

                                body:
                                    JSON.stringify({

                                        employee_id:
                                            this.selectedEmployee.id,

                                        image:
                                            this.capturedImage,

                                    }),

                            }
                        );


                    const data =
                        await response
                            .json()
                            .catch(
                                () => ({})
                            );


                    if (
                        !response.ok ||
                        !data.status
                    ) {

                        console.error(
                            'Response Laravel:',
                            data
                        );


                        throw new Error(

                            data.message
                            ||
                            data.error
                            ||
                            'Registrasi wajah gagal.'

                        );

                    }


                    /*
                    * SUCCESS
                    */

                    this.selectedEmployee.registered =
                        true;


                    this.saving =
                        false;


                    this.showVerification =
                        false;


                    this.step =
                        4;


                    alert(
                        data.message
                        ||
                        'Registrasi wajah berhasil disimpan.'
                    );


                    this.refreshIcons();


                }

                catch (error) {

                    console.error(
                        'Registrasi wajah error:',
                        error
                    );


                    this.saving =
                        false;


                    this.step =
                        3;


                    alert(
                        error.message
                        ||
                        'Terjadi kesalahan saat registrasi wajah.'
                    );

                }

            },

        };

    }

    </script>


    {{-- =============================================================
        STYLE
    ============================================================== --}}
    <style>

    [x-cloak] {
        display: none !important;
    }


    /* =========================================================
    MAIN 3 COLUMN
    KAMERA TIDAK TERLALU BESAR
    ========================================================= */

    .face-main-grid {

        display: grid;

        grid-template-columns:
            280px
            minmax(420px, 560px)
            240px;

        gap: 20px;

        align-items: start;

        justify-content: center;

    }


    /* =========================================================
    CAMERA WRAPPER
    ========================================================= */

    .camera-wrapper {

        width: 100%;

        display: flex;

        justify-content: center;

    }


    /* =========================================================
    CAMERA BOX
    UKURAN SEDANG
    ========================================================= */

    .camera-box {

        position: relative;

        width: 100%;

        max-width: 540px;

        margin: 0 auto;

        aspect-ratio: 16 / 9;

        overflow: hidden;

        border-radius: 18px;

        background: #020617;

        border: 1px solid #e2e8f0;

        box-shadow:
            inset 0 0 30px rgba(0,0,0,0.25);

    }


    /* =========================================================
    CAMERA VIDEO
    ========================================================= */

    .camera-video {

        position: absolute;

        inset: 0;

        display: block;

        width: 100%;

        height: 100%;

        object-fit: cover;

        background: #020617;

    }


    /* =========================================================
    CAMERA OVERLAY
    ========================================================= */

    .camera-overlay {

        background:
            linear-gradient(
                to bottom,
                rgba(0,0,0,0.08),
                transparent 35%,
                transparent 65%,
                rgba(0,0,0,0.18)
            );

    }


    /* =========================================================
    FACE GUIDE
    ========================================================= */

    .face-guide {

        position: relative;

        width: 190px;

        height: 265px;

        transition:
            transform 0.2s ease;

    }


    /* =========================================================
    OVAL
    ========================================================= */

    .face-oval {

        position: absolute;

        inset: 18px 20px;

        border:
            3px solid
            rgba(
                52,
                211,
                153,
                0.95
            );

        border-radius: 50%;

        background: transparent;

        box-shadow:

            0 0 0 2px
            rgba(16,185,129,0.12),

            0 0 18px
            rgba(16,185,129,0.18);

        transition:
            border-color 0.2s ease,
            box-shadow 0.2s ease;

    }


    /* =========================================================
    SUCCESS OVAL
    ========================================================= */

    .face-oval-success {

        border-color:
            #22c55e;

        box-shadow:

            0 0 0 3px
            rgba(34,197,94,0.16),

            0 0 30px
            rgba(34,197,94,0.40);

    }


    /* =========================================================
    CORNERS
    ========================================================= */

    .corner {

        position: absolute;

        width: 30px;

        height: 30px;

        border-color:
            #34d399;

        border-style: solid;

        z-index: 3;

    }


    .corner-tl {

        top: 0;

        left: 0;

        border-width:
            4px 0 0 4px;

        border-top-left-radius:
            10px;

    }


    .corner-tr {

        top: 0;

        right: 0;

        border-width:
            4px 4px 0 0;

        border-top-right-radius:
            10px;

    }


    .corner-bl {

        bottom: 0;

        left: 0;

        border-width:
            0 0 4px 4px;

        border-bottom-left-radius:
            10px;

    }


    .corner-br {

        bottom: 0;

        right: 0;

        border-width:
            0 4px 4px 0;

        border-bottom-right-radius:
            10px;

    }


    /* =========================================================
    SUCCESS CORNERS
    ========================================================= */

    .face-guide-success .corner {

        border-color:
            #22c55e;

    }


    /* =========================================================
    EMPLOYEE SCROLL
    ========================================================= */

    .employee-scroll::-webkit-scrollbar {

        width: 5px;

    }


    .employee-scroll::-webkit-scrollbar-track {

        background:
            transparent;

    }


    .employee-scroll::-webkit-scrollbar-thumb {

        background:
            #cbd5e1;

        border-radius:
            999px;

    }


    .employee-scroll::-webkit-scrollbar-thumb:hover {

        background:
            #94a3b8;

    }


    /* =========================================================
    MODAL SCROLL
    ========================================================= */

    .modal-scroll::-webkit-scrollbar {

        width: 5px;

    }


    .modal-scroll::-webkit-scrollbar-track {

        background:
            transparent;

    }


    .modal-scroll::-webkit-scrollbar-thumb {

        background:
            #cbd5e1;

        border-radius:
            999px;

    }


    /* =========================================================
    FOCUS
    ========================================================= */

    button:focus-visible,
    input:focus-visible {

        outline:
            2px solid
            rgba(37,99,235,0.35);

        outline-offset:
            2px;

    }


    /* =========================================================
    TABLET
    ========================================================= */

    @media (max-width: 1250px) {

        .face-main-grid {

            grid-template-columns:
                250px
                minmax(380px, 520px);

            justify-content:
                center;

        }


        .face-main-grid > :nth-child(3) {

            grid-column:
                2;

            display:
                grid;

            grid-template-columns:
                1fr 1fr;

            gap:
                16px;

        }

    }


    /* =========================================================
    MOBILE
    ========================================================= */

    @media (max-width: 900px) {

        .face-main-grid {

            grid-template-columns:
                1fr;

            justify-content:
                stretch;

        }


        .face-main-grid > :nth-child(3) {

            grid-column:
                auto;

            display:
                block;

        }


        .camera-box {

            max-width:
                600px;

        }

    }


    /* =========================================================
    SMALL MOBILE
    ========================================================= */

    @media (max-width: 640px) {

        .camera-box {

            aspect-ratio:
                4 / 3;

        }


        .face-guide {

            width:
                165px;

            height:
                230px;

        }


        .face-oval {

            inset:
                14px 16px;

        }


        .corner {

            width:
                26px;

            height:
                26px;

        }

    }

    </style>

    @endsection
