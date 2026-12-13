
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Booking.com</title>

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
        }

        .input-wrap i {
            color: #8ca4c1;
        }

        input {
            width: 100%;
            height: 49px;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 13px;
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
            cursor: pointer;
            box-shadow: 0 8px 18px #087cf02c;
        }

        .submit:hover {
            opacity: .92;
        }

        .error {
            margin-top: 8px;
            font-size: 12px;
            color: #dc3545;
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
            <h1>Perjalanan Hebat<br>Dimulai dari Sini.</h1>
            <p>
                Masuk ke sistem Booking.com untuk mengelola
                penerbangan dan pemesanan dengan lebih mudah.
            </p>
        </div>

        <footer>© {{ date('Y') }} Booking.com Flight Management System</footer>
    </section>

    <section class="right">
        <div class="login-card">
            <h2>Selamat Datang!</h2>
            <p class="subtitle">
                Silakan login untuk mengakses dashboard
                manajemen penerbangan.
            </p>

            @if ($errors->any())
                <div class="error" style="margin-bottom:20px">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf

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
                            required
                            autofocus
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
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="submit">
                    Login Sekarang &nbsp;
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="notice">
                <i class="fa-solid fa-shield-halved"></i>
                Halaman login administrator dan staf Booking.com.
            </div>
        </div>
    </section>
</body>
</html>
