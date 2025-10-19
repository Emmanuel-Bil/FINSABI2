<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('ventes', function (Blueprint $table) {
            // Ajoute la colonne commercial_id après produit_id
            $table->foreignId('commercial_id')->constrained('users')->after('produit_id');
        });
    }

    public function down()
    {
        Schema::table('ventes', function (Blueprint $table) {
            // Supprime la contrainte étrangère et la colonne
            $table->dropForeign(['commercial_id']);
            $table->dropColumn('commercial_id');
        });
    }
};
