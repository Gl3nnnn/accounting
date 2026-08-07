<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('course_h_file')) {
            Schema::create('course_h_file', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('file_name');
            $table->text('file_desc');
            $table->uuid('course_h_id')->nullable();
            $table->integer('day_no')->default(1);
            $table->date('added')->nullable();
            $table->char('file_category', 50)->nullable();
            $table->char('revision_no', 10)->default('1');

            $table->index('course_h_id');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('course_h_file');
    }
};
