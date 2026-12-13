
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\StaffBookingController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\PromotionController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Flight;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'staff' => redirect()->route('staff.dashboard'),
        'customer' => redirect()->route('customer.dashboard'),
        default => abort(403, 'Role akun tidak dikenali.'),
    };

});


/*
|--------------------------------------------------------------------------
| LOGIN DAN REGISTER
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', AdminMiddleware::class])
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // PENERBANGAN
        Route::get('/flights', [FlightController::class, 'index'])
            ->name('flights.index');

        Route::get('/flights/create', [FlightController::class, 'create'])
            ->name('flights.create');

        Route::post('/flights', [FlightController::class, 'store'])
            ->name('flights.store');

        Route::get('/flights/{id}/edit', [FlightController::class, 'edit'])
            ->whereNumber('id')
            ->name('flights.edit');

        Route::put('/flights/{id}', [FlightController::class, 'update'])
            ->whereNumber('id')
            ->name('flights.update');

        Route::delete('/flights/{id}', [FlightController::class, 'destroy'])
            ->whereNumber('id')
            ->name('flights.destroy');


        // BANDARA
        Route::get('/airports', [AdminManagementController::class, 'index'])
            ->defaults('type', 'airports')
            ->name('airports.index');

        Route::get('/airports/create', [AdminManagementController::class, 'create'])
            ->defaults('type', 'airports')
            ->name('airports.create');

        Route::post('/airports', [AdminManagementController::class, 'store'])
            ->defaults('type', 'airports')
            ->name('airports.store');

        Route::get('/airports/{id}/edit', [AdminManagementController::class, 'edit'])
            ->whereNumber('id')
            ->defaults('type', 'airports')
            ->name('airports.edit');

        Route::put('/airports/{id}', [AdminManagementController::class, 'update'])
            ->whereNumber('id')
            ->defaults('type', 'airports')
            ->name('airports.update');

        Route::delete('/airports/{id}', [AdminManagementController::class, 'destroy'])
            ->whereNumber('id')
            ->defaults('type', 'airports')
            ->name('airports.destroy');


        // MASKAPAI
        Route::get('/airlines', [AdminManagementController::class, 'index'])
            ->defaults('type', 'airlines')
            ->name('airlines.index');

        Route::get('/airlines/create', [AdminManagementController::class, 'create'])
            ->defaults('type', 'airlines')
            ->name('airlines.create');

        Route::post('/airlines', [AdminManagementController::class, 'store'])
            ->defaults('type', 'airlines')
            ->name('airlines.store');

        Route::get('/airlines/{id}/edit', [AdminManagementController::class, 'edit'])
            ->whereNumber('id')
            ->defaults('type', 'airlines')
            ->name('airlines.edit');

        Route::put('/airlines/{id}', [AdminManagementController::class, 'update'])
            ->whereNumber('id')
            ->defaults('type', 'airlines')
            ->name('airlines.update');

        Route::delete('/airlines/{id}', [AdminManagementController::class, 'destroy'])
            ->whereNumber('id')
            ->defaults('type', 'airlines')
            ->name('airlines.destroy');


        // PESAWAT
        Route::get('/aircrafts', [AdminManagementController::class, 'index'])
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.index');

        Route::get('/aircrafts/create', [AdminManagementController::class, 'create'])
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.create');

        Route::post('/aircrafts', [AdminManagementController::class, 'store'])
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.store');

        Route::get('/aircrafts/{id}/edit', [AdminManagementController::class, 'edit'])
            ->whereNumber('id')
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.edit');

        Route::put('/aircrafts/{id}', [AdminManagementController::class, 'update'])
            ->whereNumber('id')
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.update');

        Route::delete('/aircrafts/{id}', [AdminManagementController::class, 'destroy'])
            ->whereNumber('id')
            ->defaults('type', 'aircrafts')
            ->name('aircrafts.destroy');


        // BOOKING ADMIN
        Route::get('/bookings', [AdminManagementController::class, 'index'])
            ->defaults('type', 'bookings')
            ->name('bookings.index');

        Route::patch('/bookings/{id}/status', [
            AdminManagementController::class,
            'updateStatus',
        ])
            ->whereNumber('id')
            ->defaults('type', 'bookings')
            ->name('bookings.status');


        // PEMBAYARAN ADMIN
        Route::get('/payments', [AdminManagementController::class, 'index'])
            ->defaults('type', 'payments')
            ->name('payments.index');

        Route::patch('/payments/{id}/status', [
            AdminManagementController::class,
            'updateStatus',
        ])
            ->whereNumber('id')
            ->defaults('type', 'payments')
            ->name('payments.status');


        // PELANGGAN
        Route::get('/customers', [AdminManagementController::class, 'index'])
            ->defaults('type', 'customers')
            ->name('customers.index');


        // PROMO ADMIN
        Route::resource('promotions', PromotionController::class)
            ->except(['show']);


        // LAPORAN
        Route::get('/reports', [AdminManagementController::class, 'index'])
            ->defaults('type', 'reports')
            ->name('reports.index');

    });


/*
|--------------------------------------------------------------------------
| STAFF
|--------------------------------------------------------------------------
*/

Route::prefix('staff')
    ->name('staff.')
    ->middleware('auth')
    ->group(function () {

        // DASHBOARD STAFF
        Route::get('/dashboard', function () {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $pendingBookings = DB::table('bookings')
                ->where('status', 'pending')
                ->count();

            $totalFlights = DB::table('flights')
                ->where('departure_time', '>=', now())
                ->count();

            $pendingPayments = DB::table('payments')
                ->where('status', 'pending')
                ->count();

            return view('staff.dashboard', compact(
                'pendingBookings',
                'totalFlights',
                'pendingPayments'
            ));

        })->name('dashboard');


        // DAFTAR PEMESANAN
        Route::get('/bookings', [
            StaffBookingController::class,
            'index',
        ])->name('bookings');


        // VERIFIKASI PEMBAYARAN
        Route::get('/payments', function () {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $payments = DB::table('payments')
                ->leftJoin(
                    'bookings',
                    'payments.booking_id',
                    '=',
                    'bookings.id'
                )
                ->select(
                    'payments.*',
                    'bookings.booking_code',
                    'bookings.customer_id'
                )
                ->orderByDesc('payments.id')
                ->get();

            return view('staff.payments.index', compact('payments'));

        })->name('payments');


        // MEMPERBARUI STATUS PEMBAYARAN
        Route::patch('/payments/{id}/status', function (
            Request $request,
            $id
        ) {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $request->validate([
                'status' => 'required|in:paid',
            ]);

            DB::transaction(function () use ($id) {

                $payment = DB::table('payments')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$payment, 404, 'Data pembayaran tidak ditemukan.');

                $booking = DB::table('bookings')
                    ->where('id', $payment->booking_id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$booking, 404, 'Data pemesanan tidak ditemukan.');

                if ($payment->status === 'paid') {
                    return;
                }

                $details = DB::table('booking_details')
                    ->where('booking_id', $booking->id)
                    ->get();

                abort_if(
                    $details->isEmpty(),
                    422,
                    'Detail penerbangan belum tersedia.'
                );

                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update([
                        'status' => 'confirmed',
                        'updated_at' => now(),
                    ]);

                foreach ($details as $detail) {

                    $ticketExists = DB::table('tickets')
                        ->where('booking_detail_id', $detail->id)
                        ->exists();

                    if (!$ticketExists) {

                        DB::table('tickets')->insert([
                            'booking_detail_id' => $detail->id,
                            'ticket_number' => 'TKT-'
                                . now()->format('YmdHis')
                                . '-'
                                . strtoupper(Str::random(6)),
                            'status' => 'issued',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                    }
                }

            });

            return redirect()
                ->route('staff.payments')
                ->with(
                    'success',
                    'Pembayaran berhasil diverifikasi. Booking telah dikonfirmasi dan tiket berhasil diterbitkan.'
                );

        })->whereNumber('id')->name('payments.status');


        // JADWAL PENERBANGAN
        Route::get('/flights', function () {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $flights = Flight::with([
                'airline',
                'aircraft',
                'departureAirport',
                'arrivalAirport',
            ])
                ->orderBy('departure_time')
                ->get();

            return view('staff.flights.index', compact('flights'));

        })->name('flights');


        // DATA PENUMPANG
        Route::get('/passengers', function () {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $passengers = DB::table('passengers')
                ->leftJoin(
                    'booking_details',
                    'passengers.id',
                    '=',
                    'booking_details.passenger_id'
                )
                ->leftJoin(
                    'bookings',
                    'booking_details.booking_id',
                    '=',
                    'bookings.id'
                )
                ->select(
                    'passengers.*',
                    'bookings.booking_code'
                )
                ->orderByDesc('passengers.id')
                ->get();

            return view('staff.passengers.index', compact('passengers'));

        })->name('passengers');


        // DAFTAR TIKET
        Route::get('/tickets', function () {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $tickets = DB::table('tickets')
                ->join(
                    'booking_details',
                    'tickets.booking_detail_id',
                    '=',
                    'booking_details.id'
                )
                ->join(
                    'bookings',
                    'booking_details.booking_id',
                    '=',
                    'bookings.id'
                )
                ->join(
                    'flights',
                    'booking_details.flight_id',
                    '=',
                    'flights.id'
                )
                ->leftJoin(
                    'passengers',
                    'booking_details.passenger_id',
                    '=',
                    'passengers.id'
                )
                ->leftJoin(
                    'airlines',
                    'flights.airline_id',
                    '=',
                    'airlines.id'
                )
                ->leftJoin(
                    'airports as departure',
                    'flights.departure_airport_id',
                    '=',
                    'departure.id'
                )
                ->leftJoin(
                    'airports as arrival',
                    'flights.arrival_airport_id',
                    '=',
                    'arrival.id'
                )
                ->select(
                    'tickets.id',
                    'tickets.ticket_number',
                    'tickets.status as ticket_status',
                    'bookings.booking_code',
                    'bookings.status as booking_status',
                    'passengers.name as passenger_name',
                    'flights.flight_number',
                    'flights.departure_time',
                    'flights.arrival_time',
                    'airlines.name as airline_name',
                    'departure.name as departure_airport',
                    'arrival.name as arrival_airport'
                )
                ->orderByDesc('tickets.id')
                ->get();

            return view('staff.tickets.index', compact('tickets'));

        })->name('tickets');


        // MENERBITKAN TIKET
        Route::post('/bookings/{id}/issue-tickets', function ($id) {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $booking = DB::table('bookings')
                ->where('id', $id)
                ->first();

            abort_if(!$booking, 404, 'Pemesanan tidak ditemukan.');

            $issuedCount = DB::transaction(function () use ($booking) {

                $booking = DB::table('bookings')
                    ->where('id', $booking->id)
                    ->lockForUpdate()
                    ->first();

                $hasPaidPayment = DB::table('payments')
                    ->where('booking_id', $booking->id)
                    ->where('status', 'paid')
                    ->exists();

                abort_unless(
                    $hasPaidPayment,
                    422,
                    'Tiket tidak dapat diterbitkan sebelum pembayaran terkonfirmasi.'
                );

                $details = DB::table('booking_details')
                    ->where('booking_id', $booking->id)
                    ->get();

                abort_if(
                    $details->isEmpty(),
                    422,
                    'Pemesanan ini belum memiliki detail penerbangan.'
                );

                $count = 0;

                foreach ($details as $detail) {

                    $exists = DB::table('tickets')
                        ->where('booking_detail_id', $detail->id)
                        ->exists();

                    if ($exists) {
                        continue;
                    }

                    DB::table('tickets')->insert([
                        'booking_detail_id' => $detail->id,
                        'ticket_number' => 'TKT-'
                            . now()->format('YmdHis')
                            . '-'
                            . strtoupper(Str::random(6)),
                        'status' => 'issued',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $count++;

                }

                return $count;

            });

            return redirect()
                ->route('staff.bookings')
                ->with(
                    'success',
                    $issuedCount > 0
                        ? "{$issuedCount} tiket berhasil diterbitkan."
                        : 'Semua detail pemesanan ini sudah memiliki tiket.'
                );

        })->whereNumber('id')->name('bookings.issue-tickets');


        // HALAMAN CETAK TIKET
        Route::get('/tickets/{id}/print', function ($id) {

            abort_unless(
                Auth::user()->role === 'staff',
                403,
                'Halaman ini hanya dapat diakses oleh Staff.'
            );

            $ticket = DB::table('tickets')
                ->join(
                    'booking_details',
                    'tickets.booking_detail_id',
                    '=',
                    'booking_details.id'
                )
                ->join(
                    'bookings',
                    'booking_details.booking_id',
                    '=',
                    'bookings.id'
                )
                ->join(
                    'flights',
                    'booking_details.flight_id',
                    '=',
                    'flights.id'
                )
                ->leftJoin(
                    'passengers',
                    'booking_details.passenger_id',
                    '=',
                    'passengers.id'
                )
                ->leftJoin(
                    'seats',
                    'booking_details.seat_id',
                    '=',
                    'seats.id'
                )
                ->leftJoin(
                    'airlines',
                    'flights.airline_id',
                    '=',
                    'airlines.id'
                )
                ->leftJoin(
                    'airports as departure',
                    'flights.departure_airport_id',
                    '=',
                    'departure.id'
                )
                ->leftJoin(
                    'airports as arrival',
                    'flights.arrival_airport_id',
                    '=',
                    'arrival.id'
                )
                ->where('tickets.id', $id)
                ->select(
                    'tickets.ticket_number',
                    'tickets.status as ticket_status',
                    'bookings.booking_code',
                    'passengers.name as passenger_name',
                    'passengers.identity_number',
                    'flights.flight_number',
                    'flights.departure_time',
                    'flights.arrival_time',
                    'airlines.name as airline_name',
                    'departure.name as departure_airport',
                    'departure.code as departure_code',
                    'arrival.name as arrival_airport',
                    'arrival.code as arrival_code',
                    'seats.seat_number',
                    'seats.seat_class'
                )
                ->first();

            abort_if(!$ticket, 404, 'Tiket tidak ditemukan.');

            abort_unless(
                $ticket->ticket_status === 'issued',
                422,
                'Tiket ini belum diterbitkan.'
            );

            return view('staff.tickets.print', compact('ticket'));

        })->whereNumber('id')->name('tickets.print');

    });


/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::prefix('customer')
    ->name('customer.')
    ->middleware('auth')
    ->group(function () {

        // DASHBOARD CUSTOMER
        Route::get('/dashboard', function (Request $request) {

            abort_unless(
                Auth::user()->role === 'customer',
                403,
                'Halaman ini hanya dapat diakses oleh Customer.'
            );

            $selectedDate = $request->query(
                'departure_date',
                now()->toDateString()
            );

            $request->validate([
                'departure_date' => 'nullable|date|after_or_equal:today',
            ]);

            // DATA PENERBANGAN
            $flights = DB::table('flights')
                ->join(
                    'airlines',
                    'flights.airline_id',
                    '=',
                    'airlines.id'
                )
                ->join(
                    'airports as departure',
                    'flights.departure_airport_id',
                    '=',
                    'departure.id'
                )
                ->join(
                    'airports as arrival',
                    'flights.arrival_airport_id',
                    '=',
                    'arrival.id'
                )
                ->select(
                    'flights.id',
                    'flights.departure_airport_id',
                    'flights.arrival_airport_id',
                    'flights.flight_number',
                    'flights.departure_time',
                    'flights.arrival_time',
                    'flights.price',
                    'airlines.name as airline_name',
                    'departure.name as departure_airport',
                    'departure.code as departure_code',
                    'arrival.name as arrival_airport',
                    'arrival.code as arrival_code'
                )
                ->whereDate('flights.departure_time', $selectedDate)
                ->where('flights.departure_time', '>', now())
                ->orderBy('flights.departure_time')
                ->get();

            // PROMOSI YANG MASIH BERLAKU
            $today = now()->toDateString();

            $promotions = DB::table('promotions')
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->orderByDesc('discount')
                ->get();

            // STATISTIK PEMESANAN CUSTOMER
            $customerId = DB::table('customers')
                ->where('email', Auth::user()->email)
                ->value('id');

            $totalBookings = 0;
            $confirmedBookings = 0;
            $pendingPayments = 0;
            $issuedTickets = 0;

            if ($customerId) {
                $totalBookings = DB::table('bookings')
                    ->where('customer_id', $customerId)
                    ->count();

                $confirmedBookings = DB::table('bookings')
                    ->where('customer_id', $customerId)
                    ->where('status', 'confirmed')
                    ->count();

                $pendingPayments = DB::table('payments')
                    ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
                    ->where('bookings.customer_id', $customerId)
                    ->where('payments.status', 'pending')
                    ->count();

                $issuedTickets = DB::table('tickets')
                    ->join('booking_details', 'tickets.booking_detail_id', '=', 'booking_details.id')
                    ->join('bookings', 'booking_details.booking_id', '=', 'bookings.id')
                    ->where('bookings.customer_id', $customerId)
                    ->where('tickets.status', 'issued')
                    ->count();
            }

            return view('customers.dashboard', compact(
                'flights',
                'selectedDate',
                'promotions',
                'totalBookings',
                'confirmedBookings',
                'pendingPayments',
                'issuedTickets'
            ));

        })->name('dashboard');


        // FORM PENCARIAN PENERBANGAN
        Route::get('/booking', [
            CustomerBookingController::class,
            'showSearch',
        ])->name('booking');


        // TANGGAL KEBERANGKATAN
        Route::get('/flights/dates', [
            CustomerBookingController::class,
            'getAvailableDates',
        ])->name('flights.dates');


        // HASIL PENCARIAN PENERBANGAN
        Route::get('/flights/search', [
            CustomerBookingController::class,
            'search',
        ])->name('flights.search');


        // MEMILIH PENERBANGAN
        Route::post('/flights/select', [
            CustomerBookingController::class,
            'selectFlights',
        ])->name('flights.select');


        // DATA PENUMPANG
        Route::get('/passengers', [
            CustomerBookingController::class,
            'showPassengers',
        ])->name('passengers');


        // MENYIMPAN BOOKING
        Route::post('/booking/store', [
            CustomerBookingController::class,
            'storeBooking',
        ])->name('booking.store');


        // HALAMAN PEMBAYARAN
        Route::get('/payment/{id}', [
            CustomerBookingController::class,
            'showPayment',
        ])->whereNumber('id')->name('payment');


        // MENYIMPAN METODE PEMBAYARAN
        Route::post('/payment/{id}', [
            CustomerBookingController::class,
            'storePayment',
        ])->whereNumber('id')->name('payment.store');


        // MENERAPKAN KODE PROMO
        Route::post('/payment/{id}/promo', [
            CustomerBookingController::class,
            'applyPromotion',
        ])->whereNumber('id')->name('promo.apply');


        // MENGHAPUS KODE PROMO
        Route::delete('/payment/{id}/promo', [
            CustomerBookingController::class,
            'removePromotion',
        ])->whereNumber('id')->name('promo.remove');


        // RIWAYAT BOOKING
        Route::get('/bookings', [
            CustomerBookingController::class,
            'bookings',
        ])->name('bookings');

    });
