<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('ledger')) {
            Schema::create('ledger', function (Blueprint $table) {
            $table->id();

            // General Ledger account (UUID string in legacy)
            $table->string('gl_account_id')->nullable();

            // Transaction date used by report filters
            $table->date('trans_date')->nullable();

            // Amounts used by reports
            $table->decimal('deb_amount', 18, 2)->default(0);
            $table->decimal('cred_amount', 18, 2)->default(0);

            // Columns referenced by the blade (flexible: legacy may have memo)
            $table->string('description')->nullable();
            $table->string('memo')->nullable();

            $table->timestamps();

            // NOTE: No FK constraints to avoid type mismatches with UUID strings.
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('ledger');
    }
};

