<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | Booking.com</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #eef3f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        .page {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-back {
            background: white;
            border: 1px solid #dce5f0;
            color: #334155;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-print {
            background: #0875dc;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .ticket {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 35px rgba(25, 60, 110, .10);
        }

        .ticket-header {
            background: linear-gradient(110deg, #063b91, #0875dc);
            color: white;
            padding: 25px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
        }

        .brand i {
            margin-right: 8px;
        }

        .header-label {
            font-size: 11px;
            color: #d7e8ff;
            margin-top: 5px;
        }

        .ticket-type {
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 7px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .ticket-body {
            padding: 30px 32px;
        }

        .section-label {
            color: #8a9ab1;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .ticket-number {
            font-size: 19px;
            font-weight: 800;
            color: #0875dc;
            margin-bottom: 5px;
        }

        .booking-code {
            font-size: 13px;
            color: #64748b;
        }

        .flight-panel {
            margin: 25px 0;
            background: #f5f9ff;
            border: 1px solid #e5edf8;
            border-radius: 13px;
            padding: 25px 20px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
        }

        .airport-code {
            font-size: 30px;
            font-weight: 800;
            color: #173d72;
        }

        .airport-name {
            color: #64748b;
            font-size: 11px;
            margin-top: 4px;
        }

        .flight-date {
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            margin-top: 9px;
        }

        .flight-line {
            text-align: center;
            color: #0875dc;
            min-width: 100px;
        }

        .flight-line i {
            font-size: 25px;
        }

        .flight-line div {
            font-size: 10px;
            color: #8a9ab1;
            margin-top: 7px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 23px 35px;
            padding: 25px 0;
            border-top: 1px dashed #dbe3ed;
            border-bottom: 1px dashed #dbe3ed;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 13px;
            color: #26364d;
            font-weight: 700;
            word-break: break-word;
        }

        .passenger-title {
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 18px;
        }

        .passenger-section {
            padding: 25px 0;
        }

        .status-issued {
            display: inline-block;
            padding: 7px 13px;
            background: #e5f8ef;
            color: #12865c;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 750;
        }

        .ticket-footer {
            background: #f7f9fc;
            padding: 20px 32px;
            text-align: center;
            color: #8795a8;
            font-size: 11px;
        }

        .notice {
            font-size: 11px;
            color: #64748b;
            line-height: 1.7;
            margin-top: 18px;
        }

        @media(max-width: 600px) {
            .ticket-header {
                padding: 20px;
            }

            .ticket-body {
                padding: 22px 18px;
            }

            .flight-panel {
                padding: 20px 10px;
                gap: 5px;
            }

            .airport-code {
                font-size: 23px;
            }

            .flight-line {
                min-width: 65px;
            }

            .details-grid {
                gap: 20px 12px;
            }
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body {
                background: white;
            }

            .page {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .actions {
                display: none !important;
            }

            .ticket {
                box-shadow: none;
                border: 1px solid #dce5f0;
            }

            .ticket-header {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .flight-panel,
            .ticket-footer {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="actions">
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('staff.tickets') }}" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Tiket
        </a>

        <button onclick="window.print()" class="btn-print">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="ticket">

        <div class="ticket-header">
            <div>
                <div class="brand">
                    <i class="bi bi-airplane-fill"></i>Booking.com
                </div>
                <div class="header-label">
                    E-Ticket Penerbangan
                </div>
            </div>

            <div class="ticket-type">
                <i class="bi bi-ticket-perforated me-1"></i>
                BOARDING TICKET
            </div>
        </div>

        <div class="ticket-body">

            <div class="section-label">Informasi Tiket</div>

            <div class="ticket-number">
                {{ $ticket->ticket_number }}
            </div>

            <div class="booking-code">
                Kode Booking:
                <strong>{{ $ticket->booking_code }}</strong>
            </div>

            <div class="flight-panel">

                <div>
                    <div class="airport-code">
                        {{ $ticket->departure_code ?? '---' }}
                    </div>
                    <div class="airport-name">
                        {{ $ticket->departure_airport ?? '-' }}
                    </div>
                    <div class="flight-date">
                        {{ $ticket->departure_time
                            ? \Carbon\Carbon::parse($ticket->departure_time)->format('d M Y, H:i')
                            : '-' }}
                </div>
                </div>

                <div class="flight-line">
                    <i class="bi bi-airplane"></i>
                    <div>Perjalanan</div>
                    <i class="bi bi-arrow-right"></i>
                </div>

                <div class="text-end">
                    <div class="airport-code">
                        {{ $ticket->arrival_code ?? '---' }}
                    </div>
                    <div class="airport-name">
                        {{ $ticket->arrival_airport ?? '-' }}
                    </div>
                    <div class="flight-date">
                        {{ $ticket->arrival_time
                            ? \Carbon\Carbon::parse($ticket->arrival_time)->format('d M Y, H:i')
                            : '-' }}
                    </div>
                </div>

            </div>

            <div class="passenger-section">
                <div class="passenger-title">
                    <i class="bi bi-person-fill text-primary me-2"></i>
                    Informasi Penumpang
                </div>

                <div class="details-grid">

                    <div>
                        <div class="detail-label">Nama Penumpang</div>
                        <div class="detail-value">
                            {{ $ticket->passenger_name ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Nomor Identitas</div>
                        <div class="detail-value">
                            {{ $ticket->identity_number ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Maskapai</div>
                        <div class="detail-value">
                            {{ $ticket->airline_name ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Nomor Penerbangan</div>
                        <div class="detail-value">
                            {{ $ticket->flight_number ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Nomor Kursi</div>
                        <div class="detail-value">
                            {{ $ticket->seat_number ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Kelas Penerbangan</div>
                        <div class="detail-value">
                            {{ $ticket->seat_class
                                ? ucwords(str_replace('_', ' ', $ticket->seat_class))
                                : '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Status Tiket</div>
                        <div class="detail-value">
                            <span class="status-issued">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                {{ ucfirst($ticket->ticket_status) }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="detail-label">Status Booking</div>
                        <div class="detail-value">
                            {{ ucfirst($ticket->booking_status ?? 'confirmed') }}
                        </div>
                    </div>

                </div>
            </div>

            <div class="notice">
                <strong>Informasi penting:</strong><br>
                1. Pastikan nama penumpang sesuai dengan identitas yang digunakan saat pemesanan.<br>
                2. Datang ke bandara lebih awal sebelum jadwal keberangkatan.<br>
                3. Tunjukkan e-ticket dan identitas kepada petugas maskapai saat diperlukan.<br>
                4. Simpan tiket ini sebagai bukti pemesanan penerbangan.
            </div>

        </div>

        <div class="ticket-footer">
            <strong>Booking.com</strong><br>
            Terima kasih telah menggunakan layanan Booking.com.<br>
            E-Ticket ini diterbitkan secara elektronik.
        </div>

    </div>

</div>

</body>
</html>
