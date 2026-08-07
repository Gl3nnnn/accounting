<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('asset_category')) {
            Schema::create('asset_category', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_asset_category', 100);
            $table->text('desc_asset_category')->nullable();
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('asset_category');
    }
};