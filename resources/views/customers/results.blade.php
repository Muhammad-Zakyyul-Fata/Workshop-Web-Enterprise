
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Pencarian Penerbangan | Booking.com</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            color: #262f3d;
        }

        nav {
            background: #003b95;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            font-size: 24px;
            font-weight: bold;
        }

        nav div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .logout-button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 9px;
            color: #003b95;
        }

        .page-title p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .summary {
            background: white;
            border-radius: 12px;
            padding: 23px;
            margin-bottom: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .summary-item small {
            display: block;
            color: #64748b;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .summary-item strong {
            font-size: 15px;
            color: #172554;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .section-title {
            margin: 30px 0 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .section-title h2 {
            font-size: 21px;
            color: #172554;
        }

        .flight-count {
            color: #64748b;
            font-size: 14px;
        }

        .flight-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 22px;
            transition: 0.2s;
        }

        .flight-card:hover {
            border-color: #0071c2;
            box-shadow: 0 4px 15px rgba(0,59,149,0.08);
        }

        .flight-card.selected {
            border: 2px solid #0071c2;
            background: #f0f7ff;
        }

        .airline {
            min-width: 160px;
        }

        .airline strong {
            display: block;
            font-size: 16px;
            margin-bottom: 8px;
            color: #172554;
        }

        .airline small {
            display: block;
            color: #64748b;
            line-height: 1.7;
            font-size: 12px;
        }

        .route {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            text-align: center;
        }

        .route-time strong {
            display: block;
            font-size: 21px;
            margin-bottom: 7px;
            color: #172554;
        }

        .route-time small {
            color: #64748b;
            font-size: 12px;
            display: block;
            margin-bottom: 5px;
        }

        .route-line {
            color: #0071c2;
            font-size: 13px;
            text-align: center;
            min-width: 100px;
        }

        .route-line div {
            font-size: 20px;
            letter-spacing: 1px;
        }

        .price {
            min-width: 175px;
            text-align: right;
        }

        .price strong {
            display: block;
            color: #003b95;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .price small {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .choose {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            font-size: 13px;
            cursor: pointer;
            color: #003b95;
            font-weight: bold;
        }

        .choose input {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: #0071c2;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 12px;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            margin-bottom: 10px;
            color: #334155;
            font-size: 20px;
        }

        .empty p {
            font-size: 14px;
            line-height: 1.7;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px 0 45px;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 14px 23px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-back:hover {
            background: #cbd5e1;
        }

        .btn-next {
            background: #003b95;
            color: white;
        }

        .btn-next:hover {
            background: #002f75;
        }

        .btn-next:disabled {
            background: #94a3b8;
            opacity: 0.6;
            cursor: not-allowed;
        }

        footer {
            background: #003b95;
            color: white;
            padding: 22px;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .flight-card {
                flex-wrap: wrap;
            }

            .airline {
                width: 100%;
            }

            .route {
                flex: 1;
            }

            .price {
                min-width: 100%;
                text-align: left;
                border-top: 1px solid #e2e8f0;
                padding-top: 17px;
            }

            .choose {
                justify-content: flex-start;
            }
        }

        @media (max-width: 650px) {
            nav {
                padding: 16px 5%;
            }

            nav div {
                gap: 12px;
            }

            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .flight-card {
                flex-direction: column;
                align-items: stretch;
            }

            .route {
                justify-content: space-between;
                gap: 8px;
            }

            .route-line {
                min-width: 55px;
            }

            .route-line div {
                font-size: 15px;
            }

            .actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn {
                text-align: center;
            }
        }

        @media (max-width: 450px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .route-time strong {
                font-size: 18px;
            }

            .route-time small {
                font-size: 11px;
            }

            .page-title h1 {
                font-size: 23px;
            }

            .section-title h2 {
                font-size: 18px;
            }
        }
    
/* ===== NAVBAR CUSTOMER SERAGAM BOOKING.COM ===== */
.navbar {
    width: 100%;
    min-height: 74px;
    padding: 13px 7% !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 20px;
    flex-wrap: wrap;
    background: #ffffff !important;
    color: #173b70 !important;
    border-bottom: 1px solid #e8eef7;
    box-shadow: 0 3px 16px rgba(15, 45, 85, 0.07);
    position: relative;
    z-index: 20;
}

.navbar .brand {
    color: #003b95 !important;
    font-size: 27px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    letter-spacing: -0.8px;
    white-space: nowrap;
}

.navbar .brand span {
    color: #087cf0 !important;
}

.navbar .nav-links {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end;
    gap: 10px !important;
    flex-wrap: wrap;
}

.navbar .nav-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 15px;
    color: #334155 !important;
    background: transparent;
    border-radius: 9px;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    transition: .2s ease;
    margin: 0 !important;
}

.navbar .nav-links a:hover,
.navbar .nav-links a.active {
    color: #006ce4 !important;
    background: #eaf3ff !important;
}

.navbar .logout-form {
    display: inline-flex !important;
    margin: 0 !important;
}

.navbar .logout-button,
.navbar .logout {
    padding: 10px 19px !important;
    color: #dc3545 !important;
    background: #ffffff !important;
    border: 1px solid #f2cbd0 !important;
    border-radius: 9px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    cursor: pointer;
    transition: .2s ease;
}

.navbar .logout-button:hover,
.navbar .logout:hover {
    color: #ffffff !important;
    background: #dc3545 !important;
}

@media (max-width: 700px) {
    .navbar {
        padding: 14px 5% !important;
        justify-content: center !important;
    }

    .navbar .brand {
        width: 100%;
        text-align: center;
        font-size: 24px !important;
    }

    .navbar .nav-links {
        width: 100%;
        justify-content: center;
        gap: 5px !important;
    }

    .navbar .nav-links a {
        padding: 9px 10px;
        font-size: 12px !important;
    }

    .navbar .logout-button {
        padding: 9px 13px !important;
        font-size: 12px !important;
    }
}
</style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
    <a href="{{ route('customer.dashboard') }}" class="brand">
        Booking<span>.com</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('customer.dashboard') }}"
           class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('customer.booking') }}"
           class="{{ request()->routeIs('customer.booking', 'customer.flights.*', 'customer.passengers') ? 'active' : '' }}">
            Cari Tiket
        </a>

        <a href="{{ route('customer.bookings') }}"
           class="{{ request()->routeIs('customer.bookings', 'customer.payment*') ? 'active' : '' }}">
            Pemesanan Saya
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</nav>

    <div class="container">

        {{-- JUDUL HALAMAN --}}
        <div class="page-title">
            <h1>Hasil Pencarian Penerbangan</h1>

            <p>
                Pilih penerbangan yang sesuai dengan jadwal
                dan kebutuhan perjalananmu.
            </p>
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- RINGKASAN PENCARIAN --}}
        @php
            $originId = $search['origin'] ?? null;
            $destinationId = $search['destination'] ?? null;
            $departureDate = $search['departure_date'] ?? null;
            $adults = $search['adults'] ?? 1;

            // Controller menggunakan seat_class, bukan travel_class.
            $seatClass = $search['seat_class']
                ?? $search['travel_class']
                ?? 'economy';

            $seatClassLabels = [
                'economy' => 'Economy',
                'premium_economy' => 'Premium Economy',
                'business' => 'Business',
                'first' => 'First Class',
            ];
        @endphp

        <div class="summary">

            <div class="summary-item">
                <small>Bandara Asal</small>

                <strong>
                    {{ $airports[$originId]->name ?? '-' }}
                </strong>
            </div>

            <div class="summary-item">
                <small>Bandara Tujuan</small>

                <strong>
                    {{ $airports[$destinationId]->name ?? '-' }}
                </strong>
            </div>

            <div class="summary-item">
                <small>Tanggal Keberangkatan</small>

                <strong>
                    {{ $departureDate
                        ? \Carbon\Carbon::parse($departureDate)->format('d M Y')
                        : '-' }}
                </strong>
            </div>

            <div class="summary-item">
                <small>Jumlah Penumpang</small>

                <strong>
                    {{ $adults }} Orang
                </strong>
            </div>

            <div class="summary-item">
                <small>Kelas Penerbangan</small>

                <strong>
                    {{ $seatClassLabels[$seatClass] ?? ucwords(str_replace('_', ' ', $seatClass)) }}
                </strong>
            </div>

            <div class="summary-item">
                <small>Jenis Perjalanan</small>

                <strong>Sekali Jalan</strong>
            </div>

        </div>

        {{-- FORM PILIH PENERBANGAN --}}
        <form action="{{ route('customer.flights.select') }}"
              method="POST">

            @csrf

            <div class="section-title">

                <h2>Penerbangan Tersedia</h2>

                <span class="flight-count">
                    {{ $outboundFlights->count() }} penerbangan ditemukan
                </span>

            </div>

            {{-- DAFTAR PENERBANGAN --}}
            @forelse ($outboundFlights as $flight)

                <div class="flight-card">

                    {{-- INFORMASI MASKAPAI --}}
                    <div class="airline">

                        <strong>
                            {{ $flight->airline->name ?? 'Maskapai' }}
                        </strong>

                        <small>
                            {{ $flight->flight_number ?? '-' }}
                        </small>

                        <small>
                            {{ $flight->aircraft->name ?? 'Pesawat' }}
                        </small>

                    </div>

                    {{-- INFORMASI RUTE --}}
                    <div class="route">

                        {{-- KEBERANGKATAN --}}
                        <div class="route-time">

                            <strong>
                                {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                            </strong>

                            <small>
                                {{ $flight->departureAirport->code ?? '-' }}
                            </small>

                            <small>
                                {{ \Carbon\Carbon::parse($flight->departure_time)->format('d M Y') }}
                            </small>

                        </div>

                        {{-- GARIS PENERBANGAN --}}
                        <div class="route-line">

                            <div>──────────</div>

                            <small>Penerbangan</small>

                        </div>

                        {{-- KEDATANGAN --}}
                        <div class="route-time">

                            <strong>
                                {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                            </strong>

                            <small>
                                {{ $flight->arrivalAirport->code ?? '-' }}
                            </small>

                            <small>
                                {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d M Y') }}
                            </small>

                        </div>

                    </div>

                    {{-- HARGA DAN PILIHAN --}}
                    <div class="price">

                        <strong>
                            Rp {{ number_format((float) $flight->price, 0, ',', '.') }}
                        </strong>

                        <small>Harga per penumpang</small>

                        <label class="choose">

                            <input
                                type="radio"
                                name="outbound_flight_id"
                                value="{{ $flight->id }}"
                                {{ (string) old('outbound_flight_id') === (string) $flight->id ? 'checked' : '' }}
                                required
                            >

                            Pilih penerbangan

                        </label>

                    </div>

                </div>

            @empty

                {{-- JIKA TIDAK ADA PENERBANGAN --}}
                <div class="empty">

                    <div class="empty-icon">✈️</div>

                    <h3>Tidak Ada Penerbangan Tersedia</h3>

                    <p>
                        Maaf, belum tersedia jadwal penerbangan
                        untuk rute dan tanggal yang kamu pilih.
                    </p>

                    <p style="margin-top: 8px;">
                        Silakan coba tanggal atau tujuan penerbangan lainnya.
                    </p>

                </div>

            @endforelse

            {{-- TOMBOL AKSI --}}
            <div class="actions">

                <a href="{{ route('customer.booking') }}"
                   class="btn btn-back">

                    ← Kembali ke Pencarian

                </a>

                <button
                    type="submit"
                    class="btn btn-next"
                    @if ($outboundFlights->isEmpty())
                        disabled
                    @endif
                >

                    Lanjutkan Pemesanan →

                </button>

            </div>

        </form>

    </div>

    {{-- FOOTER --}}
    <footer>
        © {{ date('Y') }} Booking.com. Semua Hak Dilindungi.
    </footer>

    {{-- JAVASCRIPT PILIH PENERBANGAN --}}
    <script>
        document.querySelectorAll(
            'input[name="outbound_flight_id"]'
        ).forEach(function (radio) {

            radio.addEventListener('change', function () {

                document.querySelectorAll('.flight-card')
                    .forEach(function (card) {
                        card.classList.remove('selected');
                    });

                this.closest('.flight-card')
                    .classList.add('selected');

            });

            if (radio.checked) {
                radio.closest('.flight-card')
                    .classList.add('selected');
            }

        });
    </script>

</body>
</html>
