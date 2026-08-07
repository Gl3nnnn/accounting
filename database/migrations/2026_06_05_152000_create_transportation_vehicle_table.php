<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transportation_vehicle')) {
            Schema::create('transportation_vehicle', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('plate_no', 20)->unique();
            $table->string('vehicle_name', 100)->nullable();
            $table->string('model', 50)->nullable();
            $table->string('make', 50)->nullable();
            $table->integer('year')->nullable();
            $table->string('color', 30)->nullable();
            $table->string('status', 20)->default('Active');
            $table->text('remarks')->nullable();
            $table->char('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('transportation_vehicle');
    }
};