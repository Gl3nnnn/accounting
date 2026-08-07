<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('customer_h')) {
            Schema::create('customer_h', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_customer_h', 20)->unique();
            $table->string('company', 100)->nullable();
            $table->text('address');
            $table->text('owner')->nullable();
            $table->text('email')->nullable();
            $table->text('website')->nullable();
            $table->text('contact_nos')->nullable();
            $table->date('lic_valid_from')->nullable();
            $table->date('lic_valid_to')->nullable();
            $table->integer('priority')->nullable();
            $table->char('group_code', 2)->nullable();
            $table->integer('vessels')->nullable();
            $table->integer('seafarers')->nullable();
            $table->string('doc_id', 20)->nullable();
            $table->char('iso_std', 1)->default('N');
            $table->date('anniversary')->nullable();
            $table->char('internal_train', 1)->nullable();
            $table->text('current_trainors')->nullable();
            $table->text('remarks')->nullable();
            $table->char('train_plan', 1)->nullable();
            $table->text('photo_file')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->string('last_update', 20)->default('');
            $table->text('iso_type')->nullable();
            $table->uuid('salesman_id')->nullable();
            $table->string('area', 50)->nullable();
            $table->string('attention', 50)->nullable();
            $table->text('bill_to')->nullable();
            $table->string('wtax_mult', 15)->default('0.02');
            $table->integer('terms')->default(0);
            $table->char('active', 1)->default('N');
            $table->string('tin_no', 15)->nullable();
            $table->integer('deck_mngt')->nullable();
            $table->integer('deck_operational')->nullable();
            $table->integer('deck_support')->nullable();
            $table->integer('engine_mngt')->nullable();
            $table->integer('engine_operational')->nullable();
            $table->integer('engine_support')->nullable();
            $table->integer('steward_chief')->nullable();
            $table->integer('steward_messman')->nullable();
            $table->date('sales_date')->nullable();
            $table->date('ocular_date')->nullable();
            $table->date('accred_date')->nullable();
            $table->date('agrmnt_date')->nullable();
            $table->text('sales_remarks')->nullable();
            $table->text('ocular_remarks')->nullable();
            $table->text('accred_remarks')->nullable();
            $table->text('agrmnt_remarks')->nullable();
            $table->timestamps();

            $table->foreign('updated_by')->references('id')->on('login');
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('customer_h');
    }
};
