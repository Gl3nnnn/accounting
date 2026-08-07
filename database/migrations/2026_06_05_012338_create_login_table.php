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
        if (!Schema::hasTable('login')) {
            Schema::create('login', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('login_name', 20);
            $table->string('login_pass', 20); // Legacy plain-text
            $table->string('password')->nullable(); // Laravel hash
            $table->char('is_admin', 1)->default('N');
            $table->uuid('login_type_id');
            $table->uuid('employee_id')->nullable();
            $table->string('filename', 100)->nullable();
            $table->rememberToken();
            $table->timestamp('password_upgraded_at')->nullable();
            $table->timestamps();

            $table->foreign('login_type_id')->references('id')->on('login_type');
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('login');
    }
};
