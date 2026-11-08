@extends('layouts.admin')

@php
    $attendanceRoutePrefix = request()->routeIs('hr.attendance.*')
        ? 'hr.attendance'
        : 'admin.attendance';
@endphp

@section('content')

<div
    x-data="faceAttendance()"
    x-init="init()"
    class="space-y-6"
>


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Absen Wajah
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Pastikan wajah berada di dalam area deteksi sebelum melakukan scan.
            </p>

        </div>


        <a
            href="{{ route($attendanceRoutePrefix . '.index') }}"
            class="btn-secondary"
        >

            <i
                data-lucide="clipboard-list"
                class="w-4 h-4"
            ></i>

            Monitoring Absensi

        </a>

    </div>


    {{-- =========================================================
         STATUS
    ========================================================== --}}

    <div
        x-show="message"
        x-cloak
        class="status-box"
        :class="statusClass"
    >

        <div class="flex items-start gap-3">

            <div
                class="status-icon"
                :class="statusIconClass"
            >

                <i
                    data-lucide="info"
                    class="w-5 h-5"
                ></i>

            </div>


            <div>

                <p
                    class="font-semibold"
                    x-text="statusTitle"
                ></p>

                <p
                    class="text-sm mt-1 opacity-80"
                    x-text="message"
                ></p>

            </div>

        </div>

    </div>


    {{-- =========================================================
         MAIN
    ========================================================== --}}

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">


        {{-- =====================================================
             CAMERA
        ====================================================== --}}

        <div class="xl:col-span-2">

            <div class="card">

                {{-- HEADER --}}

                <div class="card-header">

                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Kamera Absensi
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Posisikan satu wajah di tengah frame.
                        </p>

                    </div>


                    <div
                        class="camera-status"
                        :class="cameraActive
                            ? 'camera-status-active'
                            : 'camera-status-off'"
                    >

                        <span
                            class="camera-dot"
                            :class="cameraActive
                                ? 'camera-dot-active'
                                : 'camera-dot-off'"
                        ></span>


                        <span
                            x-text="cameraActive
                                ? 'Kamera Aktif'
                                : 'Kamera Mati'"
                        ></span>

                    </div>

                </div>


                {{-- CAMERA AREA --}}

                <div class="p-5">

                    <div class="camera-container">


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
                            class="camera-video"
                        >


                        {{-- OVERLAY --}}

                        <div class="camera-overlay"></div>


                        {{-- FACE FRAME --}}

                        <div class="face-frame-container">

                            <div
                                class="face-frame"
                                :class="faceDetected
                                    ? 'face-frame-detected'
                                    : 'face-frame-searching'"
                            >

                                {{-- TOP MARK --}}

                                <div
                                    class="face-top-mark"
                                    :class="faceDetected
                                        ? 'face-mark-green'
                                        : 'face-mark-white'"
                                ></div>


                                {{-- SCAN LINE --}}

                                <div
                                    x-show="cameraActive && !faceDetected"
                                    class="scan-line"
                                ></div>


                                {{-- CENTER --}}

                                <div
                                    x-show="faceDetected"
                                    x-cloak
                                    class="face-center-dot"
                                ></div>

                            </div>

                        </div>


                        {{-- FACE STATUS --}}

                        <div class="face-status-position">

                            <div
                                class="face-status"
                                :class="faceDetected
                                    ? 'face-status-success'
                                    : 'face-status-normal'"
                            >

                                <span
                                    class="face-status-dot"
                                    :class="faceDetected
                                        ? 'face-status-dot-success'
                                        : 'face-status-dot-normal'"
                                ></span>


                                <span
                                    x-text="faceDetected
                                        ? 'WAJAH TERDETEKSI'
                                        : detectionReady
                                            ? 'MENCARI WAJAH...'
                                            : 'MENYIAPKAN DETEKSI...'"
                                ></span>

                            </div>

                        </div>


                        {{-- CAMERA OFF --}}

                        <div
                            x-show="!cameraActive && !capturedImage"
                            x-cloak
                            class="camera-off"
                        >

                            <div class="camera-off-icon">

                                <i
                                    data-lucide="camera-off"
                                    class="w-8 h-8"
                                ></i>

                            </div>


                            <p class="font-semibold mt-4">
                                Kamera belum aktif
                            </p>


                            <p class="text-xs text-slate-300 mt-1">
                                Klik "Aktifkan Kamera" untuk memulai.
                            </p>

                        </div>


                        {{-- BOTTOM INFO --}}

                        <div class="camera-bottom-info">

                            <div class="camera-bottom-pill">

                                <span
                                    x-show="!cameraActive"
                                >
                                    Kamera belum aktif
                                </span>


                                <span
                                    x-show="cameraActive && !faceDetected"
                                >
                                    Posisikan wajah di dalam frame
                                </span>


                                <span
                                    x-show="faceDetected"
                                    x-cloak
                                >
                                    ✓ Wajah siap untuk di-scan
                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- BUTTONS --}}

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">


                        {{-- CAMERA --}}

                        <button
                            type="button"
                            @click="toggleCamera()"
                            class="btn-camera"
                            :class="cameraActive
                                ? 'btn-camera-stop'
                                : 'btn-camera-start'"
                        >

                            <i
                                data-lucide="camera"
                                class="w-5 h-5"
                            ></i>


                            <span
                                x-text="cameraActive
                                    ? 'Matikan Kamera'
                                    : 'Aktifkan Kamera'"
                            ></span>

                        </button>


                        {{-- SCAN --}}

                        <button
                            type="button"
                            @click="scanFace()"
                            :disabled="!cameraActive || scanning || !faceDetected"
                            class="btn-scan"
                            :class="(!cameraActive || scanning || !faceDetected)
                                ? 'btn-scan-disabled'
                                : 'btn-scan-active'"
                        >

                            <i
                                data-lucide="scan-face"
                                class="w-5 h-5"
                            ></i>


                            <span
                                x-text="scanning
                                    ? 'Memverifikasi...'
                                    : 'Scan Wajah'"
                            ></span>

                        </button>

                    </div>


                    {{-- RESET FOTO --}}

                    <button
                        x-show="capturedImage"
                        x-cloak
                        type="button"
                        @click="resetScan()"
                        class="btn-reset"
                    >

                        <i
                            data-lucide="refresh-cw"
                            class="w-4 h-4"
                        ></i>

                        Ambil Foto Ulang

                    </button>

                </div>

            </div>

        </div>


        {{-- =====================================================
             RIGHT SIDEBAR
        ====================================================== --}}

        <div class="space-y-5">


            {{-- LOCATION --}}

            <div class="card p-5">

                <div class="flex items-center gap-3">

                    <div class="info-icon bg-blue-50 text-blue-600">

                        <i
                            data-lucide="map-pin"
                            class="w-5 h-5"
                        ></i>

                    </div>


                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Lokasi
                        </h2>

                        <p
                            class="text-xs text-slate-500 mt-1"
                            x-text="gpsStatus"
                        ></p>

                    </div>

                </div>


                <div class="mt-4 space-y-2">

                    <div class="info-row">

                        <span>
                            Latitude
                        </span>

                        <strong
                            x-text="latitude
                                ? Number(latitude).toFixed(6)
                                : '-'"
                        ></strong>

                    </div>


                    <div class="info-row">

                        <span>
                            Longitude
                        </span>

                        <strong
                            x-text="longitude
                                ? Number(longitude).toFixed(6)
                                : '-'"
                        ></strong>

                    </div>

                </div>

            </div>


            {{-- CLOCK --}}

            <div class="card p-5">

                <div class="flex items-center gap-3">

                    <div class="info-icon bg-indigo-50 text-indigo-600">

                        <i
                            data-lucide="clock"
                            class="w-5 h-5"
                        ></i>

                    </div>


                    <div>

                        <h2 class="font-semibold text-slate-800">
                            Waktu Absensi
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Waktu perangkat
                        </p>

                    </div>

                </div>


                <div class="clock-box">

                    <p
                        class="clock-time"
                        x-text="currentTime"
                    ></p>


                    <p class="text-xs text-slate-500 mt-1">

                        {{ now()->translatedFormat('l, d F Y') }}

                    </p>

                </div>

            </div>


            {{-- VERIFICATION --}}

            <div class="card p-5">

                <h2 class="font-semibold text-slate-800">
                    Verifikasi
                </h2>


                <div class="mt-4 space-y-4">


                    {{-- CAMERA --}}

                    <div class="verification-item">

                        <div
                            class="verification-icon"
                            :class="cameraActive
                                ? 'verification-success'
                                : 'verification-off'"
                        >

                            <i
                                data-lucide="camera"
                                class="w-4 h-4"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <p class="text-sm font-medium text-slate-700">
                                Kamera
                            </p>

                            <p
                                class="text-xs"
                                :class="cameraActive
                                    ? 'text-emerald-600'
                                    : 'text-slate-400'"
                                x-text="cameraActive
                                    ? 'Siap digunakan'
                                    : 'Belum aktif'"
                            ></p>

                        </div>

                    </div>


                    {{-- FACE --}}

                    <div class="verification-item">

                        <div
                            class="verification-icon"
                            :class="faceDetected
                                ? 'verification-success'
                                : 'verification-off'"
                        >

                            <i
                                data-lucide="scan-face"
                                class="w-4 h-4"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <p class="text-sm font-medium text-slate-700">
                                Wajah
                            </p>

                            <p
                                class="text-xs"
                                :class="faceDetected
                                    ? 'text-emerald-600'
                                    : 'text-slate-400'"
                                x-text="faceDetected
                                    ? 'Wajah terdeteksi'
                                    : detectionReady
                                        ? 'Mencari wajah...'
                                        : 'Model belum siap'"
                            ></p>

                        </div>

                    </div>


                    {{-- GPS --}}

                    <div class="verification-item">

                        <div
                            class="verification-icon"
                            :class="gpsReady
                                ? 'verification-success'
                                : 'verification-off'"
                        >

                            <i
                                data-lucide="map-pin"
                                class="w-4 h-4"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <p class="text-sm font-medium text-slate-700">
                                Lokasi GPS
                            </p>

                            <p
                                class="text-xs"
                                :class="gpsReady
                                    ? 'text-emerald-600'
                                    : 'text-slate-400'"
                                x-text="gpsReady
                                    ? 'Lokasi terdeteksi'
                                    : 'Mendeteksi lokasi...'"
                            ></p>

                        </div>

                    </div>


                    {{-- IDENTITAS --}}

                    <div class="verification-item">

                        <div
                            class="verification-icon"
                            :class="recognized
                                ? 'verification-success'
                                : 'verification-off'"
                        >

                            <i
                                data-lucide="user-search"
                                class="w-4 h-4"
                            ></i>

                        </div>


                        <div class="flex-1">

                            <p class="text-sm font-medium text-slate-700">
                                Identitas
                            </p>

                            <p
                                class="text-xs"
                                :class="recognized
                                    ? 'text-emerald-600'
                                    : 'text-slate-400'"
                                x-text="recognized
                                    ? 'Berhasil diverifikasi'
                                    : 'Belum diverifikasi'"
                            ></p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         RECOGNITION RESULT
    ========================================================== --}}

    <div
        x-show="recognizedEmployee"
        x-cloak
        class="card border-emerald-200"
    >

        <div class="p-5">

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                <div class="employee-icon">

                    <i
                        data-lucide="user-check"
                        class="w-8 h-8"
                    ></i>

                </div>


                <div class="flex-1">

                    <p class="text-xs font-bold text-emerald-600 uppercase tracking-wide">
                        Karyawan Teridentifikasi
                    </p>


                    <h2
                        class="text-xl font-bold text-slate-800 mt-1"
                        x-text="recognizedEmployee?.name || '-'"
                    ></h2>


                    <p class="text-sm text-slate-500 mt-1">

                        NIK:

                        <span
                            class="font-medium text-slate-700"
                            x-text="recognizedEmployee?.nik || '-'"
                        ></span>

                    </p>

                </div>


                <div class="confidence-box">

                    <p class="text-xs text-emerald-600">
                        Kecocokan Wajah
                    </p>


                    <p class="text-2xl font-bold text-emerald-700 mt-1">

                        <span x-text="confidence"></span>%

                    </p>

                </div>

            </div>


            {{-- ALREADY --}}

          {{-- =====================================================
     ABSENSI SUDAH LENGKAP
====================================================== --}}

<div
    x-show="attendanceMode === 'completed'"
    x-cloak
    class="already-box"
>

    <i
        data-lucide="circle-check"
        class="w-5 h-5 text-emerald-600 shrink-0"
    ></i>

    <div>

        <p class="font-semibold text-emerald-800">
            Absensi Hari Ini Selesai
        </p>

        <p class="text-sm text-emerald-700 mt-1">
            Karyawan ini sudah melakukan absensi masuk dan keluar hari ini.
        </p>

    </div>

</div>


{{-- =====================================================
     SUDAH CHECK-IN, MENUNGGU CHECK-OUT
====================================================== --}}

<div
    x-show="attendanceMode === 'check_out'"
    x-cloak
    class="already-box"
    style="background:#eff6ff; border-color:#bfdbfe;"
>

    <i
        data-lucide="log-out"
        class="w-5 h-5 text-blue-600 shrink-0"
    ></i>

    <div>

        <p class="font-semibold text-blue-800">
            Sudah Absen Masuk
        </p>

        <p class="text-sm text-blue-700 mt-1">
            Karyawan ini sudah melakukan absensi masuk.
        </p>

        <p
            x-show="checkInTime"
            class="text-sm text-blue-700 mt-1 font-medium"
        >
            Jam masuk:
            <span x-text="checkInTime"></span>
        </p>

        <p class="text-sm text-blue-700 mt-1">
            Silakan konfirmasi untuk melakukan absensi keluar.
        </p>

    </div>

</div>


            {{-- CONFIRM --}}

           <button
    x-show="attendanceMode === 'check_in' || attendanceMode === 'check_out'"
    x-cloak
    type="button"
    @click="confirmAttendance()"
    :disabled="confirming"
    class="btn-confirm"
    :class="confirming
        ? 'btn-confirm-loading'
        : ''"
>

    <i
        :data-lucide="attendanceMode === 'check_out'
            ? 'log-out'
            : 'circle-check'"
        class="w-5 h-5"
    ></i>

                <i
                    data-lucide="circle-check"
                    class="w-5 h-5"
                ></i>


                  <span
        x-text="confirming
            ? 'Menyimpan Absensi...'
            : attendanceMode === 'check_out'
                ? 'Konfirmasi Absen Pulang'
                : 'Konfirmasi Absen Masuk'"
    ></span>

            </button>

        </div>

    </div>


    {{-- =========================================================
         SUCCESS
    ========================================================== --}}

    <div
        x-show="success"
        x-cloak
        class="success-box"
    >

        <div class="success-icon">

            <i
                data-lucide="check-circle-2"
                class="w-10 h-10"
            ></i>

        </div>


        <h2 class="text-2xl font-bold text-emerald-800 mt-5">
            Absensi Berhasil
        </h2>


        <p
            class="text-sm text-emerald-700 mt-2"
            x-text="successMessage"
        ></p>


        <button
            type="button"
            @click="resetAll()"
            class="btn-success-reset"
        >

            <i
                data-lucide="refresh-cw"
                class="w-4 h-4"
            ></i>

            Absen Karyawan Berikutnya

        </button>

    </div>

</div>


{{-- =========================================================
     STYLE
========================================================== --}}

<style>

[x-cloak] {
    display: none !important;
}


/* =========================================================
   CARD
========================================================= */

.card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}


.card-header {
    padding: 1.25rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}


/* =========================================================
   BUTTON
========================================================= */

.btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    padding: .7rem 1rem;
    border-radius: .75rem;
    background: white;
    border: 1px solid #cbd5e1;
    color: #334155;
    font-size: .875rem;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.btn-secondary:hover {
    background: #f8fafc;
}


.btn-camera,
.btn-scan,
.btn-confirm,
.btn-reset,
.btn-success-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .5rem;
    border-radius: .75rem;
    font-weight: 600;
    transition: .2s;
    cursor: pointer;
}


.btn-camera {
    padding: .9rem 1.25rem;
    border: 1px solid;
}


.btn-camera-start {
    background: #4f46e5;
    border-color: #4f46e5;
    color: white;
    box-shadow: 0 8px 20px rgba(79, 70, 229, .20);
}

.btn-camera-start:hover {
    background: #4338ca;
}


.btn-camera-stop {
    background: white;
    border-color: #cbd5e1;
    color: #334155;
}

.btn-camera-stop:hover {
    background: #f8fafc;
}


.btn-scan {
    padding: .9rem 1.25rem;
    border: 1px solid;
}


.btn-scan-active {
    background: #4f46e5;
    border-color: #4f46e5;
    color: white;
    box-shadow: 0 8px 20px rgba(79, 70, 229, .20);
}

.btn-scan-active:hover {
    background: #4338ca;
}


.btn-scan-disabled {
    background: #cbd5e1;
    border-color: #cbd5e1;
    color: #64748b;
    cursor: not-allowed;
    box-shadow: none;
}


.btn-reset {
    width: 100%;
    margin-top: .75rem;
    padding: .75rem;
    background: white;
    border: 1px solid #e2e8f0;
    color: #475569;
}

.btn-reset:hover {
    background: #f8fafc;
}


.btn-confirm {
    width: 100%;
    margin-top: 1.25rem;
    padding: 1rem;
    background: #059669;
    border: 1px solid #059669;
    color: white;
    font-size: 1rem;
    box-shadow: 0 8px 20px rgba(5, 150, 105, .18);
}

.btn-confirm:hover {
    background: #047857;
}


.btn-confirm-loading {
    background: #6ee7b7 !important;
    border-color: #6ee7b7 !important;
    cursor: wait;
}


.btn-success-reset {
    margin-top: 1.5rem;
    padding: .75rem 1.25rem;
    background: white;
    border: 1px solid #a7f3d0;
    color: #047857;
}

.btn-success-reset:hover {
    background: #d1fae5;
}


/* =========================================================
   STATUS
========================================================= */

.status-box {
    border-radius: 1rem;
    border: 1px solid;
    padding: 1rem;
}


.status-icon {
    width: 2.5rem;
    height: 2.5rem;
    border-radius: .75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}


.status-success {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #047857;
}


.status-error {
    background: #fff1f2;
    border-color: #fecdd3;
    color: #be123c;
}


.status-warning {
    background: #fffbeb;
    border-color: #fde68a;
    color: #b45309;
}


.status-info {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}


/* =========================================================
   CAMERA
========================================================= */

.camera-container {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    border-radius: 1rem;
    background: #020617;
}


.camera-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}


/* =========================================================
   MOBILE / HP ONLY
   DESKTOP / LAPTOP TETAP SEPERTI SEMULA
========================================================= */

@media (max-width: 640px) {

    .camera-container {
        width: min(100%, 360px);
        aspect-ratio: 4 / 3;
        margin-left: auto;
        margin-right: auto;
    }

    .camera-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .face-frame {
        width: 150px;
        height: 205px;
    }

    .face-top-mark {
        width: 52px;
        height: 3px;
    }

    .face-status-position {
        top: .75rem;
    }

    .face-status {
        padding: .45rem .8rem;
        font-size: .7rem;
    }

    .camera-bottom-info {
        bottom: .75rem;
    }

    .camera-bottom-pill {
        padding: .45rem .8rem;
        font-size: .7rem;
    }

}


.camera-overlay {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        linear-gradient(
            to bottom,
            rgba(0,0,0,.20),
            transparent 25%,
            transparent 75%,
            rgba(0,0,0,.30)
        );
}


.face-frame-container {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}


.face-frame {
    position: relative;
    width: 190px;
    height: 260px;
    border-radius: 50%;
    border: 4px solid;
    transition: .3s;
}


.face-frame-searching {
    border-color: rgba(255,255,255,.85);
}


.face-frame-detected {
    border-color: #34d399;
    box-shadow:
        0 0 20px rgba(16,185,129,.5),
        0 0 40px rgba(16,185,129,.4);
}


.face-top-mark {
    position: absolute;
    top: -4px;
    left: 50%;
    transform: translateX(-50%);
    width: 64px;
    height: 4px;
    border-radius: 999px;
}


.face-mark-white {
    background: white;
}


.face-mark-green {
    background: #34d399;
}


.scan-line {
    position: absolute;
    left: 15%;
    right: 15%;
    height: 2px;
    top: 10%;
    background: #818cf8;
    box-shadow: 0 0 10px rgba(129,140,248,.9);
    animation: scanLine 2.2s ease-in-out infinite;
}


@keyframes scanLine {

    0% {
        top: 10%;
        opacity: 0;
    }

    10% {
        opacity: 1;
    }

    50% {
        top: 50%;
        opacity: 1;
    }

    90% {
        opacity: 1;
    }

    100% {
        top: 90%;
        opacity: 0;
    }

}


.face-center-dot {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 15px rgba(52,211,153,1);
}


.face-status-position {
    position: absolute;
    top: 1rem;
    left: 50%;
    transform: translateX(-50%);
}


.face-status {
    display: flex;
    align-items: center;
    gap: .5rem;
    padding: .5rem 1rem;
    border-radius: 999px;
    color: white;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
    backdrop-filter: blur(10px);
}


.face-status-normal {
    background: rgba(0,0,0,.65);
}


.face-status-success {
    background: rgba(16,185,129,.92);
}


.face-status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}


.face-status-dot-normal {
    background: #a5b4fc;
    animation: pulseDot 1.5s infinite;
}


.face-status-dot-success {
    background: white;
}


@keyframes pulseDot {

    0%, 100% {
        opacity: .4;
    }

    50% {
        opacity: 1;
    }

}


.camera-off {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    background: rgba(2,6,23,.92);
}


.camera-off-icon {
    width: 64px;
    height: 64px;
    border-radius: 1rem;
    background: rgba(255,255,255,.10);
    display: flex;
    align-items: center;
    justify-content: center;
}


.camera-bottom-info {
    position: absolute;
    bottom: 1rem;
    left: 50%;
    transform: translateX(-50%);
}


.camera-bottom-pill {
    padding: .5rem 1rem;
    border-radius: 999px;
    background: rgba(0,0,0,.65);
    backdrop-filter: blur(10px);
    color: white;
    font-size: .75rem;
    font-weight: 500;
    white-space: nowrap;
}


/* =========================================================
   CAMERA STATUS
========================================================= */

.camera-status {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .375rem .75rem;
    border-radius: 999px;
    border: 1px solid;
    font-size: .75rem;
    font-weight: 600;
}


.camera-status-active {
    background: #ecfdf5;
    color: #047857;
    border-color: #a7f3d0;
}


.camera-status-off {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}


.camera-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}


.camera-dot-active {
    background: #10b981;
    animation: pulseDot 1.5s infinite;
}


.camera-dot-off {
    background: #94a3b8;
}


/* =========================================================
   INFO
========================================================= */

.info-icon {
    width: 44px;
    height: 44px;
    border-radius: .75rem;
    display: flex;
    align-items: center;
    justify-content: center;
}


.info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: .75rem;
    border-radius: .75rem;
    background: #f8fafc;
}


.info-row span {
    font-size: .75rem;
    color: #64748b;
}


.info-row strong {
    font-size: .75rem;
    color: #334155;
}


.clock-box {
    margin-top: 1rem;
    padding: 1rem;
    border-radius: .75rem;
    background: #f8fafc;
    text-align: center;
}


.clock-time {
    font-size: 1.875rem;
    line-height: 2.25rem;
    font-weight: 700;
    color: #1e293b;
}


/* =========================================================
   VERIFICATION
========================================================= */

.verification-item {
    display: flex;
    align-items: center;
    gap: .75rem;
}


.verification-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}


.verification-success {
    background: #d1fae5;
    color: #059669;
}


.verification-off {
    background: #f1f5f9;
    color: #94a3b8;
}


/* =========================================================
   EMPLOYEE
========================================================= */

.employee-icon {
    width: 64px;
    height: 64px;
    border-radius: 1rem;
    background: #d1fae5;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
}


.confidence-box {
    padding: .75rem 1rem;
    border-radius: .75rem;
    background: #ecfdf5;
    border: 1px solid #d1fae5;
}


.already-box {
    margin-top: 1.25rem;
    padding: 1rem;
    border-radius: .75rem;
    background: #fffbeb;
    border: 1px solid #fde68a;
    display: flex;
    align-items: flex-start;
    gap: .75rem;
}


/* =========================================================
   SUCCESS
========================================================= */

.success-box {
    padding: 2rem;
    border-radius: 1rem;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    text-align: center;
}


.success-icon {
    width: 80px;
    height: 80px;
    margin: auto;
    border-radius: 50%;
    background: #d1fae5;
    color: #059669;
    display: flex;
    align-items: center;
    justify-content: center;
}

</style>


{{-- =========================================================
     JAVASCRIPT
========================================================== --}}

<script>

function faceAttendance() {

    return {

        /* =====================================================
           CAMERA
        ===================================================== */

        stream: null,

        cameraActive: false,

        scanning: false,

        confirming: false,


        /* =====================================================
           FACE
        ===================================================== */

        faceDetected: false,

        detectionReady: false,

        modelLoading: false,

        modelError: false,

        faceDetectionInterval: null,

        lastDetectionCount: 0,

        /* =====================================================
           FACE DETECTION STABILITY
        ===================================================== */

        faceDetectedStreak: 0,

        faceLostStreak: 0,

        faceDetectRequired: 2,

        faceLostRequired: 4,

        detecting: false,


        /* =====================================================
           RECOGNITION
        ===================================================== */

       recognized: false,

        recognizedEmployee: null,

        confidence: 0,

        // check_in = belum absen masuk
        // check_out = sudah absen masuk, belum absen keluar
        // completed = absen masuk dan keluar sudah lengkap
        attendanceMode: 'check_in',

        alreadyAttendance: false,

        checkInTime: null,

        checkOutTime: null,

        capturedImage: null,


        /* =====================================================
           GPS
        ===================================================== */

        latitude: null,

        longitude: null,

        gpsReady: false,

        gpsStatus: 'Mendeteksi lokasi...',


        /* =====================================================
           CLOCK
        ===================================================== */

        currentTime: '--:--:--',

        clockInterval: null,


        /* =====================================================
           STATUS
        ===================================================== */

        message: '',

        statusTitle: '',

        statusIcon: 'info',

        statusClass: 'status-info',

        statusIconClass: 'bg-blue-100 text-blue-600',


        /* =====================================================
           SUCCESS
        ===================================================== */

        success: false,

        successMessage: '',


        /* =====================================================
           INIT
        ===================================================== */

        async init() {

            console.log('FACE ATTENDANCE INITIALIZING...');

            this.updateClock();

            this.clockInterval = setInterval(() => {

                this.updateClock();

            }, 1000);


            this.getLocation();


            this.refreshIcons();


            /*
             * Pastikan face-api tersedia.
             */

            if (typeof window.faceapi === 'undefined') {

                console.error(
                    'face-api.js tidak tersedia.'
                );

                this.modelError = true;

                this.setStatus(
                    'Library Deteksi Tidak Tersedia',
                    'face-api.js belum berhasil dimuat. Jalankan npm install face-api.js lalu npm run build.',
                    'triangle-alert',
                    'error'
                );

                return;

            }


            /*
             * Load model.
             */

            await this.loadFaceModel();

        },


        /* =====================================================
           LOAD MODEL
        ===================================================== */

        async loadFaceModel() {

            if (
                typeof window.faceapi === 'undefined'
            ) {

                return false;

            }


            if (this.detectionReady) {

                return true;

            }


            this.modelLoading = true;

            this.modelError = false;


            this.setStatus(
                'Menyiapkan Deteksi Wajah',
                'Model deteksi wajah sedang dimuat...',
                'loader-circle',
                'info'
            );


            try {

                await window.faceapi.nets.tinyFaceDetector.loadFromUri(
                    '/models'
                );


                this.detectionReady = true;

                this.modelLoading = false;

                this.modelError = false;


                this.setStatus(
                    'Deteksi Wajah Siap',
                    'Model berhasil dimuat. Sekarang aktifkan kamera.',
                    'scan-face',
                    'success'
                );


                console.log(
                    'FACE MODEL READY'
                );


                this.refreshIcons();


                return true;

            } catch (error) {

                console.error(
                    'FACE MODEL ERROR:',
                    error
                );


                this.detectionReady = false;

                this.modelLoading = false;

                this.modelError = true;


                this.setStatus(
                    'Model Gagal Dimuat',
                    'Folder public/models belum berisi file Tiny Face Detector.',
                    'circle-x',
                    'error'
                );


                this.refreshIcons();


                return false;

            }

        },


        /* =====================================================
           CLOCK
        ===================================================== */

        updateClock() {

            const now = new Date();


            this.currentTime =
                now.toLocaleTimeString(
                    'id-ID',
                    {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    }
                );

        },


        /* =====================================================
           CAMERA TOGGLE
        ===================================================== */

        async toggleCamera() {

            if (this.cameraActive) {

                this.stopCamera();

            } else {

                await this.startCamera();

            }

        },


        /* =====================================================
           START CAMERA
        ===================================================== */

        async startCamera() {

            try {

                /*
                 * Pastikan model siap.
                 */

                if (!this.detectionReady) {

                    const loaded =
                        await this.loadFaceModel();


                    if (!loaded) {

                        return;

                    }

                }


                if (
                    !navigator.mediaDevices ||
                    !navigator.mediaDevices.getUserMedia
                ) {

                    throw new Error(
                        'Browser tidak mendukung kamera.'
                    );

                }


                /*
                 * Request camera.
                 */

                this.stream =
                    await navigator.mediaDevices.getUserMedia({

                        video: {

                            facingMode: 'user',

                            width: {
                                ideal: 1280
                            },

                            height: {
                                ideal: 720
                            },

                            frameRate: {
                                ideal: 30
                            }

                        },

                        audio: false

                    });


                this.$refs.video.srcObject =
                    this.stream;


                await this.$refs.video.play();


                this.cameraActive = true;

                this.faceDetected = false;

                this.lastDetectionCount = 0;

                this.faceDetectedStreak = 0;

                this.faceLostStreak = 0;


                this.setStatus(
                    'Kamera Aktif',
                    'Posisikan satu wajah di tengah frame.',
                    'camera',
                    'success'
                );


                console.log(
                    'CAMERA STARTED'
                );


                this.startFaceDetection();


                this.refreshIcons();

            } catch (error) {

                console.error(
                    'CAMERA ERROR:',
                    error
                );


                this.cameraActive = false;


                let message =
                    'Kamera tidak dapat diakses.';


                if (
                    error.name === 'NotAllowedError'
                ) {

                    message =
                        'Akses kamera ditolak. Izinkan kamera pada browser.';

                }


                if (
                    error.name === 'NotFoundError'
                ) {

                    message =
                        'Kamera tidak ditemukan pada perangkat.';

                }


                if (
                    error.name === 'NotReadableError'
                ) {

                    message =
                        'Kamera sedang digunakan aplikasi lain.';

                }


                this.setStatus(
                    'Kamera Gagal',
                    message,
                    'camera-off',
                    'error'
                );


                this.refreshIcons();

            }

        },


        /* =====================================================
           STOP CAMERA
        ===================================================== */

        stopCamera() {

            this.stopFaceDetection();


            if (this.stream) {

                this.stream
                    .getTracks()
                    .forEach(track => {

                        track.stop();

                    });

                this.stream = null;

            }


            if (this.$refs.video) {

                this.$refs.video.srcObject =
                    null;

            }


            this.cameraActive = false;

            this.faceDetected = false;

            this.lastDetectionCount = 0;

            this.faceDetectedStreak = 0;

            this.faceLostStreak = 0;


            this.refreshIcons();

        },


        /* =====================================================
           FACE DETECTION
        ===================================================== */

        startFaceDetection() {

            this.stopFaceDetection();


            if (!this.detectionReady) {

                return;

            }


            const detect = async () => {

                if (
                    this.detecting ||
                    !this.cameraActive ||
                    !this.$refs.video
                ) {

                    return;

                }


                if (
                    this.$refs.video.readyState < 2
                ) {

                    return;

                }


                this.detecting = true;


                try {

                    const detections =
                        await window.faceapi.detectAllFaces(
                            this.$refs.video,
                            new window.faceapi.TinyFaceDetectorOptions({

                                inputSize: 320,

                                scoreThreshold: 0.45

                            })
                        );


                    this.lastDetectionCount =
                        detections.length;


                    /*
                     * =================================================
                     * SATU WAJAH TERDETEKSI
                     * =================================================
                     *
                     * Wajah harus terdeteksi beberapa kali berturut-turut
                     * sebelum status berubah menjadi hijau.
                     */

                    if (
                        detections.length === 1
                    ) {

                        this.faceDetectedStreak++;

                        this.faceLostStreak = 0;


                        if (
                            !this.faceDetected &&
                            this.faceDetectedStreak >= this.faceDetectRequired
                        ) {

                            console.log(
                                'FACE DETECTED - STABLE'
                            );


                            this.faceDetected = true;


                            this.setStatus(
                                'Wajah Terdeteksi',
                                'Wajah berhasil terdeteksi. Silakan tekan Scan Wajah.',
                                'scan-face',
                                'success'
                            );

                        }

                    }


                    /*
                     * =================================================
                     * TIDAK ADA WAJAH
                     * =================================================
                     *
                     * Beberapa frame gagal tidak langsung menghilangkan
                     * status hijau.
                     */

                    else if (
                        detections.length === 0
                    ) {

                        this.faceLostStreak++;

                        this.faceDetectedStreak = 0;


                        if (
                            this.faceDetected &&
                            this.faceLostStreak >= this.faceLostRequired
                        ) {

                            console.log(
                                'FACE LOST - STABLE'
                            );


                            this.faceDetected = false;


                            this.setStatus(
                                'Mencari Wajah',
                                'Posisikan satu wajah di tengah frame.',
                                'scan-face',
                                'info'
                            );

                        }

                        else if (
                            !this.faceDetected &&
                            this.faceLostStreak >= 2
                        ) {

                            this.setStatus(
                                'Mencari Wajah',
                                'Posisikan satu wajah di tengah frame.',
                                'scan-face',
                                'info'
                            );

                        }

                    }


                    /*
                     * =================================================
                     * LEBIH DARI SATU WAJAH
                     * =================================================
                     */

                    else {

                        this.faceDetectedStreak = 0;

                        this.faceLostStreak = 0;

                        this.faceDetected = false;


                        this.setStatus(
                            'Terlalu Banyak Wajah',
                            'Pastikan hanya satu wajah berada di depan kamera.',
                            'users',
                            'warning'
                        );

                    }


                    this.refreshIcons();

                } catch (error) {

                    console.error(
                        'DETECTION ERROR:',
                        error
                    );

                } finally {

                    this.detecting = false;

                }

            };


            detect();


            this.faceDetectionInterval =
                setInterval(
                    detect,
                    500
                );

        },


        /* =====================================================
           STOP DETECTION
        ===================================================== */

        stopFaceDetection() {

            if (
                this.faceDetectionInterval
            ) {

                clearInterval(
                    this.faceDetectionInterval
                );

                this.faceDetectionInterval =
                    null;

            }

        },


        /* =====================================================
           GPS
        ===================================================== */

        getLocation() {

            if (!navigator.geolocation) {

                this.gpsStatus =
                    'Browser tidak mendukung GPS';

                return;

            }


            this.gpsStatus =
                'Meminta izin lokasi...';


            navigator.geolocation.getCurrentPosition(

                position => {

                    this.latitude =
                        position.coords.latitude;


                    this.longitude =
                        position.coords.longitude;


                    this.gpsReady =
                        true;


                    this.gpsStatus =
                        'Lokasi berhasil terdeteksi';


                    console.log(
                        'GPS:',
                        this.latitude,
                        this.longitude
                    );


                    this.refreshIcons();

                },


                error => {

                    console.error(
                        'GPS ERROR:',
                        error
                    );


                    this.gpsReady =
                        false;


                    this.gpsStatus =
                        'Lokasi belum diizinkan';


                    this.refreshIcons();

                },


                {

                    enableHighAccuracy: true,

                    timeout: 15000,

                    maximumAge: 0

                }

            );

        },


        /* =====================================================
           SCAN FACE
        ===================================================== */

        async scanFace() {

            if (!this.cameraActive) {

                return;

            }


            if (!this.faceDetected) {

                this.setStatus(
                    'Wajah Belum Terdeteksi',
                    'Pastikan wajah berada di dalam frame.',
                    'scan-face',
                    'warning'
                );

                return;

            }


            if (this.scanning) {

                return;

            }


            this.scanning = true;

            this.message = '';


            try {

                const video =
                    this.$refs.video;


                /*
                 * Final detection.
                 */

                const finalDetection =
                    await window.faceapi.detectAllFaces(
                        video,
                        new window.faceapi.TinyFaceDetectorOptions({

                            inputSize: 320,

                            scoreThreshold: 0.45

                        })
                    );


                if (
                    finalDetection.length !== 1
                ) {

                    this.faceDetected = false;


                    throw new Error(
                        finalDetection.length === 0
                            ? 'Wajah tidak terdeteksi. Silakan coba lagi.'
                            : 'Terdapat lebih dari satu wajah.'
                    );

                }


                /*
                 * Capture.
                 */

                const canvas =
                    document.createElement('canvas');


                canvas.width =
                    video.videoWidth;


                canvas.height =
                    video.videoHeight;


                const context =
                    canvas.getContext('2d');


                context.drawImage(
                    video,
                    0,
                    0,
                    canvas.width,
                    canvas.height
                );


                const image =
                    canvas.toDataURL(
                        'image/jpeg',
                        0.90
                    );


                this.capturedImage =
                    image;


                this.setStatus(
                    'Memverifikasi Wajah',
                    'Foto sedang dikirim ke sistem pengenalan wajah...',
                    'loader-circle',
                    'info'
                );


                /*
                 * Laravel.
                 */

                const response =
                    await fetch(
                        "{{ route('admin.attendance.recognize') }}",
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute('content')

                            },

                            body: JSON.stringify({

                                image: image

                            })

                        }
                    );


                const data =
                    await response.json();


                if (
                    !response.ok ||
                    !data.status
                ) {

                    throw new Error(
                        data.message ||
                        'Wajah tidak dikenali.'
                    );

                }


                /*
                 * SUCCESS.
                 */

                this.recognized = true;

                this.faceDetected = true;

                this.recognizedEmployee =
                    data.employee;

                this.confidence =
                    Number(
                        data.confidence || 0
                    );

               /*
 * =====================================================
 * MODE ABSENSI
 * =====================================================
 */

this.attendanceMode =
    data.attendance_mode
    || 'check_in';


/*
 * alreadyAttendance hanya TRUE jika
 * absensi sudah benar-benar lengkap.
 *
 * check_out bukan completed.
 */
this.alreadyAttendance =
    this.attendanceMode === 'completed';


/*
 * Ambil informasi attendance jika dikirim backend.
 */
if (data.attendance) {

    this.checkInTime =
        data.attendance.check_in || null;

    this.checkOutTime =
        data.attendance.check_out || null;

}


/*
 * =====================================================
 * CHECK IN
 * =====================================================
 */

if (this.attendanceMode === 'check_in') {

    this.setStatus(
        'Wajah Berhasil Dikenali',
        `${data.employee.name} berhasil diverifikasi. Silakan konfirmasi absensi masuk.`,
        'user-check',
        'success'
    );

}


/*
 * =====================================================
 * CHECK OUT
 * =====================================================
 */

else if (this.attendanceMode === 'check_out') {

    this.setStatus(
        'Sudah Absen Masuk',
        `${data.employee.name} sudah melakukan absensi masuk. Silakan konfirmasi absensi keluar.`,
        'log-out',
        'success'
    );

}


/*
 * =====================================================
 * COMPLETED
 * =====================================================
 */

else {

    this.setStatus(
        'Absensi Selesai',
        `${data.employee.name} sudah menyelesaikan absensi masuk dan keluar hari ini.`,
        'circle-check',
        'success'
    );

}


                this.refreshIcons();

            } catch (error) {

                console.error(
                    'RECOGNITION ERROR:',
                    error
                );


                this.recognized = false;

                this.recognizedEmployee = null;

                this.confidence = 0;


                this.setStatus(
                    'Verifikasi Gagal',
                    error.message ||
                    'Wajah tidak dapat dikenali.',
                    'circle-x',
                    'error'
                );


                this.refreshIcons();

            } finally {

                this.scanning = false;

            }

        },


        /* =====================================================
           CONFIRM ATTENDANCE
        ===================================================== */

        async confirmAttendance() {

            if (
                !this.recognizedEmployee ||
                !this.capturedImage
            ) {

                return;

            }


            if (this.confirming) {

                return;

            }


            this.confirming = true;


            try {

                const response =
                    await fetch(
                        "{{ route('admin.attendance.confirm') }}",
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute('content')

                            },

                            body: JSON.stringify({

                                employee_id:
                                    this.recognizedEmployee.id,

                                image:
                                    this.capturedImage,

                                latitude:
                                    this.latitude,

                                longitude:
                                    this.longitude,

                                distance:
                                    null

                            })

                        }
                    );


                const data =
                    await response.json();


                if (
                    !response.ok ||
                    !data.status
                ) {

                    throw new Error(
                        data.message ||
                        'Absensi gagal disimpan.'
                    );

                }


              this.success = true;


/*
 * =====================================================
 * SUCCESS MESSAGE
 * =====================================================
 */

if (this.attendanceMode === 'check_out') {

    this.successMessage =
        `${data.employee.name} berhasil melakukan absensi keluar pada ${data.attendance.check_out}.`;

} else {

    this.successMessage =
        `${data.employee.name} berhasil melakukan absensi masuk pada ${data.attendance.check_in}.`;

}


this.message = '';


                this.stopCamera();


                this.refreshIcons();

            } catch (error) {

                console.error(
                    'CONFIRM ERROR:',
                    error
                );


                this.setStatus(
                    'Gagal Menyimpan',
                    error.message ||
                    'Absensi gagal disimpan.',
                    'circle-x',
                    'error'
                );

            } finally {

                this.confirming = false;

            }

        },


        /* =====================================================
           RESET SCAN
        ===================================================== */

        resetScan() {

            this.stopCamera();

            this.recognized = false;

            this.recognizedEmployee = null;

            this.confidence = 0;

          this.attendanceMode = 'check_in';

            this.alreadyAttendance = false;

            this.checkInTime = null;

            this.checkOutTime = null;

            this.capturedImage = null;

            this.faceDetected = false;

            this.message = '';

            setTimeout(() => {

                this.startCamera();

            }, 200);

        },


        /* =====================================================
           RESET ALL
        ===================================================== */

        resetAll() {

            this.success = false;

            this.successMessage = '';

            this.recognized = false;

            this.recognizedEmployee = null;

            this.confidence = 0;

            this.alreadyAttendance = false;

            this.capturedImage = null;

            this.faceDetected = false;

            this.message = '';


            this.getLocation();


            setTimeout(() => {

                this.startCamera();

            }, 200);

        },


        /* =====================================================
           STATUS
        ===================================================== */

        setStatus(
            title,
            message,
            icon,
            type = 'info'
        ) {

            this.statusTitle = title;

            this.message = message;

            this.statusIcon = icon;


            if (type === 'success') {

                this.statusClass =
                    'status-success';

                this.statusIconClass =
                    'bg-emerald-100 text-emerald-600';

            }

            else if (type === 'error') {

                this.statusClass =
                    'status-error';

                this.statusIconClass =
                    'bg-rose-100 text-rose-600';

            }

            else if (type === 'warning') {

                this.statusClass =
                    'status-warning';

                this.statusIconClass =
                    'bg-amber-100 text-amber-600';

            }

            else {

                this.statusClass =
                    'status-info';

                this.statusIconClass =
                    'bg-blue-100 text-blue-600';

            }


            /*
             * Update icon.
             */

            this.refreshIcons();

        },


        /* =====================================================
           ICON
        ===================================================== */

        refreshIcons() {

            this.$nextTick(() => {

                if (
                    window.lucide
                ) {

                    window.lucide.createIcons();

                }

            });

        }

    };

}

</script>

@endsection
