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
                if (!Schema::hasColumn('stock_requisition_d', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('stock_requisition_d')) {
            Schema::table('stock_requisition_d', function (Blueprint $table) {
                if (Schema::hasColumn('stock_requisition_d', 'remarks')) {
                    $table->dropColumn('remarks');
                }
            });
        }
    }
};
