@extends('layouts.admin')

@section('content')

<style>
    .promo-page {
        color: #1e293b;
        padding-bottom: 25px;
    }

    .promo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .promo-header h2 {
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #172554;
    }

    .promo-header p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .promo-add {
        background: #006ce4;
        color: white !important;
        padding: 12px 19px;
        border-radius: 9px;
        text-decoration: none !important;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .promo-add:hover {
        background: #0057bd;
        transform: translateY(-1px);
    }

    .promo-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 23px;
    }

    .promo-stat {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .promo-stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .promo-stat-number {
        font-size: 27px;
        font-weight: 750;
        color: #172554;
    }

    .promo-stat-icon {
        float: right;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #006ce4;
        font-size: 19px;
    }

    .promo-panel {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .promo-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f4;
    }

    .promo-panel-header h3 {
        margin: 0 0 5px;
        font-size: 17px;
        color: #172554;
    }

    .promo-panel-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .promo-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .promo-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .promo-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 15px 17px;
        text-align: left;
        white-space: nowrap;
    }

    .promo-table td {
        padding: 16px 17px;
        border-top: 1px solid #edf0f4;
        font-size: 13px;
        color: #475569;
        vertical-align: middle;
    }

    .promo-table tbody tr:hover {
        background: #f8fbff;
    }

    .promo-name {
        color: #172554;
        font-weight: 650;
        font-size: 14px;
    }

    .promo-code {
        display: inline-block;
        background: #eff6ff;
        color: #006ce4;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 750;
        letter-spacing: .5px;
    }

    .promo-discount {
        color: #059669;
        font-size: 15px;
        font-weight: 750;
    }

    .promo-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .promo-active {
        background: #dcfce7;
        color: #15803d;
    }

    .promo-inactive {
        background: #f1f5f9;
        color: #64748b;
    }

    .promo-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .promo-edit,
    .promo-delete {
        border: 0;
        border-radius: 7px;
        padding: 8px 11px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none !important;
        cursor: pointer;
    }

    .promo-edit {
        background: #eff6ff;
        color: #006ce4 !important;
    }

    .promo-edit:hover {
        background: #dbeafe;
    }

    .promo-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .promo-delete:hover {
        background: #fee2e2;
    }

    .promo-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #64748b !important;
    }

    .promo-empty-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .promo-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .promo-alert-success {
        background: #dcfce7;
        color: #166534;
    }

    .promo-alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 700px) {
        .promo-stats {
            grid-template-columns: 1fr;
        }

        .promo-header h2 {
            font-size: 21px;
        }

        .promo-add {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="promo-page">

    <div class="promo-header">
        <div>
            <h2>Manajemen Promo</h2>
            <p>Kelola kode promo dan diskon untuk pemesanan penerbangan.</p>
        </div>

        <a href="{{ route('admin.promotions.create') }}" class="promo-add">
            <span>＋</span> Tambah Promo
        </a>
    </div>

    @if(session('success'))
        <div class="promo-alert promo-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="promo-alert promo-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="promo-alert promo-alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="promo-stats">

        <div class="promo-stat">
            <div class="promo-stat-icon">🏷</div>
            <div class="promo-stat-label">Total Promo</div>
            <div class="promo-stat-number">{{ $promotions->count() }}</div>
        </div>

        <div class="promo-stat">
            <div class="promo-stat-icon">✓</div>
            <div class="promo-stat-label">Promo Aktif</div>
            <div class="promo-stat-number">
                {{ $promotions->where('is_active', 1)->count() }}
            </div>
        </div>

        <div class="promo-stat">
            <div class="promo-stat-icon">○</div>
            <div class="promo-stat-label">Promo Nonaktif</div>
            <div class="promo-stat-number">
                {{ $promotions->where('is_active', 0)->count() }}
            </div>
        </div>

    </div>

    <div class="promo-panel">

        <div class="promo-panel-header">
            <h3>Daftar Kode Promo</h3>
            <p>Informasi seluruh promo yang tersedia di BookingFlight.</p>
        </div>

        <div class="promo-table-wrap">
            <table class="promo-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Promo</th>
                        <th>Kode Promo</th>
                        <th>Diskon</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Berakhir</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($promotions as $promotion)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="promo-name">
                                    {{ $promotion->name }}
                                </div>
                            </td>

                            <td>
                                <span class="promo-code">
                                    {{ $promotion->code }}
                                </span>
                            </td>

                            <td>
                                <span class="promo-discount">
                                    {{ number_format((float) $promotion->discount, 0, ',', '.') }}%
                                </span>
                            </td>

                            <td>
                                {{ $promotion->start_date ? \Carbon\Carbon::parse($promotion->start_date)->format('d M Y') : '-' }}
                            </td>

                            <td>
                                {{ $promotion->end_date ? \Carbon\Carbon::parse($promotion->end_date)->format('d M Y') : '-' }}
                            </td>

                            <td>
                                @if($promotion->is_active)
                                    <span class="promo-status promo-active">● Aktif</span>
                                @else
                                    <span class="promo-status promo-inactive">● Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="promo-actions">

                                    <a href="{{ route('admin.promotions.edit', $promotion->id) }}"
                                       class="promo-edit">
                                        ✎ Edit
                                    </a>

                                    <form action="{{ route('admin.promotions.destroy', $promotion->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="promo-delete">
                                            ✕ Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="promo-empty">
                                <div class="promo-empty-icon">🏷</div>
                                <strong>Belum Ada Promo</strong>
                                <p>Silakan tambahkan kode promo pertama Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection