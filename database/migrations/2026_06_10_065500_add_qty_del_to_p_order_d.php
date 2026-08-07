<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('p_order_d')) {
            Schema::table('p_order_d', function (Blueprint $table) {
                if (!Schema::hasColumn('p_order_d', 'qty_del')) {
                    $table->decimal('qty_del', 15, 3)->nullable()->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('p_order_d')) {
            Schema::table('p_order_d', function (Blueprint $table) {
                if (Schema::hasColumn('p_order_d', 'qty_del')) {
                    $table->dropColumn('qty_del');
                }
            });
        }
    }
};