<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Legacy table required by some controllers/reports.
        // Only create if missing.
        if (!Schema::hasTable('cvoucher_h')) {
            Schema::create('cvoucher_h', function (Blueprint $table) {
                $table->uuid('id')->primary();

                $table->date('trans_date')->nullable();

                // Common legacy fields seen in existing legacy migration patterns
                $table->string('ref_no', 50)->nullable();
                $table->string('cvoucher_no', 50)->nullable();

                $table->uuid('customer_h_id')->nullable();
                $table->uuid('customer_d_id')->nullable();

                $table->string('remarks')->nullable();

                // Totals
                $table->decimal('total_amount', 18, 2)->default(0);
                $table->decimal('wtax', 18, 2)->default(0);
                $table->decimal('amount_paid', 18, 2)->default(0);
                $table->decimal('amount_due', 18, 2)->default(0);

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cvoucher_h');
    }
};

