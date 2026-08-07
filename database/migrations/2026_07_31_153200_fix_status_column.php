<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE soa_h DROP COLUMN status");
        DB::statement("ALTER TABLE soa_h ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Draft' AFTER total_amount_due");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE soa_h DROP COLUMN status");
        DB::statement("ALTER TABLE soa_h ADD COLUMN status CHAR(1) NOT NULL DEFAULT 'D' AFTER total_amount_due");
    }
};