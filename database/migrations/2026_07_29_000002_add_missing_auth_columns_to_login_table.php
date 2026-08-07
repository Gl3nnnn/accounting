<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('login')) {
            Schema::table('login', function (Blueprint $table) {
                if (!Schema::hasColumn('login', 'password')) {
                    $table->string('password')->nullable()->after('login_pass');
                }
                if (!Schema::hasColumn('login', 'remember_token')) {
                    $table->rememberToken();
                }
                if (!Schema::hasColumn('login', 'password_upgraded_at')) {
                    $table->timestamp('password_upgraded_at')->nullable();
                }
                if (!Schema::hasColumn('login', 'created_at')) {
                    $table->timestamps();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('login')) {
            Schema::table('login', function (Blueprint $table) {
                $cols = ['password', 'remember_token', 'password_upgraded_at', 'created_at', 'updated_at'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('login', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
