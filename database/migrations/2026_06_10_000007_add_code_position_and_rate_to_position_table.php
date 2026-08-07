<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('position', function (Blueprint $table) {
            // code_position is required by PositionController@store() validation
            if (!Schema::hasColumn('position', 'code_position')) {
                $table->string('code_position', 20);
            }

            // rate is optional
            if (!Schema::hasColumn('position', 'rate')) {
                $table->decimal('rate', 18, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('position', function (Blueprint $table) {
            if (Schema::hasColumn('position', 'code_position')) {
                $table->dropColumn('code_position');
            }
            if (Schema::hasColumn('position', 'rate')) {
                $table->dropColumn('rate');
            }
        });
    }
};

