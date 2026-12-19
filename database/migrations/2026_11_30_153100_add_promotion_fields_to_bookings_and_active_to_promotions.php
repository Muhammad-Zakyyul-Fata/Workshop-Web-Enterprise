<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('promotions', 'is_active')) {
            Schema::table('promotions', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->after('end_date');
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'original_price')) {
                $table->decimal('original_price', 12, 2)->nullable();
            }
            if (!Schema::hasColumn('bookings', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'promotion_id')) {
                $table->unsignedBigInteger('promotion_id')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'promotion_code')) {
                $table->string('promotion_code', 50)->nullable();
            }
        });

        DB::table('bookings')
            ->whereNull('original_price')
            ->update(['original_price' => DB::raw('total_price')]);
    }

    public function down(): void
    {
        foreach (['original_price', 'discount_amount', 'promotion_id', 'promotion_code'] as $column) {
            if (Schema::hasColumn('bookings', $column)) {
                Schema::table('bookings', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        if (Schema::hasColumn('promotions', 'is_active')) {
            Schema::table('promotions', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};
