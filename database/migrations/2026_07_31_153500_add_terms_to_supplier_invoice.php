<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('supplier_invoice', 'terms')) {
            DB::statement("ALTER TABLE supplier_invoice ADD COLUMN terms VARCHAR(50) NULL AFTER due_date");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('supplier_invoice', 'terms')) {
            DB::statement("ALTER TABLE supplier_invoice DROP COLUMN terms");
        }
    }
};