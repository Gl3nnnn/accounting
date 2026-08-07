<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Restore columns that earlier migrations declared but are missing from the
     * current database (schema drift). These are required by the GL posting
     * service, stock issuance totals/departments, and beginning inventory.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('journal_h', 'is_posted')) {
            Schema::table('journal_h', function (Blueprint $table) {
                $table->char('is_posted', 1)->default('N');
            });
        }

        if (!Schema::hasColumn('stock_issuance_h', 'department_id')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                $table->char('department_id', 36)->nullable();
            });
        }
        if (!Schema::hasColumn('stock_issuance_h', 'total_amount')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                $table->decimal('total_amount', 15, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('stock_issuance_d', 'unit_cost')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                $table->decimal('unit_cost', 15, 2)->default(0);
            });
        }
        if (!Schema::hasColumn('stock_issuance_d', 'total_cost')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                $table->decimal('total_cost', 15, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('item_bal', 'item_category_id')) {
            Schema::table('item_bal', function (Blueprint $table) {
                $table->char('item_category_id', 36)->nullable();
            });
        }
        if (!Schema::hasColumn('item_bal', 'active')) {
            Schema::table('item_bal', function (Blueprint $table) {
                $table->char('active', 1)->default('Y');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('journal_h', 'is_posted')) {
            Schema::table('journal_h', function (Blueprint $table) {
                $table->dropColumn('is_posted');
            });
        }

        if (Schema::hasColumn('stock_issuance_h', 'department_id')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                $table->dropColumn('department_id');
            });
        }
        if (Schema::hasColumn('stock_issuance_h', 'total_amount')) {
            Schema::table('stock_issuance_h', function (Blueprint $table) {
                $table->dropColumn('total_amount');
            });
        }

        if (Schema::hasColumn('stock_issuance_d', 'unit_cost')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                $table->dropColumn('unit_cost');
            });
        }
        if (Schema::hasColumn('stock_issuance_d', 'total_cost')) {
            Schema::table('stock_issuance_d', function (Blueprint $table) {
                $table->dropColumn('total_cost');
            });
        }

        if (Schema::hasColumn('item_bal', 'item_category_id')) {
            Schema::table('item_bal', function (Blueprint $table) {
                $table->dropColumn('item_category_id');
            });
        }
        if (Schema::hasColumn('item_bal', 'active')) {
            Schema::table('item_bal', function (Blueprint $table) {
                $table->dropColumn('active');
            });
        }
    }
};
