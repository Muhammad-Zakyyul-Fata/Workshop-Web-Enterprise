<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Ticket Customer | BookingFlight</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 25px; background: #eef3f9; color: #263449; font-family: Arial, sans-serif; }
        .page { max-width: 850px; margin: 15px auto; }
        .actions { display: flex; justify-content: space-between; margin-bottom: 18px; }
        .btn { display: inline-block; padding: 11px 17px; border: 0; border-radius: 7px; background: #0875dc; color: white; text-decoration: none; cursor: pointer; }
        .ticket { background: white; border: 1px solid #dce5f0; border-radius: 13px; overflow: hidden; }
        .header { padding: 25px 30px; color: white; background: #063b91; display: flex; justify-content: space-between; }
        .brand { font-size: 23px; font-weight: bold; }
        .sub { margin-top: 6px; font-size: 12px; color: #d7e8ff; }
        .body { padding: 30px; }
        .number { color: #0875dc; font-size: 21px; font-weight: bold; }
        .muted { color: #64748b; font-size: 13px; margin-top: 7px; }
        .flight { display: grid; grid-template-columns: 1fr auto 1fr; gap: 15px; align-items: center; background: #f5f9ff; border: 1px solid #e5edf8; border-radius: 12px; padding: 25px 18px; margin: 25px 0; }
        .code { font-size: 29px; font-weight: bold; color: #173d72; }
        .airport { color: #64748b; font-size: 12px; margin-top: 5px; }
        .time { font-size: 13px; margin-top: 10px; font-weight: bold; }
        .middle { text-align: center; color: #0875dc; font-size: 13px; }
        .right { text-align: right; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; padding: 24px 0; border-top: 1px dashed #dbe3ed; }
        .label { color: #94a3b8; font-size: 11px; text-transform: uppercase; margin-bottom: 7px; }
        .value { font-size: 14px; font-weight: bold; overflow-wrap: anywhere; }
        .footer { padding: 20px; text-align: center; background: #f7f9fc; color: #8795a8; font-size: 12px; }
        @media(max-width:600px) {
            body { padding: 10px; }
            .header, .body { padding: 20px; }
            .flight { gap: 6px; padding: 18px 10px; }
            .code { font-size: 22px; }
            .grid { gap: 17px 10px; }
        }
        @media print {
            @page { size: A4; margin: 12mm; }
            body { padding: 0; background: white; }
            .page { margin: 0; max-width: none; }
            .actions { display: none; }
            .ticket { border-radius: 0; }
            .header, .flight, .footer {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="actions">
        <a class="btn" href="{{ route('customer.bookings') }}">Kembali</a>
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="ticket">
        <div class="header">
            <div>
                <div class="brand">BookingFlight</div>
                <div class="sub">E-Ticket Penerbangan</div>
            </div>
            <strong>BOARDING TICKET</strong>
        </div>

        <div class="body">
            <div class="number">{{ $ticket->ticket_number }}</div>
            <div class="muted">Kode Booking: <strong>{{ $ticket->booking_code }}</strong></div>

            <div class="flight">
                <div>
                    <div class="code">{{ $ticket->departure_code ?? '---' }}</div>
                    <div class="airport">{{ $ticket->departure_airport ?? '-' }}</div>
                    <div class="time">
                        {{ $ticket->departure_time ? \Carbon\Carbon::parse($ticket->departure_time)->format('d M Y, H:i') : '-' }}
                    </div>
                </div>
                <div class="middle">✈<br>Perjalanan</div>
                <div class="right">
                    <div class="code">{{ $ticket->arrival_code ?? '---' }}</div>
                    <div class="airport">{{ $ticket->arrival_airport ?? '-' }}</div>
                    <div class="time">
                        {{ $ticket->arrival_time ? \Carbon\Carbon::parse($ticket->arrival_time)->format('d M Y, H:i') : '-' }}
                    </div>
                </div>
            </div>

            <div class="grid">
                <div><div class="label">Nama Penumpang</div><div class="value">{{ $ticket->passenger_name ?? '-' }}</div></div>
                <div><div class="label">Nomor Identitas</div><div class="value">{{ $ticket->identity_number ?? '-' }}</div></div>
                <div><div class="label">Maskapai</div><div class="value">{{ $ticket->airline_name ?? '-' }}</div></div>
                <div><div class="label">Nomor Penerbangan</div><div class="value">{{ $ticket->flight_number ?? '-' }}</div></div>
                <div><div class="label">Nomor Kursi</div><div class="value">{{ $ticket->seat_number ?? '-' }}</div></div>
                <div><div class="label">Kelas Penerbangan</div><div class="value">{{ $ticket->seat_class ? ucwords(str_replace('_', ' ', $ticket->seat_class)) : '-' }}</div></div>
                <div><div class="label">Status Tiket</div><div class="value">{{ ucfirst($ticket->ticket_status) }}</div></div>
                <div><div class="label">Status Booking</div><div class="value">{{ ucfirst($ticket->booking_status ?? 'confirmed') }}</div></div>
            </div>

            <p class="muted">
                Tunjukkan e-ticket dan identitas diri kepada petugas maskapai saat diperlukan.
                Simpan tiket ini sebagai bukti pemesanan penerbangan.
            </p>
        </div>

        <div class="footer">
            BookingFlight — E-Ticket diterbitkan secara elektronik.
        </div>
    </div>
</div>
</body>
</html>