<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StaffBookingController extends Controller
{
    public function index()
    {
        // Pastikan hanya staff yang dapat mengakses halaman ini.
        abort_unless(
            Auth::check() && Auth::user()->role === 'staff',
            403,
            'Kamu tidak memiliki akses ke halaman pemesanan Staff.'
        );

        // Mengambil pemesanan beserta pembayaran dan data pelanggan.
        $bookings = DB::table('bookings')
            ->leftJoin(
                'payments',
                'bookings.id',
                '=',
                'payments.booking_id'
            )
            ->leftJoin(
                'users',
                'bookings.customer_id',
                '=',
                'users.id'
            )
            ->select(
                'bookings.id',
                'bookings.booking_code',
                'bookings.booking_date',
                'bookings.status as booking_status',
                'bookings.total_price',
                'users.name as customer_name',
                'payments.payment_method',
                'payments.status as payment_status',
                'payments.paid_at'
            )
            ->orderByDesc('bookings.id')
            ->get();

        return view('staff.bookings.index', compact('bookings'));
    }
}
