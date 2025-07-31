<?php

use App\Models\Organisation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\User;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('organisations', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('nom', length: 100);
            $table->enum('type', ['SIS', 'SIS Entreprise', 'Centre de Renfort', 'Autre']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('admin')->default(false);
            $table->foreignIdFor(Organisation::class)->nullable()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organisations');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('admin');
        });
    }
};
