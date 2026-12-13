<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class AdminManagementController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Fitur ini hanya dapat diakses oleh Admin.'
        );
    }

    private array $resources = [
        'airports' => [
            'title' => 'Data Bandara',
            'table' => 'airports',
            'columns' => [
                'name' => 'Nama Bandara',
                'code' => 'Kode Bandara',
                'city_id' => 'Kota',
            ],
            'fields' => [
                'name' => [
                    'type' => 'text',
                    'rules' => 'required|string|max:150',
                ],
                'code' => [
                    'type' => 'text',
                    'rules' => 'required|string|max:10',
                ],
                'city_id' => [
                    'type' => 'select',
                    'rules' => 'nullable|exists:cities,id',
                    'options' => 'cities',
                ],
            ],
            'search' => ['name', 'code'],
        ],

        'airlines' => [
            'title' => 'Data Maskapai',
            'table' => 'airlines',
            'columns' => [
                'name' => 'Nama Maskapai',
                'code' => 'Kode Maskapai',
            ],
            'fields' => [
                'name' => [
                    'type' => 'text',
                    'rules' => 'required|string|max:150',
                ],
                'code' => [
                    'type' => 'text',
                    'rules' => 'required|string|max:10',
                ],
            ],
            'search' => ['name', 'code'],
        ],

        'aircrafts' => [
            'title' => 'Data Pesawat',
            'table' => 'aircrafts',
            'columns' => [
                'name' => 'Nama Pesawat',
                'registration_number' => 'Nomor Registrasi',
                'total_seats' => 'Jumlah Kursi',
                'airline_id' => 'Maskapai',
            ],
            'fields' => [
                'name' => [
                    'type' => 'text',
                    'rules' => 'required|string|max:150',
                ],
                'registration_number' => [
                    'type' => 'text',
                    'rules' => 'nullable|string|max:50',
                ],
                'total_seats' => [
                    'type' => 'number',
                    'rules' => 'nullable|integer|min:0',
                ],
                'airline_id' => [
                    'type' => 'select',
                    'rules' => 'nullable|exists:airlines,id',
                    'options' => 'airlines',
                ],
            ],
            'search' => ['name', 'registration_number'],
        ],
    ];

    private function getResource(string $type): array
    {
        abort_unless(isset($this->resources[$type]), 404);

        return $this->resources[$type];
    }

    private function getOptions(array $config): array
    {
        $options = [];

        foreach ($config['fields'] as $fieldName => $field) {
            if (($field['type'] ?? '') === 'select') {
                $options[$fieldName] = DB::table($field['options'])
                    ->orderBy('name')
                    ->get();
            }
        }

        return $options;
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Data
    |--------------------------------------------------------------------------
    */

    public function index(Request $request, string $type)
    {
        $this->checkAdmin();

        if ($type === 'bookings') {
            $rows = DB::table('bookings')
                ->leftJoin(
                    'customers',
                    'bookings.customer_id',
                    '=',
                    'customers.id'
                )
                ->select(
                    'bookings.*',
                    'customers.name as customer_name'
                )
                ->orderByDesc('bookings.id')
                ->paginate(15)
                ->withQueryString();

            return view('admin.manage.index', [
                'type' => $type,
                'title' => 'Data Booking',
                'columns' => [
                    'booking_code' => 'Kode Booking',
                    'customer_name' => 'Pelanggan',
                    'booking_date' => 'Tanggal Booking',
                    'status' => 'Status',
                    'total_price' => 'Total Harga',
                ],
                'rows' => $rows,
                'statuses' => [
                    'pending',
                    'confirmed',
                    'cancelled',
                    'completed',
                ],
            ]);
        }

        if ($type === 'payments') {
            $rows = DB::table('payments')
                ->leftJoin(
                    'bookings',
                    'payments.booking_id',
                    '=',
                    'bookings.id'
                )
                ->select(
                    'payments.*',
                    'bookings.booking_code'
                )
                ->orderByDesc('payments.id')
                ->paginate(15)
                ->withQueryString();

            return view('admin.manage.index', [
                'type' => $type,
                'title' => 'Data Pembayaran',
                'columns' => [
                    'booking_code' => 'Kode Booking',
                    'payment_method' => 'Metode Pembayaran',
                    'amount' => 'Jumlah',
                    'status' => 'Status',
                    'paid_at' => 'Tanggal Pembayaran',
                ],
                'rows' => $rows,
                'statuses' => [
                    'pending',
                    'paid',
                    'success',
                    'failed',
                    'refunded',
                ],
            ]);
        }

        if ($type === 'customers') {
            $rows = DB::table('customers')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString();

            return view('admin.manage.index', [
                'type' => $type,
                'title' => 'Data Pelanggan',
                'columns' => [
                    'name' => 'Nama',
                    'email' => 'Email',
                    'phone' => 'Nomor Telepon',
                ],
                'rows' => $rows,
                'statuses' => [],
            ]);
        }

        if ($type === 'reports') {
            $period = $request->input('period', 'month');

            if (!in_array($period, ['week', 'month', 'year'], true)) {
                $period = 'month';
            }

            $referenceDate = \Carbon\Carbon::parse(
                $request->input('date', now()->toDateString())
            );

            $startDate = $referenceDate->copy();
            $endDate = $referenceDate->copy();

            if ($period === 'week') {
                $startDate->startOfWeek();
                $endDate->endOfWeek();
                $periodLabel = 'Minggu ' . $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
            } elseif ($period === 'year') {
                $startDate->startOfYear();
                $endDate->endOfYear();
                $periodLabel = 'Tahun ' . $referenceDate->format('Y');
            } else {
                $startDate->startOfMonth();
                $endDate->endOfMonth();
                $periodLabel = $referenceDate->translatedFormat('F Y');
            }

            $start = $startDate->toDateTimeString();
            $end = $endDate->toDateTimeString();

            $paymentQuery = DB::table('payments')
                ->whereIn('status', ['paid', 'success'])
                ->whereBetween('paid_at', [$start, $end]);

            $report = [
                'flights' => DB::table('flights')->count(),
                'airports' => DB::table('airports')->count(),
                'airlines' => DB::table('airlines')->count(),
                'aircrafts' => DB::table('aircrafts')->count(),
                'customers' => DB::table('customers')->count(),
                'bookings' => DB::table('bookings')
                    ->whereBetween('booking_date', [$start, $end])
                    ->count(),
                'payments' => (clone $paymentQuery)->count(),
                'revenue' => (clone $paymentQuery)->sum('amount'),
            ];

            $recent = DB::table('bookings')
                ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
                ->whereBetween('bookings.booking_date', [$start, $end])
                ->select(
                    'bookings.booking_code',
                    'bookings.status',
                    'bookings.total_price',
                    'bookings.booking_date',
                    'customers.name as customer_name'
                )
                ->orderByDesc('bookings.booking_date')
                ->limit(100)
                ->get();

            return view('admin.manage.index', [
                'type' => $type,
                'title' => 'Laporan',
                'columns' => [],
                'rows' => collect(),
                'statuses' => [],
                'report' => $report,
                'recent' => $recent,
                'period' => $period,
                'periodDate' => $referenceDate->toDateString(),
                'periodLabel' => $periodLabel,
            ]);
        }
        $config = $this->getResource($type);

        $query = DB::table($config['table']);

        if ($request->filled('q')) {
            $keyword = $request->input('q');

            $query->where(function ($sub) use ($config, $keyword) {
                foreach ($config['search'] as $column) {
                    $sub->orWhere(
                        $column,
                        'like',
                        '%' . $keyword . '%'
                    );
                }
            });
        }

        if ($type === 'airports') {
            $query->leftJoin(
                'cities',
                'airports.city_id',
                '=',
                'cities.id'
            )->select(
                'airports.*',
                'cities.name as city_name'
            );
        }

        if ($type === 'aircrafts') {
            $query->leftJoin(
                'airlines',
                'aircrafts.airline_id',
                '=',
                'airlines.id'
            )->select(
                'aircrafts.*',
                'airlines.name as airline_name'
            );
        }

        $rows = $query
            ->orderByDesc($config['table'] . '.id')
            ->paginate(15)
            ->withQueryString();

        $columns = $config['columns'];

        if ($type === 'airports') {
            $columns['city_name'] = 'Kota';
            unset($columns['city_id']);
        }

        if ($type === 'aircrafts') {
            $columns['airline_name'] = 'Maskapai';
            unset($columns['airline_id']);
        }

        return view('admin.manage.index', [
            'type' => $type,
            'title' => $config['title'],
            'columns' => $columns,
            'rows' => $rows,
            'statuses' => [],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah
    |--------------------------------------------------------------------------
    */

    public function create(string $type)
    {
        $this->checkAdmin();

        $config = $this->getResource($type);

        return view('admin.manage.form', [
            'type' => $type,
            'title' => $config['title'],
            'config' => $config,
            'row' => null,
            'options' => $this->getOptions($config),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Data
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, string $type)
    {
        $this->checkAdmin();

        $config = $this->getResource($type);
        $rules = [];

        foreach ($config['fields'] as $name => $field) {
            $rules[$name] = $field['rules'];
        }

        if ($type === 'airlines') {
            $rules['code'] = [
                'required',
                'string',
                'max:10',
                Rule::unique('airlines', 'code'),
            ];
        }

        if ($type === 'airports') {
            $rules['code'] = [
                'required',
                'string',
                'max:10',
                Rule::unique('airports', 'code'),
            ];
        }

        $data = $request->validate($rules);

        DB::table($config['table'])->insert(
            $data + [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return redirect()
            ->route("admin.{$type}.index")
            ->with('success', $config['title'] . ' berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit
    |--------------------------------------------------------------------------
    */

    public function edit(string $type, int $id)
    {
        $this->checkAdmin();

        $config = $this->getResource($type);

        $row = DB::table($config['table'])
            ->where('id', $id)
            ->first();

        abort_unless($row, 404, 'Data tidak ditemukan.');

        return view('admin.manage.form', [
            'type' => $type,
            'title' => $config['title'],
            'config' => $config,
            'row' => $row,
            'options' => $this->getOptions($config),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Perbarui Data
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, string $type, int $id)
    {
        $this->checkAdmin();

        $config = $this->getResource($type);
        $rules = [];

        foreach ($config['fields'] as $name => $field) {
            $rules[$name] = $field['rules'];
        }

        if ($type === 'airlines') {
            $rules['code'] = [
                'required',
                'string',
                'max:10',
                Rule::unique('airlines', 'code')->ignore($id),
            ];
        }

        if ($type === 'airports') {
            $rules['code'] = [
                'required',
                'string',
                'max:10',
                Rule::unique('airports', 'code')->ignore($id),
            ];
        }

        $data = $request->validate($rules);

        $updated = DB::table($config['table'])
            ->where('id', $id)
            ->update($data + ['updated_at' => now()]);

        if (
            !$updated &&
            !DB::table($config['table'])->where('id', $id)->exists()
        ) {
            abort(404, 'Data tidak ditemukan.');
        }

        return redirect()
            ->route("admin.{$type}.index")
            ->with('success', $config['title'] . ' berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Data Master
    |--------------------------------------------------------------------------
    */

    public function destroy(string $type, int $id)
    {
        $this->checkAdmin();

        $config = $this->getResource($type);

        try {
            DB::table($config['table'])
                ->where('id', $id)
                ->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Data tidak dapat dihapus karena masih digunakan oleh data lain.'
            );
        }

        return redirect()
            ->route("admin.{$type}.index")
            ->with('success', 'Data berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Perbarui Status Booking dan Pembayaran
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        string $id,
        string $type
    ) {
        $this->checkAdmin();

        $id = (int) $id;

        $allowedStatuses = [
            'bookings' => [
                'pending',
                'confirmed',
                'cancelled',
                'completed',
            ],
            'payments' => [
                'pending',
                'paid',
                'success',
                'failed',
                'refunded',
            ],
        ];

        abort_unless(isset($allowedStatuses[$type]), 404);

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in($allowedStatuses[$type]),
            ],
        ]);

        if ($type === 'bookings') {
            $exists = DB::table('bookings')
                ->where('id', $id)
                ->exists();

            abort_unless($exists, 404, 'Data booking tidak ditemukan.');

            DB::table('bookings')
                ->where('id', $id)
                ->update([
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);

            return back()->with(
                'success',
                'Status booking berhasil diperbarui.'
            );
        }

        DB::transaction(function () use ($id, $data) {

            $payment = DB::table('payments')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$payment, 404, 'Data pembayaran tidak ditemukan.');

            $status = $data['status'];

            $paymentUpdate = [
                'status' => $status,
                'updated_at' => now(),
            ];

            if (in_array($status, ['paid', 'success'], true)) {

                $booking = DB::table('bookings')
                    ->where('id', $payment->booking_id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$booking, 404, 'Data booking tidak ditemukan.');

                $details = DB::table('booking_details')
                    ->where('booking_id', $booking->id)
                    ->get();

                abort_if(
                    $details->isEmpty(),
                    422,
                    'Detail penerbangan belum tersedia.'
                );

                $paymentUpdate['paid_at'] = $payment->paid_at ?? now();

                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update($paymentUpdate);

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
                                . strtoupper(\Illuminate\Support\Str::random(6)),
                            'status' => 'issued',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

            } else {

                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update($paymentUpdate);

            }
        });

        return back()->with(
            'success',
            in_array($data['status'], ['paid', 'success'], true)
                ? 'Pembayaran berhasil dikonfirmasi. Booking telah dikonfirmasi dan tiket berhasil diterbitkan.'
                : 'Status pembayaran berhasil diperbarui.'
        );
    }
}

