
@extends('staff.layout')

@section('title', 'Data Penumpang')
@section('heading', 'Data Penumpang')

@section('content')
<div class="page-heading">
    <h1>Data Penumpang</h1>
    <p>Informasi penumpang yang terdaftar dalam sistem pemesanan.</p>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Penumpang</th>
                    <th>Nomor Identitas</th>
                    <th>Tanggal Lahir</th>
                    <th>Tanggal Terdaftar</th>
                </tr>
            </thead>

            <tbody>
                @forelse($passengers as $passenger)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <strong>{{ $passenger->name }}</strong>
                    </td>

                    <td>
                        {{ $passenger->identity_number ?? '-' }}
                    </td>

                    <td>
                        {{ $passenger->birth_date
                            ? \Carbon\Carbon::parse($passenger->birth_date)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ $passenger->created_at
                            ? \Carbon\Carbon::parse($passenger->created_at)->format('d-m-Y')
                            : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data penumpang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
