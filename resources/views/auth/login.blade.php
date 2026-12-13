
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Booking.com Flights</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #edf5ff;
        }

        /* BAGIAN KIRI */
        .left {
            width: 52%;
            min-height: 100vh;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background:
                linear-gradient(120deg, #06336fdd, #087cf077),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1400&q=85')
                center / cover;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
        }

        .brand span {
            color: #25baff;
        }

        .hero h1 {
            font-size: clamp(34px, 4vw, 52px);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            max-width: 420px;
            color: #e0edff;
            line-height: 1.8;
            font-size: 14px;
        }

        .hero i {
            font-size: 30px;
            margin-bottom: 25px;
        }

        .left footer {
            font-size: 12px;
            color: #d0e4ff;
        }

        /* BAGIAN KANAN */
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
        }

        .login-card h2 {
            font-size: 29px;
            color: #092f62;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #8293aa;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        /* INPUT */
        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #25476f;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            border: 1px solid #dbe7f5;
            border-radius: 11px;
            background: white;
            transition: .2s;
        }

        .input-wrap:focus-within {
            border-color: #087cf0;
            box-shadow: 0 0 0 3px #087cf018;
        }

        .input-wrap > i {
            color: #8ca4c1;
            font-size: 15px;
        }

        .input-wrap input {
            flex: 1;
            min-width: 0;
            height: 49px;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
            color: #25476f;
        }

        .input-wrap input::placeholder {
            color: #a5b3c4;
        }

        /* TOMBOL LIHAT PASSWORD */
        .toggle-password {
            border: none;
            background: transparent;
            color: #8ca4c1;
            cursor: pointer;
            font-size: 16px;
            padding: 8px;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #087cf0;
        }

        /* TOMBOL LOGIN */
        .submit {
            width: 100%;
            padding: 15px;
            margin-top: 8px;
            border: none;
            border-radius: 11px;
            color: white;
            background: linear-gradient(100deg, #087cf0, #0756bc);
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 8px 18px #087cf02c;
            transition: .2s;
        }

        .submit:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        /* PESAN ERROR */
        .error {
            margin-bottom: 20px;
            padding: 12px 14px;
            border-radius: 9px;
            background: #fff0f0;
            border: 1px solid #ffd2d2;
            font-size: 12px;
            color: #dc3545;
            line-height: 1.6;
        }

        /* LINK DAFTAR */
        .register-link {
            margin-top: 22px;
            text-align: center;
            color: #8293aa;
            font-size: 12px;
        }

        .register-link a {
            color: #087cf0;
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .notice {
            margin-top: 23px;
            padding: 13px;
            background: #e3f2ff;
            border-radius: 10px;
            color: #35628f;
            font-size: 11px;
            line-height: 1.7;
        }

        /* RESPONSIVE */
        @media (max-width: 760px) {
            .left {
                display: none;
            }

            .right {
                min-height: 100vh;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- BAGIAN KIRI -->
    <section class="left">

        <div class="brand">
            <i class="fa-solid fa-plane"></i>
            Booking<span>.com</span>
        </div>

        <div class="hero">
            <i class="fa-solid fa-earth-asia"></i>

            <h1>
                Perjalanan Hebat<br>
                Dimulai dari Sini.
            </h1>

            <p>
                Masuk ke sistem Booking.com untuk mengelola
                penerbangan dan pemesanan dengan lebih mudah.
            </p>
        </div>

        <footer>
            © {{ date('Y') }} Booking.com Flight Management System
        </footer>

    </section>


    <!-- BAGIAN KANAN -->
    <section class="right">

        <div class="login-card">

            <h2>Selamat Datang!</h2>

            <p class="subtitle">
                Silakan login untuk mengakses dashboard
                dan layanan pemesanan penerbangan.
            </p>

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ $errors->first() }}
                </div>
            @endif


            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login.process') }}">

                @csrf

                <!-- EMAIL -->
                <div class="field">

                    <label for="email">
                        Alamat Email
                    </label>

                    <div class="input-wrap">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>

                </div>


                <!-- PASSWORD -->
                <div class="field">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrap">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </button>

                    </div>

                </div>


                <!-- TOMBOL LOGIN -->
                <button type="submit" class="submit">

                    Login Sekarang &nbsp;

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </form>


            <!-- LINK REGISTRASI CUSTOMER -->
            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">
                    Daftar sekarang
                </a>
            </div>


            <!-- INFORMASI -->
            <div class="notice">

                <i class="fa-solid fa-shield-halved"></i>

                Login untuk mengakses layanan Booking.com
                sesuai dengan hak akses akun kamu.

            </div>

        </div>

    </section>


    <!-- JAVASCRIPT LIHAT PASSWORD -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            if (isHidden) {

                passwordInput.type = 'text';

                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');

                togglePassword.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

                togglePassword.setAttribute(
                    'title',
                    'Sembunyikan password'
                );

            } else {

                passwordInput.type = 'password';

                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');

                togglePassword.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );

                togglePassword.setAttribute(
                    'title',
                    'Tampilkan password'
                );

            }

        });
    </script>

</body>
</html>
