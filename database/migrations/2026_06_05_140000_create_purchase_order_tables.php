<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('p_order_h')) {
            Schema::create('p_order_h', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('po_no', 20)->unique();
            $table->uuid('supplier_id');
            $table->date('po_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('terms', 50)->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('status', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->uuid('login_id')->nullable();
            $table->timestamp('last_update')->nullable();
            
            $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('restrict');
            $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
        });

        Schema::create('p_order_d', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('p_order_h_id');
            $table->uuid('item_id')->nullable();
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2)->default(0);
            
            $table->foreign('p_order_h_id')->references('id')->on('p_order_h')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('item')->onDelete('set null');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('p_order_d');
        Schema::dropIfExists('p_order_h');
    }
};