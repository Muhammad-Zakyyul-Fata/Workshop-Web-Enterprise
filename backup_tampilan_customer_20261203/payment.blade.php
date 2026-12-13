
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | Booking.com</title>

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
        }

        nav h2 { font-size: 23px; }

        nav a {
            color: white;
            text-decoration: none;
        }

        nav a:hover { text-decoration: underline; }

        .container {
            max-width: 750px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        h1 {
            color: #003b95;
            margin-bottom: 10px;
            font-size: 27px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .success, .error, .pending {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .pending {
            background: #fff7ed;
            color: #9a3412;
        }

        .booking-code {
            background: #eff6ff;
            padding: 18px;
            border-radius: 9px;
            margin: 18px 0;
        }

        .booking-code small {
            display: block;
            color: #64748b;
            margin-bottom: 8px;
        }

        .booking-code strong {
            font-size: 22px;
            color: #003b95;
            word-break: break-word;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail span { color: #64748b; }
        .detail strong { text-align: right; }

        h2 {
            font-size: 19px;
            color: #172554;
            margin-bottom: 17px;
        }

        .method {
            display: block;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .method:hover {
            border-color: #0071c2;
            background: #f0f7ff;
        }

        .method input {
            margin-right: 10px;
            accent-color: #003b95;
        }

        .method strong { color: #172554; }

        .method small {
            display: block;
            color: #64748b;
            margin: 7px 0 0 26px;
            line-height: 1.5;
        }

        .total {
            color: #003b95;
            font-size: 22px;
            font-weight: bold;
            margin-top: 18px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #003b95;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            margin-top: 18px;
            transition: .2s;
        }

        .btn:hover { background: #002f75; }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #003b95;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover { text-decoration: underline; }

        @media(max-width: 550px) {
            .container { margin: 25px auto; }
            .card { padding: 20px; }
            .detail { flex-direction: column; }
            .detail strong { text-align: left; }
            h1 { font-size: 23px; }
        }
    </style>
</head>

<body>

<nav>
    <h2>Booking.com</h2>
    <a href="{{ route('customer.bookings') }}">Pesanan Saya</a>
</nav>

<div class="container">

    <h1>Pembayaran Pemesanan</h1>
    <p class="subtitle">
        Periksa rincian pemesanan dan pilih metode pembayaran.
    </p>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h2>Detail Pemesanan</h2>

        <div class="booking-code">
            <small>Kode Pemesanan</small>
            <strong>{{ $booking->booking_code }}</strong>
        </div>

        <div class="detail">
            <span>Tanggal Pemesanan</span>
            <strong>
                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y H:i') }}
            </strong>
        </div>

        <div class="detail">
            <span>Status Booking</span>
            <strong>{{ ucfirst($booking->status) }}</strong>
        </div>

        <div class="detail">
            <span>Metode Pembayaran</span>
            <strong>{{ $payment->payment_method ?? 'Belum dipilih' }}</strong>
        </div>

        <div class="detail">
            <span>Status Pembayaran</span>
            <strong>{{ $payment ? ucfirst($payment->status) : 'Tidak tersedia' }}</strong>
        </div>

        <div class="detail">
            <span>Harga Awal</span>
            <strong>
                Rp {{ number_format((float) ($booking->original_price ?? $booking->total_price), 0, ',', '.') }}
            </strong>
        </div>

        @if ((float) ($booking->discount_amount ?? 0) > 0)
            <div class="detail">
                <span>Diskon Promo ({{ $booking->promotion_code }})</span>
                <strong style="color:#16a34a;">
                    - Rp {{ number_format((float) $booking->discount_amount, 0, ',', '.') }}
                </strong>
            </div>
        @endif

        <div class="total">
            Total: Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}
        </div>
    </div>

    @if ($payment && $payment->status === 'pending' && $booking->status === 'pending')
        <div class="card">
            <h2>Gunakan Kode Promo</h2>

            @if (!empty($booking->promotion_code))
                <div class="success">
                    Promo <strong>{{ $booking->promotion_code }}</strong> berhasil digunakan.
                    <br>
                    Diskon Rp {{ number_format((float) $booking->discount_amount, 0, ',', '.') }}.
                </div>

                <form action="{{ route('customer.promo.remove', ['id' => $booking->id]) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus kode promo ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn" style="background:#dc3545;">
                        Hapus Promo
                    </button>
                </form>
            @else
                <p style="color:#64748b; margin-bottom:15px;">
                    Masukkan kode promo untuk mendapatkan potongan harga.
                </p>

                <form action="{{ route('customer.promo.apply', ['id' => $booking->id]) }}"
                      method="POST">
                    @csrf

                    <input type="text"
                           name="code"
                           value="{{ old('code') }}"
                           placeholder="Masukkan kode promo"
                           maxlength="50"
                           required
                           style="width:100%; padding:13px; border:1px solid #cbd5e1; border-radius:7px; text-transform:uppercase;">

                    <button type="submit" class="btn">
                        Gunakan Promo
                    </button>
                </form>
            @endif
        </div>
    @endif

    <div class="card">
        <h2>Metode Pembayaran</h2>

        @if (!$payment)

            <div class="error">
                Data pembayaran tidak ditemukan. Silakan hubungi Staff.
            </div>

        @elseif ($payment->status === 'pending' && $booking->status === 'pending')

            <form action="{{ route('customer.payment.store', ['id' => $booking->id]) }}" method="POST">
                @csrf

                <label class="method">
                    <input
                        type="radio"
                        name="payment_method"
                        value="Bank Transfer"
                        {{ old('payment_method', $payment->payment_method) === 'Bank Transfer' ? 'checked' : '' }}
                        required
                    >
                    <strong>Transfer Bank</strong>
                    <small>Pembayaran melalui transfer bank.</small>
                </label>

                <label class="method">
                    <input
                        type="radio"
                        name="payment_method"
                        value="Virtual Account"
                        {{ old('payment_method', $payment->payment_method) === 'Virtual Account' ? 'checked' : '' }}
                    >
                    <strong>Virtual Account</strong>
                    <small>Pembayaran melalui nomor virtual account.</small>
                </label>

                <label class="method">
                    <input
                        type="radio"
                        name="payment_method"
                        value="E-Wallet"
                        {{ old('payment_method', $payment->payment_method) === 'E-Wallet' ? 'checked' : '' }}
                    >
                    <strong>E-Wallet</strong>
                    <small>Pembayaran melalui dompet digital.</small>
                </label>

                <button type="submit" class="btn">
                    Simpan Pembayaran
                </button>
            </form>

        @elseif (in_array($payment->status, ['paid', 'success']))

            <div class="success">
                Pembayaran sudah dikonfirmasi.
                Silakan menunggu proses penerbitan tiket oleh Staff.
            </div>

        @else

            <div class="pending">
                Metode pembayaran:
                <strong>{{ $payment->payment_method ?? 'Belum dipilih' }}</strong>

                <br>

                Status pembayaran:
                <strong>{{ ucfirst($payment->status) }}</strong>

                <br><br>

                Pemesanan sedang menunggu verifikasi Staff.
            </div>

        @endif

        
        <a href="{{ route('customer.bookings') }}" class="back-link">
            &larr; Kembali ke Riwayat Pemesanan
        </a>
    </div>
</main>
</body>
</html>