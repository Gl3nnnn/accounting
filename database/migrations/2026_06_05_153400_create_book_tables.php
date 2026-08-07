<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('book')) {
            Schema::create('book', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('isbn_no', 50)->nullable();
            $table->char('title', 100);
            $table->char('author', 100)->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->char('format', 50)->nullable();
            $table->date('date_acquired')->nullable();
            $table->uuid('login_id')->nullable();
            $table->char('last_update', 20)->default('');
            $table->char('publisher', 100)->nullable();
            $table->char('ref_no', 10)->default('');

            $table->index('title');
            $table->index('isbn_no');
        });

        Schema::create('book_item', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('prop_code', 20);
            $table->uuid('book_id');
            $table->char('location', 100)->default('');
            $table->char('department_id', 36)->default('');
            $table->date('date_acquired')->nullable();
            $table->decimal('purchase_price', 10, 2)->default(0);
            $table->integer('warranty_days')->default(0);
            $table->text('remarks')->nullable();
            $table->integer('life_span')->default(0);
            $table->char('p_order_h_id', 36)->default('');
            $table->char('login_id', 36)->default('');
            $table->char('last_update', 20)->default('');

            $table->index('prop_code');
            $table->index('book_id');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('book_item');
        Schema::dropIfExists('book');
    }
};
