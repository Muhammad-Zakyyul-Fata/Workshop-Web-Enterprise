<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validasi Hak Akses Admin
        |--------------------------------------------------------------------------
        */

        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Kamu tidak memiliki akses ke Dashboard Admin.'
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Statistik Utama Dashboard
        |--------------------------------------------------------------------------
        */

        // Menghitung seluruh data penerbangan di database.
        $totalFlights = DB::table('flights')->count();

        // Menghitung seluruh pemesanan.
        $totalBookings = DB::table('bookings')->count();

        // Menghitung seluruh pelanggan.
        $totalCustomers = DB::table('customers')->count();

        // Menghitung seluruh pembayaran yang berhasil.
        $successfulPayments = DB::table('payments')
            ->whereIn('status', ['paid', 'success'])
            ->count();

        // Menghitung pendapatan dari pembayaran yang berhasil.
        $totalRevenue = DB::table('payments')
            ->whereIn('status', ['paid', 'success'])
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | 3. Statistik Tambahan
        |--------------------------------------------------------------------------
        */

        $totalAirports = DB::table('airports')->count();

        $totalAirlines = DB::table('airlines')->count();

        $totalAircrafts = DB::table('aircrafts')->count();

        // Menghitung booking yang masih menunggu.
        $pendingBookings = DB::table('bookings')
            ->where('status', 'pending')
            ->count();

        // Menghitung booking yang sudah dikonfirmasi.
        $confirmedBookings = DB::table('bookings')
            ->where('status', 'confirmed')
            ->count();

        // Menghitung pembayaran yang masih menunggu.
        $pendingPayments = DB::table('payments')
            ->where('status', 'pending')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 4. Lima Booking Terbaru
        |--------------------------------------------------------------------------
        */

        $recentBookings = DB::table('bookings')
            ->leftJoin(
                'customers',
                'bookings.customer_id',
                '=',
                'customers.id'
            )
            ->select(
                'bookings.id',
                'bookings.booking_code',
                'bookings.booking_date',
                'bookings.status',
                'bookings.total_price',
                'customers.name as customer_name'
            )
            ->orderByDesc('bookings.id')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 5. Lima Penerbangan Terbaru
        |--------------------------------------------------------------------------
        */

        $recentFlights = DB::table('flights')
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
                'flights.id',
                'flights.flight_number',
                'flights.departure_time',
                'flights.arrival_time',
                'flights.price',
                'airlines.name as airline_name',
                'departure.name as departure_name',
                'arrival.name as arrival_name'
            )
            ->orderByDesc('flights.created_at')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 6. Rekap Booking Berdasarkan Status
        |--------------------------------------------------------------------------
        */

        $bookingStatuses = DB::table('bookings')
            ->select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 7. Rekap Pembayaran Berdasarkan Status
        |--------------------------------------------------------------------------
        */

        $paymentStatuses = DB::table('payments')
            ->select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 8. Data Pendapatan Bulan Berjalan
        |--------------------------------------------------------------------------
        */

        $monthlyRevenue = DB::table('payments')
            ->whereIn('status', ['paid', 'success'])
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | 9. Kirim Data ke Halaman Dashboard
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'totalFlights',
            'totalBookings',
            'totalCustomers',
            'successfulPayments',
            'totalRevenue',
            'totalAirports',
            'totalAirlines',
            'totalAircrafts',
            'pendingBookings',
            'confirmedBookings',
            'pendingPayments',
            'recentBookings',
            'recentFlights',
            'bookingStatuses',
            'paymentStatuses',
            'monthlyRevenue'
        ));
    }
}
