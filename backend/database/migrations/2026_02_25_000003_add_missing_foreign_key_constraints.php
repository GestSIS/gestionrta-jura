<?php

use App\Models\Demande;
use App\Models\Organisation;
use App\Models\Sapeur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('demandes', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnDelete();
        });

        Schema::table('sapeurs', function (Blueprint $table) {
            $table->foreign('demande_id')->references('id')->on('demandes')->cascadeOnDelete();
        });

        Schema::table('groupes', function (Blueprint $table) {
            $table->foreign('sapeur_id')->references('id')->on('sapeurs')->cascadeOnDelete();
        });

        Schema::table('fichiers', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnDelete();
        });

        Schema::table('agriculteurs', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('organisation_id')->references('id')->on('organisations')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });

        Schema::table('agriculteurs', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });

        Schema::table('fichiers', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });

        Schema::table('groupes', function (Blueprint $table) {
            $table->dropForeign(['sapeur_id']);
        });

        Schema::table('sapeurs', function (Blueprint $table) {
            $table->dropForeign(['demande_id']);
        });

        Schema::table('demandes', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
        });
    }
};
