@extends('layouts.employee')

@section('title', 'Absensi Karyawan')

@section('page_title', 'Absensi')

@section('page_subtitle', 'Lakukan absensi menggunakan wajah dan lokasi')

@section('content')

<div class="max-w-6xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Absensi Karyawan
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Pastikan wajah terlihat jelas dan lokasi GPS aktif sebelum melakukan absensi.
        </p>
    </div>


    {{-- STATUS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        {{-- CAMERA STATUS --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">

            <div class="flex items-center gap-3">

                <div
                    id="cameraIcon"
                    class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center"
                >
                    <i
                        data-lucide="camera"
                        class="w-5 h-5 text-slate-500"
                    ></i>
                </div>

                <div class="flex-1">

                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Kamera
                    </p>

                    <p
                        id="cameraStatus"
                        class="text-sm font-semibold text-slate-600"
                    >
                        Menghubungkan kamera...
                    </p>

                </div>

                <span
                    id="cameraDot"
                    class="w-3 h-3 rounded-full bg-slate-300"
                ></span>

            </div>

        </div>


        {{-- GPS STATUS --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">

            <div class="flex items-center gap-3">

                <div
                    id="gpsIcon"
                    class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center"
                >
                    <i
                        data-lucide="map-pin"
                        class="w-5 h-5 text-slate-500"
                    ></i>
                </div>

                <div class="flex-1">

                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Lokasi GPS
                    </p>

                    <p
                        id="gpsStatus"
                        class="text-sm font-semibold text-slate-600"
                    >
                        Memeriksa lokasi...
                    </p>

                </div>

                <span
                    id="gpsDot"
                    class="w-3 h-3 rounded-full bg-slate-300"
                ></span>

            </div>

        </div>

    </div>


    {{-- CAMERA CARD --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- CARD HEADER --}}
        <div class="p-5 border-b border-slate-200">

            <div class="flex items-center justify-between">

                <div class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center"
                    >
                        <i
                            data-lucide="scan-face"
                            class="w-6 h-6 text-blue-600"
                        ></i>
                    </div>

                    <div>

                        <h3 class="font-semibold text-slate-800">
                            Pengenalan Wajah
                        </h3>

                        <p class="text-sm text-slate-500">
                            Posisikan wajah di tengah kamera
                        </p>

                    </div>

                </div>


                <div
                    id="faceIndicator"
                    class="hidden md:flex items-center gap-2 px-3 py-2 rounded-lg bg-slate-100 text-slate-500"
                >

                    <span
                        class="w-2 h-2 rounded-full bg-slate-400"
                    ></span>

                    <span class="text-xs font-medium">
                        Menunggu
                    </span>

                </div>

            </div>

        </div>


        {{-- CAMERA --}}
        <div class="p-5">

            <div
                class="relative w-full max-w-3xl mx-auto aspect-video bg-slate-950 rounded-2xl overflow-hidden border-4 border-slate-200"
            >

                {{-- VIDEO --}}
                <video
                    id="video"
                    autoplay
                    muted
                    playsinline
                    webkit-playsinline
                    class="absolute inset-0 w-full h-full object-cover bg-slate-950"
                ></video>


                {{-- BLACK FALLBACK --}}
                <div
                    id="cameraFallback"
                    class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950 text-white"
                >

                    <div
                        class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mb-4"
                    >
                        <i
                            data-lucide="camera-off"
                            class="w-8 h-8 text-slate-400"
                        ></i>
                    </div>

                    <p
                        id="cameraFallbackText"
                        class="text-sm text-slate-300 text-center px-6"
                    >
                        Mengaktifkan kamera...
                    </p>

                </div>


                {{-- FACE GUIDE --}}
                <div
                    id="faceGuide"
                    class="absolute inset-0 flex items-center justify-center pointer-events-none"
                >

                    <div
                        class="w-48 h-64 sm:w-56 sm:h-72 border-2 border-blue-400 rounded-[45%] opacity-80"
                    ></div>

                </div>


                {{-- TOP STATUS --}}
                <div
                    class="absolute top-4 left-4 right-4 flex justify-between pointer-events-none"
                >

                    <div
                        id="liveBadge"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-black/60 text-white backdrop-blur-sm"
                    >

                        <span
                            id="liveDot"
                            class="w-2 h-2 rounded-full bg-red-500"
                        ></span>

                        <span class="text-xs font-semibold">
                            KAMERA
                        </span>

                    </div>

                </div>


                {{-- BOTTOM INFO --}}
                <div
                    class="absolute bottom-4 left-4 right-4 text-center pointer-events-none"
                >

                    <span
                        id="cameraMessage"
                        class="inline-block px-4 py-2 rounded-lg bg-black/60 text-white text-xs backdrop-blur-sm"
                    >
                        Mengaktifkan kamera...
                    </span>

                </div>

            </div>


            {{-- INSTRUCTION --}}
            <div
                class="max-w-3xl mx-auto mt-5 bg-blue-50 border border-blue-100 rounded-xl p-4"
            >

                <div class="flex gap-3">

                    <i
                        data-lucide="info"
                        class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"
                    ></i>

                    <div>

                        <p class="text-sm font-semibold text-blue-800">
                            Petunjuk absensi
                        </p>

                        <ul
                            class="mt-1 text-xs text-blue-700 space-y-1 list-disc list-inside"
                        >

                            <li>
                                Pastikan pencahayaan cukup.
                            </li>

                            <li>
                                Posisikan wajah di tengah kamera.
                            </li>

                            <li>
                                Lepaskan masker atau benda yang menutupi wajah.
                            </li>

                            <li>
                                Pastikan GPS perangkat aktif.
                            </li>

                        </ul>

                    </div>

                </div>

            </div>


            {{-- BUTTON --}}
            <div
                class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-6"
            >

                <button
                    type="button"
                    id="btnAbsen"
                    disabled
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-blue-600 text-white rounded-xl font-semibold shadow-lg shadow-blue-600/20 hover:bg-blue-700 disabled:bg-slate-300 disabled:cursor-not-allowed disabled:shadow-none transition"
                >

                    <i
                        data-lucide="scan-face"
                        class="w-5 h-5"
                    ></i>

                    <span id="btnText">
                        MENUNGGU KAMERA & GPS
                    </span>

                </button>


                <button
                    type="button"
                    id="btnRefresh"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white text-slate-700 border border-slate-200 rounded-xl font-semibold hover:bg-slate-50 transition"
                >

                    <i
                        data-lucide="refresh-cw"
                        class="w-5 h-5"
                    ></i>

                    Periksa Ulang

                </button>

            </div>

        </div>

    </div>


{{-- PANEL ABSENSI LEMBUR --}}
<div id="overtimePanel"
     class="hidden mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">

    <h3 class="text-lg font-bold text-slate-800">
        Absensi Lembur
    </h3>

    <p class="mt-1 text-sm text-slate-600">
        Gunakan kamera dan GPS yang sama. Sesi lembur dicatat terpisah dari absensi reguler.
    </p>

    <label for="overtimeSource"
           class="mt-4 block text-sm font-semibold text-slate-700">
        Jenis lembur
    </label>

    <select id="overtimeSource"
            class="mt-1 w-full rounded-xl border border-slate-300 bg-white p-3">
        <option value="scheduled">Lembur sesuai jadwal</option>
        <option value="ad_hoc">Lembur di luar jadwal</option>
    </select>

    <div id="overtimeScheduleWrapper" class="mt-3">
        <label for="overtimeSchedule"
               class="block text-sm font-semibold text-slate-700">
            Jadwal lembur
        </label>

        <select id="overtimeSchedule"
                class="mt-1 w-full rounded-xl border border-slate-300 bg-white p-3">
            <option value="">Memuat jadwal...</option>
        </select>
    </div>

    <div id="overtimeReasonWrapper" class="mt-3 hidden">
        <label for="overtimeReason"
               class="block text-sm font-semibold text-slate-700">
            Alasan lembur
        </label>

        <textarea id="overtimeReason"
                  rows="3"
                  maxlength="5000"
                  class="mt-1 w-full rounded-xl border border-slate-300 bg-white p-3"
                  placeholder="Jelaskan alasan lembur di luar jadwal"></textarea>
    </div>

    <p id="overtimeActiveStatus"
       class="mt-4 text-sm font-medium text-slate-700">
        Memeriksa sesi lembur...
    </p>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
        <button id="btnStartOvertime"
                type="button"
                class="rounded-xl bg-amber-600 px-5 py-3 font-semibold text-white hover:bg-amber-700 disabled:cursor-not-allowed disabled:bg-slate-300">
            Mulai Lembur
        </button>

        <button id="btnFinishOvertime"
                type="button"
                disabled
                class="rounded-xl bg-rose-600 px-5 py-3 font-semibold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:bg-slate-300">
            Selesai Lembur
        </button>
    </div>

    <p id="overtimeMessage" class="mt-3 text-sm" role="status"></p>
</div>


    {{-- RESULT --}}
    <div
        id="resultBox"
        class="hidden mt-6"
    >

        <div
            id="resultContent"
            class="rounded-2xl border p-5"
        ></div>

    </div>


    {{-- LOCATION DETAIL --}}
    <div
        id="locationInfo"
        class="hidden mt-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-5"
    >

        <div class="flex items-center gap-3 mb-4">

            <div
                class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center"
            >

                <i
                    data-lucide="map-pin"
                    class="w-5 h-5 text-green-600"
                ></i>

            </div>

            <div>

                <h3 class="font-semibold text-slate-800">
                    Lokasi Perangkat
                </h3>

                <p class="text-xs text-slate-500">
                    Koordinat GPS perangkat Anda
                </p>

            </div>

        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="bg-slate-50 rounded-xl p-4">

                <p class="text-xs text-slate-500">
                    Latitude
                </p>

                <p
                    id="latitude"
                    class="mt-1 font-semibold text-slate-800"
                >
                    -
                </p>

            </div>


            <div class="bg-slate-50 rounded-xl p-4">

                <p class="text-xs text-slate-500">
                    Longitude
                </p>

                <p
                    id="longitude"
                    class="mt-1 font-semibold text-slate-800"
                >
                    -
                </p>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    console.log('=================================');
    console.log('ABSENSI EMPLOYEE START');
    console.log('=================================');


    /*
    |--------------------------------------------------------------------------
    | ELEMENT
    |--------------------------------------------------------------------------
    */

    const video =
        document.getElementById('video');

    const cameraFallback =
        document.getElementById('cameraFallback');

    const cameraFallbackText =
        document.getElementById('cameraFallbackText');

    const btnAbsen =
        document.getElementById('btnAbsen');

    const btnRefresh =
        document.getElementById('btnRefresh');

    const btnText =
        document.getElementById('btnText');

    const cameraStatus =
        document.getElementById('cameraStatus');

    const cameraDot =
        document.getElementById('cameraDot');

    const cameraMessage =
        document.getElementById('cameraMessage');

    const gpsStatus =
        document.getElementById('gpsStatus');

    const gpsDot =
        document.getElementById('gpsDot');

    const locationInfo =
        document.getElementById('locationInfo');

    const latitudeElement =
        document.getElementById('latitude');

    const longitudeElement =
        document.getElementById('longitude');

    const resultBox =
        document.getElementById('resultBox');

    const resultContent =
        document.getElementById('resultContent');


    /*
    |--------------------------------------------------------------------------
    | VARIABLE
    |--------------------------------------------------------------------------
    */

    let cameraStream = null;

    let currentLatitude = null;

    let currentLongitude = null;

    let cameraReady = false;

    let gpsReady = false;

    let processing = false;


    /*
    |--------------------------------------------------------------------------
    | UPDATE BUTTON
    |--------------------------------------------------------------------------
    */

    function updateButton() {

        if (processing) {

            btnAbsen.disabled = true;

            btnText.textContent =
                'MEMPROSES ABSENSI...';

            return;

        }


        if (cameraReady && gpsReady) {

            btnAbsen.disabled = false;

            btnText.textContent =
                'ABSEN SEKARANG';

            return;

        }


        btnAbsen.disabled = true;


        if (!cameraReady && !gpsReady) {

            btnText.textContent =
                'MENUNGGU KAMERA & GPS';

        }

        else if (!cameraReady) {

            btnText.textContent =
                'MENUNGGU KAMERA';

        }

        else {

            btnText.textContent =
                'MENUNGGU GPS';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CAMERA ERROR
    |--------------------------------------------------------------------------
    */

    function setCameraError(
        title,
        message
    ) {

        console.error(
            'CAMERA ERROR:',
            title,
            message
        );


        cameraReady = false;


        cameraStatus.textContent =
            title;

        cameraStatus.className =
            'text-sm font-semibold text-red-600';


        cameraDot.className =
            'w-3 h-3 rounded-full bg-red-500';


        cameraMessage.textContent =
            message;


        cameraFallback.classList.remove(
            'hidden'
        );


        cameraFallbackText.textContent =
            message;


        const liveDot =
            document.getElementById(
                'liveDot'
            );


        if (liveDot) {

            liveDot.className =
                'w-2 h-2 rounded-full bg-red-500';

        }


        updateButton();

    }


    /*
    |--------------------------------------------------------------------------
    | STOP CAMERA
    |--------------------------------------------------------------------------
    */

    function stopCamera() {

        console.log(
            'Menghentikan kamera...'
        );


        if (cameraStream) {

            cameraStream
                .getTracks()
                .forEach(function (track) {

                    try {

                        track.stop();

                    } catch (e) {

                        console.warn(
                            'Gagal stop track:',
                            e
                        );

                    }

                });


            cameraStream = null;

        }


        if (video) {

            try {

                video.pause();

            } catch (e) {

                console.warn(e);

            }


            video.srcObject = null;

        }


        cameraReady = false;

        updateButton();

    }


    /*
    |--------------------------------------------------------------------------
    | START CAMERA
    |--------------------------------------------------------------------------
    */

    async function startCamera() {

        console.log(
            '================================='
        );

        console.log(
            'MEMULAI KAMERA'
        );

        console.log(
            '================================='
        );


        cameraReady = false;

        updateButton();


        cameraStatus.textContent =
            'Menghubungkan kamera...';

        cameraStatus.className =
            'text-sm font-semibold text-slate-600';


        cameraDot.className =
            'w-3 h-3 rounded-full bg-yellow-400';


        cameraMessage.textContent =
            'Memeriksa kamera...';


        cameraFallback.classList.remove(
            'hidden'
        );


        cameraFallbackText.textContent =
            'Mengaktifkan kamera...';


        /*
        |--------------------------------------------------------------------------
        | BROWSER CHECK
        |--------------------------------------------------------------------------
        */

        console.log(
            'Browser:',
            navigator.userAgent
        );


        console.log(
            'mediaDevices:',
            navigator.mediaDevices
        );


        console.log(
            'getUserMedia:',
            navigator.mediaDevices
                ? navigator.mediaDevices.getUserMedia
                : null
        );


        if (
            !navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia
        ) {

            setCameraError(
                'Kamera tidak didukung',
                'Browser tidak mendukung akses kamera. Gunakan Google Chrome atau Microsoft Edge.'
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | SECURE CONTEXT CHECK
        |--------------------------------------------------------------------------
        */

        console.log(
            'Secure Context:',
            window.isSecureContext
        );


        console.log(
            'Protocol:',
            location.protocol
        );


        console.log(
            'Hostname:',
            location.hostname
        );


        if (
            !window.isSecureContext &&
            location.hostname !== 'localhost' &&
            location.hostname !== '127.0.0.1'
        ) {

            setCameraError(
                'HTTPS diperlukan',
                'Akses kamera melalui HTTPS atau gunakan localhost.'
            );

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | STOP PREVIOUS CAMERA
        |--------------------------------------------------------------------------
        */

        stopCamera();


        /*
        |--------------------------------------------------------------------------
        | GET USER MEDIA
        |--------------------------------------------------------------------------
        */

        try {

            console.log(
                'Meminta permission kamera...'
            );


            let stream = null;


            /*
            |--------------------------------------------------------------------------
            | TRY 1
            |--------------------------------------------------------------------------
            */

            try {

                stream =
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


                console.log(
                    'Kamera berhasil dengan konfigurasi utama.'
                );

            }

            catch (firstError) {

                console.warn(
                    'Konfigurasi utama gagal:',
                    firstError
                );


                /*
                |--------------------------------------------------------------------------
                | TRY 2 - SIMPLE CAMERA
                |--------------------------------------------------------------------------
                */

                console.log(
                    'Mencoba konfigurasi kamera sederhana...'
                );


                stream =
                    await navigator.mediaDevices.getUserMedia({

                        video: true,

                        audio: false

                    });


                console.log(
                    'Kamera berhasil dengan konfigurasi sederhana.'
                );

            }


            /*
            |--------------------------------------------------------------------------
            | CHECK STREAM
            |--------------------------------------------------------------------------
            */

            if (!stream) {

                throw new Error(
                    'Browser tidak memberikan camera stream.'
                );

            }


            cameraStream =
                stream;


            console.log(
                'Camera stream:',
                cameraStream
            );


            /*
            |--------------------------------------------------------------------------
            | CHECK VIDEO TRACK
            |--------------------------------------------------------------------------
            */

            const tracks =
                cameraStream.getVideoTracks();


            console.log(
                'Camera tracks:',
                tracks
            );


            if (!tracks.length) {

                throw new Error(
                    'Video track tidak ditemukan.'
                );

            }


            console.log(
                'Camera device:',
                tracks[0].label
            );


            console.log(
                'Camera settings:',
                tracks[0].getSettings()
            );


            /*
            |--------------------------------------------------------------------------
            | VIDEO CONFIGURATION
            |--------------------------------------------------------------------------
            */

            video.autoplay = true;

            video.muted = true;

            video.playsInline = true;


            video.setAttribute(
                'autoplay',
                ''
            );


            video.setAttribute(
                'muted',
                ''
            );


            video.setAttribute(
                'playsinline',
                ''
            );


            video.setAttribute(
                'webkit-playsinline',
                ''
            );


            /*
            |--------------------------------------------------------------------------
            | ASSIGN STREAM
            |--------------------------------------------------------------------------
            */

            video.srcObject =
                cameraStream;


            console.log(
                'Stream sudah dipasang ke video.'
            );


            /*
            |--------------------------------------------------------------------------
            | VIDEO EVENT
            |--------------------------------------------------------------------------
            */

            video.onloadedmetadata =
                function () {

                    console.log(
                        'EVENT: loadedmetadata'
                    );

                    console.log(
                        'Video width:',
                        video.videoWidth
                    );

                    console.log(
                        'Video height:',
                        video.videoHeight
                    );

                };


            video.oncanplay =
                function () {

                    console.log(
                        'EVENT: canplay'
                    );

                };


            video.onplaying =
                function () {

                    console.log(
                        'EVENT: playing'
                    );

                };


            video.onerror =
                function (event) {

                    console.error(
                        'VIDEO ELEMENT ERROR:',
                        event
                    );

                };


            /*
            |--------------------------------------------------------------------------
            | PLAY VIDEO
            |--------------------------------------------------------------------------
            */

            try {

                await video.play();


                console.log(
                    'video.play() berhasil.'
                );

            }

            catch (playError) {

                console.warn(
                    'video.play() gagal:',
                    playError
                );

            }


            /*
            |--------------------------------------------------------------------------
            | WAIT FOR VIDEO IMAGE
            |--------------------------------------------------------------------------
            */

            let videoReady = false;


            for (
                let i = 0;
                i < 30;
                i++
            ) {

                await new Promise(
                    function (resolve) {

                        setTimeout(
                            resolve,
                            100
                        );

                    }
                );


                console.log(
                    'Cek video:',
                    i,
                    video.videoWidth,
                    video.videoHeight,
                    video.readyState
                );


                if (
                    video.videoWidth > 0 &&
                    video.videoHeight > 0
                ) {

                    videoReady = true;

                    break;

                }

            }


            /*
            |--------------------------------------------------------------------------
            | CAMERA READY
            |--------------------------------------------------------------------------
            */

            if (!videoReady) {

                throw new Error(
                    'Kamera aktif tetapi video tidak menghasilkan gambar.'
                );

            }


            cameraReady = true;


            /*
            |--------------------------------------------------------------------------
            | HIDE FALLBACK
            |--------------------------------------------------------------------------
            */

            cameraFallback.classList.add(
                'hidden'
            );


            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            cameraStatus.textContent =
                'Kamera aktif';

            cameraStatus.className =
                'text-sm font-semibold text-green-600';


            cameraDot.className =
                'w-3 h-3 rounded-full bg-green-500';


            cameraMessage.textContent =
                'Kamera aktif — posisikan wajah Anda di tengah';


            /*
            |--------------------------------------------------------------------------
            | LIVE DOT
            |--------------------------------------------------------------------------
            */

            const liveDot =
                document.getElementById(
                    'liveDot'
                );


            if (liveDot) {

                liveDot.className =
                    'w-2 h-2 rounded-full bg-green-500';

            }


            /*
            |--------------------------------------------------------------------------
            | FACE INDICATOR
            |--------------------------------------------------------------------------
            */

            const faceIndicator =
                document.getElementById(
                    'faceIndicator'
                );


            if (faceIndicator) {

                faceIndicator.className =
                    'hidden md:flex items-center gap-2 px-3 py-2 rounded-lg bg-green-100 text-green-700';


                faceIndicator.innerHTML = `

                    <span
                        class="w-2 h-2 rounded-full bg-green-500"
                    ></span>

                    <span class="text-xs font-medium">
                        Kamera Aktif
                    </span>

                `;

            }


            console.log(
                '================================='
            );

            console.log(
                'CAMERA READY'
            );

            console.log(
                '================================='
            );


            updateButton();

        }


        catch (error) {

            console.error(
                '================================='
            );

            console.error(
                'KAMERA ERROR'
            );

            console.error(
                error
            );

            console.error(
                '================================='
            );


            /*
            |--------------------------------------------------------------------------
            | ERROR TYPES
            |--------------------------------------------------------------------------
            */

            if (
                error.name ===
                'NotAllowedError'
            ) {

                setCameraError(
                    'Izin kamera ditolak',
                    'Klik ikon kamera pada address bar browser lalu pilih Izinkan.'
                );

            }

            else if (
                error.name ===
                'PermissionDeniedError'
            ) {

                setCameraError(
                    'Izin kamera ditolak',
                    'Izinkan akses kamera pada browser.'
                );

            }

            else if (
                error.name ===
                'NotFoundError'
            ) {

                setCameraError(
                    'Kamera tidak ditemukan',
                    'Pastikan perangkat memiliki kamera yang terpasang.'
                );

            }

            else if (
                error.name ===
                'NotReadableError'
            ) {

                setCameraError(
                    'Kamera sedang digunakan',
                    'Tutup aplikasi lain seperti Zoom, Teams, WhatsApp, OBS, atau aplikasi kamera lainnya.'
                );

            }

            else if (
                error.name ===
                'OverconstrainedError'
            ) {

                setCameraError(
                    'Konfigurasi kamera tidak cocok',
                    'Browser tidak dapat menggunakan konfigurasi kamera perangkat.'
                );

            }

            else if (
                error.name ===
                'SecurityError'
            ) {

                setCameraError(
                    'Akses kamera diblokir',
                    'Gunakan HTTPS atau localhost untuk membuka kamera.'
                );

            }

            else {

                setCameraError(
                    'Kamera gagal dibuka',
                    error.message ||
                    'Terjadi kesalahan saat membuka kamera.'
                );

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    function getLocation() {

        console.log(
            '================================='
        );

        console.log(
            'MEMERIKSA GPS'
        );

        console.log(
            '================================='
        );


        gpsReady = false;

        updateButton();


        gpsStatus.textContent =
            'Memeriksa lokasi...';

        gpsStatus.className =
            'text-sm font-semibold text-slate-600';


        gpsDot.className =
            'w-3 h-3 rounded-full bg-yellow-400';


        if (!navigator.geolocation) {

            gpsStatus.textContent =
                'GPS tidak didukung browser';

            gpsStatus.className =
                'text-sm font-semibold text-red-600';


            gpsDot.className =
                'w-3 h-3 rounded-full bg-red-500';


            updateButton();

            return;

        }


        navigator.geolocation.getCurrentPosition(

            function (position) {

                currentLatitude =
                    position.coords.latitude;


                currentLongitude =
                    position.coords.longitude;


                console.log(
                    'GPS Latitude:',
                    currentLatitude
                );


                console.log(
                    'GPS Longitude:',
                    currentLongitude
                );


                console.log(
                    'GPS Accuracy:',
                    position.coords.accuracy
                );


                latitudeElement.textContent =
                    currentLatitude.toFixed(7);


                longitudeElement.textContent =
                    currentLongitude.toFixed(7);


                locationInfo.classList.remove(
                    'hidden'
                );


                gpsReady = true;


                gpsStatus.textContent =
                    'Lokasi berhasil didapat';


                gpsStatus.className =
                    'text-sm font-semibold text-green-600';


                gpsDot.className =
                    'w-3 h-3 rounded-full bg-green-500';


                updateButton();

            },


            function (error) {

                console.error(
                    'GPS ERROR:',
                    error
                );


                gpsReady = false;


                gpsStatus.className =
                    'text-sm font-semibold text-red-600';


                gpsDot.className =
                    'w-3 h-3 rounded-full bg-red-500';


                if (error.code === 1) {

                    gpsStatus.textContent =
                        'Izin lokasi ditolak';

                }

                else if (error.code === 2) {

                    gpsStatus.textContent =
                        'Lokasi tidak tersedia';

                }

                else if (error.code === 3) {

                    gpsStatus.textContent =
                        'GPS timeout';

                }

                else {

                    gpsStatus.textContent =
                        'Gagal mendapatkan lokasi';

                }


                updateButton();

            },


            {

                enableHighAccuracy: true,

                timeout: 15000,

                maximumAge: 0

            }

        );

    }


    /*
    |--------------------------------------------------------------------------
    | CAPTURE IMAGE
    |--------------------------------------------------------------------------
    */

    function captureImage() {

        console.log(
            'Mencoba capture kamera...'
        );


        if (!cameraReady) {

            showResult(
                'error',
                'Kamera belum aktif. Tunggu sampai status kamera menjadi Kamera aktif.'
            );

            return null;

        }


        if (
            !video.videoWidth ||
            !video.videoHeight
        ) {

            showResult(
                'error',
                'Kamera aktif tetapi gambar belum tersedia.'
            );

            return null;

        }


        const canvas =
            document.createElement(
                'canvas'
            );


        canvas.width =
            video.videoWidth;


        canvas.height =
            video.videoHeight;


        const context =
            canvas.getContext(
                '2d'
            );


        if (!context) {

            showResult(
                'error',
                'Browser tidak dapat membuat gambar kamera.'
            );

            return null;

        }


        context.drawImage(

            video,

            0,

            0,

            canvas.width,

            canvas.height

        );


        console.log(
            'Capture berhasil:',
            canvas.width,
            canvas.height
        );


        return canvas;

    }


    /*
    |--------------------------------------------------------------------------
    | ABSEN
    |--------------------------------------------------------------------------
    */

    btnAbsen.addEventListener(
        'click',
        async function () {

            console.log(
                '================================='
            );

            console.log(
                'TOMBOL ABSEN DIKLIK'
            );

            console.log(
                '================================='
            );


            if (processing) {

                return;

            }


            if (!cameraReady) {

                showResult(
                    'error',
                    'Kamera belum aktif.'
                );

                return;

            }


            if (!gpsReady) {

                showResult(
                    'error',
                    'Lokasi GPS belum tersedia.'
                );

                return;

            }


            const canvas =
                captureImage();


            if (!canvas) {

                return;

            }


            processing = true;

            updateButton();


            try {

                /*
                |--------------------------------------------------------------------------
                | BASE64
                |--------------------------------------------------------------------------
                */

                const imageBase64 =
                    canvas.toDataURL(
                        'image/jpeg',
                        0.90
                    );


                console.log(
                    'Ukuran Base64:',
                    imageBase64.length
                );


                /*
                |--------------------------------------------------------------------------
                | RECOGNIZE
                |--------------------------------------------------------------------------
                */

                btnText.textContent =
                    'MENGENALI WAJAH...';


                const recognizeResponse =
                    await fetch(

                        '{{ route("employee.attendance.recognize") }}',

                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    '{{ csrf_token() }}'

                            },

                            body:
                                JSON.stringify({

                                    image:
                                        imageBase64

                                })

                        }

                    );


                const recognizeContentType =
                    recognizeResponse
                        .headers
                        .get(
                            'content-type'
                        );


                if (
                    !recognizeContentType ||
                    !recognizeContentType.includes(
                        'application/json'
                    )
                ) {

                    const text =
                        await recognizeResponse.text();


                    console.error(
                        'RECOGNIZE BUKAN JSON:',
                        text
                    );


                    throw new Error(
                        'Server mengembalikan response yang tidak sesuai.'
                    );

                }


                const recognizeData =
                    await recognizeResponse.json();


                console.log(
                    'HASIL RECOGNIZE:',
                    recognizeData
                );


                if (!recognizeResponse.ok) {

                    throw new Error(
                        recognizeData.message ||
                        'Wajah tidak berhasil dikenali.'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | EMPLOYEE
                |--------------------------------------------------------------------------
                */

                if (
                    !recognizeData.employee ||
                    !recognizeData.employee.id
                ) {

                    throw new Error(
                        'Data karyawan hasil pengenalan tidak ditemukan.'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | ATTENDANCE MODE
                |--------------------------------------------------------------------------
                |
                | check_in  = belum ada absensi masuk
                | check_out = sudah masuk, belum pulang
                | completed = sudah masuk dan pulang
                |
                */

                const attendanceMode =
                    recognizeData.attendance_mode
                    ||
                    (
                        recognizeData.attendance &&
                        recognizeData.attendance.check_in &&
                        !recognizeData.attendance.check_out
                    )
                    ? 'check_out'
                    : (
                        recognizeData.already_attendance
                            ? 'completed'
                            : 'check_in'
                    );


                console.log(
                    'ATTENDANCE MODE:',
                    attendanceMode
                );


                /*
                |--------------------------------------------------------------------------
                | COMPLETED
                |--------------------------------------------------------------------------
                */

                if (
                    attendanceMode ===
                    'completed'
                ) {

                    showResult(
                        'error',
                        'Absensi masuk dan keluar Anda hari ini sudah lengkap.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | EMPLOYEE ID
                |--------------------------------------------------------------------------
                */

                const employeeId =
                    recognizeData.employee.id;


                console.log(
                    'Employee ID:',
                    employeeId
                );


                /*
                |--------------------------------------------------------------------------
                | MODE INFORMATION
                |--------------------------------------------------------------------------
                */

                if (
                    attendanceMode ===
                    'check_out'
                ) {

                    console.log(
                        'MODE: CHECK-OUT'
                    );


                    btnText.textContent =
                        'MEMPROSES ABSENSI PULANG...';

                }

                else {

                    console.log(
                        'MODE: CHECK-IN'
                    );


                    btnText.textContent =
                        'MEMPROSES ABSENSI MASUK...';

                }


                /*
                |--------------------------------------------------------------------------
                | CONFIRM
                |--------------------------------------------------------------------------
                */

                btnText.textContent =
                    'MEMERIKSA LOKASI...';


                const confirmResponse =
                    await fetch(

                        '{{ route("employee.attendance.confirm") }}',

                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    '{{ csrf_token() }}'

                            },

                            body:
                                JSON.stringify({

                                    employee_id:
                                        employeeId,

                                    image:
                                        imageBase64,

                                    latitude:
                                        currentLatitude,

                                    longitude:
                                        currentLongitude

                                })

                        }

                    );


                const confirmContentType =
                    confirmResponse
                        .headers
                        .get(
                            'content-type'
                        );


                if (
                    !confirmContentType ||
                    !confirmContentType.includes(
                        'application/json'
                    )
                ) {

                    const text =
                        await confirmResponse.text();


                    console.error(
                        'CONFIRM BUKAN JSON:',
                        text
                    );


                    throw new Error(
                        'Server mengembalikan response yang tidak sesuai.'
                    );

                }


                const confirmData =
                    await confirmResponse.json();


                console.log(
                    'HASIL CONFIRM:',
                    confirmData
                );


                if (!confirmResponse.ok) {

                    throw new Error(
                        confirmData.message ||
                        'Absensi gagal disimpan.'
                    );

                }


                /*
                |--------------------------------------------------------------------------
                | SUCCESS MESSAGE
                |--------------------------------------------------------------------------
                */

                let successMessage =
                    confirmData.message ||
                    'Absensi berhasil disimpan.';


                /*
                |--------------------------------------------------------------------------
                | CHECK-IN SUCCESS
                |--------------------------------------------------------------------------
                */

                if (
                    confirmData.attendance &&
                    confirmData.attendance.check_in &&
                    !confirmData.attendance.check_out
                ) {

                    successMessage +=
                        '<br>Jam masuk: ' +
                        confirmData.attendance.check_in;

                }


                /*
                |--------------------------------------------------------------------------
                | CHECK-OUT SUCCESS
                |--------------------------------------------------------------------------
                */

                if (
                    confirmData.attendance &&
                    confirmData.attendance.check_out
                ) {

                    successMessage +=
                        '<br>Jam pulang: ' +
                        confirmData.attendance.check_out;


                   if (
    confirmData.attendance.work_minutes !== undefined &&
    confirmData.attendance.work_minutes !== null
) {

    const totalWorkMinutes =
        Number(confirmData.attendance.work_minutes);

    const workHours =
        Math.floor(totalWorkMinutes / 60);

    const workMinutes =
        totalWorkMinutes % 60;

    let workDuration = '';

    if (workHours > 0) {

        workDuration +=
            workHours +
            ' jam';

    }

    if (workMinutes > 0) {

        if (workDuration !== '') {
            workDuration += ' ';
        }

        workDuration +=
            workMinutes +
            ' menit';

    }

    if (workDuration === '') {

        workDuration =
            '0 menit';

    }

    successMessage +=
        '<br>Total kerja: ' +
        workDuration;

}

function formatDuration(minutes) {
    minutes = Number(minutes) || 0;

    const hours = Math.floor(minutes / 60);
    const remainingMinutes = minutes % 60;

    if (hours > 0 && remainingMinutes > 0) {
        return `${hours} jam ${remainingMinutes} menit`;
    }

    if (hours > 0) {
        return `${hours} jam`;
    }

    return `${remainingMinutes} menit`;
}

                    if (
                        confirmData.attendance.overtime_minutes !== undefined &&
                        confirmData.attendance.overtime_minutes !== null &&
                        Number(confirmData.attendance.overtime_minutes) > 0
                    ) {

                        successMessage +=
                            '<br>Lembur: ' +
                            formatDuration(confirmData.attendance.overtime_minutes)

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                showResult(
                    'success',
                    successMessage
                );


                btnText.textContent =
                    'ABSENSI BERHASIL';


                /*
                |--------------------------------------------------------------------------
                | AFTER SUCCESS
                |--------------------------------------------------------------------------
                */

                if (
                    confirmData.attendance &&
                    confirmData.attendance.check_out
                ) {

                    /*
                    | Absensi sudah lengkap.
                    | Jangan melakukan request tambahan.
                    */

                    btnAbsen.disabled = true;

                    btnText.textContent =
                        'ABSENSI HARI INI SELESAI';

                }

            }


            catch (error) {

                console.error(
                    'ABSENSI ERROR:',
                    error
                );


                showResult(
                    'error',
                    error.message ||
                    'Terjadi kesalahan saat melakukan absensi.'
                );


                btnText.textContent =
                    'ABSEN SEKARANG';

            }


            finally {

                processing = false;


                /*
                | Kalau absensi belum selesai,
                | tombol tetap mengikuti status kamera + GPS.
                */

                if (
                    btnText.textContent !==
                    'ABSENSI HARI INI SELESAI'
                ) {

                    updateButton();

                }

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | RESULT
    |--------------------------------------------------------------------------
    */

    function showResult(
        type,
        message
    ) {

        resultBox.classList.remove(
            'hidden'
        );


        if (type === 'success') {

            resultContent.className =
                'rounded-2xl border border-green-200 bg-green-50 p-5';


            resultContent.innerHTML = `

                <div class="flex items-start gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center"
                    >

                        <i
                            data-lucide="circle-check"
                            class="w-5 h-5 text-green-600"
                        ></i>

                    </div>

                    <div>

                        <h3 class="font-semibold text-green-800">
                            Absensi Berhasil
                        </h3>

                        <p class="text-sm text-green-700 mt-1">
                            ${message}
                        </p>

                    </div>

                </div>

            `;

        }

        else {

            resultContent.className =
                'rounded-2xl border border-red-200 bg-red-50 p-5';


            resultContent.innerHTML = `

                <div class="flex items-start gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center"
                    >

                        <i
                            data-lucide="circle-alert"
                            class="w-5 h-5 text-red-600"
                        ></i>

                    </div>

                    <div>

                        <h3 class="font-semibold text-red-800">
                            Absensi Gagal
                        </h3>

                        <p class="text-sm text-red-700 mt-1">
                            ${message}
                        </p>

                    </div>

                </div>

            `;

        }


        if (
            typeof lucide !== 'undefined'
        ) {

            lucide.createIcons();

        }


        resultBox.scrollIntoView({

            behavior: 'smooth',

            block: 'nearest'

        });

    }


/*
|--------------------------------------------------------------------------
| ABSENSI LEMBUR
|--------------------------------------------------------------------------
*/

const overtimeSource = document.getElementById('overtimeSource');
const overtimeSchedule = document.getElementById('overtimeSchedule');
const overtimeScheduleWrapper = document.getElementById('overtimeScheduleWrapper');
const overtimeReasonWrapper = document.getElementById('overtimeReasonWrapper');
const overtimeReason = document.getElementById('overtimeReason');
const btnStartOvertime = document.getElementById('btnStartOvertime');
const btnFinishOvertime = document.getElementById('btnFinishOvertime');
const overtimeActiveStatus = document.getElementById('overtimeActiveStatus');
const overtimeMessage = document.getElementById('overtimeMessage');

let overtimeSessionActive = false;
let overtimeBusy = false;

function updateOvertimeSourceUI() {
    const adHoc = overtimeSource.value === 'ad_hoc';

    overtimeReasonWrapper.classList.toggle('hidden', !adHoc);
    overtimeScheduleWrapper.classList.toggle('hidden', adHoc);
}

function setOvertimeMessage(message, success = false) {
    overtimeMessage.textContent = message;
    overtimeMessage.className = success
        ? 'mt-3 text-sm font-medium text-green-700'
        : 'mt-3 text-sm font-medium text-red-700';
}

function updateOvertimeButtons() {
    const ready = cameraReady && gpsReady && !processing && !overtimeBusy;

    btnStartOvertime.disabled = !ready || overtimeSessionActive;
    btnFinishOvertime.disabled = !ready || !overtimeSessionActive;

    overtimeSource.disabled = overtimeSessionActive || overtimeBusy;
    overtimeSchedule.disabled = overtimeSessionActive || overtimeBusy;
    overtimeReason.disabled = overtimeSessionActive || overtimeBusy;

    overtimeActiveStatus.textContent = overtimeSessionActive
        ? 'Sesi lembur sedang berjalan. Tekan Selesai Lembur ketika pekerjaan selesai.'
        : 'Belum ada sesi lembur aktif.';
}

async function loadOvertimeOptions() {
    try {
        const response = await fetch(
            '{{ route("employee.overtime.options") }}',
            {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        );

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Gagal memuat jadwal lembur.');
        }

        overtimeSchedule.replaceChildren();

        if (!data.schedules || data.schedules.length === 0) {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Tidak ada jadwal lembur aktif hari ini';
            overtimeSchedule.appendChild(option);
        } else {
            data.schedules.forEach(schedule => {
                const option = document.createElement('option');
                option.value = schedule.id;
                option.textContent =
                    `${schedule.title} — ${schedule.start_date} ${schedule.start_time} sampai ${schedule.end_date} ${schedule.end_time}`;
                overtimeSchedule.appendChild(option);
            });
        }

        overtimeSessionActive = Boolean(data.active_session);

        if (overtimeSessionActive) {
            overtimeActiveStatus.textContent =
                `Sesi lembur aktif sejak ${data.active_session.started_at}.`;
        }

        updateOvertimeSourceUI();
        updateOvertimeButtons();
    } catch (error) {
        setOvertimeMessage(error.message || 'Gagal memuat jadwal lembur.');
        updateOvertimeButtons();
    }
}

async function submitOvertime(action) {
    if (overtimeBusy) return;

    if (!cameraReady || !gpsReady ||
        currentLatitude === null || currentLongitude === null) {
        setOvertimeMessage('Pastikan kamera dan GPS aktif sebelum melakukan absensi lembur.');
        return;
    }

    if (processing) {
        setOvertimeMessage('Tunggu sampai proses absensi reguler selesai.');
        return;
    }

    const source = overtimeSource.value;

    if (action === 'start' &&
        source === 'scheduled' &&
        !overtimeSchedule.value) {
        setOvertimeMessage('Tidak ada jadwal lembur yang dapat dipilih. Pilih lembur di luar jadwal jika memang tidak terjadwal.');
        return;
    }

    if (action === 'start' &&
        source === 'ad_hoc' &&
        !overtimeReason.value.trim()) {
        setOvertimeMessage('Alasan lembur wajib diisi.');
        overtimeReason.focus();
        return;
    }

    const canvas = captureImage();

    if (!canvas) {
        setOvertimeMessage('Foto kamera gagal diambil. Periksa kamera dan coba lagi.');
        return;
    }

    overtimeBusy = true;
    btnStartOvertime.disabled = true;
    btnFinishOvertime.disabled = true;
    setOvertimeMessage('Memverifikasi wajah dan GPS...');

    try {
        const payload = {
            image: canvas.toDataURL('image/jpeg', 0.90),
            latitude: currentLatitude,
            longitude: currentLongitude
        };

        if (action === 'start') {
            payload.source = source;
            payload.reason = source === 'ad_hoc'
                ? overtimeReason.value.trim()
                : '';

            if (source === 'scheduled') {
                payload.schedule_employee_id = Number(overtimeSchedule.value);
            }
        }

        const url = action === 'start'
            ? '{{ route("employee.overtime.start") }}'
            : '{{ route("employee.overtime.finish") }}';

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.status) {
            throw new Error(data.message || 'Permintaan lembur gagal.');
        }

        if (action === 'start') {
            overtimeSessionActive = true;
            overtimeReason.value = '';
            setOvertimeMessage(data.message, true);
        } else {
            overtimeSessionActive = false;

            const minutes = Number(data.session?.actual_minutes || 0);
            const hours = Math.floor(minutes / 60);
            const remainder = minutes % 60;

            setOvertimeMessage(
                `${data.message} Durasi aktual: ${hours} jam ${remainder} menit. Menunggu persetujuan Admin/HR.`,
                true
            );
        }

        await loadOvertimeOptions();
    } catch (error) {
        setOvertimeMessage(error.message || 'Terjadi kesalahan saat memproses lembur.');
    } finally {
        overtimeBusy = false;
        updateOvertimeButtons();
    }
}

overtimeSource.addEventListener('change', updateOvertimeSourceUI);

btnStartOvertime.addEventListener('click', function () {
    submitOvertime('start');
});

btnFinishOvertime.addEventListener('click', function () {
    submitOvertime('finish');
});

loadOvertimeOptions();
updateOvertimeSourceUI();
updateOvertimeButtons();


    /*
    |--------------------------------------------------------------------------
    | REFRESH
    |--------------------------------------------------------------------------
    */

    btnRefresh.addEventListener(
        'click',
        async function () {

            console.log(
                '================================='
            );

            console.log(
                'REFRESH ABSENSI'
            );

            console.log(
                '================================='
            );


            resultBox.classList.add(
                'hidden'
            );


            processing = false;


            await startCamera();


            getLocation();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    startCamera();

    getLocation();


    /*
    |--------------------------------------------------------------------------
    | CLEANUP
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'beforeunload',
        function () {

            stopCamera();

        }
    );


    /*
    |--------------------------------------------------------------------------
    | LUCIDE
    |--------------------------------------------------------------------------
    */

    if (
        typeof lucide !== 'undefined'
    ) {

        lucide.createIcons();

    }

});

</script>

@endpush
