<?php

use App\Models\Organisation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Demande;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sapeurs', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignIdFor(Demande::class)->cascadeOnDelete();

            $table->string('uuid', length: 50);
            $table->string('nom', length: 100);
            $table->string('prenom', length: 50);
            $table->string('email', length: 100); // Requis -> pour envoyer un email si officier
            $table->string('fonction', length: 50); // Requis -> pour savoir si c'est un officier // Peut-on simplifier ???
            $table->string('adresse', length: 100); //TODO: Requis ????
            $table->string('npa', length: 10); //TODO: Requis ????
            $table->string('localite', length: 50); //TODO: Requis ????
            $table->date('date_naissance'); // TODO: Utile ???
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sapeurs');
    }
};
