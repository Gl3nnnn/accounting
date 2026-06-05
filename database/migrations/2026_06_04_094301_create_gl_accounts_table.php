<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('gl_account', function (Blueprint $table) {
            $table->id();
            $table->string('code_gl_account')->nullable();
            $table->string('title_gl_account')->nullable();
            $table->string('gl_account_type')->nullable();
            $table->string('parent_gl_account_id')->nullable();
            $table->string('dep_gl_account_id')->nullable();
            $table->string('contra_gl_account_id')->nullable();
            $table->text('notes')->nullable();
            $table->string('currency')->nullable();
            $table->string('login_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
Schema::dropIfExists('gl_account');
    }
};
