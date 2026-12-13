
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Booking.com Flights</title>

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
            z-index: 100;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            margin: 0 8px 35px;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand span { color: #21b5ff; }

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
            font-size: 35px;
            color: #52b6ff;
            margin-bottom: 12px;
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

        .topbar h3 { font-size: 17px; }

        .topbar p {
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

        .profile strong { font-size: 13px; }

        .profile p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .content { padding: 28px 32px; }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #092e60;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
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
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .panel-heading h3 { font-size: 14px; }

        .panel-heading h3 i {
            color: #087cf0;
            margin-right: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 9px;
            padding: 11px 15px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            color: white;
            background: linear-gradient(90deg, #087cf0, #1768d5);
        }

        .btn-primary:hover { filter: brightness(.93); }

        .btn-secondary {
            color: #315477;
            background: #eaf2fc;
        }

        .btn-danger {
            color: white;
            background: #dc2626;
        }

        .btn-small { padding: 8px 10px; font-size: 11px; }

        .table-wrap { width: 100%; overflow-x: auto; }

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
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            background: #d9f9eb;
            color: #078b63;
            font-size: 10px;
        }

        .badge-pending {
            background: #fff0d8;
            color: #a86600;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .empty {
            padding: 28px 12px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            color: #08774f;
            background: #d9f9eb;
        }

        .alert-error {
            color: #b91c1c;
            background: #fee2e2;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full { grid-column: 1 / -1; }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #315477;
        }

        .form-control {
            width: 100%;
            border: 1px solid #d9e6f5;
            border-radius: 9px;
            padding: 12px 13px;
            background: #fbfdff;
            color: var(--text);
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        .form-control:focus {
            border-color: #087cf0;
            box-shadow: 0 0 0 3px #087cf01a;
        }

        .form-error {
            color: #dc2626;
            font-size: 11px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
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
        }

        @media (max-width: 700px) {
            .sidebar { width: 68px; padding: 22px 10px; }
            .brand { font-size: 0; margin: 0 8px 30px; }
            .brand i { font-size: 26px; }
            .brand span,
            .menu a span,
            .logout-btn span,
            .sidebar-promo { display: none; }
            .menu a, .logout-btn { justify-content: center; padding: 14px 5px; }
            .main { margin-left: 68px; }
            .topbar { padding: 15px; }
            .content { padding: 15px; }
            .page-heading h1 { font-size: 21px; }
            .panel { padding: 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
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

    @stack('styles')
</head>
<body>
    @php
        $currentPath = request()->path();
    @endphp

    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-plane"></i>
            Booking<span>.com</span>
        </div>

        <nav class="menu">
            <a href="{{ url('/admin/dashboard') }}"
               class="{{ $currentPath === 'admin/dashboard' ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>

            <a href="{{ url('/admin/flights') }}"
               class="{{ request()->is('admin/flights*') ? 'active' : '' }}">
                <i class="fa-solid fa-plane"></i><span>Penerbangan</span>
            </a>

            <a href="{{ url('/admin/airports') }}"
               class="{{ request()->is('admin/airports*') ? 'active' : '' }}">
                <i class="fa-solid fa-location-dot"></i><span>Bandara</span>
            </a>

            <a href="{{ url('/admin/airlines') }}"
               class="{{ request()->is('admin/airlines*') ? 'active' : '' }}">
                <i class="fa-solid fa-building"></i><span>Maskapai</span>
            </a>

            <a href="{{ url('/admin/aircrafts') }}"
               class="{{ request()->is('admin/aircrafts*') ? 'active' : '' }}">
                <i class="fa-solid fa-plane-up"></i><span>Pesawat</span>
            </a>

            <a href="{{ url('/admin/bookings') }}"
               class="{{ request()->is('admin/bookings*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i><span>Pemesanan</span>
            </a>

            <a href="{{ url('/admin/payments') }}"
               class="{{ request()->is('admin/payments*') ? 'active' : '' }}">
                <i class="fa-solid fa-credit-card"></i><span>Pembayaran</span>
            </a>

            <a href="{{ route('admin.promotions.index') }}"
               class="{{ request()->is('admin/promotions*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i><span>Promo</span>
            </a>

            <a href="{{ url('/admin/customers') }}"
               class="{{ request()->is('admin/customers*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i><span>Pelanggan</span>
            </a>

            <a href="{{ url('/admin/reports') }}"
               class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i><span>Laporan</span>
            </a>
        </nav>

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
            <div>
                <h3>@yield('page-heading', 'Admin Booking.com')</h3>
                <p>@yield('page-description', 'Sistem manajemen pemesanan penerbangan')</p>
            </div>

            <div class="profile">
                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <p>{{ ucfirst(auth()->user()->role ?? 'admin') }}</p>
                </div>
            </div>
        </header>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

            <footer>
                <span>Â© {{ date('Y') }} Booking.com Flight Management System</span>
                <span>Fly More Â· Explore More Â· Travel Better</span>
            </footer>
        </div>
    </main>

    @stack('scripts')
</body>
</html>

