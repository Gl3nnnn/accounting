<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('fixed_asset')) {
            Schema::create('fixed_asset', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_fixed_asset', 50);
            $table->string('desc_fixed_asset', 200);
            $table->uuid('asset_category_id')->nullable();
            $table->uuid('fixed_asset_location_id')->nullable();
            $table->date('date_acquired')->nullable();
            $table->decimal('acquisition_cost', 15, 2)->nullable();
            $table->decimal('book_value', 15, 2)->nullable();
            $table->integer('useful_life')->nullable();
            $table->string('depreciation_method', 50)->nullable();
            $table->decimal('depreciation_rate', 5, 2)->nullable();
            $table->string('status', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('fixed_asset');
    }
};