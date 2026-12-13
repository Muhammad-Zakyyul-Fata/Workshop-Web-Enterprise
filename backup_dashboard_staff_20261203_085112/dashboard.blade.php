
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff | BookingFlight</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, sans-serif;
            background: #f1f7ff;
            color: #17365e;
        }

        .sidebar {
            width: 240px;
            position: fixed;
            inset: 0 auto 0 0;
            padding: 28px 18px;
            color: white;
            background: linear-gradient(180deg, #073d80, #052855);
            overflow-y: auto;
            z-index: 10;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin: 0 5px 42px;
        }

        .brand span {
            color: #25baff;
        }

        .menu {
            display: grid;
            gap: 9px;
        }

        .menu a {
            display: flex;
            gap: 13px;
            align-items: center;
            padding: 14px 12px;
            border-radius: 11px;
            color: #d9eaff;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu a.active,
        .menu a:hover {
            background: #087cf0;
            color: white;
        }

        .menu i {
            width: 20px;
            text-align: center;
        }

        .sidebar-note {
            position: absolute;
            bottom: 28px;
            left: 25px;
            right: 20px;
            font-size: 12px;
            line-height: 1.8;
            color: #c8e2ff;
        }

        .main {
            margin-left: 240px;
            min-height: 100vh;
        }

        header {
            min-height: 78px;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            background: white;
            border-bottom: 1px solid #e4edf8;
        }

        header h2 {
            font-size: 18px;
        }

        header p {
            font-size: 12px;
            color: #8194ad;
            margin-top: 6px;
        }

        .profile {
            display: flex;
            gap: 11px;
            align-items: center;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #087cf0;
            background: #e2f0ff;
        }

        .profile strong {
            font-size: 12px;
        }

        .profile small {
            display: block;
            color: #087cf0;
            margin-top: 5px;
        }

        .content {
            padding: 28px 30px;
        }

        .hero {
            padding: 32px;
            border-radius: 18px;
            color: white;
            background:
                linear-gradient(
                    90deg,
                    #06418d 0%,
                    #087ce8d9 55%,
                    #087ce855
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1500&q=85')
                center/cover;
            box-shadow: 0 10px 25px #174c8310;
        }

        .hero .eyebrow {
            font-size: 12px;
            margin-bottom: 13px;
            color: #d8eaff;
        }

        .hero h1 {
            font-size: clamp(26px, 3vw, 36px);
            margin-bottom: 12px;
        }

        .hero p {
            max-width: 510px;
            font-size: 13px;
            line-height: 1.8;
            color: #e2f1ff;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin: 22px 0;
        }

        .card,
        .panel {
            padding: 22px;
            background: white;
            border: 1px solid #e5eef9;
            border-radius: 15px;
            box-shadow: 0 5px 18px #174c8310;
        }

        .card {
            display: flex;
            gap: 13px;
            align-items: center;
            min-width: 0;
        }

        .card-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: #e3f1ff;
            color: #087cf0;
            font-size: 19px;
        }

        .card p {
            color: #7c91ac;
            font-size: 11px;
            margin-bottom: 9px;
        }

        .card h3 {
            font-size: 25px;
            color: #17365e;
        }

        .panel {
            margin-bottom: 20px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h3 {
            font-size: 14px;
        }

        .panel-heading i {
            color: #087cf0;
            margin-right: 8px;
        }

        .panel-heading span {
            font-size: 11px;
            color: #8095af;
        }

        .tasks {
            display: grid;
            gap: 12px;
        }

        .task {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border-radius: 11px;
            background: #f6f9ff;
            border: 1px solid #e9f1fb;
            text-decoration: none;
            color: inherit;
            transition: .2s;
        }

        .task:hover {
            background: #edf5ff;
            border-color: #c9e1ff;
        }

        .task > i {
            color: #087cf0;
            font-size: 18px;
        }

        .task div {
            flex: 1;
        }

        .task strong {
            font-size: 12px;
        }

        .task p {
            margin-top: 5px;
            color: #8094ac;
            font-size: 11px;
        }

        .label {
            font-size: 10px;
            padding: 6px 9px;
            border-radius: 20px;
            color: #0870cc;
            background: #e2f0ff;
            white-space: nowrap;
        }

        .logout {
            margin-top: 24px;
            padding: 12px 14px;
            display: inline-flex;
            gap: 9px;
            align-items: center;
            border: 0;
            border-radius: 9px;
            background: #fff0f0;
            color: #c03939;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
        }

        .logout:hover {
            background: #ffe0e0;
        }

        footer {
            color: #879ab2;
            font-size: 10px;
            padding: 5px 0;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
            }

            .content {
                padding: 18px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 62px;
                padding: 22px 8px;
            }

            .brand {
                font-size: 0;
                margin: 0 7px 30px;
            }

            .brand i {
                font-size: 23px;
            }

            .brand span,
            .menu a span,
            .sidebar-note {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 14px 4px;
            }

            .main {
                margin-left: 62px;
            }

            header {
                padding: 16px;
            }

            .content {
                padding: 13px;
            }

            .hero {
                padding: 23px;
            }

            .profile strong {
                font-size: 10px;
            }

            .card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <i class="fa-solid fa-plane"></i>
            Booking<span>Flight</span>
        </div>

        <nav class="menu">

            <a href="{{ route('staff.dashboard') }}" class="active">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('staff.bookings') }}">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Pemesanan</span>
            </a>

            <a href="{{ route('staff.flights') }}">
                <i class="fa-solid fa-plane"></i>
                <span>Jadwal Penerbangan</span>
            </a>

            <a href="{{ route('staff.passengers') }}">
                <i class="fa-solid fa-users"></i>
                <span>Data Penumpang</span>
            </a>

            <a href="{{ route('staff.payments') }}">
                <i class="fa-solid fa-credit-card"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('staff.tickets') }}">
                <i class="fa-solid fa-ticket"></i>
                <span>Daftar Tiket</span>
            </a>

        </nav>

        <div class="sidebar-note">
            <i class="fa-solid fa-headset"></i>
            <h3>Staff Operations</h3>
            <p>Membantu perjalanan pelanggan menjadi lebih mudah.</p>
        </div>

    </aside>

    <main class="main">

        <header>

            <div>
                <h2>Dashboard Staff</h2>
                <p>Panel operasional dan pelayanan pelanggan</p>
            </div>

            <div class="profile">

                <div class="avatar">
                    <i class="fa-solid fa-user-tie"></i>
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Staff</small>
                </div>

            </div>

        </header>

        <div class="content">

            {{-- HERO --}}
            <section class="hero">

                <div class="eyebrow">
                    ✦ STAFF OPERATIONS CENTER
                </div>

                <h1>
                    Halo, {{ auth()->user()->name }}!
                </h1>

                <p>
                    Selamat bekerja. Pantau pemesanan, periksa data penumpang,
                    dan bantu pelanggan mendapatkan pengalaman perjalanan terbaik.
                </p>

            </section>

            {{-- STATISTIK --}}
            <section class="cards">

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

            </section>

            {{-- MENU OPERASIONAL --}}
            <section class="panel">

                <div class="panel-heading">

                    <h3>
                        <i class="fa-solid fa-list-check"></i>
                        Menu Operasional
                    </h3>

                    <span>Akses Staff</span>

                </div>

                <div class="tasks">

                    <a href="{{ route('staff.bookings') }}" class="task">

                        <i class="fa-solid fa-calendar-check"></i>

                        <div>
                            <strong>Kelola Pemesanan</strong>
                            <p>Periksa detail dan status pesanan pelanggan.</p>
                        </div>

                        <span class="label">Pemesanan</span>

                    </a>

                    <a href="{{ route('staff.flights') }}" class="task">

                        <i class="fa-solid fa-plane-departure"></i>

                        <div>
                            <strong>Jadwal Penerbangan</strong>
                            <p>Periksa jadwal dan informasi penerbangan.</p>
                        </div>

                        <span class="label">Penerbangan</span>

                    </a>

                    <a href="{{ route('staff.passengers') }}" class="task">

                        <i class="fa-solid fa-users"></i>

                        <div>
                            <strong>Data Penumpang</strong>
                            <p>Periksa data penumpang yang terkait dengan pesanan.</p>
                        </div>

                        <span class="label">Penumpang</span>

                    </a>

                    <a href="{{ route('staff.payments') }}" class="task">

                        <i class="fa-solid fa-credit-card"></i>

                        <div>
                            <strong>Status Pembayaran</strong>
                            <p>
                                {{ $pendingPayments }}
                                pembayaran masih menunggu verifikasi.
                            </p>
                        </div>

                        <span class="label">Pembayaran</span>

                    </a>

                    <a href="{{ route('staff.tickets') }}" class="task">

                        <i class="fa-solid fa-ticket"></i>

                        <div>
                            <strong>Daftar Tiket</strong>
                            <p>Periksa tiket yang sudah diterbitkan.</p>
                        </div>

                        <span class="label">Tiket</span>

                    </a>

                </div>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="logout" type="submit">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>

            </section>

            <footer>
                © {{ date('Y') }} BookingFlight Management System
            </footer>

        </div>

    </main>

</body>
</html>
