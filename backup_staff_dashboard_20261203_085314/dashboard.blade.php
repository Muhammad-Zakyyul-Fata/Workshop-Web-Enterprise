<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff | Booking.com</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #003b95;
            --secondary: #006ce4;
            --light-blue: #eaf3ff;
            --text: #1e293b;
            --muted: #64748b;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fb;
            color: var(--text);
            line-height: 1.6;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
            position: relative;
            z-index: 5;
        }

        .brand {
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
        }

        .nav-links a {
            color: #334155;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--secondary);
        }

        .logout-button {
            padding: 10px 18px;
            background: white;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #fef2f2;
        }

        /* HERO */
        .hero {
            background: linear-gradient(120deg, #003b95, #006ce4 65%, #258cf5);
            color: white;
            padding: 65px 7% 115px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 1150px;
            margin: auto;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,.16);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 39px;
            line-height: 1.25;
            margin-bottom: 15px;
        }

        .hero p {
            color: #e0edff;
            font-size: 16px;
            line-height: 1.8;
            max-width: 650px;
        }

        .hero-plane {
            position: absolute;
            right: 10%;
            top: 35px;
            font-size: 115px;
            opacity: .2;
            transform: rotate(-12deg);
        }

        /* CONTENT */
        .container {
            width: 86%;
            max-width: 1150px;
            margin: -65px auto 50px;
            position: relative;
            z-index: 2;
        }

        .welcome-card,
        .panel {
            background: white;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 8px 30px rgba(15,23,42,.07);
        }

        .welcome-card {
            margin-bottom: 30px;
        }

        .welcome-card h2 {
            color: var(--primary);
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            color: var(--muted);
            font-size: 14px;
        }

        /* STATISTICS */
        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 23px;
            margin-bottom: 4px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 5px 18px rgba(0,35,90,.05);
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .card-icon {
            width: 53px;
            height: 53px;
            border-radius: 13px;
            background: #eaf3ff;
            color: var(--secondary);
            display: grid;
            place-items: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .card p {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 5px;
        }

        .card h3 {
            color: var(--primary);
            font-size: 29px;
        }

        /* OPERATIONAL MENU */
        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h2 {
            color: var(--primary);
            font-size: 22px;
        }

        .panel-heading h2 i {
            margin-right: 8px;
        }

        .panel-tag {
            background: var(--light-blue);
            color: var(--secondary);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .tasks {
            display: grid;
            gap: 12px;
        }

        .task {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 17px;
            border: 1px solid #e8edf5;
            border-radius: 11px;
            text-decoration: none;
            transition: .2s;
        }

        .task:hover {
            border-color: var(--secondary);
            background: #f8fbff;
            transform: translateY(-2px);
        }

        .task > i {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--light-blue);
            color: var(--secondary);
            border-radius: 10px;
            font-size: 18px;
            flex-shrink: 0;
        }

        .task-info {
            flex: 1;
        }

        .task strong {
            display: block;
            color: var(--primary);
            font-size: 14px;
        }

        .task p {
            color: var(--muted);
            font-size: 12px;
        }

        .task-label {
            color: var(--secondary);
            background: var(--light-blue);
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .logout-form {
            margin-top: 22px;
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            padding: 25px 10px;
        }

        @media (max-width: 850px) {
            .navbar {
                padding: 16px 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .container {
                width: 90%;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 5%;
            }

            .brand {
                font-size: 22px;
            }

            .nav-links {
                width: 100%;
                gap: 13px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .logout-button {
                padding: 8px 12px;
                font-size: 12px;
            }

            .hero {
                padding: 45px 6% 95px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 14px;
            }

            .hero-plane {
                right: 5%;
                font-size: 75px;
            }

            .container {
                width: 90%;
                margin-top: -55px;
            }

            .welcome-card,
            .panel {
                padding: 20px;
            }

            .task {
                gap: 10px;
                padding: 13px;
            }

            .task-label {
                display: none;
            }

            .task p {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        <a href="{{ route('staff.dashboard') }}" class="brand">
            Booking<span>.com</span>
        </a>

        <div class="nav-links">

            <a href="{{ route('staff.dashboard') }}"
               class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('staff.bookings') }}"
               class="{{ request()->routeIs('staff.bookings') ? 'active' : '' }}">
                Pemesanan
            </a>

            <a href="{{ route('staff.flights') }}"
               class="{{ request()->routeIs('staff.flights') ? 'active' : '' }}">
                Penerbangan
            </a>

            <a href="{{ route('staff.passengers') }}"
               class="{{ request()->routeIs('staff.passengers') ? 'active' : '' }}">
                Penumpang
            </a>

            <a href="{{ route('staff.payments') }}"
               class="{{ request()->routeIs('staff.payments') ? 'active' : '' }}">
                Pembayaran
            </a>

            <a href="{{ route('staff.tickets') }}"
               class="{{ request()->routeIs('staff.tickets') ? 'active' : '' }}">
                Tiket
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>

        </div>

    </nav>

    {{-- HERO --}}
    <section class="hero">

        <div class="hero-plane">
            <i class="fa-solid fa-plane"></i>
        </div>

        <div class="hero-content">

            <span class="hero-label">
                <i class="fa-solid fa-star"></i>
                STAFF OPERATIONS CENTER
            </span>

            <h1>
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p>
                Selamat bekerja. Pantau pemesanan, periksa data penumpang,
                dan bantu pelanggan mendapatkan pengalaman perjalanan terbaik.
            </p>

        </div>

    </section>

    <main class="container">

        {{-- WELCOME --}}
        <section class="welcome-card">
            <h2>Dashboard Staff</h2>
            <p>
                Selamat datang di panel operasional Booking.com.
                Kelola informasi penerbangan dan pelayanan pelanggan dari sini.
            </p>
        </section>

        {{-- STATISTIK --}}
        <section>

            <div class="section-heading">
                <h2>Ringkasan Operasional</h2>
                <p>Informasi aktivitas operasional saat ini.</p>
            </div>

            <div class="cards">

                <div class="card">
                    <div class="card-icon">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <p>Pemesanan yang Perlu Diperiksa</p>
                        <h3>{{ $pendingBookings }}</h3>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon"
                         style="background:#ddf8ec;color:#0aa878">
                        <i class="fa-solid fa-plane"></i>
                    </div>
                    <div>
                        <p>Jadwal Penerbangan</p>
                        <h3>{{ $totalFlights }}</h3>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon"
                         style="background:#fff0d9;color:#e89a17">
                        <i class="fa-solid fa-credit-card"></i>
                    </div>
                    <div>
                        <p>Pembayaran Perlu Verifikasi</p>
                        <h3>{{ $pendingPayments }}</h3>
                    </div>
                </div>

            </div>

        </section>

        {{-- MENU OPERASIONAL --}}
        <section class="panel">

            <div class="panel-heading">
                <h2>
                    <i class="fa-solid fa-list-check"></i>
                    Menu Operasional
                </h2>
                <span class="panel-tag">Akses Staff</span>
            </div>

            <div class="tasks">

                <a href="{{ route('staff.bookings') }}" class="task">
                    <i class="fa-solid fa-calendar-check"></i>
                    <div class="task-info">
                        <strong>Kelola Pemesanan</strong>
                        <p>Periksa detail dan status pesanan pelanggan.</p>
                    </div>
                    <span class="task-label">Pemesanan</span>
                </a>

                <a href="{{ route('staff.flights') }}" class="task">
                    <i class="fa-solid fa-plane-departure"></i>
                    <div class="task-info">
                        <strong>Jadwal Penerbangan</strong>
                        <p>Periksa jadwal dan informasi penerbangan.</p>
                    </div>
                    <span class="task-label">Penerbangan</span>
                </a>

                <a href="{{ route('staff.passengers') }}" class="task">
                    <i class="fa-solid fa-users"></i>
                    <div class="task-info">
                        <strong>Data Penumpang</strong>
                        <p>Periksa data penumpang yang terkait dengan pesanan.</p>
                    </div>
                    <span class="task-label">Penumpang</span>
                </a>

                <a href="{{ route('staff.payments') }}" class="task">
                    <i class="fa-solid fa-credit-card"></i>
                    <div class="task-info">
                        <strong>Status Pembayaran</strong>
                        <p>{{ $pendingPayments }} pembayaran masih menunggu verifikasi.</p>
                    </div>
                    <span class="task-label">Pembayaran</span>
                </a>

                <a href="{{ route('staff.tickets') }}" class="task">
                    <i class="fa-solid fa-ticket"></i>
                    <div class="task-info">
                        <strong>Daftar Tiket</strong>
                        <p>Periksa tiket yang sudah diterbitkan.</p>
                    </div>
                    <span class="task-label">Tiket</span>
                </a>

            </div>

        </section>

        <footer>
            &copy; {{ date('Y') }} Booking.com Management System
        </footer>

    </main>

</body>
</html>