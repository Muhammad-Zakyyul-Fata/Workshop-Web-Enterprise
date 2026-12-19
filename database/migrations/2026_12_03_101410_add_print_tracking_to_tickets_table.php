<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tickets', 'printed_at')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->timestamp('printed_at')->nullable();
            });
        }

        if (!Schema::hasColumn('tickets', 'printed_by')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->unsignedBigInteger('printed_by')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tickets', 'printed_at')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropColumn('printed_at');
            });
        }

        if (Schema::hasColumn('tickets', 'printed_by')) {
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropColumn('printed_by');
            });
        }
    }
};
