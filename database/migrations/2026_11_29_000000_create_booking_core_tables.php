<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $path = database_path('schema/booking_tables.sql');

        if (!file_exists($path)) {
            throw new RuntimeException('File booking_tables.sql tidak ditemukan.');
        }

        $sql = file_get_contents($path);
        $statements = array_filter(array_map('trim', explode(';', $sql)));

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($statements as $statement) {
                if ($statement !== '' && !str_starts_with(strtoupper($statement), 'SET FOREIGN_KEY_CHECKS')) {
                    DB::unprepared($statement);
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }

    public function down(): void
    {
        $tables = [
            'tickets', 'reviews', 'promotions', 'payments',
            'booking_details', 'bookings', 'seats', 'flights',
            'passengers', 'customers', 'airports', 'aircrafts',
            'airlines', 'cities', 'countries'
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach ($tables as $table) {
                Schema::dropIfExists($table);
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
};
