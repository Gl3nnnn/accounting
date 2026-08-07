<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_requisition_h', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_requisition_h', 'req_date')) {
                $table->date('req_date')->nullable()->after('sr_date');
            }
            if (!Schema::hasColumn('stock_requisition_h', 'department_id')) {
                $table->uuid('department_id')->nullable();
            }
            if (!Schema::hasColumn('stock_requisition_h', 'remarks')) {
                $table->text('remarks')->nullable();
            }
            if (!Schema::hasColumn('stock_requisition_h', 'status')) {
                $table->string('status', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('stock_requisition_h', function (Blueprint $table) {
            $columns = ['department_id', 'status', 'remarks', 'req_date'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('stock_requisition_h', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};