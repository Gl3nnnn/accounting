<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_item')) {
            Schema::table('payment_item', function (Blueprint $table) {
                if (!Schema::hasColumn('payment_item', 'login_id')) {
                    $table->string('login_id', 36)->nullable();
                }
                if (!Schema::hasColumn('payment_item', 'last_update')) {
                    $table->timestamp('last_update')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payment_item')) {
            Schema::table('payment_item', function (Blueprint $table) {
                if (Schema::hasColumn('payment_item', 'login_id')) {
                    $table->dropColumn('login_id');
                }
                if (Schema::hasColumn('payment_item', 'last_update')) {
                    $table->dropColumn('last_update');
                }
            });
        }
    }
};