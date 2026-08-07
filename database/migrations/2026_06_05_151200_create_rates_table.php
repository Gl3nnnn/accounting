<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rates')) {
            Schema::create('rates', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->date('as_of')->nullable();
                $table->decimal('dollar_rate', 10, 2)->nullable();
            });

            DB::table('rates')->insert([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'as_of' => date('Y-m-d'),
                'dollar_rate' => 1,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rates');
    }
};
