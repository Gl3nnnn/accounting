<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('p_order_h', 'delivery_date')) {
            DB::statement("ALTER TABLE p_order_h ADD COLUMN delivery_date DATE NULL AFTER po_date");
        }
        if (!DB::getSchemaBuilder()->hasColumn('p_order_h', 'total_amount')) {
            DB::statement("ALTER TABLE p_order_h ADD COLUMN total_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER terms");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('p_order_h', 'delivery_date')) {
            DB::statement("ALTER TABLE p_order_h DROP COLUMN delivery_date");
        }
        if (DB::getSchemaBuilder()->hasColumn('p_order_h', 'total_amount')) {
            DB::statement("ALTER TABLE p_order_h DROP COLUMN total_amount");
        }
    }
};