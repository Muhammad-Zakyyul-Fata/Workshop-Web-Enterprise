
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Booking.com Flights</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy: #06336f;
            --blue: #087cf0;
            --light-blue: #eaf4ff;
            --text: #16365f;
            --muted: #7b91ad;
            --white: #fff;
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
            inset: 0 auto 0 0;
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

        .brand span { color: #21b5ff; }

        .menu { display: flex; flex-direction: column; gap: 8px; }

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

        .menu a:hover, .menu a.active {
            color: white;
            background: linear-gradient(90deg, #087cf0, #1768d5);
        }

        .menu i { width: 19px; text-align: center; font-size: 16px; }

        .logout-form { margin-top: 12px; }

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
        }

        .logout-btn:hover { color: white; background: #dc2626; }
        .logout-btn i { width: 19px; text-align: center; }

        .sidebar-promo {
            margin-top: auto;
            padding: 20px 12px;
            border-top: 1px solid #28558a;
            line-height: 1.8;
            color: #c9e1ff;
            font-size: 12px;
        }

        .sidebar-promo i {
            font-size: 35px;
            color: #52b6ff;
            margin-bottom: 12px;
        }

        .main { margin-left: 250px; min-height: 100vh; }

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

        .topbar h3 { font-size: 17px; }
        .topbar p { font-size: 12px; color: var(--muted); margin-top: 5px; }

        .profile { display: flex; align-items: center; gap: 12px; }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #dceeff;
            color: var(--blue);
            display: grid;
            place-items: center;
        }

        .profile strong { font-size: 13px; }
        .profile p { font-size: 11px; color: var(--muted); margin-top: 5px; }

        .content { padding: 28px 32px; }

        .hero {
            min-height: 235px;
            border-radius: 20px;
            padding: 36px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(90deg, rgba(3,62,137,.96), rgba(4,112,210,.72), rgba(0,105,220,.1)),
                url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=85')
                center 48% / cover;
            color: white;
            box-shadow: 0 12px 30px #1768d51a;
        }

        .hero-content { max-width: 520px; }
        .eyebrow { font-size: 12px; color: #d7eaff; margin-bottom: 12px; }
        .hero h1 { font-size: clamp(27px, 3vw, 38px); line-height: 1.2; margin-bottom: 12px; }
        .hero p { color: #e4f2ff; font-size: 13px; line-height: 1.8; }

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

        .icon-blue { background: #e2f0ff; color: #087cf0; }
        .icon-green { background: #dcf9ed; color: #0baa76; }
        .icon-purple { background: #eee7ff; color: #8054e8; }
        .icon-orange { background: #fff0d8; color: #ed9a16; }

        .stat-card p { font-size: 11px; color: var(--muted); margin-bottom: 9px; }
        .stat-card h2 { font-size: clamp(18px, 1.7vw, 25px); color: #092e60; overflow-wrap: anywhere; }
        .stat-card small { display: block; margin-top: 7px; color: #0ca779; font-size: 10px; }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(260px, 1fr);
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
            margin-bottom: 20px;
        }

        .panel-heading h3 { font-size: 14px; }
        .panel-heading h3 i { color: var(--blue); margin-right: 8px; }

        .panel-heading a {
            font-size: 11px;
            text-decoration: none;
            color: var(--blue);
            font-weight: 600;
        }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; white-space: nowrap; }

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

        tr:last-child td { border-bottom: none; }
        .flight-code { font-weight: 700; color: var(--blue); }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            background: #d9f9eb;
            color: #078b63;
        }

        .status.pending { background: #fff0d8; color: #a86600; }
        .status.cancelled { background: #fee2e2; color: #b91c1c; }

        .empty {
            padding: 25px 12px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .route {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
        }

        .route:last-child { margin-bottom: 0; }

        .route-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: grid;
            place-items: center;
            background: #e5f2ff;
            border-radius: 12px;
            color: var(--blue);
        }

        .route-info { flex: 1; min-width: 0; }
        .route-info strong { display: block; font-size: 12px; margin-bottom: 6px; }
        .route-info p { font-size: 10px; color: var(--muted); white-space: normal; }

        .route-count {
            font-size: 10px;
            font-weight: 700;
            color: #0868ce;
            background: #e8f3ff;
            padding: 8px;
            border-radius: 9px;
        }

        .promo {
            min-height: 220px;
            border-radius: 17px;
            padding: 25px;
            color: white;
            background: linear-gradient(145deg, #0750a8, #087fea 75%, #58b6ff);
        }

        .promo h3 { font-size: 20px; line-height: 1.5; max-width: 240px; }
        .promo p { font-size: 11px; line-height: 1.8; color: #e2f1ff; margin-top: 10px; }

        .promo a {
            display: inline-block;
            margin-top: 17px;
            padding: 11px 14px;
            border-radius: 9px;
            background: white;
            color: #0750a8;
            font-size: 11px;
            text-decoration: none;
            font-weight: 700;
        }

        .status-row { margin-bottom: 19px; }
        .status-row:last-child { margin-bottom: 0; }

        .status-row-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .status-row-head span:last-child { font-weight: 700; color: var(--blue); }

        .progress {
            height: 8px;
            background: #eaf2fc;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #087cf0, #52b6ff);
            border-radius: 20px;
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
            .sidebar { width: 215px; }
            .main { margin-left: 215px; }
            .content { padding: 22px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dashboard-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 700px) {
            .sidebar { width: 68px; padding: 22px 10px; }
            .brand { font-size: 0; margin: 0 8px 30px; }
            .brand i { font-size: 26px; }
            .brand span, .menu a span, .logout-btn span, .sidebar-promo { display: none; }
            .menu a, .logout-btn { justify-content: center; padding: 14px 5px; }
            .main { margin-left: 68px; }
            .topbar { padding: 15px; }
            .profile strong { font-size: 11px; }
            .content { padding: 15px; }
            .hero { min-height: 240px; padding: 23px; }
            .hero h1 { font-size: 27px; }
            .stats { grid-template-columns: 1fr; gap: 12px; }
            .stat-card { padding: 18px; }
            .panel { padding: 17px; }
        }
    
/* ===== ADMIN UI REFRESH ===== */

body {
    font-family: 'Inter', sans-serif;
    color: #18365b;
    background: #f3f7fd;
    line-height: 1.6;
}

.sidebar {
    box-shadow: 5px 0 25px rgba(4, 35, 75, .12);
}

.brand {
    letter-spacing: -.8px;
}

.menu a {
    font-weight: 600;
    border: 1px solid transparent;
    transition: all .22s ease;
}

.menu a:hover {
    transform: translateX(3px);
    background: rgba(255,255,255,.12);
}

.menu a.active {
    box-shadow: 0 5px 14px rgba(0, 0, 0, .14);
}

.topbar {
    position: sticky;
    top: 0;
    z-index: 5;
    box-shadow: 0 3px 15px rgba(20, 55, 95, .035);
}

.topbar h3 {
    color: #092e60;
    font-weight: 750;
    letter-spacing: -.3px;
}

.topbar p {
    line-height: 1.6;
}

.content {
    max-width: 1800px;
    margin: 0 auto;
}

.page-heading h1 {
    font-weight: 800;
    letter-spacing: -.6px;
}

.page-heading p {
    font-size: 13px;
}

.panel {
    border: 1px solid #e2ebf7;
    border-radius: 16px;
    box-shadow: 0 5px 22px rgba(25, 65, 110, .045);
}

.panel-heading h3 {
    color: #12345b;
    font-size: 15px;
    font-weight: 750;
}

.table-wrap {
    border-radius: 12px;
    scrollbar-width: thin;
    scrollbar-color: #b8cce5 #f1f6fc;
}

.table-wrap table:not(.promo-table) {
    border-collapse: separate;
    border-spacing: 0;
    min-width: 700px;
}

.table-wrap table:not(.promo-table) thead th {
    background: #edf5ff;
    color: #315477;
    font-size: 11px;
    font-weight: 750;
    letter-spacing: .35px;
    text-transform: uppercase;
    padding: 15px 14px;
    border-bottom: 1px solid #dce9f8;
}

.table-wrap table:not(.promo-table) tbody td {
    color: #405875;
    font-size: 12px;
    padding: 15px 14px;
    border-bottom: 1px solid #edf2f8;
    line-height: 1.6;
}

.table-wrap table:not(.promo-table) tbody tr {
    transition: background .18s ease;
}

.table-wrap table:not(.promo-table) tbody tr:hover {
    background: #f6faff;
}

.table-wrap table:not(.promo-table) tbody tr:last-child td {
    border-bottom: none;
}

.btn {
    min-height: 36px;
    font-weight: 650;
    border-radius: 9px;
    transition: all .2s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(20, 75, 130, .12);
}

.btn-primary {
    background: linear-gradient(135deg, #087cf0, #075dc5);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #c81e1e);
}

.badge,
.status-label {
    font-weight: 700;
    letter-spacing: .1px;
}

.form-control,
.manage-search input,
.manage-search select,
.status-form select {
    min-height: 43px;
    border: 1px solid #d7e4f3;
    border-radius: 9px;
    background: #fbfdff;
    font-family: inherit;
    transition: all .2s ease;
}

.form-control:focus,
.manage-search input:focus,
.manage-search select:focus,
.status-form select:focus {
    border-color: #087cf0;
    box-shadow: 0 0 0 3px rgba(8, 124, 240, .10);
}

.alert {
    border: 1px solid transparent;
    border-radius: 11px;
    font-weight: 600;
}

.pagination-wrap nav {
    display: flex;
    justify-content: flex-end;
}

footer {
    border-top: 1px solid #e5edf7;
    margin-top: 25px;
    padding-top: 15px;
}

@media (max-width: 700px) {
    .table-wrap table:not(.promo-table) {
        min-width: 650px;
    }

    .panel-heading {
        align-items: flex-start;
    }

    .manage-actions {
        min-width: 130px;
    }

    .topbar {
        position: static;
    }
}

/* ===== END ADMIN UI REFRESH ===== */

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
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>
            <a href="{{ url('/admin/flights') }}">
                <i class="fa-solid fa-plane"></i><span>Penerbangan</span>
            </a>
            <a href="{{ url('/admin/airports') }}">
                <i class="fa-solid fa-location-dot"></i><span>Bandara</span>
            </a>
            <a href="{{ url('/admin/airlines') }}">
                <i class="fa-solid fa-building"></i><span>Maskapai</span>
            </a>
            <a href="{{ url('/admin/aircrafts') }}">
                <i class="fa-solid fa-plane-up"></i><span>Pesawat</span>
            </a>
            <a href="{{ url('/admin/bookings') }}">
                <i class="fa-solid fa-calendar-check"></i><span>Pemesanan</span>
            </a>
            <a href="{{ url('/admin/payments') }}">
                <i class="fa-solid fa-credit-card"></i><span>Pembayaran</span>
            </a>
            <a href="{{ url('/admin/customers') }}">
                <i class="fa-solid fa-users"></i><span>Pelanggan</span>
            </a>
            <a href="{{ url('/admin/reports') }}">
                <i class="fa-solid fa-chart-line"></i><span>Laporan</span>
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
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
            <div>
                <h3>Dashboard Overview</h3>
                <p>Ringkasan sistem pemesanan penerbangan</p>
            </div>

            <div class="profile">
                <div class="avatar"><i class="fa-solid fa-user"></i></div>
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
                    <div class="stat-icon icon-blue"><i class="fa-solid fa-plane"></i></div>
                    <div>
                        <p>Total Penerbangan</p>
                        <h2>{{ number_format($totalFlights, 0, ',', '.') }}</h2>
                        <small><i class="fa-solid fa-database"></i> Data database</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <p>Total Pemesanan</p>
                        <h2>{{ number_format($totalBookings, 0, ',', '.') }}</h2>
                        <small><i class="fa-solid fa-database"></i> Data database</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-purple"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <p>Total Pelanggan</p>
                        <h2>{{ number_format($totalCustomers, 0, ',', '.') }}</h2>
                        <small><i class="fa-solid fa-database"></i> Data database</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange"><i class="fa-solid fa-wallet"></i></div>
                    <div>
                        <p>Total Pendapatan</p>
                        <h2 style="font-size:19px">
                            Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}
                        </h2>
                        <small><i class="fa-solid fa-circle-check"></i> Pembayaran berhasil</small>
                    </div>
                </div>
            </section>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-icon icon-blue"><i class="fa-solid fa-building"></i></div>
                    <div>
                        <p>Total Maskapai</p>
                        <h2>{{ number_format($totalAirlines, 0, ',', '.') }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <p>Total Bandara</p>
                        <h2>{{ number_format($totalAirports, 0, ',', '.') }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-purple"><i class="fa-solid fa-plane-up"></i></div>
                    <div>
                        <p>Total Pesawat</p>
                        <h2>{{ number_format($totalAircrafts, 0, ',', '.') }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange"><i class="fa-solid fa-credit-card"></i></div>
                    <div>
                        <p>Pembayaran Berhasil</p>
                        <h2>{{ number_format($successfulPayments, 0, ',', '.') }}</h2>
                        <small>Rp {{ number_format((float) $monthlyRevenue, 0, ',', '.') }} bulan ini</small>
                    </div>
                </div>
            </section>

            <section class="dashboard-grid">
                <div>
                    <div class="panel">
                        <div class="panel-heading">
                            <h3><i class="fa-solid fa-chart-column"></i> Statistik Status Pemesanan</h3>
                        </div>

                        @php
                            $bookingTotalForChart = max((int) $totalBookings, 1);
                        @endphp

                        @forelse ($bookingStatuses as $bookingStatus)
                            @php
                                $statusCount = (int) $bookingStatus->total;
                                $barWidth = min(100, ($statusCount / $bookingTotalForChart) * 100);
                            @endphp
                            <div class="status-row">
                                <div class="status-row-head">
                                    <span>{{ ucfirst($bookingStatus->status ?? 'Belum diatur') }}</span>
                                    <span>{{ number_format($statusCount, 0, ',', '.') }}</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $barWidth }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="empty">Belum ada data pemesanan.</div>
                        @endforelse
                    </div>

                    <div class="panel">
                        <div class="panel-heading">
                            <h3><i class="fa-solid fa-plane-departure"></i> Penerbangan Terbaru</h3>
                            <a href="{{ url('/admin/flights') }}">Lihat Semua →</a>
                        </div>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>KODE</th>
                                        <th>RUTE</th>
                                        <th>MASKAPAI</th>
                                        <th>WAKTU BERANGKAT</th>
                                        <th>HARGA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentFlights as $flight)
                                        <tr>
                                            <td class="flight-code">
                                                {{ $flight->flight_number }}
                                            </td>
                                            <td>
                                                {{ $flight->departure_name ?? 'Belum diatur' }}
                                                →
                                                {{ $flight->arrival_name ?? 'Belum diatur' }}
                                            </td>
                                            <td>{{ $flight->airline_name ?? 'Belum diatur' }}</td>
                                            <td>
                                                {{ $flight->departure_time
                                                    ? \Illuminate\Support\Carbon::parse($flight->departure_time)->format('d/m/Y H:i')
                                                    : '-' }}
                                            </td>
                                            <td>Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="empty">
                                                Belum ada data penerbangan. Tambahkan penerbangan melalui menu Penerbangan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="panel">
                        <div class="panel-heading">
                            <h3><i class="fa-solid fa-calendar-check"></i> Pemesanan Terbaru</h3>
                            <a href="{{ url('/admin/bookings') }}">Lihat Semua →</a>
                        </div>

                        @forelse ($recentBookings as $booking)
                            <div class="route">
                                <div class="route-icon">
                                    <i class="fa-solid fa-ticket"></i>
                                </div>
                                <div class="route-info">
                                    <strong>{{ $booking->booking_code }}</strong>
                                    <p>{{ $booking->customer_name ?? 'Pelanggan belum tersedia' }}</p>
                                    <p>
                                        {{ $booking->booking_date
                                            ? \Illuminate\Support\Carbon::parse($booking->booking_date)->format('d/m/Y')
                                            : 'Tanggal belum tersedia' }}
                                    </p>
                                </div>
                                <span class="route-count">
                                    {{ ucfirst($booking->status ?? 'pending') }}
                                </span>
                            </div>
                        @empty
                            <div class="empty">Belum ada pemesanan.</div>
                        @endforelse
                    </div>

                    <div class="panel">
                        <div class="panel-heading">
                            <h3><i class="fa-solid fa-credit-card"></i> Status Pembayaran</h3>
                        </div>

                        @php
                            $paymentTotalForChart = max((int) $paymentStatuses->sum('total'), 1);
                        @endphp

                        @forelse ($paymentStatuses as $paymentStatus)
                            @php
                                $paymentCount = (int) $paymentStatus->total;
                                $paymentWidth = min(100, ($paymentCount / $paymentTotalForChart) * 100);
                            @endphp
                            <div class="status-row">
                                <div class="status-row-head">
                                    <span>{{ ucfirst($paymentStatus->status ?? 'Belum diatur') }}</span>
                                    <span>{{ number_format($paymentCount, 0, ',', '.') }}</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $paymentWidth }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="empty">Belum ada data pembayaran.</div>
                        @endforelse
                    </div>

                    <div class="promo">
                        <h3>Terbang Lebih Jauh Bersama Booking.com</h3>
                        <p>
                            Kelola data penerbangan, maskapai, pesawat,
                            dan bandara dalam satu sistem.
                        </p>
                        <a href="{{ url('/admin/flights') }}">
                            Kelola Penerbangan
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
