<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan | Booking.com</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f4f7fb; color: #263449; }
        .navbar { background: #003b95; color: white; padding: 18px 7%; display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; }
        .navbar h2 { font-size: 24px; }
        .navbar h2 span { color: #8dc5ff; }
        .navbar a { color: white; text-decoration: none; margin-left: 18px; font-size: 14px; }
        .navbar a:hover { text-decoration: underline; }
        .container { width: 88%; max-width: 1100px; margin: 38px auto; min-height: 65vh; }
        .header { margin-bottom: 25px; }
        .header h1 { color: #003b95; font-size: 28px; margin-bottom: 8px; }
        .header p { color: #68778b; font-size: 14px; }
        .booking-card { background: white; padding: 25px; border-radius: 13px; margin-bottom: 20px; box-shadow: 0 4px 18px rgba(20,50,90,.06); border: 1px solid #e7edf5; }
        .booking-top { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 22px; flex-wrap: wrap; }
        .booking-code { color: #003b95; font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .muted { color: #778397; font-size: 13px; }
        .status { display: inline-block; padding: 7px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .pending { background: #fff2cc; color: #8a6200; }
        .confirmed, .paid, .success, .issued { background: #dff5e8; color: #167344; }
        .cancelled, .failed, .rejected { background: #ffe3e3; color: #a52a2a; }
        .details { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 20px; }
        .detail-item small { color: #778397; display: block; margin-bottom: 7px; }
        .detail-item strong { font-size: 15px; }
        .price { color: #003b95; font-size: 20px !important; }
        .ticket-section { border-top: 1px solid #edf1f6; margin-top: 22px; padding-top: 18px; }
        .ticket-section h3 { color: #003b95; font-size: 16px; margin-bottom: 12px; }
        .ticket-list { display: grid; gap: 10px; }
        .ticket-item { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 13px 15px; background: #f5f9ff; border: 1px solid #e2ecf9; border-radius: 8px; }
        .ticket-number { color: #173f78; font-weight: 700; letter-spacing: .3px; }
        .print-info { color: #167344; font-size: 12px; margin-top: 8px; line-height: 1.6; }
        .print-info.not-printed { color: #8a6200; }
        .no-ticket { color: #778397; font-size: 13px; }
        .booking-footer { border-top: 1px solid #edf1f6; margin-top: 20px; padding-top: 18px; display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap; }
        .btn { background: #006ce4; color: white; padding: 11px 19px; border-radius: 7px; text-decoration: none; font-size: 14px; display: inline-block; border: none; }
        .btn:hover { background: #0054b8; }
        .paid-note { color: #167344; font-size: 13px; font-weight: 700; }
        .empty { background: white; padding: 50px 20px; text-align: center; border-radius: 12px; border: 1px solid #e7edf5; }
        .empty h3 { color: #003b95; margin-bottom: 10px; }
        .empty p { color: #68778b; margin-bottom: 20px; }
        footer { text-align: center; padding: 25px; color: #778397; font-size: 13px; }
        @media(max-width:650px) {
            .navbar { padding: 17px 5%; }
            .navbar a { margin-left: 0; margin-right: 13px; display: inline-block; margin-top: 10px; }
            .container { width: 92%; margin: 25px auto; }
            .details { grid-template-columns: 1fr; }
            .booking-card { padding: 19px; }
            .header h1 { font-size: 24px; }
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

    <main class="container">
        <div class="header">
            <h1>Riwayat Pemesanan</h1>
            <p>Pantau status pembayaran dan tiket penerbangan Anda.</p>
        </div>

        @if($bookings->count() > 0)
            @foreach($bookings as $booking)
                @php
                    $bookingStatus = strtolower($booking->status ?? 'pending');
                    $paymentStatus = strtolower($booking->payment_status ?? 'pending');
                    $isPaid = in_array($paymentStatus, ['paid', 'success']);
                @endphp

                <section class="booking-card">
                    <div class="booking-top">
                        <div>
                            <div class="booking-code">{{ $booking->booking_code }}</div>
                            <span class="muted">
                                Tanggal pemesanan:
                                {{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : '-' }}
                            </span>
                        </div>
                        <span class="status {{ $bookingStatus }}">{{ ucfirst($bookingStatus) }}</span>
                    </div>

                    <div class="details">
                        <div class="detail-item">
                            <small>Total Pembayaran</small>
                            <strong class="price">Rp {{ number_format((float) $booking->total_price, 0, ',', '.') }}</strong>
                        </div>
                        <div class="detail-item">
                            <small>Metode Pembayaran</small>
                            <strong>{{ $booking->payment_method ?? 'Belum dipilih' }}</strong>
                        </div>
                        <div class="detail-item">
                            <small>Status Pembayaran</small>
                            <strong><span class="status {{ $paymentStatus }}">{{ ucfirst($paymentStatus) }}</span></strong>
                        </div>
                        <div class="detail-item">
                            <small>Tanggal Pembayaran</small>
                            <strong>{{ $booking->paid_at ? \Carbon\Carbon::parse($booking->paid_at)->format('d M Y H:i') : 'Belum dibayar' }}</strong>
                        </div>
                    </div>

                    <div class="ticket-section">
                        <h3>Informasi Tiket</h3>
                        @php
                            $issuedTickets = $booking->tickets->filter(function ($ticket) {
                                return !empty($ticket->ticket_number);
                            });
                        @endphp

                        @if($issuedTickets->count() > 0)
                            <div class="ticket-list">
                                @foreach($issuedTickets as $ticket)
                                    <div class="ticket-item">
    <div>
        <div class="ticket-number">{{ $ticket->ticket_number }}</div>
        <span class="status {{ strtolower($ticket->ticket_status ?? 'issued') }}">
            {{ ucfirst($ticket->ticket_status ?? 'issued') }}
        </span>

        @if($ticket->printed_at)
            <div class="print-info">
                <strong>Sudah dicetak oleh {{ ucfirst($ticket->printed_by_role ?? 'petugas') }}</strong>
                @if($ticket->printed_by_name)
                    — {{ $ticket->printed_by_name }}
                @endif
                <br>
                <small>{{ \Carbon\Carbon::parse($ticket->printed_at)->format('d M Y, H:i') }}</small>
            </div>
        @else
            <div class="print-info not-printed">
                Belum dicetak oleh Staff atau Admin.
            </div>
        @endif
    </div>

    @if(($ticket->ticket_status ?? '') === 'issued' && $ticket->ticket_id)
        <a href="{{ route('customer.tickets.print', $ticket->ticket_id) }}"
           class="btn">Lihat / Cetak Tiket</a>
    @endif
</div>
                                @endforeach
                            </div>
                        @elseif($isPaid)
                            <p class="no-ticket">Pembayaran sudah berhasil. Tiket belum diterbitkan.</p>
                        @else
                            <p class="no-ticket">Nomor tiket akan tersedia setelah pembayaran dikonfirmasi oleh Admin atau Staff.</p>
                        @endif
                    </div>

                    <div class="booking-footer">
                        <span class="muted">Kode pemesanan: {{ $booking->booking_code }}</span>
                        @if(!$isPaid)
                            <a href="{{ route('customer.payment', $booking->id) }}" class="btn">Lanjutkan Pembayaran</a>
                        @else
                            <span class="paid-note">Pembayaran berhasil dikonfirmasi</span>
                        @endif
                    </div>
                </section>
            @endforeach
        @else
            <div class="empty">
                <h3>Belum Ada Pemesanan</h3>
                <p>Anda belum memiliki riwayat pemesanan tiket penerbangan.</p>
                <a href="{{ route('customer.booking') }}" class="btn">Cari Penerbangan</a>
            </div>
        @endif
    </main>

    <footer>&copy; {{ date('Y') }} Booking.com. Semua hak dilindungi.</footer>
</body>
</html>