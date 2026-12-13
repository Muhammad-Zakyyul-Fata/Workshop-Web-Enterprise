
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Booking.com Flights</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #06336f;
            --blue: #087cf0;
            --light-blue: #eaf4ff;
            --text: #16365f;
            --muted: #7b91ad;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f7ff;
            color: var(--text);
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            background: linear-gradient(180deg, #073d80, #052855);
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 10;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            margin: 0 8px 42px;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand span {
            color: #21b5ff;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .menu a {
            color: #d7e7ff;
            text-decoration: none;
            padding: 14px 13px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            color: white;
            background: linear-gradient(90deg, #087cf0, #1768d5);
        }

        .menu i {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        /* Tombol Logout */
        .logout-form {
            margin-top: 12px;
        }

        .logout-btn {
            width: 100%;
            color: #ffdada;
            background: transparent;
            border: none;
            padding: 14px 13px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-family: inherit;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            color: white;
            background: #dc2626;
        }

        .logout-btn i {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-promo {
            margin-top: auto;
            padding: 20px 12px;
            border-top: 1px solid #28558a;
            line-height: 1.8;
            color: #c9e1ff;
            font-size: 12px;
        }

        .sidebar-promo i {
            font-size: 38px;
            color: #52b6ff;
            margin-bottom: 15px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 76px;
            padding: 15px 34px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: white;
            border-bottom: 1px solid #e5effb;
        }

        .topbar-left h3 {
            font-size: 17px;
        }

        .topbar-left p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dceeff;
            color: #087cf0;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .profile strong {
            font-size: 13px;
        }

        .profile p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .content {
            padding: 28px 32px;
        }

        .hero {
            min-height: 245px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            padding: 36px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(
                    90deg,
                    rgba(3, 62, 137, .96) 0%,
                    rgba(4, 112, 210, .72) 46%,
                    rgba(0, 105, 220, .05) 100%
                ),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85')
                center 48% / cover;
            color: white;
            box-shadow: 0 12px 30px #1768d51a;
        }

        .hero-content {
            max-width: 490px;
            position: relative;
            z-index: 1;
        }

        .hero .eyebrow {
            font-size: 13px;
            color: #d7eaff;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: clamp(27px, 3vw, 38px);
            line-height: 1.2;
            margin-bottom: 12px;
            letter-spacing: -1px;
        }

        .hero p {
            color: #e4f2ff;
            font-size: 13px;
            line-height: 1.8;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 22px;
            padding: 13px 18px;
            border-radius: 10px;
            color: #0750a1;
            background: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin: 24px 0;
        }

        .stat-card {
            padding: 22px 19px;
            background: white;
            border: 1px solid #e7f0fc;
            border-radius: 16px;
            box-shadow: 0 5px 18px #144e8810;
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .stat-icon {
            width: 47px;
            height: 47px;
            min-width: 47px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .icon-blue {
            background: #e2f0ff;
            color: #087cf0;
        }

        .icon-green {
            background: #dcf9ed;
            color: #0baa76;
        }

        .icon-purple {
            background: #eee7ff;
            color: #8054e8;
        }

        .icon-orange {
            background: #fff0d8;
            color: #ed9a16;
        }

        .stat-card p {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 9px;
            white-space: nowrap;
        }

        .stat-card h2 {
            font-size: clamp(19px, 1.7vw, 25px);
            color: #092e60;
        }

        .stat-card small {
            display: block;
            margin-top: 7px;
            color: #0ca779;
            font-size: 10px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(270px, 1fr);
            gap: 20px;
        }

        .panel {
            background: white;
            border: 1px solid #e5effb;
            border-radius: 17px;
            padding: 22px;
            box-shadow: 0 5px 18px #144e880a;
            margin-bottom: 20px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
        }

        .panel-heading h3 {
            font-size: 14px;
        }

        .panel-heading i {
            color: #087cf0;
            margin-right: 8px;
        }

        .panel-heading a {
            font-size: 11px;
            text-decoration: none;
            color: #087cf0;
            font-weight: 600;
        }

        .chart {
            height: 210px;
            display: flex;
            align-items: flex-end;
            gap: 12px;
            padding: 8px 5px 0;
            border-bottom: 1px solid #e5eef9;
            background: repeating-linear-gradient(
                to bottom,
                transparent 0,
                transparent 49px,
                #edf3fb 50px
            );
        }

        .chart-column {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .chart-bar {
            width: min(34px, 75%);
            min-height: 12px;
            border-radius: 7px 7px 0 0;
            background: linear-gradient(180deg, #168bff, #7ec3ff);
            transition: .25s;
        }

        .chart-bar:hover {
            background: linear-gradient(180deg, #0757d5, #168bff);
        }

        .chart-column span {
            font-size: 10px;
            color: #7a91ad;
            margin-bottom: -25px;
            transform: translateY(29px);
        }

        .chart-label {
            display: flex;
            justify-content: space-between;
            margin-top: 31px;
            color: #8296b0;
            font-size: 10px;
        }

        .route {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 21px;
        }

        .route:last-child {
            margin-bottom: 0;
        }

        .route-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            display: grid;
            place-items: center;
            background: #e5f2ff;
            border-radius: 12px;
            color: #087cf0;
            font-size: 17px;
        }

        .route-info {
            flex: 1;
            min-width: 0;
        }

        .route-info strong {
            display: block;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .route-info p {
            font-size: 10px;
            color: var(--muted);
        }

        .route-count {
            font-size: 10px;
            font-weight: 700;
            color: #0868ce;
            background: #e8f3ff;
            padding: 8px;
            border-radius: 9px;
            white-space: nowrap;
        }

        .promo {
            min-height: 225px;
            border-radius: 17px;
            padding: 25px;
            color: white;
            background: linear-gradient(145deg, #0750a8, #087fea 75%, #58b6ff);
            position: relative;
            overflow: hidden;
        }

        .promo::after {
            content: '\f072';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: -13px;
            bottom: -24px;
            font-size: 110px;
            color: #ffffff20;
            transform: rotate(-20deg);
        }

        .promo h3 {
            font-size: 20px;
            line-height: 1.5;
            max-width: 240px;
            position: relative;
            z-index: 1;
        }

        .promo p {
            font-size: 11px;
            line-height: 1.8;
            color: #e2f1ff;
            margin-top: 10px;
            max-width: 240px;
            position: relative;
            z-index: 1;
        }

        .promo a {
            display: inline-block;
            position: relative;
            z-index: 1;
            margin-top: 17px;
            padding: 11px 14px;
            border-radius: 9px;
            background: white;
            color: #0750a8;
            font-size: 11px;
            text-decoration: none;
            font-weight: 700;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #f2f7ff;
            color: #6480a4;
            font-size: 10px;
            text-align: left;
            padding: 13px 12px;
        }

        td {
            padding: 14px 12px;
            font-size: 11px;
            border-bottom: 1px solid #edf2f9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .flight-code {
            font-weight: 700;
            color: #087cf0;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            background: #d9f9eb;
            color: #078b63;
            font-size: 10px;
        }

        footer {
            padding: 8px 0 2px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            color: #8ba0bb;
            font-size: 10px;
        }

        @media (max-width: 1200px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
            }

            .content {
                padding: 22px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 68px;
                padding: 22px 10px;
            }

            .brand {
                font-size: 0;
                margin: 0 8px 30px;
            }

            .brand i {
                font-size: 26px;
            }

            .brand span,
            .menu a span,
            .logout-btn span,
            .sidebar-promo {
                display: none;
            }

            .menu a,
            .logout-btn {
                justify-content: center;
                padding: 14px 5px;
            }

            .menu i,
            .logout-btn i {
                font-size: 17px;
            }

            .main {
                margin-left: 68px;
            }

            .topbar {
                padding: 15px;
            }

            .profile strong {
                font-size: 11px;
            }

            .content {
                padding: 15px;
            }

            .hero {
                min-height: 250px;
                padding: 23px;
                background-position: center;
            }

            .hero h1 {
                font-size: 27px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 18px;
            }

            .panel {
                padding: 17px;
            }
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-plane"></i>
            Booking<span>.com</span>
        </div>

        <nav class="menu">
            <a href="{{ url('/admin/dashboard') }}" class="active">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ url('/admin/flights') }}">
                <i class="fa-solid fa-plane"></i>
                <span>Penerbangan</span>
            </a>

            <a href="{{ url('/admin/airports') }}">
                <i class="fa-solid fa-location-dot"></i>
                <span>Bandara</span>
            </a>

            <a href="{{ url('/admin/airlines') }}">
                <i class="fa-solid fa-building"></i>
                <span>Maskapai</span>
            </a>

            <a href="{{ url('/admin/bookings') }}">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Pemesanan</span>
            </a>

            <a href="{{ url('/admin/payments') }}">
                <i class="fa-solid fa-credit-card"></i>
                <span>Pembayaran</span>
            </a>

            <a href="{{ url('/admin/customers') }}">
                <i class="fa-solid fa-users"></i>
                <span>Pelanggan</span>
            </a>

            <a href="{{ url('/admin/reports') }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Laporan</span>
            </a>

            <a href="{{ url('/admin/profile') }}">
                <i class="fa-solid fa-user"></i>
                <span>Profil</span>
            </a>
        </nav>

        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>

        <div class="sidebar-promo">
            <i class="fa-solid fa-earth-asia"></i>
            <h3>Fly More, Explore More</h3>
            <p>Kelola perjalanan dan jelajahi dunia bersama Booking.com.</p>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left">
                <div>
                    <h3>Dashboard Overview</h3>
                    <p>Ringkasan sistem pemesanan penerbangan</p>
                </div>
            </div>

            <div class="profile">
                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <p>{{ ucfirst(auth()->user()->role) }}</p>
                </div>
            </div>
        </header>

        <div class="content">
            <section class="hero">
                <div class="hero-content">
                    <div class="eyebrow">✦ FLIGHT MANAGEMENT SYSTEM</div>
                    <h1>Selamat Datang,<br>{{ auth()->user()->name }}!</h1>
                    <p>
                        Kelola penerbangan, pantau pemesanan, dan
                        berikan pengalaman perjalanan terbaik.
                    </p>
                    <a href="{{ url('/admin/flights') }}" class="hero-btn">
                        <i class="fa-solid fa-plane"></i>
                        Kelola Penerbangan
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <i class="fa-solid fa-plane"></i>
                    </div>
                    <div>
                        <p>Total Penerbangan</p>
                        <h2>150</h2>
                        <small><i class="fa-solid fa-arrow-up"></i> Sistem penerbangan</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <p>Total Pemesanan</p>
                        <h2>2.540</h2>
                        <small><i class="fa-solid fa-arrow-up"></i> Data pemesanan</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-purple">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <p>Total Pelanggan</p>
                        <h2>1.280</h2>
                        <small><i class="fa-solid fa-user-check"></i> Pengguna terdaftar</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div>
                        <p>Total Pembayaran</p>
                        <h2>Rp 125 jt</h2>
                        <small><i class="fa-solid fa-chart-line"></i> Ilustrasi pendapatan</small>
                    </div>
                </div>
            </section>

            <section class="dashboard-grid">
                <div>
                    <div class="panel">
                        <div class="panel-heading">
                            <h3>
                                <i class="fa-solid fa-chart-column"></i>
                                Statistik Pemesanan
                            </h3>
                            <span style="font-size:11px;color:#8296b0">Jan – Jun</span>
                        </div>

                        <div class="chart">
                            <div class="chart-column">
                                <div class="chart-bar" style="height:35%"></div>
                                <span>Jan</span>
                            </div>
                            <div class="chart-column">
                                <div class="chart-bar" style="height:50%"></div>
                                <span>Feb</span>
                            </div>
                            <div class="chart-column">
                                <div class="chart-bar" style="height:43%"></div>
                                <span>Mar</span>
                            </div>
                            <div class="chart-column">
                                <div class="chart-bar" style="height:65%"></div>
                                <span>Apr</span>
                            </div>
                            <div class="chart-column">
                                <div class="chart-bar" style="height:58%"></div>
                                <span>Mei</span>
                            </div>
                            <div class="chart-column">
                                <div class="chart-bar" style="height:85%"></div>
                                <span>Jun</span>
                            </div>
                        </div>

                        <div class="chart-label">
                            <span>Data visualisasi contoh</span>
                            <span>Jumlah pemesanan</span>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-heading">
                            <h3>
                                <i class="fa-solid fa-plane-departure"></i>
                                Penerbangan Terbaru
                            </h3>
                            <a href="{{ url('/admin/flights') }}">Lihat Semua →</a>
                        </div>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>KODE</th>
                                        <th>RUTE</th>
                                        <th>MASKAPAI</th>
                                        <th>WAKTU</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="flight-code">GA312</td>
                                        <td>CGK → DPS</td>
                                        <td>Garuda Indonesia</td>
                                        <td>08:20</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>
                                    <tr>
                                        <td class="flight-code">QZ720</td>
                                        <td>CGK → SUB</td>
                                        <td>AirAsia</td>
                                        <td>10:45</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>
                                    <tr>
                                        <td class="flight-code">JT268</td>
                                        <td>DPS → KUL</td>
                                        <td>Lion Air</td>
                                        <td>13:30</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>
                                    <tr>
                                        <td class="flight-code">SQ948</td>
                                        <td>SIN → CGK</td>
                                        <td>Singapore Airlines</td>
                                        <td>16:50</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="panel">
                        <div class="panel-heading">
                            <h3><i class="fa-solid fa-globe"></i> Rute Populer</h3>
                        </div>

                        <div class="route">
                            <div class="route-icon"><i class="fa-solid fa-plane"></i></div>
                            <div class="route-info">
                                <strong>Jakarta → Bali</strong>
                                <p>Garuda Indonesia</p>
                            </div>
                            <span class="route-count">860</span>
                        </div>

                        <div class="route">
                            <div class="route-icon"><i class="fa-solid fa-plane"></i></div>
                            <div class="route-info">
                                <strong>Jakarta → Singapore</strong>
                                <p>Malaysia Airlines</p>
                            </div>
                            <span class="route-count">720</span>
                        </div>

                        <div class="route">
                            <div class="route-icon"><i class="fa-solid fa-plane"></i></div>
                            <div class="route-info">
                                <strong>Surabaya → Singapore</strong>
                                <p>Singapore Airlines</p>
                            </div>
                            <span class="route-count">640</span>
                        </div>
                    </div>

                    <div class="promo">
                        <h3>Terbang Lebih Jauh Bersama Booking.com</h3>
                        <p>
                            Kelola perjalanan dengan mudah dan
                            jelajahi berbagai destinasi impian.
                        </p>
                        <a href="{{ url('/admin/flights') }}">
                            Jelajahi Penerbangan
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </section>

            <footer>
                <span>© {{ date('Y') }} Booking.com Flight Management System</span>
                <span>Fly More · Explore More · Travel Better</span>
            </footer>
        </div>
    </main>
</body>
</html>
