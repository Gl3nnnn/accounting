<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'pay_no')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN pay_no CHAR(20) NULL AFTER id");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'supplier_id')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN supplier_id CHAR(36) NULL AFTER pay_no");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'payment_date')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN payment_date DATE NULL AFTER supplier_id");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'total_amount')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN total_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00 AFTER payment_date");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'status')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Draft' AFTER total_amount");
        }
        if (!DB::getSchemaBuilder()->hasColumn('payment_h', 'bank_name')) {
            DB::statement("ALTER TABLE payment_h ADD COLUMN bank_name VARCHAR(100) NULL AFTER status");
        }
    }

    public function down(): void
    {
        foreach (['bank_name', 'status', 'total_amount', 'payment_date', 'supplier_id', 'pay_no'] as $col) {
            if (DB::getSchemaBuilder()->hasColumn('payment_h', $col)) {
                DB::statement("ALTER TABLE payment_h DROP COLUMN $col");
            }
        }
    }
};