<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supplier_invoice')) {
            Schema::create('supplier_invoice', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('invoice_no', 20)->unique();
                $table->char('supplier_id', 36)->nullable()->index();
                $table->date('invoice_date')->nullable();
                $table->date('due_date')->nullable();
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->string('status', 20)->nullable();
                $table->text('remarks')->nullable();
                $table->char('login_id', 36)->nullable()->index();
                $table->timestamp('last_update')->nullable();
            });
        }

        if (!Schema::hasTable('supplier_invoice_d')) {
            Schema::create('supplier_invoice_d', function (Blueprint $table) {
                $table->char('id', 36)->primary();
                $table->char('supplier_invoice_id', 36)->index();
                $table->char('item_id', 36)->nullable()->index();
                $table->decimal('quantity', 15, 3)->default(0);
                $table->decimal('unit_price', 15, 2)->default(0);
                $table->decimal('total_price', 15, 2)->default(0);
            });
        }

        if (
            Schema::hasTable('payment_d')
            && Schema::hasColumn('payment_d', 'invoice_id')
            && ! $this->foreignKeyExists('payment_d', 'payment_d_invoice_id_foreign')
        ) {
            Schema::table('payment_d', function (Blueprint $table) {
                $table->foreign('invoice_id')->references('id')->on('supplier_invoice')->onDelete('set null');
            });
        }

        if (
            Schema::hasTable('c_voucher_d')
            && Schema::hasColumn('c_voucher_d', 'invoice_id')
            && ! $this->foreignKeyExists('c_voucher_d', 'c_voucher_d_invoice_id_foreign')
        ) {
            Schema::table('c_voucher_d', function (Blueprint $table) {
                $table->foreign('invoice_id')->references('id')->on('supplier_invoice')->onDelete('set null');
            });
        }
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraint)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_invoice_d');
        Schema::dropIfExists('supplier_invoice');
    }
};
