
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Penerbangan | Booking.com</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f4f8;
            color: #262626;
        }

        .navbar {
            background: #003b95;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links form {
            display: inline;
        }

        .logout {
            border: 1px solid white;
            background: transparent;
            color: white;
            padding: 9px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .hero {
            background: #003b95;
            color: white;
            padding: 55px 7% 100px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            font-size: 16px;
        }

        .container {
            max-width: 1100px;
            margin: -55px auto 60px;
            padding: 0 20px;
        }

        .search-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,.12);
        }

        .search-card h2 {
            color: #003b95;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 9px;
            font-size: 14px;
        }

        select, input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #006ce4;
            box-shadow: 0 0 0 2px rgba(0,108,228,.12);
        }

        .full {
            grid-column: 1 / -1;
        }

        .date-section {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #e5e5e5;
        }

        .date-section h3 {
            color: #003b95;
            margin-bottom: 8px;
        }

        .date-description {
            color: #666;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .date-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .date-option {
            border: 1px solid #d5dbe5;
            border-radius: 8px;
            padding: 15px 10px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            background: white;
        }

        .date-option:hover {
            border-color: #006ce4;
            background: #f0f7ff;
        }

        .date-option.selected {
            border: 2px solid #006ce4;
            background: #eaf3ff;
            color: #003b95;
        }

        .date-option input {
            display: none;
        }

        .date-day {
            font-size: 22px;
            font-weight: bold;
            display: block;
        }

        .date-month {
            font-size: 14px;
            display: block;
            margin-top: 5px;
        }

        .date-weekday {
            color: #777;
            font-size: 12px;
            margin-top: 5px;
        }

        .date-status {
            color: #00875a;
            font-size: 11px;
            margin-top: 8px;
        }

        .message {
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .error {
            color: #a61b1b;
            background: #fff0f0;
            border: 1px solid #ffcaca;
        }

        .success {
            color: #176b42;
            background: #e9f8ef;
            border: 1px solid #b7e5c8;
        }

        .info {
            background: #f0f6ff;
            color: #003b95;
            border: 1px solid #c9defb;
        }

        .empty {
            background: #fff7e6;
            color: #805500;
            padding: 16px;
            border-radius: 7px;
            font-size: 14px;
            grid-column: 1 / -1;
        }

        .btn-search {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            background: #006ce4;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-search:hover {
            background: #0054b8;
        }

        .btn-search:disabled {
            background: #9bbde3;
            cursor: not-allowed;
        }

        .loading {
            color: #006ce4;
            font-size: 13px;
            margin-top: 12px;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #777;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 16px 5%;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 13px;
            }

            .hero {
                padding: 40px 5% 85px;
            }

            .hero h1 {
                font-size: 26px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .date-list {
                grid-template-columns: repeat(2, 1fr);
            }

            .search-card {
                padding: 20px;
            }
        }
    
/* ===== NAVBAR CUSTOMER SERAGAM BOOKING.COM ===== */
.navbar {
    width: 100%;
    min-height: 74px;
    padding: 13px 7% !important;
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 20px;
    flex-wrap: wrap;
    background: #ffffff !important;
    color: #173b70 !important;
    border-bottom: 1px solid #e8eef7;
    box-shadow: 0 3px 16px rgba(15, 45, 85, 0.07);
    position: relative;
    z-index: 20;
}

.navbar .brand {
    color: #003b95 !important;
    font-size: 27px !important;
    font-weight: 800 !important;
    text-decoration: none !important;
    letter-spacing: -0.8px;
    white-space: nowrap;
}

.navbar .brand span {
    color: #087cf0 !important;
}

.navbar .nav-links {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end;
    gap: 10px !important;
    flex-wrap: wrap;
}

.navbar .nav-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 15px;
    color: #334155 !important;
    background: transparent;
    border-radius: 9px;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    transition: .2s ease;
    margin: 0 !important;
}

.navbar .nav-links a:hover,
.navbar .nav-links a.active {
    color: #006ce4 !important;
    background: #eaf3ff !important;
}

.navbar .logout-form {
    display: inline-flex !important;
    margin: 0 !important;
}

.navbar .logout-button,
.navbar .logout {
    padding: 10px 19px !important;
    color: #dc3545 !important;
    background: #ffffff !important;
    border: 1px solid #f2cbd0 !important;
    border-radius: 9px !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    cursor: pointer;
    transition: .2s ease;
}

.navbar .logout-button:hover,
.navbar .logout:hover {
    color: #ffffff !important;
    background: #dc3545 !important;
}

@media (max-width: 700px) {
    .navbar {
        padding: 14px 5% !important;
        justify-content: center !important;
    }

    .navbar .brand {
        width: 100%;
        text-align: center;
        font-size: 24px !important;
    }

    .navbar .nav-links {
        width: 100%;
        justify-content: center;
        gap: 5px !important;
    }

    .navbar .nav-links a {
        padding: 9px 10px;
        font-size: 12px !important;
    }

    .navbar .logout-button {
        padding: 9px 13px !important;
        font-size: 12px !important;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('customer.dashboard') }}" class="brand">
        Booking<span>.com</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('customer.dashboard') }}"
           class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('customer.booking') }}"
           class="{{ request()->routeIs('customer.booking', 'customer.flights.*', 'customer.passengers') ? 'active' : '' }}">
            Cari Tiket
        </a>

        <a href="{{ route('customer.bookings') }}"
           class="{{ request()->routeIs('customer.bookings', 'customer.payment*') ? 'active' : '' }}">
            Pemesanan Saya
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</nav>

<section class="hero">
    <h1>Temukan Penerbangan Anda</h1>
    <p>Pilih kota asal dan tujuan untuk melihat jadwal keberangkatan yang tersedia.</p>
</section>

<div class="container">

    <div class="search-card">

        <h2>Cari Tiket Pesawat</h2>

        @if(session('error'))
            <div class="message error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="message success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="message error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.flights.search') }}"
              method="GET"
              id="searchForm">

            <div class="form-grid">

                <!-- BANDARA ASAL -->
                <div class="form-group">
                    <label for="origin">Bandara Asal</label>

                    <select name="origin" id="origin" required>
                        <option value="">Pilih bandara asal</option>

                        @foreach($airports as $airport)
                            <option
                                value="{{ $airport->id }}"
                                {{ old('origin', request('origin')) == $airport->id ? 'selected' : '' }}
                            >
                                {{ $airport->city_name ?? $airport->name }}
                                ({{ $airport->code }})
                            </option>
                        @endforeach
                    </select>

                    @error('origin')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <!-- BANDARA TUJUAN -->
                <div class="form-group">
                    <label for="destination">Bandara Tujuan</label>

                    <select name="destination" id="destination" required>
                        <option value="">Pilih bandara tujuan</option>

                        @foreach($airports as $airport)
                            <option
                                value="{{ $airport->id }}"
                                {{ old('destination', request('destination')) == $airport->id ? 'selected' : '' }}
                            >
                                {{ $airport->city_name ?? $airport->name }}
                                ({{ $airport->code }})
                            </option>
                        @endforeach
                    </select>

                    @error('destination')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <!-- JUMLAH PENUMPANG -->
                <div class="form-group">
                    <label for="adults">Jumlah Penumpang</label>

                    <select name="adults" id="adults" required>
                        @for($i = 1; $i <= 9; $i++)
                            <option
                                value="{{ $i }}"
                                {{ old('adults', 1) == $i ? 'selected' : '' }}
                            >
                                {{ $i }} Penumpang
                            </option>
                        @endfor
                    </select>
                </div>

                <!-- KELAS PENERBANGAN -->
                <div class="form-group">
                    <label for="seat_class">Kelas Penerbangan</label>

                    <select name="seat_class" id="seat_class" required>
                        <option value="economy"
                            {{ old('seat_class', 'economy') == 'economy' ? 'selected' : '' }}>
                            Economy
                        </option>

                        <option value="premium_economy"
                            {{ old('seat_class') == 'premium_economy' ? 'selected' : '' }}>
                            Premium Economy
                        </option>

                        <option value="business"
                            {{ old('seat_class') == 'business' ? 'selected' : '' }}>
                            Business
                        </option>

                        <option value="first"
                            {{ old('seat_class') == 'first' ? 'selected' : '' }}>
                            First Class
                        </option>
                    </select>
                </div>

            </div>

            <!-- TANGGAL KEBERANGKATAN -->
            <div class="date-section">

                <h3>Tanggal Keberangkatan</h3>

                <p class="date-description">
                    Pilih asal dan tujuan terlebih dahulu.
                    Tanggal akan muncul otomatis berdasarkan jadwal penerbangan.
                </p>

                <div id="dateMessage" class="message info">
                    Silakan pilih bandara asal dan tujuan untuk melihat tanggal keberangkatan.
                </div>

                <div id="dateList" class="date-list"></div>

                <input
                    type="hidden"
                    name="departure_date"
                    id="departure_date"
                    value="{{ old('departure_date') }}"
                    required
                >

                <div id="loading" class="loading" style="display:none">
                    Sedang mengambil jadwal keberangkatan...
                </div>

                @error('departure_date')
                    <small style="color:red">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit"
                    class="btn-search"
                    id="searchButton"
                    disabled>
                Cari Penerbangan
            </button>

        </form>

    </div>

</div>

<div class="footer">
    © {{ date('Y') }} Booking.com - Sistem Pemesanan Tiket Pesawat
</div>

<script>
    const origin = document.getElementById('origin');
    const destination = document.getElementById('destination');
    const dateList = document.getElementById('dateList');
    const dateMessage = document.getElementById('dateMessage');
    const departureDate = document.getElementById('departure_date');
    const searchButton = document.getElementById('searchButton');
    const loading = document.getElementById('loading');

    const datesUrl = @json(route('customer.flights.dates'));

    // Tanggal yang sebelumnya dipilih atau dikirim dari halaman sebelumnya.
    const oldDate = @json(old('departure_date', request('departure_date')));

    function resetDates(message) {
        dateList.innerHTML = '';
        departureDate.value = '';
        searchButton.disabled = true;

        dateMessage.style.display = 'block';
        dateMessage.textContent = message;
    }

    function formatDate(dateString) {
        const date = new Date(dateString + 'T00:00:00');

        return {
            day: date.getDate(),
            month: date.toLocaleDateString('id-ID', {
                month: 'long'
            }),
            weekday: date.toLocaleDateString('id-ID', {
                weekday: 'long'
            })
        };
    }

    async function loadDates() {
        const originValue = origin.value;
        const destinationValue = destination.value;

        resetDates('Memuat tanggal keberangkatan...');

        if (!originValue || !destinationValue) {
            resetDates(
                'Silakan pilih bandara asal dan tujuan terlebih dahulu.'
            );
            return;
        }

        if (originValue === destinationValue) {
            resetDates(
                'Bandara asal dan tujuan tidak boleh sama.'
            );
            return;
        }

        loading.style.display = 'block';
        dateMessage.style.display = 'none';

        try {
            const params = new URLSearchParams({
                origin: originValue,
                destination: destinationValue
            });

            const response = await fetch(
                `${datesUrl}?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(
                    'Gagal mengambil tanggal penerbangan.'
                );
            }

            const result = await response.json();
            const dates = result.dates || [];

            dateList.innerHTML = '';

            if (dates.length === 0) {
                resetDates(
                    'Maaf, belum ada jadwal penerbangan untuk rute ini.'
                );
                return;
            }

            dateMessage.style.display = 'none';

            dates.forEach(dateString => {
                const formatted = formatDate(dateString);

                const label = document.createElement('label');
                label.className = 'date-option';

                label.innerHTML = `
                    <input
                        type="radio"
                        name="date_choice"
                        value="${dateString}"
                    >

                    <span class="date-day">
                        ${formatted.day}
                    </span>

                    <span class="date-month">
                        ${formatted.month}
                    </span>

                    <span class="date-weekday">
                        ${formatted.weekday}
                    </span>

                    <div class="date-status">
                        Jadwal tersedia
                    </div>
                `;

                const radio = label.querySelector('input');

                radio.addEventListener('change', function () {

                    document.querySelectorAll('.date-option')
                        .forEach(item => {
                            item.classList.remove('selected');
                        });

                    label.classList.add('selected');

                    departureDate.value = dateString;

                    searchButton.disabled = false;
                });

                dateList.appendChild(label);
            });

            // Memilih kembali tanggal sebelumnya jika masih tersedia.
            if (oldDate && dates.includes(oldDate)) {

                const oldRadio = Array.from(
                    dateList.querySelectorAll('input[name="date_choice"]')
                ).find(radio => radio.value === oldDate);

                if (oldRadio) {
                    oldRadio.checked = true;

                    oldRadio.dispatchEvent(
                        new Event('change')
                    );
                }
            }

        } catch (error) {

            resetDates(
                'Terjadi kesalahan saat mengambil jadwal. Silakan coba lagi.'
            );

            console.error(error);

        } finally {

            loading.style.display = 'none';

        }
    }

    // Memuat tanggal ketika bandara diubah.
    origin.addEventListener('change', loadDates);
    destination.addEventListener('change', loadDates);

    // Memastikan tanggal sudah dipilih sebelum pencarian.
    document.getElementById('searchForm')
        .addEventListener('submit', function(event) {

            if (!departureDate.value) {
                event.preventDefault();

                alert(
                    'Silakan pilih tanggal keberangkatan terlebih dahulu.'
                );
            }

        });

    // Otomatis mengambil tanggal ketika bandara sudah terisi dari dashboard.
    if (origin.value && destination.value) {
        loadDates();
    }

</script>

</body>
</html>
    