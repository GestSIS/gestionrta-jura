<?php

use App\Models\Agriculteur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('capacites', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignIdFor(Agriculteur::class)->constrained()->cascadeOnDelete();
            $table->integer('capacite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capacites');
    }
};
