<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToMembresTable extends Migration
{
    public function up()
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->string('profession')->nullable();
            $table->string('domicile_statut')->nullable(); // propriétaire, locataire, etc.
            $table->integer('duree_domicile')->nullable(); // en années
            $table->string('categorie_age')->nullable(); // majeur, mineur, adulte...
            $table->enum('sexe', ['masculin', 'feminin'])->nullable();
            $table->string('civilite')->nullable(); // M., Mme, etc.
            $table->string('situation_matrimoniale')->nullable();
            $table->string('nom_epoux_se')->nullable();

            for ($i = 1; $i <= 5; $i++) {
                $table->string("heritier$i")->nullable();
                $table->string("lien_parente$i")->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->dropColumn([
                'profession',
                'domicile_statut',
                'duree_domicile',
                'categorie_age',
                'sexe',
                'civilite',
                'situation_matrimoniale',
                'nom_epoux_se',
                'heritier1', 'lien_parente1',
                'heritier2', 'lien_parente2',
                'heritier3', 'lien_parente3',
                'heritier4', 'lien_parente4',
                'heritier5', 'lien_parente5',
            ]);
        });
    }
}
