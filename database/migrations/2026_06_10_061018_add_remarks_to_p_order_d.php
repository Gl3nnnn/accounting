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
                if (!Schema::hasColumn('p_order_d', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('p_order_d')) {
            Schema::table('p_order_d', function (Blueprint $table) {
                if (Schema::hasColumn('p_order_d', 'remarks')) {
                    $table->dropColumn('remarks');
                }
            });
        }
    }
};
