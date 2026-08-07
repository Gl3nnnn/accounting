<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bank_recon', 'date_begin')) {
            DB::statement("ALTER TABLE bank_recon ADD COLUMN date_begin DATE NULL AFTER date_stmnt");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('bank_recon', 'date_begin')) {
            DB::statement("ALTER TABLE bank_recon DROP COLUMN date_begin");
        }
    }
};