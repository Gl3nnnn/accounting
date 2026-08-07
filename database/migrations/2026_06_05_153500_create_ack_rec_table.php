<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ack_rec')) {
            Schema::create('ack_rec', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('ack_rec_no', 10);
            $table->date('date_ack_rec')->nullable();
            $table->char('particulars', 200)->nullable();
            $table->decimal('vat_amt', 10, 2)->nullable();
            $table->decimal('non_vat_amt', 10, 2)->nullable();
            $table->decimal('vatable_amt', 10, 2)->nullable();
            $table->decimal('input_vat', 10, 2)->nullable();
            $table->uuid('cost_center_id')->nullable();
            $table->uuid('prepared_by_id')->nullable();
            $table->uuid('received_by_id');
            $table->uuid('noted_by_id');
            $table->uuid('c_voucher_h_id')->nullable();
            $table->char('sup_si_no_ar', 20)->nullable();
            $table->char('sup_or_no_ar', 20)->nullable();
            $table->uuid('supplier_id')->nullable();

            $table->index('ack_rec_no');
            $table->index('date_ack_rec');
            $table->index('supplier_id');
            $table->index('c_voucher_h_id');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('ack_rec');
    }
};
