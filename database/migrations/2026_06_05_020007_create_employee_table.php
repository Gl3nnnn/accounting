<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee')) {
            Schema::create('employee', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('emp_no', 20);
            $table->string('fname', 30);
            $table->string('mname', 30)->nullable();
            $table->string('lname', 30);
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 1)->nullable();
            $table->string('civil_status', 20)->nullable();
            $table->string('contact_no', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->uuid('position_id')->nullable();
            $table->uuid('department_id')->nullable();
            $table->date('date_hired')->nullable();
            $table->date('date_resigned')->nullable();
            $table->decimal('salary', 15, 2)->nullable();
            $table->string('tax_status', 20)->nullable();
            $table->string('sss_no', 20)->nullable();
            $table->string('tin_no', 20)->nullable();
            $table->string('philhealth_no', 20)->nullable();
            $table->string('pagibig_no', 20)->nullable();
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('employee');
    }
};