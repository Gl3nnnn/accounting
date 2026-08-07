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
        if (!Schema::hasTable('supplier')) {
            Schema::create('supplier', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('supplier_no', 20)->unique();
            $table->string('company', 100)->nullable();
            $table->string('st_address', 100)->nullable();
            $table->string('tin_no', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 100)->nullable();
            $table->string('type', 10)->default('Private');
            $table->uuid('supplier_tax_type_id')->nullable();
            $table->integer('terms')->default(30);
            $table->decimal('credit_limit', 10, 2)->nullable();
            $table->string('contact_fname', 20)->nullable();
            $table->string('contact_mname', 20)->nullable();
            $table->string('contact_lname', 20);
            $table->string('contact_dept', 50)->nullable();
            $table->string('mobile', 100)->nullable();
            $table->string('landline', 100)->nullable();
            $table->string('fax_no', 100)->nullable();
            $table->uuid('login_id')->nullable();
            $table->char('accredited', 1)->default('N');
            $table->timestamps();

            $table->foreign('login_id')->references('id')->on('login');
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
