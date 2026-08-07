<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('stock_requisition_h')) {
            Schema::table('stock_requisition_h', function (Blueprint $table) {
                if (!Schema::hasColumn('stock_requisition_h', 'sr_date')) {
                    $table->date('sr_date')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_requisition_h')) {
            Schema::table('stock_requisition_h', function (Blueprint $table) {
                if (Schema::hasColumn('stock_requisition_h', 'sr_date')) {
                    $table->dropColumn('sr_date');
                }
            });
        }
    }
};