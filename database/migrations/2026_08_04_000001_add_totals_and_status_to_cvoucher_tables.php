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
                if (!Schema::hasColumn('c_voucher_h', 'total_amount')) {
                    $table->decimal('total_amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('c_voucher_h', 'status')) {
                    $table->string('status', 20)->nullable();
                }
            });
        }

        if (Schema::hasTable('c_voucher_d')) {
            Schema::table('c_voucher_d', function (Blueprint $table) {
                if (!Schema::hasColumn('c_voucher_d', 'invoice_id')) {
                    $table->uuid('invoice_id')->nullable();
                }
                if (!Schema::hasColumn('c_voucher_d', 'amount')) {
                    $table->decimal('amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('c_voucher_d', 'tax_amount')) {
                    $table->decimal('tax_amount', 15, 2)->default(0);
                }
                if (!Schema::hasColumn('c_voucher_d', 'total_amount')) {
                    $table->decimal('total_amount', 15, 2)->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('c_voucher_h')) {
            Schema::table('c_voucher_h', function (Blueprint $table) {
                if (Schema::hasColumn('c_voucher_h', 'total_amount')) {
                    $table->dropColumn('total_amount');
                }
                if (Schema::hasColumn('c_voucher_h', 'status')) {
                    $table->dropColumn('status');
                }
            });
        }

        if (Schema::hasTable('c_voucher_d')) {
            Schema::table('c_voucher_d', function (Blueprint $table) {
                $columns = array_filter([
                    Schema::hasColumn('c_voucher_d', 'invoice_id') ? 'invoice_id' : null,
                    Schema::hasColumn('c_voucher_d', 'amount') ? 'amount' : null,
                    Schema::hasColumn('c_voucher_d', 'tax_amount') ? 'tax_amount' : null,
                    Schema::hasColumn('c_voucher_d', 'total_amount') ? 'total_amount' : null,
                ]);

                if (count($columns) > 0) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
