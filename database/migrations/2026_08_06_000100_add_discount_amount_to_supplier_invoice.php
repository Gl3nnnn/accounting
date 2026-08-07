<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('supplier_invoice', 'discount_amount')) {
            DB::statement("ALTER TABLE supplier_invoice ADD COLUMN discount_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER total_amount");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('supplier_invoice', 'discount_amount')) {
            DB::statement("ALTER TABLE supplier_invoice DROP COLUMN discount_amount");
        }
    }
};
