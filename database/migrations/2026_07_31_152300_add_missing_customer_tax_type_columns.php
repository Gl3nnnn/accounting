<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'active')) {
            DB::statement("ALTER TABLE customer_tax_type ADD COLUMN active CHAR(1) NOT NULL DEFAULT 'Y' AFTER desc_customer_tax_type");
        }
        if (!DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'login_id')) {
            DB::statement("ALTER TABLE customer_tax_type ADD COLUMN login_id CHAR(36) NULL AFTER active");
        }
        if (!DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'last_update')) {
            DB::statement("ALTER TABLE customer_tax_type ADD COLUMN last_update CHAR(20) NOT NULL DEFAULT '' AFTER login_id");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'active')) {
            DB::statement("ALTER TABLE customer_tax_type DROP COLUMN active");
        }
        if (DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'login_id')) {
            DB::statement("ALTER TABLE customer_tax_type DROP COLUMN login_id");
        }
        if (DB::getSchemaBuilder()->hasColumn('customer_tax_type', 'last_update')) {
            DB::statement("ALTER TABLE customer_tax_type DROP COLUMN last_update");
        }
    }
};