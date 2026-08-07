<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('c_voucher_h')) {
            Schema::table('c_voucher_h', function (Blueprint $table) {
                if (!Schema::hasColumn('c_voucher_h', 'void')) {
                    $table->string('void', 1)->default('N');
                }
                if (!Schema::hasColumn('c_voucher_h', 'net_payment')) {
                    $table->decimal('net_payment', 15, 2)->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('c_voucher_h')) {
            Schema::table('c_voucher_h', function (Blueprint $table) {
                if (Schema::hasColumn('c_voucher_h', 'void')) {
                    $table->dropColumn('void');
                }
                if (Schema::hasColumn('c_voucher_h', 'net_payment')) {
                    $table->dropColumn('net_payment');
                }
            });
        }
    }
};
