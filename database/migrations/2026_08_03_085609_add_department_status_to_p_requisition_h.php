<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('p_requisition_h', function (Blueprint $table) {
            if (!Schema::hasColumn('p_requisition_h', 'department_id')) {
                $table->uuid('department_id')->nullable()->after('employee_id');
            }
            if (!Schema::hasColumn('p_requisition_h', 'status')) {
                $table->string('status', 20)->nullable()->after('remarks');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('p_requisition_h', function (Blueprint $table) {
            if (Schema::hasColumn('p_requisition_h', 'department_id')) {
                $table->dropColumn('department_id');
            }
            if (Schema::hasColumn('p_requisition_h', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
