<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('acctng_course_cat')) {
            Schema::create('acctng_course_cat', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('name_acctng_course_cat', 50);
            $table->integer('prio')->default(99);
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('acctng_course_cat');
    }
};
