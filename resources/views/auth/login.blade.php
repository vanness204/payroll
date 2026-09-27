<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - PT Bumi Pasir Putih</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #f1f5f9;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
        }

        /* ========================================
           BAGIAN KIRI
        ======================================== */

        .branding-section {
            width: 50%;
            min-height: 100vh;

            background: linear-gradient(
                135deg,
                #1976d2 0%,
                #2563eb 45%,
                #4338ca 100%
            );

            display: flex;
            justify-content: center;
            align-items: center;

            color: white;
            position: relative;
            overflow: hidden;
        }

        /* Efek lingkaran background */
        .branding-section::before {
            content: "";
            position: absolute;

            width: 500px;
            height: 500px;

            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;

            top: -180px;
            left: -180px;
        }

        .branding-section::after {
            content: "";
            position: absolute;

            width: 600px;
            height: 600px;

            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 50%;

            bottom: -300px;
            right: -250px;
        }

        .branding-content {
            text-align: center;
            position: relative;
            z-index: 2;
            padding: 30px;
        }

        .logo-wrapper {
            width: 175px;
            height: 175px;

            background: white;
            border-radius: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin: 0 auto 30px;

            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .logo-wrapper img {
            width: 140px;
            max-height: 140px;
            object-fit: contain;
        }

        .branding-title {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .company-name {
            font-size: 22px;
            font-weight: 500;
            opacity: 0.95;
        }

        .quote {
            margin-top: 50px;

            font-size: 16px;
            font-style: italic;

            opacity: 0.9;
        }


        /* ========================================
           BAGIAN KANAN
        ======================================== */

        .form-section {
            width: 50%;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 480px;

            background: white;

            border-radius: 26px;

            padding: 45px 42px 40px;

            box-shadow:
                0 25px 60px rgba(15, 23, 42, 0.12);
        }

        /* Header */

        .login-header {
            text-align: center;
            margin-bottom: 38px;
        }

        .login-header h1 {
            color: #172033;

            font-size: 30px;
            font-weight: 700;

            margin-bottom: 8px;
        }

        .login-header p {
            color: #7b8798;
            font-size: 15px;
        }


        /* Error / Session */

        .alert-error {
            background: #fef2f2;
            color: #dc2626;

            border: 1px solid #fecaca;

            padding: 12px 15px;

            border-radius: 10px;

            font-size: 13px;

            margin-bottom: 20px;
        }


        /* Form Group */

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;

            font-size: 14px;
            font-weight: 600;

            color: #111827;

            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;

            height: 48px;

            border: 1px solid #d5dbe5;

            border-radius: 12px;

            padding: 0 15px;

            font-family: 'Poppins', sans-serif;
            font-size: 14px;

            color: #1f2937;

            outline: none;

            transition: all 0.2s ease;

            background: white;
        }

        .form-input:focus {
            border-color: #2563eb;

            box-shadow:
                0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        .form-input::placeholder {
            color: #a0a8b5;
        }

        /* Password */

        .password-input {
            padding-right: 50px;
        }

        .password-toggle {
            position: absolute;

            right: 15px;
            top: 50%;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            cursor: pointer;

            color: #7b8494;

            font-size: 18px;
        }


        /* Error */

        .input-error {
            margin-top: 6px;

            color: #dc2626;

            font-size: 12px;
        }


        /* Remember + Forgot */

        .form-options {
            display: flex;

            justify-content: space-between;
            align-items: center;

            margin-top: 5px;
            margin-bottom: 25px;
        }

        .remember-label {
            display: flex;
            align-items: center;

            gap: 8px;

            font-size: 14px;
            color: #374151;

            cursor: pointer;
        }

        .remember-checkbox {
            width: 17px;
            height: 17px;

            accent-color: #2563eb;

            cursor: pointer;
        }

        .forgot-password {
            color: #2563eb;

            font-size: 14px;

            font-weight: 500;

            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }


        /* Login Button */

        .login-button {
            width: 100%;

            height: 52px;

            border: none;
            border-radius: 12px;

            background: #2563eb;

            color: white;

            font-family: 'Poppins', sans-serif;

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            transition: all 0.2s ease;

            box-shadow:
                0 8px 18px rgba(37, 99, 235, 0.20);
        }

        .login-button:hover {
            background: #1d4ed8;

            transform: translateY(-1px);

            box-shadow:
                0 10px 22px rgba(37, 99, 235, 0.28);
        }

        .login-button:active {
            transform: translateY(0);
        }


        /* Footer */

        .login-footer {
            text-align: center;

            margin-top: 35px;

            color: #9aa4b2;

            font-size: 13px;
        }


        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 900px) {

            .login-container {
                flex-direction: column;
            }

            .branding-section {
                width: 100%;
                min-height: 42vh;

                padding: 40px 20px;
            }

            .form-section {
                width: 100%;
                min-height: 58vh;

                padding: 30px 20px;
            }

            .branding-content {
                padding: 20px;
            }

            .logo-wrapper {
                width: 120px;
                height: 120px;

                border-radius: 22px;

                margin-bottom: 20px;
            }

            .logo-wrapper img {
                width: 95px;
                max-height: 95px;
            }

            .branding-title {
                font-size: 34px;
            }

            .company-name {
                font-size: 17px;
            }

            .quote {
                margin-top: 25px;
                font-size: 13px;
            }

            .login-card {
                max-width: 500px;

                padding: 35px 25px;
            }
        }


        @media (max-width: 480px) {

            .branding-section {
                min-height: 38vh;
            }

            .form-section {
                min-height: 62vh;
            }

            .branding-title {
                font-size: 28px;
            }

            .company-name {
                font-size: 15px;
            }

            .login-header h1 {
                font-size: 25px;
            }

            .login-card {
                border-radius: 20px;
                padding: 30px 22px;
            }

            .form-options {
                font-size: 13px;
            }

            .forgot-password {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- ========================================
         LEFT - BRANDING
    ======================================== -->

    <section class="branding-section">

        <div class="branding-content">

            <div class="logo-wrapper">
                <img
                    src="{{ asset('images/logo-bpp.png') }}"
                    alt="Logo PT Bumi Pasir Putih"
                >
            </div>

            <h1 class="branding-title">
                Sistem Absensi
            </h1>

            <div class="company-name">
                PT Bumi Pasir Putih
            </div>

            <div class="quote">
                "Disiplin dimulai dari kehadiran yang tepat waktu."
            </div>

        </div>

    </section>


    <!-- ========================================
         RIGHT - LOGIN
    ======================================== -->

    <section class="form-section">

        <div class="login-card">

            <!-- Header -->

            <div class="login-header">

                <h1>
                    Selamat Datang 👋
                </h1>

                <p>
                    Silakan login menggunakan akun Anda
                </p>

            </div>


            <!-- Session Status -->

            @if (session('status'))
                <div class="alert-error" style="
                    background:#eff6ff;
                    color:#2563eb;
                    border-color:#bfdbfe;
                ">
                    {{ session('status') }}
                </div>
            @endif


            <!-- Login Form -->

            <form method="POST" action="{{ route('login') }}">

                @csrf


                <!-- Email -->

                <div class="form-group">

                    <label
                        for="email"
                        class="form-label"
                    >
                        Email
                    </label>

                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    @if ($errors->get('email'))
                        <div class="input-error">
                            {{ $errors->first('email') }}
                        </div>
                    @endif

                </div>


                <!-- Password -->

                <div class="form-group">

                    <label
                        for="password"
                        class="form-label"
                    >
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            id="password"
                            class="form-input password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            id="passwordToggle"
                        >
                            👁
                        </button>

                    </div>

                    @if ($errors->get('password'))
                        <div class="input-error">
                            {{ $errors->first('password') }}
                        </div>
                    @endif

                </div>


                <!-- Remember + Forgot -->

                <div class="form-options">

                    <label
                        for="remember_me"
                        class="remember-label"
                    >

                        <input
                            id="remember_me"
                            type="checkbox"
                            class="remember-checkbox"
                            name="remember"
                        >

                        <span>
                            Ingat Saya
                        </span>

                    </label>


                    @if (Route::has('password.request'))

                        <a
                            class="forgot-password"
                            href="{{ route('password.request') }}"
                        >
                            Lupa Password?
                        </a>

                    @endif

                </div>


                <!-- Login Button -->

                <button
                    type="submit"
                    class="login-button"
                >
                    LOGIN
                </button>

            </form>


            <!-- Footer -->

            <div class="login-footer">
                © {{ date('Y') }} PT Bumi Pasir Putih
            </div>

        </div>

    </section>

</div>


<script>

    function togglePassword() {

        const password =
            document.getElementById('password');

        const button =
            document.getElementById('passwordToggle');


        if (password.type === 'password') {

            password.type = 'text';

            button.textContent = '🙈';

        } else {

            password.type = 'password';

            button.textContent = '👁';

        }

    }

</script>

</body>
</html>
