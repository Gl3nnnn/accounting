<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Minimal schema to support bank reconciliation's service charges GL account lookup.
        Schema::create('service', function (Blueprint $table) {
            $table->id();

            $table->string('service_gl_account_id')->nullable();
            $table->string('interest_gl_account_id')->nullable();

            $table->string('login_id')->nullable();
            $table->timestamp('last_update')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service');
    }
};

