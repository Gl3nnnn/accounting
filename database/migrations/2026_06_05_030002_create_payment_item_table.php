<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payment_item')) {
            Schema::create('payment_item', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('desc_payment_item', 100);
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('payment_item');
    }
};