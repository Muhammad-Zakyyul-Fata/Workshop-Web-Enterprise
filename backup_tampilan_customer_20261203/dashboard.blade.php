
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Customer | Booking Flight</title>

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
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .brand {
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
        }

        .brand span {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 27px;
        }

        .nav-links a {
            color: #334155;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links .active {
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
            background: linear-gradient(
                120deg,
                #003b95,
                #006ce4 65%,
                #258cf5
            );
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
            background: rgba(255,255,255,0.16);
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
            max-width: 620px;
        }

        .hero-plane {
            position: absolute;
            right: 10%;
            top: 35px;
            font-size: 115px;
            opacity: 0.2;
            transform: rotate(-12deg);
        }

        /* CONTAINER */
        .container {
            width: 86%;
            max-width: 1150px;
            margin: -65px auto 50px;
            position: relative;
            z-index: 2;
        }

        /* WELCOME */
        .welcome-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 8px 30px rgba(15,23,42,0.07);
            margin-bottom: 38px;
        }

        .welcome-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .welcome-card h2 {
            color: var(--primary);
            font-size: 24px;
        }

        .welcome-tag {
            background: #eaf3ff;
            color: var(--secondary);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .welcome-card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        /* BUTTON */
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--secondary);
            color: white;
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.25s;
        }

        .button:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        /* SECTION */
        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 5px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* STATISTIK CUSTOMER */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px;
            margin: 25px 0 38px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 5px 18px rgba(0, 35, 90, 0.05);
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stat-card strong {
            display: block;
            color: var(--primary);
            font-size: 30px;
            font-weight: 800;
        }
        /* PROMO DISKON */
        .promo-section {
            margin-bottom: 38px;
        }

        .promo-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .promo-card {
            position: relative;
            overflow: hidden;
            padding: 27px;
            border-radius: 16px;
            color: white;
            background: linear-gradient(120deg, #003b95, #087cf0);
            box-shadow: 0 7px 20px rgba(0, 59, 149, 0.13);
        }

        .promo-card:nth-child(even) {
            background: linear-gradient(120deg, #0756bc, #18a0d8);
        }

        .promo-card::after {
            content: "✈";
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 75px;
            opacity: 0.13;
            transform: rotate(-15deg);
        }

        .promo-label {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            background: rgba(255,255,255,0.18);
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .promo-discount {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 7px;
        }

        .promo-card h3 {
            font-size: 19px;
            margin-bottom: 9px;
        }

        .promo-card p {
            font-size: 13px;
            color: #e3efff;
            margin-bottom: 17px;
            max-width: 350px;
        }

        .promo-code {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 13px;
            border-radius: 8px;
            background: white;
            color: #003b95;
            font-weight: bold;
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        .promo-code button {
            border: none;
            background: transparent;
            color: #006ce4;
            font-weight: bold;
            cursor: pointer;
            font-size: 12px;
        }

        .promo-code button:hover {
            text-decoration: underline;
        }

        .promo-period {
            display: block;
            margin-top: 14px;
            font-size: 11px;
            color: #dceaff;
        }

        .promo-empty {
            background: white;
            border: 1px solid #edf1f7;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            color: var(--muted);
        }

        .promo-empty h3 {
            color: var(--primary);
            margin-bottom: 7px;
        }

        /* FEATURES */
        .features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .feature-card {
            display: block;
            background: white;
            padding: 28px 25px;
            min-height: 245px;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(15,23,42,0.035);
            text-decoration: none;
            color: inherit;
            border: 1px solid #edf1f7;
            transition: 0.25s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            border-color: #b9d8ff;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg,#eaf3ff,#d6e9ff);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 17px;
        }

        .feature-link {
            color: var(--secondary);
            font-size: 13px;
            font-weight: bold;
        }

        /* JADWAL PENERBANGAN */
        .schedule-section {
            margin-top: 40px;
        }

        /* FILTER TANGGAL */
        .date-filter {
            background: white;
            padding: 23px;
            border-radius: 15px;
            margin-bottom: 22px;
            border: 1px solid #edf1f7;
            box-shadow: 0 4px 16px rgba(15,23,42,0.035);
        }

        .date-filter label {
            display: block;
            color: var(--primary);
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .date-filter-form {
            display: flex;
            align-items: end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .date-filter input {
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            min-width: 230px;
            outline: none;
        }

        .date-filter input:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(0,108,228,0.1);
        }

        .date-filter-info {
            color: var(--muted);
            font-size: 12px;
            margin-top: 12px;
        }

        .schedule-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 16px;
            border: 1px solid #edf1f7;
            box-shadow: 0 4px 16px rgba(15,23,42,0.035);
        }

        .schedule-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .airline {
            color: var(--primary);
            font-weight: bold;
            font-size: 16px;
        }

        .flight-number {
            color: var(--muted);
            font-size: 12px;
        }

        .schedule-route {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            gap: 15px;
        }

        .route-point h3 {
            color: var(--primary);
            font-size: 23px;
        }

        .route-point p {
            color: var(--muted);
            font-size: 12px;
        }

        .route-point small {
            color: #334155;
            font-size: 12px;
        }

        .route-line {
            text-align: center;
            color: var(--secondary);
            font-size: 13px;
        }

        .route-line span {
            display: block;
            border-top: 2px dashed #b8d5f8;
            margin: 8px 0;
        }

        .schedule-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            border-top: 1px solid #edf1f7;
            padding-top: 17px;
            margin-top: 20px;
        }

        .price {
            color: var(--primary);
            font-size: 19px;
            font-weight: bold;
        }

        .price small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            color: var(--muted);
        }

        .empty-state {
            background: white;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            color: var(--muted);
            border: 1px solid #edf1f7;
        }

        .empty-state h3 {
            color: var(--primary);
            margin-bottom: 8px;
        }

        /* QUICK BOOKING */
        .quick-booking {
            margin-top: 32px;
            padding: 35px;
            border-radius: 16px;
            background: linear-gradient(110deg,#e4efff,#f0f6ff);
            border: 1px solid #dceaff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .quick-booking h2 {
            color: var(--primary);
            font-size: 23px;
            margin-bottom: 8px;
        }

        .quick-booking p {
            color: #52647b;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: white;
            text-align: center;
            padding: 25px 15px;
            color: var(--muted);
            font-size: 13px;
            border-top: 1px solid #e9eef5;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .features {
                grid-template-columns: repeat(2,1fr);
            }

            .hero-plane {
                right: 5%;
                font-size: 85px;
            }
        }

        @media (max-width: 700px) {
            .promo-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .nav-links {
                gap: 14px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .brand {
                font-size: 22px;
            }

            .hero {
                padding: 50px 6% 100px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 14px;
            }

            .hero-plane {
                right: 5%;
                top: 15px;
                font-size: 65px;
            }

            .container {
                width: 92%;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .welcome-card {
                padding: 23px;
            }

            .feature-card {
                min-height: auto;
            }

            .schedule-card {
                padding: 18px;
            }

            .schedule-route {
                gap: 8px;
            }

            .route-point h3 {
                font-size: 19px;
            }

            .quick-booking {
                padding: 25px;
            }

            .date-filter input {
                width: 100%;
                min-width: 0;
            }

            .date-filter-form .button {
                width: 100%;
            }

            .promo-card {
                padding: 22px;
            }

            .promo-discount {
                font-size: 31px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="brand">
            Booking<span>Flight</span>
        </div>

        <div class="nav-links">

            <a href="{{ route('customer.dashboard') }}" class="active">
                Dashboard
            </a>

            <a href="{{ route('customer.booking') }}">
                Cari Tiket
            </a>

            <a href="{{ route('customer.bookings') }}">
                Pemesanan Saya
            </a>

            <form action="{{ route('logout') }}"
                  method="POST"
                  style="display:inline;">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>

    </nav>


    <!-- HERO -->
    <section class="hero">

        <div class="hero-plane">✈</div>

        <div class="hero-content">

            <span class="hero-label">
                ✦ YOUR JOURNEY STARTS HERE
            </span>

            <h1>
                Selamat Datang,<br>
                {{ Auth::user()->name }}!
            </h1>

            <p>
                Temukan pengalaman perjalanan yang lebih mudah dan nyaman.
                Lihat jadwal penerbangan yang tersedia dan pesan tiket
                sesuai tujuan perjalananmu.
            </p>

        </div>

    </section>


    <!-- MAIN CONTENT -->
    <main class="container">

        <!-- WELCOME CARD -->
        <section class="welcome-card">

            <div class="welcome-top">

                <h2>Dashboard Customer</h2>

                <span class="welcome-tag">
                    ✈ Customer Area
                </span>

            </div>

            <p>
                Selamat datang di Booking Flight. Kamu dapat melihat
                jadwal penerbangan yang tersedia secara langsung,
                mencari tiket, dan mengelola pemesanan perjalananmu.
            </p>

            <a href="#jadwal" class="button">
                ✈ Lihat Jadwal Penerbangan
            </a>

        </section>


        <!-- STATISTIK PEMESANAN -->
        <section class="stats-grid">

            <div class="stat-card">
                <span>Total Pemesanan</span>
                <strong>{{ $totalBookings }}</strong>
            </div>

            <div class="stat-card">
                <span>Pemesanan Terkonfirmasi</span>
                <strong>{{ $confirmedBookings }}</strong>
            </div>

            <div class="stat-card">
                <span>Menunggu Verifikasi</span>
                <strong>{{ $pendingPayments }}</strong>
            </div>

            <div class="stat-card">
                <span>Tiket Diterbitkan</span>
                <strong>{{ $issuedTickets }}</strong>
            </div>

        </section>

        <!-- PROMO DISKON PERJALANAN -->
        <section class="promo-section">

            <div class="section-heading">

                <h2>🎁 Promo Diskon Perjalanan</h2>

                <p>
                    Nikmati berbagai penawaran spesial untuk perjalananmu.
                    Gunakan kode promo yang tersedia.
                </p>

            </div>

            @if(isset($promotions) && $promotions->count() > 0)

                <div class="promo-grid">

                    @foreach($promotions as $promo)

                        <div class="promo-card">

                            <span class="promo-label">
                                ✦ PROMO SPESIAL
                            </span>

                            <div class="promo-discount">
                                {{ number_format($promo->discount, 0, ',', '.') }}%
                            </div>

                            <h3>
                                {{ $promo->name }}
                            </h3>

                            <p>
                                Dapatkan potongan harga perjalanan
                                dengan menggunakan kode promo ini.
                            </p>

                            <div class="promo-code">

                                <span>
                                    {{ $promo->code }}
                                </span>

                                <button
                                    type="button"
                                    class="copy-promo"
                                    data-code="{{ $promo->code }}">
                                    Salin Kode
                                </button>

                            </div>

                            <span class="promo-period">
                                Berlaku:
                                {{ \Carbon\Carbon::parse($promo->start_date)->locale('id')->translatedFormat('d F Y') }}
                                sampai
                                {{ \Carbon\Carbon::parse($promo->end_date)->locale('id')->translatedFormat('d F Y') }}
                            </span>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="promo-empty">

                    <h3>Belum Ada Promo Aktif</h3>

                    <p>
                        Nantikan promo diskon perjalanan menarik
                        berikutnya dari Booking Flight.
                    </p>

                </div>

            @endif

        </section>


        <!-- LAYANAN -->
        <div class="section-heading">

            <h2>Layanan Kami</h2>

            <p>
                Semua kebutuhan perjalananmu tersedia dalam satu tempat.
            </p>

        </div>

        <section class="features">

            <a href="{{ route('customer.booking') }}"
               class="feature-card">

                <div class="feature-icon">✈️</div>

                <h3>Cari Penerbangan</h3>

                <p>
                    Cari penerbangan berdasarkan bandara asal,
                    tujuan, tanggal, dan jumlah penumpang.
                </p>

                <span class="feature-link">
                    Cari penerbangan →
                </span>

            </a>

            <a href="#jadwal" class="feature-card">

                <div class="feature-icon">📅</div>

                <h3>Lihat Jadwal</h3>

                <p>
                    Lihat jadwal keberangkatan dan kedatangan
                    penerbangan yang tersedia secara langsung.
                </p>

                <span class="feature-link">
                    Lihat jadwal sekarang →
                </span>

            </a>

            <a href="{{ route('customer.booking') }}"
               class="feature-card">

                <div class="feature-icon">💺</div>

                <h3>Pilih Kelas</h3>

                <p>
                    Tentukan kelas perjalanan yang sesuai dengan
                    kebutuhanmu, mulai dari Economy hingga First Class.
                </p>

                <span class="feature-link">
                    Pilih kelas →
                </span>

            </a>

        </section>


        <!-- JADWAL PENERBANGAN -->
        <section class="schedule-section" id="jadwal">

            <div class="section-heading">

                <h2>Jadwal Penerbangan Tersedia</h2>

                <p>
                    Jadwal penerbangan berdasarkan tanggal yang kamu pilih.
                </p>

            </div>


            <!-- FILTER TANGGAL -->
            <div class="date-filter">

                <form action="{{ route('customer.dashboard') }}"
                      method="GET"
                      class="date-filter-form">

                    <div>
                        <label for="departure_date">
                            Pilih Tanggal Keberangkatan
                        </label>

                        <input
                            type="date"
                            name="departure_date"
                            id="departure_date"
                            value="{{ $selectedDate }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                    </div>

                    <button type="submit" class="button">
                        Cari Jadwal
                    </button>

                    <a href="{{ route('customer.dashboard') }}"
                       class="button"
                       style="background:#64748b;">
                        Hari Ini
                    </a>

                </form>

                <p class="date-filter-info">
                    Secara otomatis menampilkan jadwal hari ini.
                    Pilih tanggal lain untuk melihat jadwal penerbangan berikutnya.
                </p>

            </div>


            <!-- INFORMASI TANGGAL -->
            <div class="section-heading">

                <h2>
                    Jadwal:
                    {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('l, d F Y') }}
                </h2>

                <p>
                    {{ $flights->count() }}
                    penerbangan tersedia pada tanggal tersebut.
                </p>

            </div>


            <!-- DAFTAR PENERBANGAN -->
            @forelse ($flights as $flight)

                <div class="schedule-card">

                    <div class="schedule-top">

                        <div>

                            <div class="airline">
                                ✈ {{ $flight->airline_name }}
                            </div>

                            <div class="flight-number">
                                Nomor penerbangan:
                                {{ $flight->flight_number }}
                            </div>

                        </div>

                    </div>


                    <div class="schedule-route">

                        <!-- BANDARA ASAL -->
                        <div class="route-point">

                            <h3>
                                {{ $flight->departure_code }}
                            </h3>

                            <p>
                                {{ $flight->departure_airport }}
                            </p>

                            <small>
                                {{ \Carbon\Carbon::parse($flight->departure_time)->format('d M Y, H:i') }}
                            </small>

                        </div>


                        <!-- GARIS PENERBANGAN -->
                        <div class="route-line">

                            <span></span>

                            <div>✈ Penerbangan</div>

                            <span></span>

                        </div>


                        <!-- BANDARA TUJUAN -->
                        <div class="route-point">

                            <h3>
                                {{ $flight->arrival_code }}
                            </h3>

                            <p>
                                {{ $flight->arrival_airport }}
                            </p>

                            <small>
                                {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d M Y, H:i') }}
                            </small>

                        </div>

                    </div>


                    <!-- HARGA DAN TOMBOL BOOKING -->
                    <div class="schedule-bottom">

                        <div class="price">

                            Rp {{ number_format($flight->price, 0, ',', '.') }}

                            <small>
                                Harga per penumpang
                            </small>

                        </div>

                        <a href="{{ route('customer.booking', [
                                'origin' => $flight->departure_airport_id,
                                'destination' => $flight->arrival_airport_id
                            ]) }}"
                           class="button">

                            Pesan Tiket →

                        </a>

                    </div>

                </div>

            @empty

                <div class="empty-state">

                    <h3>Belum Ada Jadwal Penerbangan</h3>

                    <p>
                        Tidak terdapat penerbangan yang tersedia pada
                        {{ \Carbon\Carbon::parse($selectedDate)->locale('id')->translatedFormat('l, d F Y') }}.
                    </p>

                    <p style="margin-top:10px;">
                        Silakan pilih tanggal keberangkatan lainnya
                        melalui kolom pencarian tanggal di atas.
                    </p>

                </div>

            @endforelse

        </section>


        <!-- QUICK BOOKING -->
        <section class="quick-booking">

            <div>

                <h2>Siap Memulai Perjalanan?</h2>

                <p>
                    Cari tiket pesawat dan temukan penerbangan
                    yang sesuai dengan rencana perjalananmu.
                </p>

            </div>

            <a href="{{ route('customer.booking') }}" class="button">
                Mulai Booking →
            </a>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        &copy; {{ date('Y') }} Booking Flight.
        Semua hak dilindungi.

    </footer>


    <!-- JAVASCRIPT SALIN KODE PROMO -->
    <script>
        document.querySelectorAll('.copy-promo').forEach(button => {

            button.addEventListener('click', async function () {

                const code = this.dataset.code;

                try {

                    await navigator.clipboard.writeText(code);

                    const originalText = this.innerText;

                    this.innerText = 'Tersalin!';

                    setTimeout(() => {
                        this.innerText = originalText;
                    }, 1800);

                } catch (error) {

                    window.prompt('Salin kode promo berikut:', code);

                }

            });

        });
    </script>

</body>
</html>
