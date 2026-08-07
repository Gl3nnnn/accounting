<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_category')) {
            Schema::create('course_category', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->char('code_course_category', 20);
            $table->char('desc_course_category', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->char('last_update', 20)->default('');
            $table->char('photo_file', 100)->default('');

            $table->index('code_course_category');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('course_category');
    }
};
