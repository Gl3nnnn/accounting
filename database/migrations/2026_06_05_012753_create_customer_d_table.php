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
        if (!Schema::hasTable('customer_d')) {
            Schema::create('customer_d', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('fname', 20);
            $table->string('mname', 20)->nullable();
            $table->string('lname', 20);
            $table->text('contact_nos_d');
            $table->date('birth_date')->nullable();
            $table->string('position', 100)->nullable();
            $table->text('address_d');
            $table->date('as_of')->nullable();
            $table->uuid('customer_h_id');
            $table->char('inactive', 1)->default('N');
            $table->string('email_d', 100)->nullable();
            $table->timestamps();

            $table->foreign('customer_h_id')->references('id')->on('customer_h')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('customer_d');
    }
};
