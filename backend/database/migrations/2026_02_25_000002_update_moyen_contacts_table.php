<?php

use App\Models\Agriculteur;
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
        Schema::table('moyen_contacts', function (Blueprint $table) {
            $table->unsignedBigInteger('sapeur_id')->nullable()->change();
            $table->foreign('sapeur_id')->references('id')->on('sapeurs')->cascadeOnDelete();

            $table->foreignIdFor(Agriculteur::class)->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('moyen_contacts', function (Blueprint $table) {
            $table->dropForeign(['agriculteur_id']);
            $table->dropColumn('agriculteur_id');

            $table->dropForeign(['sapeur_id']);
            $table->unsignedBigInteger('sapeur_id')->nullable(false)->change();
        });
    }
};
