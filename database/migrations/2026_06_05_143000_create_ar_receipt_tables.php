<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('a_receipt_h')) {
            Schema::create('a_receipt_h', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('ar_no', 20)->unique();
            $table->char('customer_id', 36)->nullable()->index();
            $table->date('receipt_date')->nullable();
            $table->string('check_no', 20)->nullable();
            $table->date('check_date')->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('status', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->char('login_id', 36)->nullable()->index();
            $table->timestamp('last_update')->nullable();
        });

        Schema::create('a_receipt_d', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('a_receipt_h_id', 36)->index();
            $table->char('invoice_id', 36)->nullable()->index();
            $table->decimal('amount', 15, 2)->default(0);
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('a_receipt_d');
        Schema::dropIfExists('a_receipt_h');
    }
};