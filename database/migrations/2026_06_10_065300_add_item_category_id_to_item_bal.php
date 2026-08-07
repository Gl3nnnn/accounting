<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('item_bal')) {
            Schema::table('item_bal', function (Blueprint $table) {
                if (!Schema::hasColumn('item_bal', 'item_category_id')) {
                    $table->char('item_category_id', 36)->nullable()->index();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('item_bal')) {
            Schema::table('item_bal', function (Blueprint $table) {
                if (Schema::hasColumn('item_bal', 'item_category_id')) {
                    $table->dropColumn('item_category_id');
                }
            });
        }
    }
};