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
        Schema::table('agriculteurs', function (Blueprint $table) {
            $table->string('lieudit', length: 50)->default('')->change();
            $table->integer('tri')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agriculteurs', function (Blueprint $table) {
            $table->dropColumn(['tri']);
        });
    }
};
