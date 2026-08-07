<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payment_h')) {
            Schema::create('payment_h', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('pay_no', 20)->unique();
                $table->uuid('supplier_id');
                $table->date('payment_date')->nullable();
                $table->string('check_no', 20)->nullable();
                $table->date('check_date')->nullable();
                $table->string('bank_name', 100)->nullable();
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->string('status', 20)->nullable();
                $table->text('remarks')->nullable();
                $table->uuid('login_id')->nullable();
                $table->timestamp('last_update')->nullable();

                $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('restrict');
                $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
            });
        }

        if (!Schema::hasTable('payment_d')) {
            Schema::create('payment_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('payment_h_id');
                $table->uuid('invoice_id')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);

                $table->foreign('payment_h_id')->references('id')->on('payment_h')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_d');
        Schema::dropIfExists('payment_h');
    }
};
