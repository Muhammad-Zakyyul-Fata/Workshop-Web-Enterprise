
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun | Booking.com Flights</title>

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

        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .register-card {
            width: 100%;
            max-width: 410px;
        }

        .register-card h2 {
            font-size: 29px;
            color: #092f62;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #8293aa;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .field {
            margin-bottom: 17px;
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
            height: 47px;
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

        .toggle-password {
            border: none;
            background: transparent;
            color: #8ca4c1;
            cursor: pointer;
            font-size: 15px;
            padding: 8px;
        }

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

        .error {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 9px;
            background: #fff0f0;
            border: 1px solid #ffd2d2;
            font-size: 12px;
            color: #dc3545;
            line-height: 1.7;
        }

        .login-link {
            margin-top: 22px;
            text-align: center;
            color: #8293aa;
            font-size: 12px;
        }

        .login-link a {
            color: #087cf0;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .notice {
            margin-top: 20px;
            padding: 13px;
            background: #e3f2ff;
            border-radius: 10px;
            color: #35628f;
            font-size: 11px;
            line-height: 1.7;
        }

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

    <section class="left">

        <div class="brand">
            <i class="fa-solid fa-plane"></i>
            Booking<span>.com</span>
        </div>

        <div class="hero">
            <i class="fa-solid fa-earth-asia"></i>

            <h1>
                Mulai Perjalanan<br>
                Bersama Kami.
            </h1>

            <p>
                Buat akun Booking.com dan nikmati kemudahan
                mencari penerbangan serta melakukan pemesanan tiket.
            </p>
        </div>

        <footer>
            © {{ date('Y') }} Booking.com Flight Management System
        </footer>

    </section>


    <section class="right">

        <div class="register-card">

            <h2>Buat Akun Baru</h2>

            <p class="subtitle">
                Daftarkan diri kamu untuk mulai menggunakan
                layanan pemesanan tiket penerbangan.
            </p>

            @if ($errors->any())
                <div class="error">
                    <i class="fa-solid fa-circle-exclamation"></i>

                    <ul style="padding-left: 20px; margin-top: 5px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>

                    <div class="input-wrap">
                        <i class="fa-regular fa-user"></i>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Masukkan nama lengkap"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            autofocus
                        >
                    </div>
                </div>


                <div class="field">
                    <label for="email">Alamat Email</label>

                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>


                <div class="field">
                    <label for="password">Password</label>

                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                        >
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>


                <div class="field">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation"
                        >
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>


                <button type="submit" class="submit">
                    Daftar Sekarang &nbsp;
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>


            <div class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </div>


            <div class="notice">
                <i class="fa-solid fa-shield-halved"></i>
                Pendaftaran ini khusus untuk akun Customer.
                Hak akses Admin dan Staff tidak dapat dibuat melalui halaman ini.
            </div>

        </div>

    </section>


    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {

                const input = document.getElementById(
                    this.dataset.target
                );

                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }

            });
        });
    </script>

</body>
</html>
