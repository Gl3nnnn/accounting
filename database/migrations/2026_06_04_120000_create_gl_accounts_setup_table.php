<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Minimal schema to support legacy checks in bank_account module.
        Schema::create('gl_accounts_setup', function (Blueprint $table) {
            $table->id();

            $table->string('title_account')->nullable();
            $table->string('gl_account_id')->nullable();

            $table->string('login_id')->nullable();
            $table->timestamp('last_update')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gl_accounts_setup');
    }
};

