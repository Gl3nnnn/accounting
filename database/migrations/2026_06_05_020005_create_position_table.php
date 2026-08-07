<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('position')) {
            Schema::create('position', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name_position', 100);
            $table->text('desc_position')->nullable();
            $table->string('login_id', 36)->nullable();
            $table->timestamp('last_update')->nullable();
            $table->timestamps();
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('position');
    }
};