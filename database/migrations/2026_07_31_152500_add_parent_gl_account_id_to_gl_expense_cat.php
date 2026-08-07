<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasColumn('gl_expense_cat', 'parent_gl_account_id')) {
            DB::statement("ALTER TABLE gl_expense_cat ADD COLUMN parent_gl_account_id CHAR(36) NULL AFTER desc_gl_expense_cat");
        }
    }

    public function down(): void
    {
        if (DB::getSchemaBuilder()->hasColumn('gl_expense_cat', 'parent_gl_account_id')) {
            DB::statement("ALTER TABLE gl_expense_cat DROP COLUMN parent_gl_account_id");
        }
    }
};