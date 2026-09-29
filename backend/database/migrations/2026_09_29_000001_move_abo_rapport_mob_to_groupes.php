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
        Schema::table('groupes', function (Blueprint $table) {
            $table->boolean('abo_rapport_mob')->default(false)->comment('Sapeur enregistré aux rapports de mobilisation pour ce groupe');
        });

        Schema::table('sapeurs', function (Blueprint $table) {
            $table->dropColumn('abo_rapport_mob');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sapeurs', function (Blueprint $table) {
            $table->boolean('abo_rapport_mob')->default(false);
        });

        Schema::table('groupes', function (Blueprint $table) {
            $table->dropColumn('abo_rapport_mob');
        });
    }
};
