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
        if (!Schema::hasTable('login_type')) {
            Schema::create('login_type', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code_login_type', 20);
            $table->string('desc_login_type', 50)->nullable();
            $table->char('is_admin', 1)->default('N');
            $table->char('accounting', 1)->default('N');
            $table->char('documents', 1)->default('N');
            $table->char('fixed_assets', 1)->default('N');
            $table->char('hris', 1)->default('N');
            $table->char('manufacturing', 1)->default('N');
            $table->char('project', 1)->default('N');
            $table->char('purchasing', 1)->default('N');
            $table->char('scheduling', 1)->default('N');
            $table->char('services', 1)->default('N');
            $table->char('trading', 1)->default('N');
            $table->integer('access_level')->default(3);
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('login_type');
    }
};
