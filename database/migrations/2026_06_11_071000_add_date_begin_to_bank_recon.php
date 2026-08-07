<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bank_recon')) {
            Schema::table('bank_recon', function (Blueprint $table) {
                if (!Schema::hasColumn('bank_recon', 'date_begin')) {
                    $table->dateTime('date_begin')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bank_recon')) {
            Schema::table('bank_recon', function (Blueprint $table) {
                if (Schema::hasColumn('bank_recon', 'date_begin')) {
                    $table->dropColumn('date_begin');
                }
            });
        }
    }
};