<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('a_receipt_d', 'soa_h_id')) {
            DB::statement("ALTER TABLE a_receipt_d ADD COLUMN soa_h_id CHAR(36) NULL AFTER a_receipt_h_id");
        }
        if (!DB::getSchemaBuilder()->hasColumn('a_receipt_d', 'amountApplied')) {
            DB::statement("ALTER TABLE a_receipt_d ADD COLUMN amountApplied DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER soa_h_id");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('a_receipt_d', 'soa_h_id')) {
            DB::statement("ALTER TABLE a_receipt_d DROP COLUMN soa_h_id");
        }
        if (DB::getSchemaBuilder()->hasColumn('a_receipt_d', 'amountApplied')) {
            DB::statement("ALTER TABLE a_receipt_d DROP COLUMN amountApplied");
        }
    }
};