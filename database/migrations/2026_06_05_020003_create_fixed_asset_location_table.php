<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fixed_asset_location')) {
            Schema::create('fixed_asset_location', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_fixed_asset_location', 100);
            $table->text('desc_fixed_asset_location')->nullable();
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('fixed_asset_location');
    }
};