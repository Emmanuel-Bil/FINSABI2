<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnes_liees', function (Blueprint $table) {
            $table->id();

            // Liaison polymorphique : peut appartenir à un groupement OU à une entreprise
            $table->morphs('personne_lieeable'); 
            // Cela va créer :
            // personne_lieeable_id   => ID du groupement ou membre moral
            // personne_lieeable_type => Classe du modèle lié (ex: App\Models\Groupement)

            // Infos personnelles
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->enum('sexe', ['M', 'F'])->nullable(); 
            $table->date('date_naissance')->nullable();
            $table->string('contact1')->nullable();
            $table->string('contact2')->nullable();

            // Identité
            $table->string('type_piece')->nullable();
            $table->string('numero_piece')->nullable();
            $table->date('date_emission')->nullable();
            $table->date('date_expiration')->nullable();

            // Fichiers
            $table->string('photo')->nullable();

            // Rôle / fonction dans l’organisation
            $table->string('fonction')->nullable(); 
            // Ex: Président, Secrétaire, Directeur, Conseiller...

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnes_liees');
    }
};
