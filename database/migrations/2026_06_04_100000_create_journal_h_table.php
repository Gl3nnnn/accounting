<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('journal_h', function (Blueprint $table) {
            $table->id();

            $table->string('jv_no')->nullable();
            $table->date('trans_date')->nullable();
            $table->text('remarks')->nullable();

            // Legacy references
            $table->string('login_id')->nullable();

            $table->timestamp('last_update')->nullable();

            // Not all legacy columns are guaranteed; these are safe defaults.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_h');
    }
};

