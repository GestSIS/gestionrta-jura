<?php

use App\Models\Organisation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agriculteurs', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignIdFor(Organisation::class)->cascadeOnDelete();
            $table->boolean('reference')->default(false);

            $table->string('communes', length: 500);
            $table->string('lieudit', length: 50);
            $table->string('agriculteur', length: 100);

            $table->boolean('traite')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agriculteurs');
    }
};
