<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('soa_h')) {
            Schema::table('soa_h', function (Blueprint $table) {
                if (!Schema::hasColumn('soa_h', 'customer_id')) {
                    $table->uuid('customer_id')->nullable();
                }
                if (!Schema::hasColumn('soa_h', 'total_charges')) {
                    $table->decimal('total_charges', 18, 2)->default(0);
                }
                if (!Schema::hasColumn('soa_h', 'total_credits')) {
                    $table->decimal('total_credits', 18, 2)->default(0);
                }
                if (!Schema::hasColumn('soa_h', 'total_amount_due')) {
                    $table->decimal('total_amount_due', 18, 2)->default(0);
                }
                if (!Schema::hasColumn('soa_h', 'login_id')) {
                    $table->uuid('login_id')->nullable();
                }
                if (!Schema::hasColumn('soa_h', 'last_update')) {
                    $table->datetime('last_update')->nullable();
                }
                if (!Schema::hasColumn('soa_h', 'status')) {
                    $table->string('status', 30)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('soa_h')) {
            Schema::table('soa_h', function (Blueprint $table) {
                $cols = ['customer_id', 'total_charges', 'total_credits', 'total_amount_due', 'login_id', 'last_update', 'status'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('soa_h', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};