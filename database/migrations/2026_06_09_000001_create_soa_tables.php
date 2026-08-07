<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Statement of Account header
        // Legacy naming appears to be: soa_h and soa_d
        if (! Schema::hasTable('soa_h')) {
            Schema::create('soa_h', function (Blueprint $table) {
                $table->uuid('id')->primary();

                $table->uuid('customer_id')->nullable();
                $table->uuid('customer_id_dummy')->nullable(); // optional legacy compatibility

                $table->date('from_date')->nullable();
                $table->date('to_date')->nullable();

                $table->date('soa_date')->nullable();
                $table->date('date_received')->nullable();
                $table->string('dr_no', 50)->nullable();
                $table->string('soa_no', 50)->nullable();

                $table->decimal('total_amount', 18, 2)->default(0);
                $table->decimal('total_charges', 18, 2)->default(0);
                $table->decimal('total_credits', 18, 2)->default(0);
                $table->decimal('total_amount_due', 18, 2)->default(0);
                $table->string('status', 30)->nullable();
                $table->text('remarks')->nullable();
                $table->uuid('login_id')->nullable();
                $table->datetime('last_update')->nullable();

                $table->timestamps();

                // FK constraints intentionally omitted for legacy-schema flexibility.
            });
        }

        // Statement of Account detail
        if (! Schema::hasTable('soa_d')) {
            Schema::create('soa_d', function (Blueprint $table) {
                $table->uuid('id')->primary();

                $table->uuid('soa_h_id')->nullable();
                $table->string('schedule_h_id', 50)->nullable();

                // In the legacy report queries, schedule_h_id is used to connect course/schedule.
                // We don't enforce FKs to keep it compatible with existing legacy strings.
                $table->decimal('amount', 18, 2)->default(0);
                $table->decimal('balance', 18, 2)->default(0);

                $table->timestamps();

                // FK constraints intentionally omitted.
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('soa_d');
        Schema::dropIfExists('soa_h');
    }
};

