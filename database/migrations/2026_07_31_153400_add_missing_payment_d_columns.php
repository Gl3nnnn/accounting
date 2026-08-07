<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('payment_d', 'p_invoice_h_id')) {
            DB::statement("ALTER TABLE payment_d ADD COLUMN p_invoice_h_id CHAR(36) NULL AFTER payment_h_id");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_d', 'amount')) {
            DB::statement("ALTER TABLE payment_d ADD COLUMN amount DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER p_invoice_h_id");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('payment_d', 'p_invoice_h_id')) {
            DB::statement("ALTER TABLE payment_d DROP COLUMN p_invoice_h_id");
        }
        if (DB::getSchemaBuilder()->hasColumn('payment_d', 'amount')) {
            DB::statement("ALTER TABLE payment_d DROP COLUMN amount");
        }
    }
};