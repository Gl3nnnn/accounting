<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_issuance_d')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_issuance_d', 'unit_cost')) {
                    $table->decimal('unit_cost', 15, 2)->nullable()->default(0);
                }
                if (!Schema::hasColumn('stock_issuance_d', 'total_cost')) {
                    $table->decimal('total_cost', 15, 2)->nullable()->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_issuance_d')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                if (Schema::hasColumn('stock_issuance_d', 'unit_cost')) {
                    $table->dropColumn('unit_cost');
                }
                if (Schema::hasColumn('stock_issuance_d', 'total_cost')) {
                    $table->dropColumn('total_cost');
                }
            });
        }
    }
};