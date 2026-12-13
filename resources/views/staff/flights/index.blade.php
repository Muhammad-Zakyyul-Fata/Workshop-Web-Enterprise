
@extends('staff.layout')

@section('title', 'Jadwal Penerbangan')
@section('heading', 'Jadwal Penerbangan')

@section('content')
<div class="page-heading">
    <h1>Jadwal Penerbangan</h1>
    <p>Informasi seluruh jadwal penerbangan yang tersedia.</p>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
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
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($flights as $flight)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $flight->flight_number }}</strong></td>
                    <td>{{ $flight->airline->name ?? '-' }}</td>
                    <td>{{ $flight->aircraft->name ?? '-' }}</td>
                    <td>{{ $flight->departureAirport->name ?? '-' }}</td>
                    <td>{{ $flight->arrivalAirport->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($flight->departure_time)->format('d-m-Y H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($flight->arrival_time)->format('d-m-Y H:i') }}</td>
                    <td>Rp {{ number_format($flight->price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty">Belum ada data penerbangan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
