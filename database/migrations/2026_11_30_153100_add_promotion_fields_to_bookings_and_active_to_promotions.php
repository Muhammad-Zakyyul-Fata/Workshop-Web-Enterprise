<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->boolean('is_active')
                ->default(true)
                ->after('end_date');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('original_price', 12, 2)
                ->nullable()
                ->after('total_price');

            $table->decimal('discount_amount', 12, 2)
                ->default(0)
                ->after('original_price');

            $table->unsignedBigInteger('promotion_id')
                ->nullable()
                ->after('discount_amount');

            $table->string('promotion_code', 50)
                ->nullable()
                ->after('promotion_id');
        });

        DB::table('bookings')
            ->whereNull('original_price')
            ->update([
                'original_price' => DB::raw('total_price')
            ]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'original_price',
                'discount_amount',
                'promotion_id',
                'promotion_code'
            ]);
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
