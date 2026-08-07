<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('item')) {
            Schema::table('item', function (Blueprint $table) {
                if (!Schema::hasColumn('item', 'on_hand')) {
                    $table->integer('on_hand')->default(0);
                }
                if (!Schema::hasColumn('item', 'overstock')) {
                    $table->integer('overstock')->default(0);
                }
                if (!Schema::hasColumn('item', 'on_hand_update')) {
                    $table->timestamp('on_hand_update')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('item')) {
            Schema::table('item', function (Blueprint $table) {
                if (Schema::hasColumn('item', 'on_hand')) {
                    $table->dropColumn('on_hand');
                }
                if (Schema::hasColumn('item', 'overstock')) {
                    $table->dropColumn('overstock');
                }
                if (Schema::hasColumn('item', 'on_hand_update')) {
                    $table->dropColumn('on_hand_update');
                }
            });
        }
    }
};