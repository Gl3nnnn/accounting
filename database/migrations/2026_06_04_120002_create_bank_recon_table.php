<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bank_recon', function (Blueprint $table) {
            $table->id();

            // Legacy fields referenced by bank_recon.html
            $table->dateTime('date_stmnt')->nullable();
            $table->string('bank_account_id')->nullable();

            $table->dateTime('date_begin')->nullable();
            $table->decimal('balance_beg', 18, 2)->nullable();

            $table->decimal('balance_end', 18, 2)->nullable();
            $table->decimal('service_charge', 18, 2)->nullable();

            $table->string('service_gl_account_id')->nullable();
            $table->decimal('interest_earned', 18, 2)->nullable();
            $table->string('interest_gl_account_id')->nullable();

            $table->string('login_id')->nullable();
            $table->timestamp('last_update')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_recon');
    }
};

