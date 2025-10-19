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
        Schema::create('credits', function (Blueprint $table) {
            $table->id();

            // Emprunteur : exactement l'un des deux (on met nullable + contrainte plus bas)
            $table->foreignId('membre_id')->nullable()->constrained('membres')->nullOnDelete();
            $table->foreignId('membre_moral_id')->nullable()->constrained('membres_moraux')->nullOnDelete();

            // Suivi administratif
            $table->string('numero_dossier')->unique();

            // Paramètres financiers
            $table->enum('type_interet', ['lineaire', 'degressif'])->default('degressif');
            $table->decimal('montant_demande', 15, 2);
            $table->decimal('taux_interet', 5, 2); // % mensuel (ex: 2.50)
            $table->integer('duree'); // en mois
            $table->enum('periodicite', ['hebdomadaire', 'mensuel', 'trimestriel', 'semestriel', 'unique']);

            // Échéancier (remplis lors de la simulation/validation)
            $table->unsignedInteger('nombre_echeances')->nullable();
            $table->decimal('montant_echeance', 15, 2)->nullable();

            // Montants agrégés (calculés)
            $table->decimal('montant_interet', 15, 2)->nullable();
            $table->decimal('montant_total', 15, 2)->nullable();

            // Dates clés
            $table->date('date_deblocage')->nullable();
            $table->date('date_premiere_echeance')->nullable();
            $table->date('date_derniere_echeance')->nullable();

            // Divers
            $table->string('objet_credit')->nullable();
            $table->decimal('frais_dossier', 15, 2)->default(0);
            $table->decimal('epargne_nantie', 15, 2)->default(0);

            $table->enum('statut', ['en_cours', 'solde', 'retard', 'rejete'])->default('en_cours');
            $table->timestamps();

            // Index utiles
            $table->index(['statut', 'periodicite']);
        });

        // Contrainte XOR : un seul des deux (physique OU moral)
        // MySQL 8+ comprend CHECK ; sur versions anciennes la contrainte est ignorée (on validera côté app).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE credits
                ADD CONSTRAINT chk_credits_emprunteur_xor
                CHECK ( (membre_id IS NOT NULL) <> (membre_moral_id IS NOT NULL) )
            ");
    }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credits');
    }
};
