<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airline;
use App\Models\Aircraft;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class FlightController extends Controller
{
    // Memeriksa hak akses admin dan staff
    private function checkRole(): void
    {
        abort_unless(
            Auth::check()
                && in_array(Auth::user()->role, ['admin', 'staff']),
            403,
            'Fitur ini hanya dapat diakses oleh Admin dan Staff.'
        );
    }

    // Menampilkan seluruh penerbangan
    public function index()
    {
        $this->checkRole();

        $flights = Flight::with([
            'airline',
            'aircraft',
            'departureAirport',
            'arrivalAirport',
        ])
            ->orderByDesc('id')
            ->paginate(10);

        return view('flights.index', compact('flights'));
    }

    // Menampilkan form tambah penerbangan
    public function create()
    {
        $this->checkRole();

        $airlines = Airline::orderBy('name')->get();
        $aircrafts = Aircraft::orderBy('id')->get();
        $airports = Airport::orderBy('name')->get();

        return view('flights.create', compact(
            'airlines',
            'aircrafts',
            'airports'
        ));
    }

    // Menyimpan penerbangan baru
    public function store(Request $request)
    {
        $this->checkRole();

        $validated = $request->validate([
            'airline_id' => [
                'required',
                'exists:airlines,id',
            ],
            'aircraft_id' => [
                'required',
                'exists:aircrafts,id',
            ],
            'departure_airport_id' => [
                'required',
                'exists:airports,id',
                'different:arrival_airport_id',
            ],
            'arrival_airport_id' => [
                'required',
                'exists:airports,id',
            ],
            'flight_number' => [
                'required',
                'string',
                'max:50',
                'unique:flights,flight_number',
            ],
            'departure_time' => [
                'required',
                'date',
                'after:now',
            ],
            'arrival_time' => [
                'required',
                'date',
                'after:departure_time',
            ],
            'price_economy' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_premium_economy' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_business' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_first' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        // Harga lama tetap diisi untuk kompatibilitas
        $validated['price'] = $validated['price_economy'];

        Flight::create($validated);

        return redirect()
            ->route('admin.flights.index')
            ->with('success', 'Penerbangan berhasil ditambahkan.');
    }

    // Menampilkan form edit penerbangan
    public function edit($id)
    {
        $this->checkRole();

        // Mengambil data berdasarkan ID
        $flight = Flight::findOrFail($id);

        $airlines = Airline::orderBy('name')->get();
        $aircrafts = Aircraft::orderBy('id')->get();
        $airports = Airport::orderBy('name')->get();

        return view('flights.edit', compact(
            'flight',
            'airlines',
            'aircrafts',
            'airports'
        ));
    }

    // Memperbarui data penerbangan
    public function update(Request $request, $id)
    {
        $this->checkRole();

        // Pastikan penerbangan ditemukan
        $flight = Flight::findOrFail($id);

        $validated = $request->validate([
            'airline_id' => [
                'required',
                'exists:airlines,id',
            ],
            'aircraft_id' => [
                'required',
                'exists:aircrafts,id',
            ],
            'departure_airport_id' => [
                'required',
                'exists:airports,id',
                'different:arrival_airport_id',
            ],
            'arrival_airport_id' => [
                'required',
                'exists:airports,id',
            ],
            'flight_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('flights', 'flight_number')->ignore($flight->id),
            ],
            'departure_time' => [
                'required',
                'date',
                'after:now',
            ],
            'arrival_time' => [
                'required',
                'date',
                'after:departure_time',
            ],
            'price_economy' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_premium_economy' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_business' => [
                'required',
                'numeric',
                'min:0',
            ],
            'price_first' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        // Menjaga kolom harga lama tetap sinkron
        $validated['price'] = $validated['price_economy'];

        $flight->update($validated);

        return redirect()
            ->route('admin.flights.index')
            ->with('success', 'Penerbangan berhasil diperbarui.');
    }

    // Menghapus penerbangan
    public function destroy($id)
    {
        $this->checkRole();

        $flight = Flight::findOrFail($id);

        try {
            $flight->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Penerbangan tidak dapat dihapus karena masih digunakan oleh data lain.'
            );
        }

        return redirect()
            ->route('admin.flights.index')
            ->with('success', 'Penerbangan berhasil dihapus.');
    }
}
