
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penumpang | BookingFlight</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            color: #263247;
        }

        nav {
            background: #003b95;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        nav h2 {
            font-size: 23px;
        }

        nav div {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        h1 {
            color: #003b95;
            margin-bottom: 10px;
            font-size: 27px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .card h2 {
            font-size: 19px;
            color: #172554;
            margin-bottom: 20px;
        }

        .flight-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .flight-info small {
            display: block;
            color: #64748b;
            margin-bottom: 7px;
        }

        .flight-info strong {
            color: #172554;
            line-height: 1.5;
        }

        .passenger {
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 9px;
            margin-bottom: 17px;
        }

        .passenger:last-child {
            margin-bottom: 0;
        }

        .passenger h3 {
            color: #003b95;
            margin-bottom: 17px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0071c2;
            box-shadow: 0 0 0 2px rgba(0,113,194,.1);
        }

        .seat-note {
            font-size: 12px;
            color: #64748b;
            margin-top: 7px;
            line-height: 1.5;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 12px 0;
            color: #475569;
        }

        .price-row strong {
            color: #172554;
            text-align: right;
        }

        .total {
            border-top: 1px solid #e2e8f0;
            padding-top: 17px;
            margin-top: 17px;
            font-size: 20px;
            color: #003b95;
            font-weight: bold;
        }

        .total strong,
        .total span {
            color: #003b95;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .error-box ul {
            padding-left: 20px;
        }

        .success-box {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 40px;
        }

        .btn {
            padding: 13px 22px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: .2s;
        }

        .back {
            background: #e2e8f0;
            color: #334155;
        }

        .back:hover {
            background: #cbd5e1;
        }

        .submit {
            background: #003b95;
            color: white;
        }

        .submit:hover {
            background: #002f75;
        }

        footer {
            background: #003b95;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            .flight-info {
                grid-template-columns: 1fr 1fr;
            }

            .actions {
                flex-direction: column-reverse;
            }

            .btn {
                text-align: center;
                width: 100%;
            }

            nav {
                padding: 16px 5%;
            }

            .card {
                padding: 19px;
            }
        }

        @media(max-width: 400px) {
            .flight-info {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 23px;
            }

            .total {
                font-size: 17px;
            }

            .price-row {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

@php
    $adultCount = max(1, (int) ($search['adults'] ?? 1));

    $seatClass = $search['seat_class'] ?? 'economy';

    $seatClassLabels = [
        'economy' => 'Economy',
        'premium_economy' => 'Premium Economy',
        'business' => 'Business',
        'first' => 'First Class',
    ];

    $seatClassName = $seatClassLabels[$seatClass] ?? 'Economy';

    $pricePerPassenger = (float) $pricePerPassenger;
    $totalPrice = (float) $totalPrice;
@endphp

<nav>
    <h2>BookingFlight</h2>

    <div>
        <a href="{{ route('customer.dashboard') }}">Dashboard</a>

        <a href="{{ route('customer.booking') }}">
            Cari Penerbangan
        </a>

        <a href="{{ route('customer.bookings') }}">
            Pesanan Saya
        </a>

        <form action="{{ route('logout') }}" method="POST"
              style="display:inline;">
            @csrf
            <button type="submit"
                    style="background:none;border:none;color:white;cursor:pointer;font-size:14px;">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container">

    <h1>Data Penumpang</h1>

    <p class="subtitle">
        Lengkapi data penumpang dan pilih kursi untuk setiap penumpang.
    </p>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data yang kamu masukkan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="error-box">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="success-box">
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN PENERBANGAN --}}
    <div class="card">

        <h2>Ringkasan Penerbangan</h2>

        <div class="flight-info">

            <div>
                <small>Maskapai</small>
                <strong>{{ $flight->airline->name ?? '-' }}</strong>
            </div>

            <div>
                <small>Nomor Penerbangan</small>
                <strong>{{ $flight->flight_number ?? '-' }}</strong>
            </div>

            <div>
                <small>Pesawat</small>
                <strong>{{ $flight->aircraft->name ?? '-' }}</strong>
            </div>

            <div>
                <small>Keberangkatan</small>
                <strong>
                    {{ $flight->departureAirport->name ?? '-' }}
                    ({{ $flight->departureAirport->code ?? '-' }})
                </strong>
            </div>

            <div>
                <small>Tujuan</small>
                <strong>
                    {{ $flight->arrivalAirport->name ?? '-' }}
                    ({{ $flight->arrivalAirport->code ?? '-' }})
                </strong>
            </div>

            <div>
                <small>Tanggal Keberangkatan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($flight->departure_time)->format('d M Y') }}
                </strong>
            </div>

            <div>
                <small>Waktu Keberangkatan</small>
                <strong>
                    {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                </strong>
            </div>

            <div>
                <small>Jumlah Penumpang</small>
                <strong>{{ $adultCount }} Orang</strong>
            </div>

            <div>
                <small>Kelas Penerbangan</small>
                <strong>{{ $seatClassName }}</strong>
            </div>

        </div>
    </div>

    {{-- FORM PENUMPANG DAN KURSI --}}
    <form action="{{ route('customer.booking.store') }}" method="POST">

        @csrf

        <div class="card">

            <h2>Informasi Penumpang dan Pilihan Kursi</h2>

            @for ($i = 0; $i < $adultCount; $i++)

                <div class="passenger">

                    <h3>Penumpang {{ $i + 1 }}</h3>

                    <div class="form-group">
                        <label for="name_{{ $i }}">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="name_{{ $i }}"
                            name="passengers[{{ $i }}][name]"
                            value="{{ old('passengers.' . $i . '.name') }}"
                            placeholder="Masukkan nama lengkap sesuai identitas"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="identity_{{ $i }}">
                            Nomor Identitas
                        </label>

                        <input
                            type="text"
                            id="identity_{{ $i }}"
                            name="passengers[{{ $i }}][identity_number]"
                            value="{{ old('passengers.' . $i . '.identity_number') }}"
                            placeholder="Nomor KTP atau paspor"
                            maxlength="100"
                        >
                    </div>

                    <div class="form-group">
                        <label for="birth_{{ $i }}">
                            Tanggal Lahir
                        </label>

                        <input
                            type="date"
                            id="birth_{{ $i }}"
                            name="passengers[{{ $i }}][birth_date]"
                            value="{{ old('passengers.' . $i . '.birth_date') }}"
                            max="{{ now()->toDateString() }}"
                        >
                    </div>

                    {{-- PILIH KURSI --}}
                    <div class="form-group">

                        <label for="seat_{{ $i }}">
                            Pilih Kursi
                        </label>

                        <select
                            id="seat_{{ $i }}"
                            name="passengers[{{ $i }}][seat_id]"
                            required
                        >
                            <option value="">
                                -- Pilih Kursi --
                            </option>

                            @foreach ($availableSeats as $seat)
                                <option
                                    value="{{ $seat->id }}"
                                    {{ (string) old('passengers.' . $i . '.seat_id') === (string) $seat->id ? 'selected' : '' }}
                                >
                                    {{ $seat->seat_number }}
                                </option>
                            @endforeach

                        </select>

                        <p class="seat-note">
                            Daftar ini hanya menampilkan kursi yang masih tersedia
                            untuk kelas {{ $seatClassName }}.
                        </p>

                    </div>

                </div>

            @endfor

        </div>

        {{-- RINCIAN HARGA --}}
        <div class="card">

            <h2>Rincian Harga</h2>

            <div class="price-row">
                <span>Kelas Penerbangan</span>
                <strong>{{ $seatClassName }}</strong>
            </div>

            <div class="price-row">
                <span>Harga per Penumpang</span>
                <strong>
                    Rp {{ number_format($pricePerPassenger, 0, ',', '.') }}
                </strong>
            </div>

            <div class="price-row">
                <span>Jumlah Penumpang</span>
                <strong>{{ $adultCount }} orang</strong>
            </div>

            <div class="price-row total">
                <span>Total Pembayaran</span>
                <span>
                    Rp {{ number_format($totalPrice, 0, ',', '.') }}
                </span>
            </div>

            <p style="font-size:12px;color:#64748b;margin-top:12px;line-height:1.6;">
                Total pembayaran dihitung dari harga kelas penerbangan
                dikalikan jumlah penumpang.
            </p>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="actions">

            <a href="{{ route('customer.booking') }}" class="btn back">
                ← Kembali ke Pencarian
            </a>

            <button type="submit" class="btn submit">
                Konfirmasi Pemesanan →
            </button>

        </div>

    </form>

</div>

<footer>
    © {{ date('Y') }} BookingFlight. Semua Hak Dilindungi.
</footer>

</body>
</html>
