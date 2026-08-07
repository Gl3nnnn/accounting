<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_tax_type')) {
            Schema::create('customer_tax_type', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_customer_tax_type', 20);
            $table->string('desc_customer_tax_type', 100);
            $table->decimal('tax_pct', 5, 2)->nullable();
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('customer_tax_type');
    }
};