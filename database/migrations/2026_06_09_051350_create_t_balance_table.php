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
        if (!Schema::hasTable('t_balance')) {
            Schema::create('t_balance', function (Blueprint $table) {
            $table->id();
            $table->string('gl_account_id');
            $table->integer('month_t_balance');
            $table->integer('year_t_balance');
            $table->decimal('deb_amt', 18, 2)->default(0);
            $table->decimal('cred_amt', 18, 2)->default(0);
            $table->decimal('balance_amt', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
        }

    public function down(): void
    {
        Schema::dropIfExists('t_balance');
    }
};
