
@extends('staff.layout')

@section('title', 'Pembayaran')
@section('heading', 'Data Pembayaran')

@section('content')

<div class="page-heading">
    <h1>Data Pembayaran</h1>
    <p>Pantau transaksi dan status pembayaran pemesanan pelanggan.</p>
</div>

{{-- Pesan berhasil --}}
@if(session('success'))
    <div style="
        padding: 14px;
        margin-bottom: 20px;
        background: #d1fae5;
        color: #065f46;
        border-radius: 8px;
    ">
        {{ session('success') }}
    </div>
@endif

{{-- Pesan error --}}
@if(session('error'))
    <div style="
        padding: 14px;
        margin-bottom: 20px;
        background: #fee2e2;
        color: #991b1b;
        border-radius: 8px;
    ">
        {{ session('error') }}
    </div>
@endif

{{-- Validasi --}}
@if($errors->any())
    <div style="
        padding: 14px;
        margin-bottom: 20px;
        background: #fee2e2;
        color: #991b1b;
        border-radius: 8px;
    ">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="panel">

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pemesanan</th>
                    <th>Metode Pembayaran</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($payments as $payment)

                    @php
                        $status = strtolower(
                            $payment->status ?? 'pending'
                        );
                    @endphp

                    <tr>

                        {{-- Nomor --}}
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        {{-- Kode Pemesanan --}}
                        <td>
                            <strong>
                                {{ $payment->booking_code ?? '-' }}
                            </strong>
                        </td>

                        {{-- Metode Pembayaran --}}
                        <td>
                            {{ $payment->payment_method ?? 'Belum dipilih' }}
                        </td>

                        {{-- Jumlah Pembayaran --}}
                        <td>
                            Rp {{ number_format(
                                $payment->amount,
                                0,
                                ',',
                                '.'
                            ) }}
                        </td>

                        {{-- Status Pembayaran --}}
                        <td>

                            <span class="badge
                                {{ $status === 'pending' ? 'badge-pending' : '' }}
                                {{ $status === 'paid' ? 'badge-success' : '' }}
                                {{ in_array($status, ['failed', 'cancelled']) ? 'badge-cancelled' : '' }}
                            ">
                                {{ ucfirst($status) }}
                            </span>

                        </td>

                        {{-- Tanggal Pembayaran --}}
                        <td>
                            {{ $payment->paid_at
                                ? \Carbon\Carbon::parse(
                                    $payment->paid_at
                                )->format('d-m-Y H:i')
                                : '-'
                            }}
                        </td>

                        {{-- Aksi --}}
                        <td>

                            @if($status === 'pending')

                                <form
                                    action="{{ route(
                                        'staff.payments.status',
                                        $payment->id
                                    ) }}"
                                    method="POST"
                                    onsubmit="return confirm(
                                        'Apakah kamu yakin ingin memverifikasi pembayaran ini?'
                                    );"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="paid"
                                    >

                                    <button
                                        type="submit"
                                        style="
                                            background: #16a34a;
                                            color: white;
                                            border: none;
                                            padding: 9px 13px;
                                            border-radius: 6px;
                                            cursor: pointer;
                                        "
                                    >
                                        Verifikasi
                                    </button>

                                </form>

                            @elseif($status === 'paid')

                                <span style="
                                    color: #16a34a;
                                    font-weight: 600;
                                ">
                                    Sudah Diverifikasi
                                </span>

                            @else

                                <span style="color: #64748b;">
                                    Tidak tersedia
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data pembayaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
