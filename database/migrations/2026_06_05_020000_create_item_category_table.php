<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('item_category')) {
            Schema::create('item_category', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_item_category', 100);
            $table->text('desc_item_category')->nullable();
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('item_category');
    }
};