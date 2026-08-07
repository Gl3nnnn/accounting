<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stock_issuance_h')) {
            Schema::create('stock_issuance_h', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('si_no', 20)->unique();
            $table->date('issuance_date')->nullable();
            $table->char('requisition_id', 36)->nullable()->index();
            $table->string('status', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->char('login_id', 36)->nullable()->index();
            $table->timestamp('last_update')->nullable();
        });

        Schema::create('stock_issuance_d', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('stock_issuance_h_id', 36)->index();
            $table->char('item_id', 36)->nullable()->index();
            $table->decimal('quantity', 15, 3)->default(0);
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('stock_issuance_d');
        Schema::dropIfExists('stock_issuance_h');
    }
};