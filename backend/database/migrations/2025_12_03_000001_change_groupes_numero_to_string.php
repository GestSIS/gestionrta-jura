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
        Schema::table('groupes', function (Blueprint $table) {
            // Supprimer la contrainte unique avant de modifier le type
            $table->dropUnique(['sapeur_id', 'numero']);
            
            // Modifier le type de la colonne numero de smallInteger à string
            $table->string('numero', 50)->change();
            
            // Recréer la contrainte unique
            $table->unique(['sapeur_id', 'numero']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('groupes', function (Blueprint $table) {
            // Supprimer la contrainte unique
            $table->dropUnique(['sapeur_id', 'numero']);
            
            // Revenir au type smallInteger
            $table->smallInteger('numero')->change();
            
            // Recréer la contrainte unique
            $table->unique(['sapeur_id', 'numero']);
        });
    }
};
