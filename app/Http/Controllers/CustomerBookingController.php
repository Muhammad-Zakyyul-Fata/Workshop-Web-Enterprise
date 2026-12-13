<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Throwable;

class CustomerBookingController extends Controller
{
    private function customerOnly()
    {
        if (!Auth::check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role !== 'customer') {
            abort(403, 'Halaman ini hanya untuk customer.');
        }
    }

    private function getCustomerId()
    {
        $user = Auth::user();

        $customer = DB::table('customers')
            ->where('email', $user->email)
            ->first();

        if ($customer) {
            return $customer->id;
        }

        return DB::table('customers')->insertGetId([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function getFlight($flightId)
    {
        $flight = DB::table('flights')
            ->join('airlines', 'flights.airline_id', '=', 'airlines.id')
            ->join('aircrafts', 'flights.aircraft_id', '=', 'aircrafts.id')
            ->join('airports as departure', 'flights.departure_airport_id', '=', 'departure.id')
            ->join('airports as arrival', 'flights.arrival_airport_id', '=', 'arrival.id')
            ->where('flights.id', $flightId)
            ->select(
                'flights.*',
                'airlines.name as airline_name',
                'aircrafts.name as aircraft_name',
                'departure.name as departure_airport_name',
                'departure.code as departure_airport_code',
                'arrival.name as arrival_airport_name',
                'arrival.code as arrival_airport_code'
            )
            ->first();

        if (!$flight) {
            return null;
        }

        $flight->airline = (object) [
            'name' => $flight->airline_name
        ];

        $flight->aircraft = (object) [
            'name' => $flight->aircraft_name
        ];

        $flight->departureAirport = (object) [
            'name' => $flight->departure_airport_name,
            'code' => $flight->departure_airport_code
        ];

        $flight->arrivalAirport = (object) [
            'name' => $flight->arrival_airport_name,
            'code' => $flight->arrival_airport_code
        ];

        return $flight;
    }

    // Mengambil harga sesuai kelas yang dipilih.
    private function getClassPrice($flight, $seatClass)
    {
        $priceColumns = [
            'economy' => 'price_economy',
            'premium_economy' => 'price_premium_economy',
            'business' => 'price_business',
            'first' => 'price_first',
        ];

        $column = $priceColumns[$seatClass] ?? 'price_economy';

        return (float) $flight->{$column};
    }

    // Mengambil kursi yang belum dipesan untuk penerbangan dan kelas tertentu.
    private function getAvailableSeats($flightId, $seatClass = 'economy')
    {
        $flight = DB::table('flights')
            ->where('id', $flightId)
            ->first();

        if (!$flight || !$flight->aircraft_id) {
            return collect();
        }

        $occupiedSeats = DB::table('booking_details')
            ->join(
                'bookings',
                'booking_details.booking_id',
                '=',
                'bookings.id'
            )
            ->where('booking_details.flight_id', $flightId)
            ->whereNotIn('bookings.status', ['cancelled', 'canceled'])
            ->whereNotNull('booking_details.seat_id')
            ->pluck('booking_details.seat_id');

        return DB::table('seats')
            ->where('aircraft_id', $flight->aircraft_id)
            ->where('seat_class', $seatClass)
            ->whereNotIn('id', $occupiedSeats)
            ->orderBy('seat_number')
            ->get();
    }

    /*
    |----------------------------------------------------------------------
    | HALAMAN PENCARIAN PENERBANGAN
    |----------------------------------------------------------------------
    */

    public function showSearch(Request $request)
    {
        $this->customerOnly();

        $airports = DB::table('airports')
            ->orderBy('name')
            ->get();

        $origin = $request->query('origin');
        $destination = $request->query('destination');

        return view('customers.search', compact(
            'airports',
            'origin',
            'destination'
        ));
    }

    /*
    |----------------------------------------------------------------------
    | MENGAMBIL TANGGAL PENERBANGAN
    |----------------------------------------------------------------------
    */

    public function getAvailableDates(Request $request)
    {
        $this->customerOnly();

        $validator = Validator::make($request->all(), [
            'origin' => 'required|exists:airports,id',
            'destination' => 'required|exists:airports,id|different:origin',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'dates' => [],
                'message' => 'Bandara asal atau tujuan tidak valid.'
            ], 422);
        }

        $dates = DB::table('flights')
            ->where('departure_airport_id', $request->origin)
            ->where('arrival_airport_id', $request->destination)
            ->where('departure_time', '>', now())
            ->selectRaw('DATE(departure_time) as departure_date')
            ->distinct()
            ->orderBy('departure_date')
            ->pluck('departure_date');

        return response()->json([
            'dates' => $dates
        ]);
    }

    /*
    |----------------------------------------------------------------------
    | PENCARIAN PENERBANGAN
    |----------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $this->customerOnly();

        $validator = Validator::make($request->all(), [
            'origin' => 'required|exists:airports,id',
            'destination' => 'required|exists:airports,id|different:origin',
            'departure_date' => 'required|date|after_or_equal:today',
            'adults' => 'required|integer|min:1|max:9',
            'seat_class' => 'required|in:economy,premium_economy,business,first',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $search = $validator->validated();

        session([
            'customer_booking_search' => $search,
            'selected_flight_id' => null,
        ]);

        $flights = DB::table('flights')
            ->where('departure_airport_id', $search['origin'])
            ->where('arrival_airport_id', $search['destination'])
            ->whereDate('departure_time', $search['departure_date'])
            ->where('departure_time', '>', now())
            ->orderBy('departure_time')
            ->get();

        $outboundFlights = collect();

        foreach ($flights as $flight) {
            $availableSeats = $this->getAvailableSeats(
                $flight->id,
                $search['seat_class']
            );

            if ($availableSeats->count() >= $search['adults']) {
                $flightData = $this->getFlight($flight->id);

                if ($flightData) {
                    $flightData->selected_class_price = $this->getClassPrice(
                        $flightData,
                        $search['seat_class']
                    );

                    $outboundFlights->push($flightData);
                }
            }
        }

        $airports = DB::table('airports')
            ->get()
            ->keyBy('id');

        return view('customers.results', compact(
            'outboundFlights',
            'airports',
            'search'
        ));
    }

    /*
    |----------------------------------------------------------------------
    | MEMILIH PENERBANGAN
    |----------------------------------------------------------------------
    */

    public function selectFlights(Request $request)
    {
        $this->customerOnly();

        $request->validate([
            'outbound_flight_id' => 'required|integer|exists:flights,id',
        ]);

        $search = session('customer_booking_search');

        if (!$search) {
            return redirect()
                ->route('customer.booking')
                ->with('error', 'Silakan lakukan pencarian kembali.');
        }

        $flight = DB::table('flights')
            ->where('id', $request->outbound_flight_id)
            ->where('departure_airport_id', $search['origin'])
            ->where('arrival_airport_id', $search['destination'])
            ->whereDate('departure_time', $search['departure_date'])
            ->first();

        if (!$flight || Carbon::parse($flight->departure_time)->isPast()) {
            return back()->with('error', 'Penerbangan tidak tersedia.');
        }

        $availableSeats = $this->getAvailableSeats(
            $flight->id,
            $search['seat_class']
        );

        if ($availableSeats->count() < $search['adults']) {
            return back()->with('error', 'Kursi tidak mencukupi.');
        }

        session([
            'selected_flight_id' => $flight->id
        ]);

        return redirect()->route('customer.passengers');
    }

    /*
    |----------------------------------------------------------------------
    | HALAMAN DATA PENUMPANG DAN PEMILIHAN KURSI
    |----------------------------------------------------------------------
    */

    public function showPassengers()
    {
        $this->customerOnly();

        $flightId = session('selected_flight_id');
        $search = session('customer_booking_search');

        if (!$flightId || !$search) {
            return redirect()
                ->route('customer.booking')
                ->with('error', 'Silakan pilih penerbangan terlebih dahulu.');
        }

        $flight = $this->getFlight($flightId);

        if (!$flight || Carbon::parse($flight->departure_time)->isPast()) {
            return redirect()
                ->route('customer.booking')
                ->with('error', 'Penerbangan tidak tersedia.');
        }

        $availableSeats = $this->getAvailableSeats(
            $flightId,
            $search['seat_class']
        );

        if ($availableSeats->count() < $search['adults']) {
            return redirect()
                ->route('customer.booking')
                ->with('error', 'Kursi penerbangan sudah tidak mencukupi.');
        }

        $pricePerPassenger = $this->getClassPrice(
            $flight,
            $search['seat_class']
        );

        $totalPrice = $pricePerPassenger * (int) $search['adults'];

        return view('customers.passengers', compact(
            'flight',
            'search',
            'availableSeats',
            'pricePerPassenger',
            'totalPrice'
        ));
    }

    /*
    |----------------------------------------------------------------------
    | MENYIMPAN BOOKING
    |----------------------------------------------------------------------
    */

    public function storeBooking(Request $request)
    {
        $this->customerOnly();

        $search = session('customer_booking_search');
        $flightId = session('selected_flight_id');

        if (!$search || !$flightId) {
            return redirect()
                ->route('customer.booking')
                ->with('error', 'Sesi pemesanan sudah berakhir.');
        }

        $validator = Validator::make($request->all(), [
            'passengers' => 'required|array|size:' . $search['adults'],
            'passengers.*.name' => 'required|string|max:150',
            'passengers.*.identity_number' => 'nullable|string|max:100',
            'passengers.*.birth_date' => 'nullable|date|before:today',
            'passengers.*.seat_id' => 'required|integer|distinct|exists:seats,id',
        ], [
            'passengers.*.seat_id.required' => 'Silakan pilih kursi untuk setiap penumpang.',
            'passengers.*.seat_id.distinct' => 'Setiap penumpang harus memilih kursi yang berbeda.',
            'passengers.*.seat_id.exists' => 'Kursi yang dipilih tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $bookingId = DB::transaction(function () use (
                $request,
                $search,
                $flightId
            ) {
                $flight = DB::table('flights')
                    ->where('id', $flightId)
                    ->first();

                if (!$flight || !$flight->aircraft_id) {
                    throw new \Exception('Penerbangan atau pesawat tidak ditemukan.');
                }

                // Mengunci pesawat agar dua customer tidak memesan kursi
                // yang sama secara bersamaan melalui proses booking ini.
                DB::table('aircrafts')
                    ->where('id', $flight->aircraft_id)
                    ->lockForUpdate()
                    ->first();

                if (Carbon::parse($flight->departure_time)->isPast()) {
                    throw new \Exception('Jadwal penerbangan sudah lewat.');
                }

                $passengers = $request->input('passengers');

                $selectedSeatIds = collect($passengers)
                    ->pluck('seat_id')
                    ->map(fn ($id) => (int) $id);

                if ($selectedSeatIds->unique()->count() !== count($passengers)) {
                    throw new \Exception('Kursi untuk setiap penumpang harus berbeda.');
                }

                // Ambil ulang daftar kursi yang masih tersedia setelah lock.
                $availableSeats = $this->getAvailableSeats(
                    $flightId,
                    $search['seat_class']
                );

                $availableSeatIds = $availableSeats
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id);

                foreach ($selectedSeatIds as $seatId) {
                    if (!$availableSeatIds->contains($seatId)) {
                        throw new \Exception(
                            'Salah satu kursi sudah dipesan atau tidak sesuai kelas. Silakan pilih kursi lain.'
                        );
                    }
                }

                $pricePerPassenger = $this->getClassPrice(
                    $flight,
                    $search['seat_class']
                );

                if ($pricePerPassenger <= 0) {
                    throw new \Exception('Harga untuk kelas penerbangan ini belum diatur oleh Admin.');
                }

                $customerId = $this->getCustomerId();

                $totalPrice = $pricePerPassenger * count($passengers);
                $now = now();

                $bookingId = DB::table('bookings')->insertGetId([
                    'customer_id' => $customerId,
                    'booking_code' => 'BKG-' . strtoupper(Str::random(10)),
                    'booking_date' => $now,
                    'status' => 'pending',
                    'total_price' => $totalPrice,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($passengers as $passengerData) {
                    $passengerId = DB::table('passengers')->insertGetId([
                        'customer_id' => $customerId,
                        'name' => $passengerData['name'],
                        'identity_number' => $passengerData['identity_number'] ?? null,
                        'birth_date' => $passengerData['birth_date'] ?? null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    DB::table('booking_details')->insert([
                        'booking_id' => $bookingId,
                        'flight_id' => $flightId,
                        'passenger_id' => $passengerId,
                        'seat_id' => (int) $passengerData['seat_id'],
                        'price' => $pricePerPassenger,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::table('payments')->insert([
                    'booking_id' => $bookingId,
                    'payment_method' => null,
                    'amount' => $totalPrice,
                    'status' => 'pending',
                    'paid_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                return $bookingId;
            });

            session()->forget([
                'customer_booking_search',
                'selected_flight_id',
            ]);

            return redirect()
                ->route('customer.payment', $bookingId)
                ->with('success', 'Pemesanan berhasil dibuat. Silakan pilih metode pembayaran.');

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pemesanan gagal: ' . $e->getMessage());
        }
    }

    /*
    |----------------------------------------------------------------------
    | HALAMAN PEMBAYARAN
    |----------------------------------------------------------------------
    */

    public function showPayment($id)
    {
        $this->customerOnly();

        $customerId = $this->getCustomerId();

        $booking = DB::table('bookings')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$booking) {
            abort(404, 'Pemesanan tidak ditemukan.');
        }

        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->first();

        return view('customers.payment', compact(
            'booking',
            'payment'
        ));
    }

    /*
    |----------------------------------------------------------------------
    | MENYIMPAN METODE PEMBAYARAN
    |----------------------------------------------------------------------
    */

    public function storePayment(Request $request, $id)
    {
        $this->customerOnly();

        $request->validate([
            'payment_method' => 'required|in:Bank Transfer,Virtual Account,E-Wallet',
        ]);

        $customerId = $this->getCustomerId();

        $booking = DB::table('bookings')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$booking) {
            abort(404, 'Pemesanan tidak ditemukan.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Pemesanan tidak dapat diubah.');
        }

        $payment = DB::table('payments')
            ->where('booking_id', $booking->id)
            ->first();

        if (!$payment || $payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran tidak dapat diubah.');
        }

        DB::table('payments')
            ->where('id', $payment->id)
            ->update([
                'payment_method' => $request->payment_method,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('customer.payment', $booking->id)
            ->with('success', 'Metode pembayaran berhasil disimpan. Menunggu verifikasi Staff.');
    }

    /*
    |----------------------------------------------------------------------
    | RIWAYAT BOOKING
    |----------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MENERAPKAN KODE PROMO
    |--------------------------------------------------------------------------
    */

    public function applyPromotion(Request $request, $id)
    {
        $this->customerOnly();

        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $customerId = $this->getCustomerId();
        $code = trim($request->code);

        return DB::transaction(function () use ($id, $customerId, $code) {

            $booking = DB::table('bookings')
                ->where('id', $id)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                abort(404, 'Pemesanan tidak ditemukan.');
            }

            if ($booking->status !== 'pending') {
                return back()->with('error', 'Promo hanya dapat digunakan pada pemesanan yang belum dibayar.');
            }

            $payment = DB::table('payments')
                ->where('booking_id', $booking->id)
                ->lockForUpdate()
                ->first();

            if (!$payment || $payment->status !== 'pending') {
                return back()->with('error', 'Pembayaran tidak dapat diubah.');
            }

            $today = now()->toDateString();

            $promotion = DB::table('promotions')
                ->whereRaw('LOWER(code) = ?', [mb_strtolower($code)])
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->first();

            if (!$promotion) {
                return back()
                    ->withErrors(['code' => 'Kode promo tidak valid, belum berlaku, sudah berakhir, atau tidak aktif.'])
                    ->withInput();
            }

            if ((float) $promotion->discount <= 0 ||
                (float) $promotion->discount > 100) {
                return back()
                    ->withErrors(['code' => 'Besaran diskon promo tidak valid.'])
                    ->withInput();
            }

            $originalPrice = $booking->original_price !== null
                ? (float) $booking->original_price
                : (float) $booking->total_price;

            $discountAmount = round(
                $originalPrice * ((float) $promotion->discount / 100),
                2
            );

            $finalPrice = max(0, $originalPrice - $discountAmount);

            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'original_price' => $originalPrice,
                    'discount_amount' => $discountAmount,
                    'promotion_id' => $promotion->id,
                    'promotion_code' => $promotion->code,
                    'total_price' => $finalPrice,
                    'updated_at' => now(),
                ]);

            DB::table('payments')
                ->where('id', $payment->id)
                ->update([
                    'amount' => $finalPrice,
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('customer.payment', $booking->id)
                ->with('success', 'Promo berhasil diterapkan. Diskon ' .
                    number_format((float) $promotion->discount, 0) . '% berhasil diberikan.');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | MENGHAPUS KODE PROMO
    |--------------------------------------------------------------------------
    */

    public function removePromotion($id)
    {
        $this->customerOnly();

        $customerId = $this->getCustomerId();

        return DB::transaction(function () use ($id, $customerId) {

            $booking = DB::table('bookings')
                ->where('id', $id)
                ->where('customer_id', $customerId)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                abort(404, 'Pemesanan tidak ditemukan.');
            }

            if ($booking->status !== 'pending') {
                return back()->with('error', 'Promo tidak dapat dihapus dari pemesanan ini.');
            }

            $payment = DB::table('payments')
                ->where('booking_id', $booking->id)
                ->lockForUpdate()
                ->first();

            if (!$payment || $payment->status !== 'pending') {
                return back()->with('error', 'Pembayaran tidak dapat diubah.');
            }

            $originalPrice = $booking->original_price !== null
                ? (float) $booking->original_price
                : (float) $booking->total_price;

            DB::table('bookings')
                ->where('id', $booking->id)
                ->update([
                    'original_price' => $originalPrice,
                    'discount_amount' => 0,
                    'promotion_id' => null,
                    'promotion_code' => null,
                    'total_price' => $originalPrice,
                    'updated_at' => now(),
                ]);

            DB::table('payments')
                ->where('id', $payment->id)
                ->update([
                    'amount' => $originalPrice,
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('customer.payment', $booking->id)
                ->with('success', 'Promo berhasil dihapus. Harga kembali ke harga awal.');
        });
    }
    public function bookings()
    {
        $this->customerOnly();

        $customerId = $this->getCustomerId();

        $bookings = DB::table('bookings')
            ->leftJoin('payments', 'bookings.id', '=', 'payments.booking_id')
            ->where('bookings.customer_id', $customerId)
            ->select(
                'bookings.*',
                'payments.payment_method',
                'payments.status as payment_status',
                'payments.paid_at'
            )
            ->orderByDesc('bookings.created_at')
            ->get();

        foreach ($bookings as $booking) {
            $booking->tickets = DB::table('booking_details')
                ->leftJoin('tickets', 'booking_details.id', '=', 'tickets.booking_detail_id')
                ->leftJoin('users as printed_user', 'tickets.printed_by', '=', 'printed_user.id')
                ->where('booking_details.booking_id', $booking->id)
                ->select(
                    'booking_details.id as detail_id',
                    'tickets.id as ticket_id',
                    'tickets.ticket_number',
                    'tickets.status as ticket_status',
                    'tickets.printed_at',
                    'printed_user.name as printed_by_name',
                    'printed_user.role as printed_by_role'
                )
                ->orderBy('booking_details.id')
                ->get();
        }

        return view('customers.bookings', compact('bookings'));
    }

    public function printCustomerTicket($id)
    {
        $this->customerOnly();

        $customerId = $this->getCustomerId();

        $ticket = DB::table('tickets')
            ->join('booking_details', 'tickets.booking_detail_id', '=', 'booking_details.id')
            ->join('bookings', 'booking_details.booking_id', '=', 'bookings.id')
            ->join('flights', 'booking_details.flight_id', '=', 'flights.id')
            ->leftJoin('passengers', 'booking_details.passenger_id', '=', 'passengers.id')
            ->leftJoin('seats', 'booking_details.seat_id', '=', 'seats.id')
            ->leftJoin('airlines', 'flights.airline_id', '=', 'airlines.id')
            ->leftJoin('airports as departure', 'flights.departure_airport_id', '=', 'departure.id')
            ->leftJoin('airports as arrival', 'flights.arrival_airport_id', '=', 'arrival.id')
            ->where('tickets.id', $id)
            ->where('bookings.customer_id', $customerId)
            ->select(
                'tickets.id',
                'tickets.ticket_number',
                'tickets.status as ticket_status',
                'tickets.printed_at',
                'bookings.booking_code',
                'bookings.status as booking_status',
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
            'Tiket belum diterbitkan.'
        );

        return view('customers.tickets.print', compact('ticket'));
    }
}

