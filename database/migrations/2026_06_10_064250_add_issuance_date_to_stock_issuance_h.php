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
                if (!Schema::hasColumn('stock_issuance_h', 'issuance_date')) {
                    $table->date('issuance_date')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_issuance_h')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                if (Schema::hasColumn('stock_issuance_h', 'issuance_date')) {
                    $table->dropColumn('issuance_date');
                }
            });
        }
    }
};
