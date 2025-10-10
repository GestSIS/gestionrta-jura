<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fichiers', function (Blueprint $table) {
            $table->string('nom', 1024)->change();
            $table->string('uri', 1024)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fichiers', function (Blueprint $table) {
            $table->string('nom', 255)->change();
            $table->string('uri', 255)->change();
        });
    }
};
