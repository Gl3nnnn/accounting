<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_issuance_h')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_issuance_h', 'total_amount')) {
                    $table->decimal('total_amount', 15, 2)->nullable()->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_issuance_h')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                if (Schema::hasColumn('stock_issuance_h', 'total_amount')) {
                    $table->dropColumn('total_amount');
                }
            });
        }
    }
};