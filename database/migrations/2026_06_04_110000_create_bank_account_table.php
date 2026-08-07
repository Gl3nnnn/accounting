<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bank_account', function (Blueprint $table) {
            $table->id();

            // Legacy CRUD expects these columns.
            $table->string('bank_acct_no')->nullable();
            $table->string('bank_acct_name')->nullable();

            // Legacy links to gl_account via gl_account_id
            $table->string('gl_account_id')->nullable();
            $table->string('code_gl_account', 20)->nullable();

            // Additional display columns used in legacy search UI
            $table->string('name_bank')->nullable();
            $table->string('bank_address')->nullable();

            // Legacy login tracking
            $table->string('login_id')->nullable();
            $table->timestamp('last_update')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_account');
    }
};

