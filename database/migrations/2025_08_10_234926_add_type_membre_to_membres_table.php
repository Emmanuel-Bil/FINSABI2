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
        Schema::table('membres', function (Blueprint $table) {
            // Ajoute un enum type_membre avec valeur par défaut 'physique'
            $table->enum('type_membre', ['physique', 'moral', 'groupement'])
                  ->default('physique')
                  ->after('id');
        });

        // Optionnel : si tu veux marquer explicitement les lignes existantes (rarement nécessaire
        // si la colonne a un DEFAULT), tu peux exécuter un petit update via DB::table(...) ici.
    }

    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->dropColumn('type_membre');
        });
    }
};
