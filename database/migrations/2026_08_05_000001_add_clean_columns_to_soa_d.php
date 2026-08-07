<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_date')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN trans_date DATE NULL");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_no')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN trans_no VARCHAR(50) NULL");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_type')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN trans_type VARCHAR(50) NULL");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'description')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN description TEXT NULL");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'charges')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN charges DECIMAL(15,2) NOT NULL DEFAULT 0.00");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'credits')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN credits DECIMAL(15,2) NOT NULL DEFAULT 0.00");
        }
        if (!DB::getSchemaBuilder()->hasColumn('soa_d', 'balance')) {
            DB::statement("ALTER TABLE soa_d ADD COLUMN balance DECIMAL(15,2) NOT NULL DEFAULT 0.00");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_date')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN trans_date");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_no')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN trans_no");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'trans_type')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN trans_type");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'description')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN description");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'charges')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN charges");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'credits')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN credits");
        }
        if (DB::getSchemaBuilder()->hasColumn('soa_d', 'balance')) {
            DB::statement("ALTER TABLE soa_d DROP COLUMN balance");
        }
    }
};
