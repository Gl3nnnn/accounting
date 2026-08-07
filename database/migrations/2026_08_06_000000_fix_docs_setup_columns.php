<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('docs_setup', function (Blueprint $table) {
            if (!Schema::hasColumn('docs_setup', 'doc_type')) {
                $table->string('doc_type', 50)->nullable()->after('id');
            }
            if (!Schema::hasColumn('docs_setup', 'prefix')) {
                $table->string('prefix', 20)->nullable();
            }
            if (!Schema::hasColumn('docs_setup', 'next_no')) {
                $table->integer('next_no')->default(1);
            }
            if (!Schema::hasColumn('docs_setup', 'min_length')) {
                $table->integer('min_length')->default(5);
            }
            if (!Schema::hasColumn('docs_setup', 'suffix')) {
                $table->string('suffix', 20)->nullable();
            }
            if (!Schema::hasColumn('docs_setup', 'auto_series')) {
                $table->boolean('auto_series')->default(true);
            }
            if (!Schema::hasColumn('docs_setup', 'active')) {
                $table->boolean('active')->default(true);
            }
            if (!Schema::hasColumn('docs_setup', 'login_id')) {
                $table->uuid('login_id')->nullable();
            }
            if (!Schema::hasColumn('docs_setup', 'last_update')) {
                $table->timestamp('last_update')->nullable();
            }
        });

        // Backfill doc_type from doc_name where it is empty so ordering works.
        \Illuminate\Support\Facades\DB::table('docs_setup')
            ->whereNull('doc_type')
            ->orWhere('doc_type', '')
            ->update(['doc_type' => \Illuminate\Support\Facades\DB::raw('doc_name')]);
    }

public function down(): void
    {
        Schema::table('docs_setup', function (Blueprint $table) {
            $table->dropColumn([
                'doc_type',
                'prefix',
                'next_no',
                'min_length',
                'suffix',
                'auto_series',
                'active',
                'login_id',
                'last_update',
            ]);
        });
    }
};
