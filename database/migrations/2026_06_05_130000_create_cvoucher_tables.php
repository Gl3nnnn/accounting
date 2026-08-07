<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('c_voucher_h')) {
            Schema::create('c_voucher_h', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('cv_no', 20)->unique();
                $table->uuid('supplier_id');
                $table->date('cv_date')->nullable();
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->string('status', 20)->nullable();
                $table->text('remarks')->nullable();
                $table->uuid('login_id')->nullable();
                $table->timestamp('last_update')->nullable();

                $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('restrict');
                $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('c_voucher_d')) {
            Schema::create('c_voucher_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('c_voucher_h_id');
                $table->uuid('invoice_id')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);

                $table->foreign('c_voucher_h_id')->references('id')->on('c_voucher_h')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('c_voucher_d');
        Schema::dropIfExists('c_voucher_h');
    }
};
