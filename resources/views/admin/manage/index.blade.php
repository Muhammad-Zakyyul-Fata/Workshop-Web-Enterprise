
@extends('layouts.admin')

@section('title', $title)
@section('page-heading', $title)
@section('page-description', 'Kelola data sistem Booking.com Flights')

@push('styles')
<style>
    .manage-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .manage-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .manage-search input,
    .manage-search select,
    .status-form select {
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d6e4f5;
        border-radius: 8px;
        background: #fff;
        color: #16365f;
        outline: none;
    }

    .manage-search input:focus,
    .manage-search select:focus,
    .status-form select:focus {
        border-color: #087cf0;
        box-shadow: 0 0 0 3px #087cf01a;
    }

    .manage-table th {
        background: #eaf4ff;
        color: #16365f;
    }

    .manage-table td {
        color: #334e70;
    }

    .manage-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    .manage-actions form {
        margin: 0;
    }

    .btn-edit {
        background: #087cf0;
        color: #fff;
    }

    .btn-delete {
        background: #dc3545;
        color: #fff;
    }

    .btn-reset {
        background: #eaf4ff;
        color: #0759a8;
    }

    .status-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .status-label {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eaf4ff;
        color: #0759a8;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .report-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .report-card {
        padding: 20px;
        background: #fff;
        border: 1px solid #dceafd;
        border-radius: 14px;
        box-shadow: 0 4px 15px #06336f08;
    }

    .report-card span {
        display: block;
        color: #7b91ad;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .report-card strong {
        color: #06336f;
        font-size: 24px;
        overflow-wrap: anywhere;
    }

    .report-card.revenue strong {
        font-size: 20px;
    }

    .report-heading {
        color: #16365f;
        margin: 0 0 18px;
    }

    .empty-data {
        padding: 30px 15px;
        text-align: center;
        color: #7b91ad;
    }

    .pagination-wrap {
        margin-top: 20px;
        overflow-x: auto;
    }

    @media (max-width: 600px) {
        .manage-search {
            width: 100%;
        }

        .manage-search input {
            width: 100%;
        }

        .report-card strong {
            font-size: 21px;
        }
    }

    /* MODERN ADMIN PAGINATION */
    .pagination-wrap {
        margin-top: 24px;
        padding: 16px 18px;
        background: #f8fbff;
        border: 1px solid #e5edf7;
        border-radius: 14px;
        overflow-x: auto;
    }

    .pagination-wrap nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .pagination-wrap nav p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .pagination-wrap nav a,
    .pagination-wrap nav span[aria-current="page"] > span,
    .pagination-wrap nav span[aria-disabled="true"] > span {
        min-width: 38px;
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border: 1px solid #dce6f2;
        border-radius: 9px;
        background: #ffffff;
        color: #35516f;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s ease;
    }

    .pagination-wrap nav a:hover {
        background: #eaf3ff;
        color: #1264c4;
        border-color: #9dc5f5;
        transform: translateY(-1px);
    }

    .pagination-wrap nav span[aria-current="page"] > span {
        background: linear-gradient(135deg, #1769d2, #0d4fa8);
        color: #ffffff;
        border-color: #1769d2;
        box-shadow: 0 4px 10px rgba(23, 105, 210, .2);
    }

    .pagination-wrap nav span[aria-disabled="true"] > span {
        color: #a8b5c5;
        background: #f1f5f9;
        cursor: not-allowed;
    }

    .pagination-wrap nav svg {
        width: 17px;
        height: 17px;
    }

    .pagination-wrap nav > div {
        gap: 6px;
    }

    @media (max-width: 600px) {
        .pagination-wrap {
            padding: 12px;
        }

        .pagination-wrap nav {
            justify-content: center;
        }

        .pagination-wrap nav p {
            text-align: center;
        }

        .pagination-wrap nav a,
        .pagination-wrap nav span[aria-current="page"] > span,
        .pagination-wrap nav span[aria-disabled="true"] > span {
            min-width: 34px;
            min-height: 34px;
            padding: 6px 9px;
        }
    }
    /* END MODERN ADMIN PAGINATION */
</style>
@endpush

@section('content')

    @if(session('success'))
        <div class="alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- HALAMAN LAPORAN --}}
    @if($type === 'reports')
<style>
@media print {
    body * { visibility: hidden !important; }
    #report-print-area, #report-print-area * {
        visibility: visible !important;
    }
    #report-print-area {
        position: absolute !important;
        top: 0; left: 0; width: 100%;
        padding: 20px; background: white;
    }
    #report-print-area form,
    #report-print-area .no-print {
        display: none !important;
    }
    #report-print-area table {
        width: 100%; border-collapse: collapse;
    }
    #report-print-area th,
    #report-print-area td {
        border: 1px solid #ccc !important;
        padding: 8px; color: black !important;
    }
    @page { size: A4; margin: 12mm; }
}
</style>
<div id="report-print-area">

        <section class="panel" style="margin-bottom: 20px; padding: 22px;">
            <div class="panel-heading" style="margin-bottom: 16px;">
                <h3><i class="fa-solid fa-chart-line"></i> Filter Periode Laporan</h3>
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}"
                  style="display:flex; gap:15px; align-items:end; flex-wrap:wrap;">

                <div>
                    <label for="period" style="display:block; margin-bottom:8px;">
                        Periode Laporan
                    </label>
                    <select name="period" id="period"
                            style="padding:11px 14px; border:1px solid #dbe3ef; border-radius:8px; min-width:180px;">
                        <option value="week" {{ ($period ?? 'month') === 'week' ? 'selected' : '' }}>
                            Mingguan
                        </option>
                        <option value="month" {{ ($period ?? 'month') === 'month' ? 'selected' : '' }}>
                            Bulanan
                        </option>
                        <option value="year" {{ ($period ?? 'month') === 'year' ? 'selected' : '' }}>
                            Tahunan
                        </option>
                    </select>
                </div>

                <div>
                    <label for="date" style="display:block; margin-bottom:8px;">
                        Pilih Tanggal Acuan
                    </label>
                    <input type="date" name="date" id="date"
                           value="{{ $periodDate ?? now()->toDateString() }}"
                           style="padding:10px 14px; border:1px solid #dbe3ef; border-radius:8px;">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-filter"></i> Tampilkan Laporan
                </button>
            </form>

            <p style="margin:15px 0 0; color:#64748b;">
                Periode laporan:
                <strong>{{ $periodLabel ?? '-' }}</strong>
            </p>
                <button type="button" class="btn btn-primary no-print"
                        onclick="window.print()" style="margin-top:15px;">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
        </section>

        <div class="report-grid">
            <div class="report-card">
                <span><i class="fa-solid fa-plane"></i> Total Penerbangan</span>
                <strong>{{ number_format($report['flights'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-location-dot"></i> Total Bandara</span>
                <strong>{{ number_format($report['airports'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-building"></i> Total Maskapai</span>
                <strong>{{ number_format($report['airlines'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-plane-up"></i> Total Pesawat</span>
                <strong>{{ number_format($report['aircrafts'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-ticket"></i> Total Booking</span>
                <strong>{{ number_format($report['bookings'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-users"></i> Total Pelanggan</span>
                <strong>{{ number_format($report['customers'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card">
                <span><i class="fa-solid fa-credit-card"></i> Total Pembayaran</span>
                <strong>{{ number_format($report['payments'] ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="report-card revenue">
                <span><i class="fa-solid fa-money-bill-wave"></i> Pendapatan Pembayaran Berhasil</span>
                <strong>Rp {{ number_format((float) ($report['revenue'] ?? 0), 0, ',', '.') }}</strong>
            </div>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3><i class="fa-solid fa-clock-rotate-left"></i> 20 Booking Terbaru</h3>
            </div>

            <div class="table-wrap">
                <table class="manage-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Status</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->booking_code ?? '-' }}</td>
                                <td>{{ $item->customer_name ?? '-' }}</td>
                                <td>
                                    <span class="status-label">
                                        {{ $item->status ?? 'Belum ada status' }}
                                    </span>
                                </td>
                                <td>
                                    Rp {{ number_format((float) ($item->total_price ?? 0), 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    <i class="fa-solid fa-inbox"></i>
                                    Belum ada data booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        </div>

    {{-- HALAMAN DATA LAINNYA --}}
    @else

        <div class="manage-toolbar">
            @if(in_array($type, ['airports', 'airlines', 'aircrafts']))
                <form method="GET" action="{{ route('admin.' . $type . '.index') }}"
                      class="manage-search">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari data..."
                    >

                    <button class="btn btn-primary" type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>

                    <a class="btn btn-reset" href="{{ route('admin.' . $type . '.index') }}">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                </form>

                <a class="btn btn-primary" href="{{ route('admin.' . $type . '.create') }}">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Data
                </a>
            @endif
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h3>
                    <i class="fa-solid fa-database"></i>
                    {{ $title }}
                </h3>
            </div>

            <div class="table-wrap">
                <table class="manage-table">
                    <thead>
                        <tr>
                            <th>No.</th>

                            @foreach($columns as $column => $label)
                                <th>{{ $label }}</th>
                            @endforeach

                            @if(in_array($type, ['airports', 'airlines', 'aircrafts']))
                                <th>Aksi</th>
                            @endif

                            @if(in_array($type, ['bookings', 'payments']))
                                <th>Ubah Status</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td>{{ $rows instanceof \Illuminate\Pagination\AbstractPaginator ? $rows->firstItem() + $loop->index : $loop->iteration }}</td>

                                @foreach($columns as $column => $label)
                                    <td>
                                        @if(in_array($column, ['total_price', 'amount', 'price']))
                                            Rp {{ number_format((float) ($row->$column ?? 0), 0, ',', '.') }}
                                        @elseif($column === 'status')
                                            <span class="status-label">
                                                {{ $row->$column ?? '-' }}
                                            </span>
                                        @else
                                            {{ $row->$column ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach

                                {{-- AKSI CRUD --}}
                                @if(in_array($type, ['airports', 'airlines', 'aircrafts']))
                                    <td>
                                        <div class="manage-actions">
                                            <a class="btn btn-edit"
                                               href="{{ route('admin.' . $type . '.edit', $row->id) }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.' . $type . '.destroy', $row->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-delete" type="submit">
                                                    <i class="fa-solid fa-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif

                                {{-- UBAH STATUS BOOKING DAN PEMBAYARAN --}}
                                @if(in_array($type, ['bookings', 'payments']))
                                    <td>
                                        <form method="POST"
                                              action="{{ route('admin.' . $type . '.status', $row->id) }}"
                                              class="status-form">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status" required>
                                                @foreach($statuses as $status)
                                                    <option value="{{ $status }}"
                                                        @selected(($row->status ?? '') === $status)>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button class="btn btn-primary" type="submit">
                                                <i class="fa-solid fa-floppy-disk"></i>
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 3 }}" class="empty-data">
                                    <i class="fa-solid fa-inbox"></i>
                                    Belum ada data untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($rows, 'links'))
                <div class="pagination-wrap">
                    {{ $rows->links() }}
                </div>
            @endif
        </section>

    @endif

@endsection
