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
                if (!Schema::hasColumn('item_bal', 'active')) {
                    $table->string('active', 1)->nullable()->default('Y');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('item_bal')) {
            Schema::table('item_bal', function (Blueprint $table) {
                if (Schema::hasColumn('item_bal', 'active')) {
                    $table->dropColumn('active');
                }
            });
        }
    }
};