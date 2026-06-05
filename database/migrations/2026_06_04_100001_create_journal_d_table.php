<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('journal_d', function (Blueprint $table) {
            $table->id();

            $table->string('journal_h_id')->nullable();

            $table->string('deb_gl_account_id')->nullable();
            $table->decimal('deb_amount', 18, 2)->default(0);

            $table->string('cred_gl_account_id')->nullable();
            $table->decimal('cred_amount', 18, 2)->default(0);

            $table->timestamps();

            // Note: legacy code inserts UUID() strings, so we don't enforce FK types here.
            // If you later confirm journal_h.id is UUID string, adjust types accordingly.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_d');
    }
};

