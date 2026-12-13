@extends('staff.layout')

@section('title', 'Data Tiket')
@section('heading', 'Manajemen Tiket')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fc;
            color: #1e293b;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .topbar {
            background: linear-gradient(110deg, #063b91, #0875dc);
            padding: 17px 35px;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 52, 130, .15);
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            letter-spacing: .3px;
        }

        .brand i {
            margin-right: 9px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .staff-label {
            font-size: 13px;
            color: #e2edff;
        }

        .main-container {
            max-width: 1600px;
            margin: auto;
            padding: 32px 35px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-heading h2 {
            font-size: 27px;
            font-weight: 750;
            margin: 0 0 6px;
            color: #172b4d;
        }

        .page-heading p {
            color: #8492a6;
            margin: 0;
            font-size: 14px;
        }

        .breadcrumb-text {
            font-size: 12px;
            color: #8a9ab1;
            margin-bottom: 8px;
        }

        .breadcrumb-text span {
            color: #0875dc;
            font-weight: 600;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 21px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 3px 15px rgba(30, 64, 120, .045);
            border: 1px solid #edf1f7;
            height: 100%;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            font-size: 23px;
        }

        .icon-blue {
            color: #0875dc;
            background: #e8f2ff;
        }

        .icon-green {
            color: #15966a;
            background: #e5f8f0;
        }

        .icon-purple {
            color: #8054cf;
            background: #f1eaff;
        }

        .stat-title {
            font-size: 12px;
            color: #8996a9;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 25px;
            font-weight: 750;
            color: #172b4d;
            line-height: 1.2;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            border: 1px solid #edf1f7;
            box-shadow: 0 4px 18px rgba(30, 64, 120, .05);
            margin-top: 25px;
            overflow: hidden;
        }

        .content-header {
            padding: 22px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 1px solid #edf1f7;
        }

        .content-header h5 {
            font-size: 17px;
            font-weight: 750;
            margin: 0 0 5px;
            color: #172b4d;
        }

        .content-header p {
            font-size: 12px;
            color: #94a0b2;
            margin: 0;
        }

        .search-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 11px;
            color: #9aa8ba;
        }

        .search-box input {
            width: 245px;
            padding: 9px 12px 9px 36px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
        }

        .search-box input:focus,
        .filter-select:focus {
            border-color: #2786e8;
            box-shadow: 0 0 0 3px rgba(39, 134, 232, .1);
        }

        .filter-select {
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            color: #475569;
            background: white;
            outline: none;
        }

        .table-wrapper {
            padding: 5px 20px 20px;
            overflow-x: auto;
        }

        .ticket-table {
            width: 100%;
            min-width: 1150px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .ticket-table thead th {
            background: #f7f9fd;
            color: #64748b;
            font-size: 11px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .45px;
            padding: 16px 13px;
            border-bottom: 1px solid #e9eef5;
            white-space: nowrap;
        }

        .ticket-table tbody td {
            padding: 17px 13px;
            font-size: 12px;
            color: #475569;
            border-bottom: 1px solid #f0f2f6;
            vertical-align: middle;
        }

        .ticket-table tbody tr:hover {
            background: #f8fbff;
        }

        .number-cell {
            color: #94a3b8 !important;
            font-weight: 600;
        }

        .ticket-number {
            color: #0875dc;
            font-weight: 750;
            white-space: nowrap;
        }

        .booking-code {
            font-weight: 650;
            color: #334155;
        }

        .passenger-name {
            color: #26364d;
            font-weight: 650;
            min-width: 130px;
        }

        .airline-name {
            font-weight: 600;
            color: #334155;
        }

        .flight-number {
            display: inline-block;
            background: #f0f5fc;
            color: #315b91;
            border-radius: 6px;
            padding: 6px 9px;
            font-weight: 650;
            white-space: nowrap;
        }

        .airport-name {
            color: #334155;
            font-weight: 600;
            min-width: 145px;
        }

        .date-time {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 5px;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
            white-space: nowrap;
        }

        .status-confirmed,
        .status-issued {
            color: #13865d;
            background: #e5f7ef;
        }

        .status-other {
            color: #a16a12;
            background: #fff4dc;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            background: #0875dc;
            color: white;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-print:hover {
            background: #055bb0;
            color: white;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px !important;
            color: #94a3b8 !important;
        }

        .empty-state i {
            display: block;
            font-size: 35px;
            margin-bottom: 10px;
        }

        .footer-text {
            text-align: center;
            color: #a0acbd;
            font-size: 11px;
            padding: 22px 0 5px;
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 15px 18px;
            }

            .main-container {
                padding: 23px 15px;
            }

            .page-heading h2 {
                font-size: 23px;
            }

            .search-box input {
                width: 100%;
            }

            .search-box {
                flex: 1;
            }

            .search-filter {
                width: 100%;
            }

            .filter-select {
                flex: 1;
            }

            .content-header {
                padding: 18px;
            }

            .table-wrapper {
                padding: 5px 12px 15px;
            }
        }
    
body {
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
}

.main-container {
    max-width: none !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

.main-container > .page-heading {
    display: none !important;
}

.ticket-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    background: #fff;
}

.ticket-table thead th {
    background: #f8fafc !important;
    color: #64748b !important;
    font-weight: 700;
    font-size: 12px;
    padding: 14px 12px;
    border-bottom: 1px solid #e5eaf2;
    white-space: nowrap;
}

.ticket-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #e5eaf2;
    color: #263449;
    vertical-align: middle;
}

.ticket-table tbody tr:hover {
    background: #f8fbff;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}
</style>

@php
    $totalTickets = $tickets->count();
    $issuedTickets = $tickets->where('ticket_status', 'issued')->count();
    $totalBookings = $tickets->pluck('booking_code')->unique()->count();
@endphp

<main class="main-container">

    <div class="page-heading">
        <div>
            <div class="breadcrumb-text">
                Dashboard / <span>Data Tiket</span>
            </div>
            <h2>Manajemen Tiket</h2>
            <p>Kelola dan pantau seluruh tiket penerbangan pelanggan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Total Tiket</div>
                    <div class="stat-number">{{ $totalTickets }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Tiket Diterbitkan</div>
                    <div class="stat-number">{{ $issuedTickets }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon icon-purple">
                    <i class="bi bi-clipboard-check-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Total Booking</div>
                    <div class="stat-number">{{ $totalBookings }}</div>
                </div>
            </div>
        </div>

    </div>

    <div class="content-card">

        <div class="content-header">
            <div>
                <h5><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Tiket Penerbangan</h5>
                <p>Informasi tiket dan detail perjalanan pelanggan</p>
            </div>

            <div class="search-filter">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchTicket"
                           placeholder="Cari tiket, booking, penumpang...">
                </div>

                <select id="filterStatus" class="filter-select">
                    <option value="">Semua Status</option>
                    <option value="issued">Issued</option>
                    <option value="other">Belum Diterbitkan</option>
                </select>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="ticket-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Tiket</th>
                        <th>Kode Booking</th>
                        <th>Penumpang</th>
                        <th>Maskapai</th>
                        <th>Penerbangan</th>
                        <th>Keberangkatan</th>
                        <th>Kedatangan</th>
                        <th>Status Booking</th>
                        <th>Status Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="ticketTableBody">
                    @forelse($tickets as $ticket)
                        <tr class="ticket-row"
                            data-search="{{ strtolower($ticket->ticket_number . ' ' . $ticket->booking_code . ' ' . ($ticket->passenger_name ?? '') . ' ' . ($ticket->airline_name ?? '') . ' ' . ($ticket->flight_number ?? '')) }}"
                            data-status="{{ $ticket->ticket_status === 'issued' ? 'issued' : 'other' }}">

                            <td class="number-cell">{{ $loop->iteration }}</td>

                            <td>
                                <span class="ticket-number">
                                    {{ $ticket->ticket_number }}
                                </span>
                            </td>

                            <td>
                                <span class="booking-code">
                                    {{ $ticket->booking_code }}
                                </span>
                            </td>

                            <td>
                                <div class="passenger-name">
                                    {{ $ticket->passenger_name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="airline-name">
                                    {{ $ticket->airline_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="flight-number">
                                    {{ $ticket->flight_number ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="airport-name">
                                    {{ $ticket->departure_airport ?? '-' }}
                                </div>
                                <span class="date-time">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $ticket->departure_time
                                        ? \Carbon\Carbon::parse($ticket->departure_time)->format('d M Y, H:i')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="airport-name">
                                    {{ $ticket->arrival_airport ?? '-' }}
                                </div>
                                <span class="date-time">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $ticket->arrival_time
                                        ? \Carbon\Carbon::parse($ticket->arrival_time)->format('d M Y, H:i')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                @if($ticket->booking_status === 'confirmed')
                                    <span class="status status-confirmed">Confirmed</span>
                                @else
                                    <span class="status status-other">
                                        {{ ucfirst($ticket->booking_status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($ticket->ticket_status === 'issued')
                                    <span class="status status-issued">Issued</span>
                                @else
                                    <span class="status status-other">
                                        {{ ucfirst($ticket->ticket_status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('staff.tickets.print', $ticket->id) }}"
                                   target="_blank" class="btn-print">
                                    <i class="bi bi-printer-fill"></i> Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty-state">
                                <i class="bi bi-ticket-perforated"></i>
                                Belum ada data tiket penerbangan.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="noSearchResult" style="display:none">
                        <td colspan="11" class="empty-state">
                            <i class="bi bi-search"></i>
                            Data tiket yang dicari tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    </main>

<script>
    const searchInput = document.getElementById('searchTicket');
    const statusFilter = document.getElementById('filterStatus');
    const ticketRows = document.querySelectorAll('.ticket-row');
    const noResult = document.getElementById('noSearchResult');

    function filterTickets() {
        const keyword = searchInput.value.toLowerCase().trim();
        const status = statusFilter.value;
        let visibleCount = 0;

        ticketRows.forEach(row => {
            const searchText = row.dataset.search || '';
            const ticketStatus = row.dataset.status || '';

            const matchKeyword = searchText.includes(keyword);
            const matchStatus = !status || ticketStatus === status;

            if (matchKeyword && matchStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (noResult) {
            noResult.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterTickets);
    statusFilter.addEventListener('change', filterTickets);
</script>

@endsection