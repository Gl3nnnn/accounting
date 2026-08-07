<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('p_requisition_h')) {
            Schema::create('p_requisition_h', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('req_no', 20)->unique();
            $table->date('req_date')->nullable();
            $table->uuid('department_id')->nullable();
            $table->uuid('employee_id')->nullable();
            $table->string('status', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->uuid('login_id')->nullable();
            $table->timestamp('last_update')->nullable();
            
            $table->foreign('department_id')->references('id')->on('department')->onDelete('set null');
            $table->foreign('employee_id')->references('id')->on('employee')->onDelete('set null');
            $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
        });

        Schema::create('p_requisition_d', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('p_requisition_h_id');
            $table->uuid('item_id')->nullable();
            $table->decimal('quantity', 15, 3)->default(0);
            $table->decimal('estimated_price', 15, 2)->default(0);
            $table->string('status', 20)->nullable();
            
            $table->foreign('p_requisition_h_id')->references('id')->on('p_requisition_h')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('item')->onDelete('set null');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('p_requisition_d');
        Schema::dropIfExists('p_requisition_h');
    }
};