<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('item')) {
            Schema::create('item', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_item', 50);
            $table->string('desc_item', 200);
            $table->string('unit', 20)->nullable();
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->uuid('item_category_id')->nullable();
            $table->string('brand', 50)->nullable();
            $table->integer('reorder')->default(0);
            $table->string('active', 1)->default('Y');
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('item');
    }
};