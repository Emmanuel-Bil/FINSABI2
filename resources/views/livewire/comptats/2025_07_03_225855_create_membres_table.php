<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('membres', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('contact1');
            $table->string('contact2')->nullable();
            $table->string('email')->nullable();
            $table->string('photo')->nullable();

            $table->string('type_piece')->nullable();
            $table->string('numero_piece')->nullable();
            $table->date('date_prod_piece')->nullable();
            $table->date('date_expi_piece')->nullable();

            $table->text('parents')->nullable();
            $table->text('ayants_droit')->nullable();

            $table->foreignId('quartier_id')->nullable()->constrained('quartiers')->onDelete('set null');
            $table->foreignId('compte_comptable_id')->nullable()->constrained('comptes_comptables')->onDelete('set null');

            $table->string('profession')->nullable();
            $table->string('domicile_statut')->nullable();
            $table->integer('duree_domicile')->nullable();
            $table->string('categorie_age')->nullable();
            $table->enum('sexe', ['masculin', 'feminin'])->nullable();
            $table->string('civilite')->nullable();
            $table->string('situation_matrimoniale')->nullable();
            $table->string('nom_epoux_se')->nullable();

            $table->string('heritier1')->nullable();
            $table->string('lien_parente1')->nullable();
            $table->string('heritier2')->nullable();
            $table->string('lien_parente2')->nullable();
            $table->string('heritier3')->nullable();
            $table->string('lien_parente3')->nullable();
            $table->string('heritier4')->nullable();
            $table->string('lien_parente4')->nullable();
            $table->string('heritier5')->nullable();
            $table->string('lien_parente5')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
