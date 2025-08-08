<?php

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
        Schema::create('moyen_contacts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignIdFor(Sapeur::class)->cascadeOnDelete();

            $table->integer('tri');
            $table->text('numero');
            $table->enum('type', ['Mobile', 'Privé', 'Prof']); // TODO: Utile ???
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('moyen_contacts');
    }
};
