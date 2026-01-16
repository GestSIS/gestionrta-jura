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
        Schema::table('sapeurs', function (Blueprint $table) {
            $table->boolean('hors_effectif')->default(false)->comment('Indique si le sapeur est hors effectif et donc pas géré par le système');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sapeurs', function (Blueprint $table) {
            $table->dropColumn('hors_effectif');
        });
    }
};
