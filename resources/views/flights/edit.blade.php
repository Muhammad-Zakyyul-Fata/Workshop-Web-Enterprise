
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penerbangan | BookingFlight</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: #0756a5;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 21px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .section-title {
            grid-column: 1 / -1;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
            margin-top: 8px;
            color: #0756a5;
            font-size: 17px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #0756a5;
            color: white;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .alert {
            padding: 14px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        footer {
            text-align: center;
            color: #64748b;
            padding: 25px;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full,
            .section-title {
                grid-column: auto;
            }

            .card {
                padding: 20px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>BookingFlight | Admin</h2>
        <a href="{{ route('admin.flights.index') }}">Kembali ke Penerbangan</a>
    </div>

    <div class="container">

        <div class="card">

            <div class="header">
                <h1>Edit Penerbangan</h1>
                <p>Perbarui informasi jadwal dan harga tiket penerbangan.</p>
            </div>

            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert errors">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin: 8px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM EDIT PENERBANGAN --}}
            <form
                action="{{ route('admin.flights.update', ['id' => $flight->id]) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <h3 class="section-title">Informasi Penerbangan</h3>

                    <div class="form-group">
                        <label for="airline_id">Maskapai</label>

                        <select id="airline_id" name="airline_id" required>
                            <option value="">-- Pilih Maskapai --</option>

                            @foreach ($airlines as $airline)
                                <option
                                    value="{{ $airline->id }}"
                                    {{ old('airline_id', $flight->airline_id) == $airline->id ? 'selected' : '' }}
                                >
                                    {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="aircraft_id">Pesawat</label>

                        <select id="aircraft_id" name="aircraft_id" required>
                            <option value="">-- Pilih Pesawat --</option>

                            @foreach ($aircrafts as $aircraft)
                                <option
                                    value="{{ $aircraft->id }}"
                                    data-airline="{{ $aircraft->airline_id ?? '' }}"
                                    {{ old('aircraft_id', $flight->aircraft_id) == $aircraft->id ? 'selected' : '' }}
                                >
                                    {{ $aircraft->model ?? $aircraft->name ?? 'Pesawat ' . $aircraft->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="flight_number">Nomor Penerbangan</label>

                        <input
                            type="text"
                            id="flight_number"
                            name="flight_number"
                            value="{{ old('flight_number', $flight->flight_number) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="departure_airport_id">Bandara Keberangkatan</label>

                        <select
                            id="departure_airport_id"
                            name="departure_airport_id"
                            required
                        >
                            <option value="">-- Pilih Bandara --</option>

                            @foreach ($airports as $airport)
                                <option
                                    value="{{ $airport->id }}"
                                    {{ old('departure_airport_id', $flight->departure_airport_id) == $airport->id ? 'selected' : '' }}
                                >
                                    {{ $airport->name }} ({{ $airport->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="arrival_airport_id">Bandara Tujuan</label>

                        <select
                            id="arrival_airport_id"
                            name="arrival_airport_id"
                            required
                        >
                            <option value="">-- Pilih Bandara --</option>

                            @foreach ($airports as $airport)
                                <option
                                    value="{{ $airport->id }}"
                                    {{ old('arrival_airport_id', $flight->arrival_airport_id) == $airport->id ? 'selected' : '' }}
                                >
                                    {{ $airport->name }} ({{ $airport->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="departure_time">Waktu Keberangkatan</label>

                        <input
                            type="datetime-local"
                            id="departure_time"
                            name="departure_time"
                            value="{{ old('departure_time', \Carbon\Carbon::parse($flight->departure_time)->format('Y-m-d\TH:i')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="arrival_time">Waktu Kedatangan</label>

                        <input
                            type="datetime-local"
                            id="arrival_time"
                            name="arrival_time"
                            value="{{ old('arrival_time', \Carbon\Carbon::parse($flight->arrival_time)->format('Y-m-d\TH:i')) }}"
                            required
                        >
                    </div>

                    <h3 class="section-title">Harga Tiket Berdasarkan Kelas</h3>

                    <div class="form-group">
                        <label for="price_economy">Economy (Rp)</label>

                        <input
                            type="number"
                            id="price_economy"
                            name="price_economy"
                            min="0"
                            step="0.01"
                            value="{{ old('price_economy', $flight->price_economy ?? $flight->price) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="price_premium_economy">Premium Economy (Rp)</label>

                        <input
                            type="number"
                            id="price_premium_economy"
                            name="price_premium_economy"
                            min="0"
                            step="0.01"
                            value="{{ old('price_premium_economy', $flight->price_premium_economy ?? $flight->price) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="price_business">Business (Rp)</label>

                        <input
                            type="number"
                            id="price_business"
                            name="price_business"
                            min="0"
                            step="0.01"
                            value="{{ old('price_business', $flight->price_business ?? $flight->price) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="price_first">First Class (Rp)</label>

                        <input
                            type="number"
                            id="price_first"
                            name="price_first"
                            min="0"
                            step="0.01"
                            value="{{ old('price_first', $flight->price_first ?? $flight->price) }}"
                            required
                        >
                    </div>

                </div>

                <div class="actions">

                    <a
                        href="{{ route('admin.flights.index') }}"
                        class="btn btn-back"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

    <footer>
        © {{ date('Y') }} BookingFlight. Semua Hak Dilindungi.
    </footer>

    <script>
        // Filter pesawat berdasarkan maskapai
        const airlineSelect = document.getElementById('airline_id');
        const aircraftSelect = document.getElementById('aircraft_id');

        function filterAircrafts() {
            const airlineId = airlineSelect.value;

            Array.from(aircraftSelect.options).forEach(function(option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const aircraftAirline = option.dataset.airline;

                option.hidden = (
                    airlineId !== '' &&
                    aircraftAirline !== '' &&
                    aircraftAirline !== airlineId
                );
            });

            const selectedOption =
                aircraftSelect.options[aircraftSelect.selectedIndex];

            if (selectedOption && selectedOption.hidden) {
                aircraftSelect.value = '';
            }
        }

        airlineSelect.addEventListener('change', filterAircrafts);
        filterAircrafts();
    </script>

</body>
</html>
