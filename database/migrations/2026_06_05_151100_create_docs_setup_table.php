<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('docs_setup')) {
            Schema::create('docs_setup', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('doc_type', 50)->unique();
            $table->string('doc_name', 100);
            $table->string('prefix', 20)->nullable();
            $table->integer('next_no')->default(1);
            $table->integer('min_length')->default(5);
            $table->string('suffix', 20)->nullable();
            $table->boolean('auto_series')->default(true);
            $table->boolean('active')->default(true);
            $table->uuid('login_id')->nullable();
            $table->timestamp('last_update')->nullable();
            
            $table->foreign('login_id')->references('id')->on('login')->onDelete('set null');
        });
    }

        }

    public function down(): void
    {
        Schema::dropIfExists('docs_setup');
    }
};