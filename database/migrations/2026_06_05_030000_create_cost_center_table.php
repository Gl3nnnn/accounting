<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cost_center')) {
            Schema::create('cost_center', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_cost_center', 20);
            $table->string('name_cost_center', 100);
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('cost_center');
    }
};