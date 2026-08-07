<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('expense_item')) {
            Schema::create('expense_item', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_expense_item', 20);
            $table->string('desc_expense_item', 100);
            $table->decimal('max_budget', 15, 2)->nullable();
            $table->decimal('std_budget', 15, 2)->nullable();
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('expense_item');
    }
};