@extends('staff.layout')

@section('title', 'Daftar Pemesanan')
@section('heading', 'Daftar Pemesanan')

@section('content')
<style>

        :root {
            --primary: #003b95;
            --primary-dark: #002766;
            --primary-light: #eaf2ff;
            --background: #f5f7fb;
            --surface: #ffffff;
            --text: #1a1a1a;
            --muted: #64748b;
            --border: #e5eaf2;
            --success-bg: #e5f7ed;
            --success-text: #137547;
            --warning-bg: #fff3d6;
            --warning-text: #946200;
            --danger-bg: #fee9e7;
            --danger-text: #b42318;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 24px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: color .2s;
        }

        .back:hover {
            color: var(--primary-dark);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .heading {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 23px;
        }

        h1 {
            margin: 0 0 8px;
            color: var(--primary-dark);
            font-size: 27px;
            font-weight: 800;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .count {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 19px;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 59, 149, .15);
        }

        .count-icon {
            font-size: 23px;
            opacity: .9;
        }

        .count-label {
            display: block;
            margin-bottom: 4px;
            font-size: 11px;
            opacity: .85;
        }

        .count-number {
            font-size: 20px;
            font-weight: 800;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 15px 18px;
            border: 1px solid #b7ebcb;
            border-radius: 10px;
            background: var(--success-bg);
            color: var(--success-text);
            font-size: 13px;
            font-weight: 600;
        }

        .table-wrapper {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--surface);
            box-shadow: 0 5px 25px rgba(20, 40, 80, .05);
        }

        .table-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
        }

        .table-top h2 {
            margin: 0;
            color: var(--primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .table-top p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 12px;
        }

        .table-scroll {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
        }

        thead th {
            padding: 15px 14px;
            background: #f0f5fd;
            color: var(--primary-dark);
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .45px;
        }

        tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f5;
            color: #344054;
            vertical-align: middle;
            font-size: 12px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8faff;
        }

        .number {
            color: var(--muted);
            font-weight: 600;
        }

        .booking-code {
            display: inline-block;
            color: var(--primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .customer-name {
            color: #263449;
            font-weight: 700;
        }

        .date {
            white-space: nowrap;
            color: #475467;
        }

        .price {
            color: var(--primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #edf0f5;
            color: #475467;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-paid,
        .status-confirmed,
        .status-issued,
        .status-completed {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .status-pending,
        .status-processing {
            background: var(--warning-bg);
            color: var(--warning-text);
        }

        .status-failed,
        .status-cancelled,
        .status-rejected,
        .status-expired {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .status-refunded {
            background: #f0e8ff;
            color: #6941c6;
        }

        .payment-method {
            color: #475467;
            white-space: nowrap;
        }

        .action-form {
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-disabled {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 11px;
            border-radius: 8px;
            background: #f0f2f5;
            color: #7b8494;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            padding: 55px 20px !important;
            text-align: center;
            color: var(--muted);
        }

        .empty-icon {
            margin-bottom: 15px;
            color: #a8bce0;
            font-size: 38px;
        }

        .empty strong {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-dark);
            font-size: 15px;
        }

        .empty p {
            margin: 0;
            font-size: 12px;
        }

        .footer {
            margin-top: 24px;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
        }

        @media (max-width: 768px) {
            body {
                padding: 18px 12px;
            }

            .heading {
                align-items: flex-start;
            }

            .heading-icon {
                width: 45px;
                height: 45px;
                font-size: 19px;
            }

            h1 {
                font-size: 22px;
            }

            .count {
                width: 100%;
            }

            .table-top {
                padding: 17px;
            }
        }
    
        body {
            padding: 0 !important;
            background: transparent !important;
        }
</style>

<div class="container">

    <a href="{{ url('/staff/dashboard') }}" class="back">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Dashboard Staff
    </a>

    <div class="header">
        <div class="heading">
            <div class="heading-icon">
                <i class="fa-solid fa-ticket"></i>
            </div>

            <div>
                <h1>Daftar Pemesanan</h1>
                <p class="subtitle">
                    Pantau pemesanan pelanggan dan periksa status pembayarannya.
                </p>
            </div>
        </div>

        <div class="count">
            <div class="count-icon">
                <i class="fa-solid fa-calendar-check"></i>
            </div>

            <div>
                <span class="count-label">Total Pemesanan</span>
                <span class="count-number">{{ $bookings->count() }}</span>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert" style="background:#fee9e7;color:#b42318;border-color:#f7c4c0;">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrapper">

        <div class="table-top">
            <div>
                <h2><i class="fa-solid fa-list-check"></i> Data Pemesanan Pelanggan</h2>
                <p>Daftar booking beserta informasi pembayaran pelanggan.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Booking</th>
                        <th>Total Harga</th>
                        <th>Status Booking</th>
                        <th>Metode Bayar</th>
                        <th>Status Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bookings as $booking)
                        @php
                            $bookingStatus = strtolower(
                                $booking->booking_status ?? 'pending'
                            );

                            $paymentStatus = strtolower(
                                $booking->payment_status ?? 'pending'
                            );

                            $paymentIsPaid = $paymentStatus === 'paid';
                        @endphp

                        <tr>
                            <td class="number">{{ $loop->iteration }}</td>

                            <td>
                                <span class="booking-code">
                                    {{ $booking->booking_code }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $booking->customer_name ?? 'Belum tersedia' }}
                                </span>
                            </td>

                            <td class="date">
                                @if ($booking->booking_date)
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y, H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="price">
                                Rp {{ number_format((float) ($booking->total_price ?? 0), 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status status-{{ $bookingStatus }}">
                                    {{ ucfirst($bookingStatus) }}
                                </span>
                            </td>

                            <td class="payment-method">
                                {{ $booking->payment_method ?? '-' }}
                            </td>

                            <td>
                                <span class="status status-{{ $paymentStatus }}">
                                    {{ ucfirst($paymentStatus) }}
                                </span>
                            </td>

                            <td>
                                @if ($paymentIsPaid)
                                    <form
                                        action="{{ route('staff.bookings.issue-tickets', $booking->id) }}"
                                        method="POST"
                                        class="action-form"
                                        onsubmit="return confirm('Terbitkan tiket untuk pemesanan {{ $booking->booking_code }}?');"
                                    >
                                        @csrf

                                        <button type="submit" class="btn">
                                            <i class="fa-solid fa-ticket"></i>
                                            Terbitkan Tiket
                                        </button>
                                    </form>
                                @else
                                    <span class="btn-disabled"
                                          title="Tiket hanya dapat diterbitkan setelah pembayaran lunas">
                                        <i class="fa-solid fa-lock"></i>
                                        Menunggu Bayar
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-inbox"></i>
                                </div>

                                <strong>Belum Ada Pemesanan</strong>

                                <p>
                                    Data pemesanan pelanggan akan tampil di sini
                                    setelah tersedia di database.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    

@endsection