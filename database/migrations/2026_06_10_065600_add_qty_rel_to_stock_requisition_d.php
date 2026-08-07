<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_requisition_d')) {
            Schema::table('stock_requisition_d', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_requisition_d', 'qty_rel')) {
                    $table->decimal('qty_rel', 15, 3)->nullable()->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_requisition_d')) {
            Schema::table('stock_requisition_d', function (Blueprint $table) {
                if (Schema::hasColumn('stock_requisition_d', 'qty_rel')) {
                    $table->dropColumn('qty_rel');
                }
            });
        }
    }
};