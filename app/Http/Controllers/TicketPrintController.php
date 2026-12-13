<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketPrintController extends Controller
{
    public function staffAdmin($id)
    {
        abort_unless(
            Auth::check() && in_array(Auth::user()->role, ['admin', 'staff'], true),
            403,
            'Halaman ini hanya dapat diakses Admin atau Staff.'
        );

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
            ->select(
                'tickets.id',
                'tickets.ticket_number',
                'tickets.status as ticket_status',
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
            'Tiket ini belum diterbitkan.'
        );

        DB::table('tickets')
            ->where('id', $id)
            ->update([
                'printed_at' => now(),
                'printed_by' => Auth::id(),
                'updated_at' => now(),
            ]);

        return view('staff.tickets.print', compact('ticket'));
    }
}