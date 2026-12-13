
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerbangan | BookingFlight</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #102a56;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 38px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            font-size: 11px;
            color: #9fb4d5;
            margin: 25px 10px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 8px;
            color: #d9e5f7;
            text-decoration: none;
            font-size: 13px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2455a3;
            color: white;
        }

        .logout-form {
            margin-top: 30px;
        }

        .logout-form button {
            width: 100%;
            padding: 12px;
            background: #173765;
            border: 1px solid #36547f;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            font-family: inherit;
        }

        .main {
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .subtitle {
            margin-top: 7px;
            color: #718096;
            font-size: 13px;
        }

        .user-info {
            text-align: right;
            font-size: 13px;
        }

        .user-info span {
            display: block;
            margin-top: 5px;
            color: #64748b;
        }

        .panel {
            max-width: 1050px;
            background: white;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 5px 22px rgba(15, 23, 42, .04);
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .description {
            font-size: 12px;
            color: #718096;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
        }

        label span {
            color: #dc2626;
        }

        input,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
        }

        .hint {
            color: #718096;
            font-size: 11px;
        }

        .error {
            color: #dc2626;
            font-size: 11px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .price-section {
            grid-column: 1 / -1;
            border-top: 1px solid #edf1f7;
            padding-top: 22px;
        }

        .price-section h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .price-section p {
            color: #718096;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf1f7;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e8eef7;
            color: #334155;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                padding: 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-info {
                text-align: left;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .panel {
                padding: 18px;
            }

            .price-section {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">Booking<span>Flight</span></div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.flights.index') }}" class="active">Flights</a>
        <a href="{{ url('/admin/airports') }}">Airports</a>
        <a href="{{ url('/admin/airlines') }}">Airlines</a>
        <a href="{{ url('/admin/bookings') }}">Bookings</a>
        <a href="{{ url('/admin/payments') }}">Payments</a>
        <a href="{{ url('/admin/customers') }}">Customers</a>
        <a href="{{ url('/admin/reports') }}">Reports</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Tambah Penerbangan</h1>
            <p class="subtitle">Masukkan informasi penerbangan dan harga setiap kelas.</p>
        </div>

        <div class="user-info">
            <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
            <span>{{ ucfirst(auth()->user()->role ?? 'admin') }}</span>
        </div>
    </header>

    <section class="panel">
        <h2>Informasi Penerbangan</h2>
        <p class="description">
            Lengkapi seluruh data penerbangan yang akan ditambahkan.
        </p>

        @if($errors->any())
            <div class="alert">
                <strong>Data belum dapat disimpan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.flights.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="airline_id">Maskapai <span>*</span></label>
                    <select id="airline_id" name="airline_id" required>
                        <option value="">-- Pilih Maskapai --</option>
                        @foreach($airlines as $airline)
                            <option
                                value="{{ $airline->id }}"
                                {{ old('airline_id') == $airline->id ? 'selected' : '' }}
                            >
                                {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('airline_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="aircraft_id">Pesawat</label>
                    <select id="aircraft_id" name="aircraft_id">
                        <option value="">-- Pilih Pesawat (Opsional) --</option>
                        @foreach($aircrafts as $aircraft)
                            <option
                                value="{{ $aircraft->id }}"
                                data-airline="{{ $aircraft->airline_id }}"
                                {{ old('aircraft_id') == $aircraft->id ? 'selected' : '' }}
                            >
                                {{ $aircraft->name }}
                            </option>
                        @endforeach
                    </select>
                    <span class="hint">Pesawat harus sesuai dengan maskapai yang dipilih.</span>
                    @error('aircraft_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="departure_airport_id">Bandara Keberangkatan <span>*</span></label>
                    <select id="departure_airport_id" name="departure_airport_id" required>
                        <option value="">-- Pilih Bandara --</option>
                        @foreach($airports as $airport)
                            <option
                                value="{{ $airport->id }}"
                                {{ old('departure_airport_id') == $airport->id ? 'selected' : '' }}
                            >
                                {{ $airport->code }} - {{ $airport->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('departure_airport_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="arrival_airport_id">Bandara Tujuan <span>*</span></label>
                    <select id="arrival_airport_id" name="arrival_airport_id" required>
                        <option value="">-- Pilih Bandara --</option>
                        @foreach($airports as $airport)
                            <option
                                value="{{ $airport->id }}"
                                {{ old('arrival_airport_id') == $airport->id ? 'selected' : '' }}
                            >
                                {{ $airport->code }} - {{ $airport->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('arrival_airport_id')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="flight_number">Nomor Penerbangan <span>*</span></label>
                    <input
                        type="text"
                        id="flight_number"
                        name="flight_number"
                        value="{{ old('flight_number') }}"
                        maxlength="30"
                        placeholder="Contoh: GA123"
                        required
                    >
                    @error('flight_number')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="departure_time">Waktu Keberangkatan <span>*</span></label>
                    <input
                        type="datetime-local"
                        id="departure_time"
                        name="departure_time"
                        value="{{ old('departure_time') }}"
                        required
                    >
                    @error('departure_time')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="arrival_time">Waktu Kedatangan <span>*</span></label>
                    <input
                        type="datetime-local"
                        id="arrival_time"
                        name="arrival_time"
                        value="{{ old('arrival_time') }}"
                        required
                    >
                    @error('arrival_time')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="price-section">
                    <h3>Harga Tiket Berdasarkan Kelas</h3>
                    <p>Masukkan harga tiket untuk masing-masing kelas penerbangan.</p>
                </div>

                <div class="form-group">
                    <label for="price_economy">Harga Economy (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="price_economy"
                        name="price_economy"
                        value="{{ old('price_economy') }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 1250000"
                        required
                    >
                    @error('price_economy')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price_premium_economy">Harga Premium Economy (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="price_premium_economy"
                        name="price_premium_economy"
                        value="{{ old('price_premium_economy') }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 2000000"
                        required
                    >
                    @error('price_premium_economy')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price_business">Harga Business (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="price_business"
                        name="price_business"
                        value="{{ old('price_business') }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 3500000"
                        required
                    >
                    @error('price_business')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price_first">Harga First Class (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="price_first"
                        name="price_first"
                        value="{{ old('price_first') }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 5000000"
                        required
                    >
                    @error('price_first')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('admin.flights.index') }}" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Penerbangan
                </button>
            </div>
        </form>
    </section>

</main>

<script>
    const airlineSelect = document.getElementById('airline_id');
    const aircraftSelect = document.getElementById('aircraft_id');

    function filterAircrafts() {
        const airlineId = airlineSelect.value;

        Array.from(aircraftSelect.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = airlineId !== ''
                && option.dataset.airline !== airlineId;

            if (option.hidden && option.selected) {
                aircraftSelect.value = '';
            }
        });
    }

    airlineSelect.addEventListener('change', filterAircrafts);
    filterAircrafts();

    const departure = document.getElementById('departure_time');
    const arrival = document.getElementById('arrival_time');

    function updateArrivalMinimum() {
        arrival.min = departure.value;

        if (arrival.value && arrival.value <= departure.value) {
            arrival.setCustomValidity(
                'Waktu kedatangan harus setelah waktu keberangkatan.'
            );
        } else {
            arrival.setCustomValidity('');
        }
    }

    departure.addEventListener('change', updateArrivalMinimum);
    arrival.addEventListener('change', updateArrivalMinimum);
    updateArrivalMinimum();
</script>

</body>
</html>
