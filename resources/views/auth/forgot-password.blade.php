<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Lupa Password - AbsensiPro</title>

    {{-- Vite --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(16, 185, 129, 0.10),
                    transparent 35%
                ),
                radial-gradient(
                    circle at bottom right,
                    rgba(59, 130, 246, 0.08),
                    transparent 35%
                ),
                #f8fafc;

            color: #0f172a;
        }

        .forgot-wrapper {
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 32px 20px;
        }

        .forgot-container {
            width: 100%;
            max-width: 440px;
        }

        /*
        |--------------------------------------------------------------------------
        | BRAND
        |--------------------------------------------------------------------------
        */

        .brand {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand-icon {
            width: 54px;
            height: 54px;

            margin: 0 auto 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;

            background:
                linear-gradient(
                    135deg,
                    #059669,
                    #10b981
                );

            color: white;

            box-shadow:
                0 10px 25px rgba(16, 185, 129, 0.20);
        }

        .brand-icon svg {
            width: 27px;
            height: 27px;
        }

        .brand-name {
            margin: 0;

            font-size: 25px;
            line-height: 1.2;

            font-weight: 800;

            letter-spacing: -0.5px;

            color: #0f172a;
        }

        .brand-subtitle {
            margin-top: 5px;

            font-size: 13px;

            color: #64748b;
        }

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        .forgot-card {
            background: #ffffff;

            border: 1px solid #e2e8f0;

            border-radius: 22px;

            padding: 34px;

            box-shadow:
                0 20px 50px rgba(15, 23, 42, 0.08);
        }

        .lock-circle {
            width: 58px;
            height: 58px;

            margin: 0 auto 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #ecfdf5;

            color: #059669;
        }

        .lock-circle svg {
            width: 27px;
            height: 27px;
        }

        .card-title {
            margin: 0;

            text-align: center;

            font-size: 24px;

            font-weight: 750;

            letter-spacing: -0.4px;

            color: #0f172a;
        }

        .card-description {
            margin: 10px auto 28px;

            max-width: 340px;

            text-align: center;

            font-size: 14px;

            line-height: 1.65;

            color: #64748b;
        }

        /*
        |--------------------------------------------------------------------------
        | SUCCESS MESSAGE
        |--------------------------------------------------------------------------
        */

        .success-message {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            margin-bottom: 22px;

            padding: 13px 14px;

            border: 1px solid #a7f3d0;

            border-radius: 12px;

            background: #ecfdf5;

            color: #065f46;

            font-size: 13px;

            line-height: 1.55;
        }

        .success-message svg {
            flex: 0 0 auto;

            width: 18px;
            height: 18px;

            margin-top: 1px;
        }

        /*
        |--------------------------------------------------------------------------
        | ERROR MESSAGE
        |--------------------------------------------------------------------------
        */

        .error-message {
            margin-top: 8px;

            font-size: 12px;

            line-height: 1.5;

            color: #dc2626;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM
        |--------------------------------------------------------------------------
        */

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;

            margin-bottom: 8px;

            font-size: 13px;

            font-weight: 650;

            color: #334155;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;

            left: 14px;
            top: 50%;

            transform: translateY(-50%);

            width: 19px;
            height: 19px;

            color: #94a3b8;

            pointer-events: none;
        }

        .form-input {
            width: 100%;

            height: 50px;

            padding: 0 15px 0 44px;

            border: 1px solid #cbd5e1;

            border-radius: 12px;

            outline: none;

            background: #ffffff;

            color: #0f172a;

            font-size: 14px;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease,
                background 0.2s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:hover {
            border-color: #94a3b8;
        }

        .form-input:focus {
            border-color: #10b981;

            box-shadow:
                0 0 0 4px rgba(16, 185, 129, 0.10);
        }

        .form-input.is-invalid {
            border-color: #ef4444;
        }

        .form-input.is-invalid:focus {
            box-shadow:
                0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        .submit-button {
            width: 100%;

            height: 50px;

            border: none;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            gap: 9px;

            cursor: pointer;

            background:
                linear-gradient(
                    135deg,
                    #059669,
                    #10b981
                );

            color: #ffffff;

            font-size: 14px;

            font-weight: 700;

            box-shadow:
                0 8px 18px rgba(16, 185, 129, 0.20);

            transition:
                transform 0.15s ease,
                box-shadow 0.15s ease,
                opacity 0.15s ease;
        }

        .submit-button:hover {
            transform: translateY(-1px);

            box-shadow:
                0 11px 24px rgba(16, 185, 129, 0.25);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .submit-button:disabled {
            cursor: not-allowed;

            opacity: 0.65;

            transform: none;
        }

        .submit-button svg {
            width: 18px;
            height: 18px;
        }

        /*
        |--------------------------------------------------------------------------
        | BACK TO LOGIN
        |--------------------------------------------------------------------------
        */

        .back-login {
            margin-top: 22px;

            text-align: center;
        }

        .back-login a {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            color: #475569;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;

            transition:
                color 0.2s ease;
        }

        .back-login a:hover {
            color: #059669;
        }

        .back-login svg {
            width: 16px;
            height: 16px;
        }

        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer {
            margin-top: 22px;

            text-align: center;

            font-size: 11px;

            color: #94a3b8;
        }

        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 640px) {

            .forgot-wrapper {
                min-height: 100vh;

                align-items: flex-start;

                padding:
                    40px
                    16px
                    24px;
            }

            .forgot-container {
                max-width: 100%;
            }

            .brand {
                margin-bottom: 20px;
            }

            .brand-icon {
                width: 50px;
                height: 50px;

                border-radius: 15px;
            }

            .brand-name {
                font-size: 23px;
            }

            .forgot-card {
                padding: 27px 20px;

                border-radius: 18px;
            }

            .lock-circle {
                width: 54px;
                height: 54px;

                margin-bottom: 16px;
            }

            .card-title {
                font-size: 22px;
            }

            .card-description {
                font-size: 13px;

                margin-bottom: 24px;
            }

            .form-input,
            .submit-button {
                height: 52px;
            }

            .footer {
                margin-top: 18px;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SMALL PHONE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 380px) {

            .forgot-wrapper {
                padding:
                    28px
                    12px
                    20px;
            }

            .forgot-card {
                padding: 24px 17px;
            }

            .brand-name {
                font-size: 21px;
            }

            .card-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="forgot-wrapper">

    <div class="forgot-container">

        {{-- =========================================================
             BRAND
        ========================================================== --}}
        <div class="brand">

            <div class="brand-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <rect
                        x="3"
                        y="4"
                        width="18"
                        height="16"
                        rx="3"
                    />

                    <path d="M8 8h8" />
                    <path d="M8 12h5" />
                    <path d="M8 16h3" />
                </svg>

            </div>

            <h1 class="brand-name">
                AbsensiPro
            </h1>

            <div class="brand-subtitle">
                Sistem Absensi & Payroll
            </div>

        </div>


        {{-- =========================================================
             CARD
        ========================================================== --}}
        <div class="forgot-card">

            {{-- LOCK ICON --}}
            <div class="lock-circle">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <rect
                        x="4"
                        y="10"
                        width="16"
                        height="11"
                        rx="2"
                    />

                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />

                    <path d="M12 14v3" />
                </svg>

            </div>


            {{-- TITLE --}}
            <h2 class="card-title">
                Lupa Password?
            </h2>


            {{-- DESCRIPTION --}}
            <p class="card-description">
                Jangan khawatir. Masukkan email akun Anda dan kami akan
                mengirimkan tautan untuk mengatur ulang password.
            </p>


            {{-- =====================================================
                 STATUS SUCCESS
            ====================================================== --}}
            @if (session('status'))

                <div class="success-message">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle
                            cx="12"
                            cy="12"
                            r="9"
                        />

                        <path d="m8 12 2.5 2.5L16 9" />
                    </svg>

                    <div>
                        {{ session('status') }}
                    </div>

                </div>

            @endif


            {{-- =====================================================
                 FORM
            ====================================================== --}}
            <form
                method="POST"
                action="{{ route('password.email') }}"
            >

                @csrf


                {{-- EMAIL --}}
                <div class="form-group">

                    <label
                        for="email"
                        class="form-label"
                    >
                        Email
                    </label>

                    <div class="input-wrapper">

                        <svg
                            class="input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect
                                x="3"
                                y="5"
                                width="18"
                                height="14"
                                rx="2"
                            />

                            <path d="m3 7 9 6 9-6" />
                        </svg>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="Masukkan email akun Anda"
                            class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        >

                    </div>


                    {{-- ERROR --}}
                    @error('email')

                        <div class="error-message">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="submit-button"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M22 2 11 13" />
                        <path d="m22 2-7 20-4-9-9-4Z" />
                    </svg>

                    <span>
                        Kirim Link Reset Password
                    </span>

                </button>

            </form>


            {{-- =====================================================
                 BACK TO LOGIN
            ====================================================== --}}
            <div class="back-login">

                <a href="{{ route('login') }}">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M19 12H5" />
                        <path d="m12 19-7-7 7-7" />
                    </svg>

                    Kembali ke Login

                </a>

            </div>

        </div>


        {{-- =========================================================
             FOOTER
        ========================================================== --}}
        <div class="footer">
            © {{ date('Y') }} AbsensiPro · Sistem Absensi & Payroll
        </div>

    </div>

</div>

</body>
</html>
