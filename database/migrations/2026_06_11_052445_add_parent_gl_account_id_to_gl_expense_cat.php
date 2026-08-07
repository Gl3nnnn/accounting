<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gl_expense_cat')) {
            Schema::table('gl_expense_cat', function (Blueprint $table) {
                if (!Schema::hasColumn('gl_expense_cat', 'parent_gl_account_id')) {
                    $table->uuid('parent_gl_account_id')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gl_expense_cat')) {
            Schema::table('gl_expense_cat', function (Blueprint $table) {
                if (Schema::hasColumn('gl_expense_cat', 'parent_gl_account_id')) {
                    $table->dropColumn('parent_gl_account_id');
                }
            });
        }
    }
};
