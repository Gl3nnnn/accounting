<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('expense_item', 'active')) {
            DB::statement("ALTER TABLE expense_item ADD COLUMN active CHAR(1) NOT NULL DEFAULT 'Y' AFTER desc_expense_item");
        }
        if (!DB::getSchemaBuilder()->hasColumn('expense_item', 'login_id')) {
            DB::statement("ALTER TABLE expense_item ADD COLUMN login_id CHAR(36) NULL AFTER active");
        }
        if (!DB::getSchemaBuilder()->hasColumn('expense_item', 'last_update')) {
            DB::statement("ALTER TABLE expense_item ADD COLUMN last_update CHAR(20) NOT NULL DEFAULT '' AFTER login_id");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('expense_item', 'active')) {
            DB::statement("ALTER TABLE expense_item DROP COLUMN active");
        }
        if (DB::getSchemaBuilder()->hasColumn('expense_item', 'login_id')) {
            DB::statement("ALTER TABLE expense_item DROP COLUMN login_id");
        }
        if (DB::getSchemaBuilder()->hasColumn('expense_item', 'last_update')) {
            DB::statement("ALTER TABLE expense_item DROP COLUMN last_update");
        }
    }
};