
@extends('layouts.admin')

@section('title', 'Data Penerbangan')
@section('page-heading', 'Data Penerbangan')
@section('page-description', 'Kelola jadwal, maskapai, rute, dan harga penerbangan.')

@push('styles')
<style>
    .flight-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }

    .flight-search {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .flight-search input {
        min-width: 260px;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d6e4f5;
        border-radius: 8px;
        font: inherit;
        color: #16365f;
        outline: none;
    }

    .flight-search input:focus {
        border-color: #087cf0;
        box-shadow: 0 0 0 3px #087cf01a;
    }

    .flight-table th {
        background: #eaf4ff;
        color: #16365f;
        white-space: nowrap;
    }

    .flight-table td {
        color: #334e70;
        vertical-align: middle;
    }

    .flight-number {
        color: #087cf0;
        font-weight: 800;
        white-space: nowrap;
    }

    .airport-code {
        display: block;
        color: #16365f;
        font-weight: 800;
    }

    .airport-name {
        display: block;
        color: #7b91ad;
        font-size: 12px;
        margin-top: 4px;
        min-width: 120px;
    }

    .flight-price {
        color: #06336f;
        font-weight: 800;
        white-space: nowrap;
    }

    .flight-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .flight-actions form {
        margin: 0;
    }

    .flight-btn-edit {
        background: #eaf4ff;
        color: #0759a8;
    }

    .flight-btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .flight-empty {
        padding: 36px 15px;
        text-align: center;
        color: #7b91ad;
    }

    .flight-empty strong {
        display: block;
        color: #16365f;
        margin-bottom: 8px;
    }

    .flight-pagination {
        margin-top: 20px;
        overflow-x: auto;
    }

    .flight-total {
        color: #7b91ad;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .flight-search {
            width: 100%;
        }

        .flight-search input {
            min-width: 0;
            width: 100%;
        }
    }

    /* MODERN-FLIGHT-PAGINATION */

    .flight-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 24px;
        padding: 16px;
        background: #f8fbff;
        border: 1px solid #e3edf9;
        border-radius: 12px;
        overflow-x: auto;
    }

    .flight-pagination nav {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .flight-pagination nav > div {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .flight-pagination a,
    .flight-pagination span {
        display: inline-flex !important;
        justify-content: center;
        align-items: center;
        min-width: 38px;
        min-height: 38px;
        padding: 8px 12px !important;
        border: 1px solid #dce8f6 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        color: #315477 !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transition: all .2s ease;
    }

    .flight-pagination a:hover {
        background: #eaf4ff !important;
        border-color: #087cf0 !important;
        color: #087cf0 !important;
        transform: translateY(-1px);
    }

    .flight-pagination span[aria-current="page"] {
        background: #087cf0 !important;
        border-color: #087cf0 !important;
        color: #ffffff !important;
        box-shadow: 0 3px 8px #087cf033;
    }

    .flight-pagination span[aria-disabled="true"] {
        background: #f1f5f9 !important;
        color: #a0aec0 !important;
        border-color: #e2e8f0 !important;
        cursor: not-allowed;
    }

    .flight-pagination svg {
        width: 16px !important;
        height: 16px !important;
    }

    .flight-pagination p {
        margin: 0;
        color: #7186a1;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .flight-pagination {
            justify-content: flex-start;
            padding: 12px;
        }

        .flight-pagination a,
        .flight-pagination span {
            min-width: 34px;
            min-height: 34px;
            padding: 6px 9px !important;
        }
    }
</style>
@endpush

@section('content')

    {{-- Notifikasi --}}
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

    @if($errors->any())
        <div class="alert error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel">

        <div class="panel-heading">
            <div>
                <h3>
                    <i class="fa-solid fa-plane"></i>
                    Daftar Penerbangan
                </h3>
                <p style="margin-top: 6px; color: #7b91ad; font-size: 13px;">
                    Data penerbangan yang tersimpan dalam sistem.
                </p>
            </div>

            <a href="{{ route('admin.flights.create') }}"
               class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Tambah Penerbangan
            </a>
        </div>

        <div class="flight-toolbar">

            <div class="flight-total">
                Total data:
                <strong>{{ $flights->total() }}</strong> penerbangan
            </div>

            <form action="{{ route('admin.flights.index') }}"
                  method="GET"
                  class="flight-search">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor, maskapai, atau rute..."
                >

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.flights.index') }}"
                       class="btn btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            <table class="flight-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Penerbangan</th>
                        <th>Maskapai</th>
                        <th>Pesawat</th>
                        <th>Keberangkatan</th>
                        <th>Kedatangan</th>
                        <th>Waktu Berangkat</th>
                        <th>Waktu Tiba</th>
                        <th>Harga Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($flights as $flight)
                        <tr>
                            <td>
                                {{ ($flights->firstItem() ?? 1) + $loop->index }}
                            </td>

                            <td class="flight-number">
                                {{ $flight->flight_number }}
                            </td>

                            <td>
                                {{ $flight->airline_name ?? '-' }}
                            </td>

                            <td>
                                {{ $flight->aircraft_name ?? '-' }}
                            </td>

                            <td>
                                <span class="airport-code">
                                    {{ $flight->departure_code ?? '-' }}
                                </span>
                                <span class="airport-name">
                                    {{ $flight->departure_airport_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="airport-code">
                                    {{ $flight->arrival_code ?? '-' }}
                                </span>
                                <span class="airport-name">
                                    {{ $flight->arrival_airport_name ?? '-' }}
                                </span>
                            </td>

                            <td style="white-space: nowrap;">
                                {{ $flight->departure_time
                                    ? \Carbon\Carbon::parse($flight->departure_time)->format('d M Y, H:i')
                                    : '-' }}
                            </td>

                            <td style="white-space: nowrap;">
                                {{ $flight->arrival_time
                                    ? \Carbon\Carbon::parse($flight->arrival_time)->format('d M Y, H:i')
                                    : '-' }}
                            </td>

                            <td class="flight-price">
                                Rp {{ number_format((float) $flight->price, 0, ',', '.') }}
                            </td>

                            <td>
                                <div class="flight-actions">
                                    <a
                                        href="{{ route('admin.flights.edit', $flight->id) }}"
                                        class="btn flight-btn-edit"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.flights.destroy', $flight->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus penerbangan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn flight-btn-delete">
                                            <i class="fa-solid fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="flight-empty">
                                    <strong>
                                        <i class="fa-solid fa-plane-slash"></i>
                                        Belum ada data penerbangan
                                    </strong>

                                    Silakan tambahkan data penerbangan terlebih dahulu.

                                    <div style="margin-top: 16px;">
                                        <a href="{{ route('admin.flights.create') }}"
                                           class="btn btn-primary">
                                            <i class="fa-solid fa-plus"></i>
                                            Tambah Penerbangan
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flight-pagination">
            {{ $flights->withQueryString()->links() }}
        </div>

    </section>

@endsection
