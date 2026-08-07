<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('soa_h')) {
            Schema::create('soa_h', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('soa_no', 50);
                $table->uuid('customer_id')->nullable();
                $table->date('soa_date')->nullable();
                $table->char('attention', 50)->nullable();
                $table->char('acct_no', 20)->nullable();
                $table->string('dup_soa_no', 50)->nullable();
                $table->date('period_from')->nullable();
                $table->date('period_to')->nullable();
                $table->decimal('total_charges', 15, 2)->default('0.00');
                $table->decimal('total_credits', 15, 2)->default('0.00');
                $table->decimal('total_amount_due', 15, 2)->default('0.00');
                $table->string('status', 20)->default('Draft');
                $table->uuid('customer_h_id')->nullable();
                $table->decimal('total_billed', 10, 2)->nullable();
                $table->date('date_received')->nullable();
                $table->char('received_by', 50)->nullable();
                $table->uuid('prepared_by_id')->nullable();
                $table->uuid('verified_by_id')->nullable();
                $table->char('currency', 3)->nullable()->default('PHP');
                $table->char('void', 1)->nullable()->default('N');
                $table->text('soa_h_remarks')->nullable();
                $table->uuid('login_id')->nullable();
                $table->char('last_update', 20)->nullable()->default('');
                $table->char('printed', 16)->nullable();
                $table->text('customer_h_address')->nullable();
                $table->text('customer_h_contact_nos')->nullable();
                $table->char('accom', 1)->nullable()->default('N');
                $table->char('dr_no', 10)->nullable();
                $table->decimal('usd_rate', 10, 2)->nullable();
                $table->date('res_date')->nullable();
                $table->uuid('customer_h_attention_id')->nullable();
                $table->uuid('customer_h_bill_to_id')->nullable();
                $table->uuid('customer_d_id')->nullable();
                $table->char('w_course', 1)->nullable()->default('N');
                $table->char('w_rank', 1)->nullable()->default('N');
                $table->char('w_vat', 1)->nullable()->default('N');
                $table->string('soa_replaced', 50)->nullable();
                $table->date('soa_date_print')->nullable();
            });
        }

        if (!Schema::hasTable('soa_d')) {
            Schema::create('soa_d', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('schedule_h_id')->nullable();
                $table->uuid('student_id')->nullable();
                $table->decimal('course_fee_d', 10, 2)->nullable();
                $table->decimal('amount_due_d', 10, 2)->nullable();
                $table->decimal('amount_discount_d', 10, 2)->nullable();
                $table->decimal('arr_discount_d', 10, 2)->nullable();
                $table->decimal('amount_paid_d', 10, 2)->nullable();
                $table->char('remarks_d', 100)->nullable();
                $table->uuid('soa_h_id')->nullable();
                $table->char('paid', 1)->nullable()->default('N');
                $table->decimal('food', 10, 2)->nullable()->default('0.00');
                $table->decimal('hotel', 10, 2)->nullable()->default('0.00');
                $table->decimal('transpo', 10, 2)->nullable()->default('0.00');
                $table->char('posted', 1)->nullable()->default('N');
                $table->decimal('dollar_rate', 10, 2)->nullable();
                $table->char('fleet', 100)->nullable();
                $table->decimal('course_fee_dollar', 10, 2)->nullable()->default('0.00');
                $table->uuid('registration_d_id')->nullable()->default('');
                $table->uuid('customer_h_vessel_id')->nullable();
                $table->decimal('bank_charges', 10, 2)->nullable()->default('0.00');
                $table->char('particulars', 100)->nullable()->default('');
                $table->uuid('deb_gl_account_id')->nullable()->default('');
                $table->decimal('deb_amount', 10, 2)->nullable()->default('0.00');
                $table->uuid('cred_gl_account_id')->nullable()->default('');
                $table->decimal('cred_amount', 10, 2)->nullable()->default('0.00');
                $table->date('date_sp')->nullable();
                $table->date('trans_date')->nullable();
                $table->string('trans_no', 50)->nullable();
                $table->string('trans_type', 50)->nullable();
                $table->text('description')->nullable();
                $table->decimal('charges', 15, 2)->default('0.00');
                $table->decimal('credits', 15, 2)->default('0.00');
                $table->decimal('balance', 15, 2)->default('0.00');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('soa_d');
        Schema::dropIfExists('soa_h');
    }
};
