
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Booking.com</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            margin: 0 5px 42px;
        }

        .brand span { color: #25baff; }

        .menu { display: grid; gap: 9px; }

        .menu a {
            display: flex;
            gap: 13px;
            align-items: center;
            padding: 14px 12px;
            border-radius: 11px;
            color: #d9eaff;
            text-decoration: none;
            font-size: 13px;
        }

        .menu a.active, .menu a:hover {
            background: #087cf0;
            color: white;
        }

        .menu i { width: 20px; text-align: center; }

        .sidebar-note {
            position: absolute;
            bottom: 28px;
            left: 25px;
            right: 20px;
            font-size: 12px;
            line-height: 1.8;
            color: #c8e2ff;
        }

        .main { margin-left: 240px; }

        header {
            min-height: 78px;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-bottom: 1px solid #e4edf8;
        }

        header h2 { font-size: 18px; }
        header p { font-size: 12px; color: #8194ad; margin-top: 6px; }

        .profile { display: flex; gap: 11px; align-items: center; }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #087cf0;
            background: #e2f0ff;
        }

        .content { padding: 28px 30px; }

        .page-heading { margin-bottom: 22px; }
        .page-heading h1 { font-size: 25px; margin-bottom: 8px; }
        .page-heading p { font-size: 12px; color: #8194ad; }

        .panel {
            padding: 22px;
            background: white;
            border: 1px solid #e5eef9;
            border-radius: 15px;
            box-shadow: 0 5px 18px #174c8310;
        }

        .table-wrap { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #f2f7ff;
            color: #6480a4;
            font-size: 11px;
            text-align: left;
            padding: 14px 12px;
        }

        td {
            padding: 14px 12px;
            font-size: 12px;
            border-bottom: 1px solid #edf2f9;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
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

        .empty {
            text-align: center;
            padding: 30px;
            color: #8194ad;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            background: #d9f9eb;
            color: #08774f;
        }

        footer {
            padding: 20px 0 5px;
            color: #879ab2;
            font-size: 10px;
        }

        @media(max-width: 700px) {
            .sidebar { width: 62px; padding: 22px 8px; }
            .brand { font-size: 0; margin: 0 7px 30px; }
            .brand i { font-size: 23px; }
            .brand span, .menu a span, .sidebar-note { display: none; }
            .menu a { justify-content: center; padding: 14px 4px; }
            .main { margin-left: 62px; }
            header { padding: 16px; }
            .content { padding: 15px; }
            .panel { padding: 14px; }
        }
            .staff-logout-form {
            position: absolute;
            bottom: 145px;
            left: 18px;
            right: 18px;
        }

        .staff-logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 12px;
            border: 1px solid #ffffff35;
            border-radius: 11px;
            background: #ffffff12;
            color: #ffffff;
            font-size: 13px;
            cursor: pointer;
            text-align: left;
        }

        .staff-logout-button:hover {
            background: #087cf0;
        }

        .staff-logout-button i {
            width: 20px;
            text-align: center;
        }

        @media(max-width:700px) {
            .staff-logout-form {
                left: 8px;
                right: 8px;
                bottom: 100px;
            }

            .staff-logout-button {
                justify-content: center;
                padding: 14px 4px;
            }

            .staff-logout-button span {
                display: none;
            }
        }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <i class="fa-solid fa-plane"></i> Booking<span>.com</span>
    </div>

    <nav class="menu">
        <a href="{{ url('/staff/dashboard') }}" class="{{ request()->is('staff/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i><span>Dashboard</span>
        </a>

        <a href="{{ url('/staff/bookings') }}" class="{{ request()->is('staff/bookings*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i><span>Pemesanan</span>
        </a>

        <a href="{{ url('/staff/flights') }}"
           class="{{ request()->is('staff/flights*') ? 'active' : '' }}">
            <i class="fa-solid fa-plane"></i><span>Jadwal Penerbangan</span>
        </a>

        <a href="{{ url('/staff/passengers') }}"
           class="{{ request()->is('staff/passengers*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i><span>Data Penumpang</span>
        </a>

        <a href="{{ url('/staff/tickets') }}" class="{{ request()->is('staff/tickets*') ? 'active' : '' }}">
            <i class="fa-solid fa-ticket"></i><span>Data Tiket</span>
        </a>

        <a href="{{ url('/staff/payments') }}"
           class="{{ request()->is('staff/payments*') ? 'active' : '' }}">
            <i class="fa-solid fa-credit-card"></i><span>Pembayaran</span>
        </a>
    </nav>

    <form class="staff-logout-form" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="staff-logout-button">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </button>
    </form>
    <div class="sidebar-note">
        <i class="fa-solid fa-headset"></i>
        <h3>Staff Operations</h3>
        <p>Membantu perjalanan pelanggan menjadi lebih mudah.</p>
    </div>
</aside>

<main class="main">
    <header>
        <div>
            <h2>@yield('heading')</h2>
            <p>Panel operasional dan pelayanan pelanggan</p>
        </div>

        <div class="profile">
            <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <p>Staff</p>
            </div>
        </div>
    </header>

    <div class="content">
        @if(session('success'))
            <div class="alert">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

<style id="staff-unified-style">
    body {
        font-family: 'Segoe UI', Arial, sans-serif !important;
        background: #f3f6fc !important;
        color: #1e293b !important;
    }

    .content {
        padding: 32px 35px !important;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px !important;
    }

    .page-heading h1,
    .page-heading h2,
    .page-heading h3 {
        font-size: 27px !important;
        font-weight: 750 !important;
        color: #172b4d !important;
    }

    .page-heading p {
        color: #8492a6 !important;
        font-size: 14px !important;
    }

    .panel,
    .table-panel,
    .card,
    .stat-card {
        background: #fff !important;
        border: 1px solid #edf1f7 !important;
        border-radius: 14px !important;
        box-shadow: 0 3px 15px rgba(30,64,120,.045) !important;
    }

    .table-wrap,
    .table-responsive {
        width: 100% !important;
        overflow-x: auto !important;
        border-radius: 12px !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
        background: white !important;
        color: #1e293b !important;
    }

    table thead th,
    table th {
        background: #f2f6fc !important;
        color: #64748b !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        padding: 15px 13px !important;
        text-transform: none !important;
        white-space: nowrap !important;
    }

    table tbody td,
    table td {
        color: #334155 !important;
        font-size: 13px !important;
        padding: 14px 13px !important;
        border-bottom: 1px solid #edf1f7 !important;
        vertical-align: middle !important;
    }

    table tbody tr:hover {
        background: #f8fbff !important;
    }

    input:not([type="checkbox"]):not([type="radio"]),
    select,
    textarea {
        border: 1px solid #dce5f1 !important;
        border-radius: 9px !important;
        padding: 10px 13px !important;
        color: #334155 !important;
        background: white !important;
        font-family: 'Segoe UI', Arial, sans-serif !important;
        font-size: 13px !important;
    }

    button,
    .btn {
        border-radius: 9px !important;
        font-family: 'Segoe UI', Arial, sans-serif !important;
        font-weight: 600 !important;
    }

    .badge,
    .status-badge {
        border-radius: 20px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
    }

    .empty,
    .empty-state {
        color: #8492a6 !important;
        text-align: center !important;
        padding: 30px !important;
    }

    @media(max-width:700px) {
        .content {
            padding: 15px !important;
        }
    }
        .staff-logout-form {
            position: absolute;
            bottom: 145px;
            left: 18px;
            right: 18px;
        }

        .staff-logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 12px;
            border: 1px solid #ffffff35;
            border-radius: 11px;
            background: #ffffff12;
            color: #ffffff;
            font-size: 13px;
            cursor: pointer;
            text-align: left;
        }

        .staff-logout-button:hover {
            background: #087cf0;
        }

        .staff-logout-button i {
            width: 20px;
            text-align: center;
        }

        @media(max-width:700px) {
            .staff-logout-form {
                left: 8px;
                right: 8px;
                bottom: 100px;
            }

            .staff-logout-button {
                justify-content: center;
                padding: 14px 4px;
            }

            .staff-logout-button span {
                display: none;
            }
        }
</style>

        <footer>
            © {{ date('Y') }} Booking.com Staff Management
        </footer>
    </div>
<style id="staff-sidebar-final-fix">
.sidebar {
    width: 250px !important;
    padding: 28px 18px !important;
    background: linear-gradient(180deg,#104780 0%,#082b55 100%) !important;
    color: #fff !important;
    z-index: 1000 !important;
}
.sidebar .brand {
    display: block !important;
    margin: 0 5px 42px !important;
    color: #fff !important;
    font-size: 23px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    letter-spacing: .3px !important;
}
.sidebar .brand i {
    color: #fff !important;
    margin-right: 8px !important;
    font-size: 23px !important;
}
.sidebar .brand span {
    color: #25baff !important;
}
.sidebar .menu {
    display: grid !important;
    gap: 9px !important;
}
.sidebar .menu a {
    display: flex !important;
    align-items: center !important;
    gap: 13px !important;
    padding: 14px 12px !important;
    border-radius: 11px !important;
    color: #d9eaff !important;
    background: transparent !important;
    font-size: 13px !important;
    text-decoration: none !important;
}
.sidebar .menu a.active,
.sidebar .menu a:hover {
    background: #087cf0 !important;
    color: #fff !important;
}
.sidebar .menu a i {
    width: 20px !important;
    text-align: center !important;
}
.sidebar .sidebar-note {
    color: #c8e2ff !important;
    font-size: 12px !important;
    line-height: 1.8 !important;
}
.sidebar .sidebar-note h3 {
    color: #fff !important;
    font-size: 14px !important;
}
.main {
    margin-left: 250px !important;
}
@media(max-width:700px) {
    .sidebar {
        width: 62px !important;
        padding: 22px 8px !important;
    }
    .sidebar .brand {
        font-size: 0 !important;
        margin: 0 7px 30px !important;
    }
    .sidebar .brand i {
        font-size: 23px !important;
    }
    .sidebar .brand span,
    .sidebar .menu a span,
    .sidebar .sidebar-note {
        display: none !important;
    }
    .sidebar .menu a {
        justify-content: center !important;
        padding: 14px 4px !important;
    }
    .main {
        margin-left: 62px !important;
    }
}
        .staff-logout-form {
            position: absolute;
            bottom: 145px;
            left: 18px;
            right: 18px;
        }

        .staff-logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 12px;
            border: 1px solid #ffffff35;
            border-radius: 11px;
            background: #ffffff12;
            color: #ffffff;
            font-size: 13px;
            cursor: pointer;
            text-align: left;
        }

        .staff-logout-button:hover {
            background: #087cf0;
        }

        .staff-logout-button i {
            width: 20px;
            text-align: center;
        }

        @media(max-width:700px) {
            .staff-logout-form {
                left: 8px;
                right: 8px;
                bottom: 100px;
            }

            .staff-logout-button {
                justify-content: center;
                padding: 14px 4px;
            }

            .staff-logout-button span {
                display: none;
            }
        }
</style>
</main>

</body>
</html>
