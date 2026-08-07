<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('gl_expense_cat')) {
            Schema::create('gl_expense_cat', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('desc_gl_expense_cat', 100)->unique();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('parent_gl_account_id')->nullable();
                $table->uuid('login_id')->nullable();
                $table->timestamp('last_update')->nullable();

                $table->foreign('parent_gl_account_id')->references('id')->on('gl_account')->onDelete('set null');
                $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gl_expense_cat');
    }
};
