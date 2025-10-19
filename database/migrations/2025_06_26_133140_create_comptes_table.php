<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 🔹 Supprimer l’ancienne table si elle existe
        if (Schema::hasTable('comptes')) {
            Schema::drop('comptes');
        }

        // 🔹 Recréer avec la structure propre
        Schema::create('comptes', function (Blueprint $table) {
            $table->id();

            // Lié à un membre individuel
            if (Schema::hasTable('membres')) {
                $table->foreignId('membre_id')->nullable()
                      ->constrained('membres')
                      ->onDelete('cascade');
            } else {
                $table->unsignedBigInteger('membre_id')->nullable();
            }

            // Type de compte (épargne, courant, tontine…)
            $table->string('type');

            // Solde du compte
            $table->decimal('solde', 15, 2)->default(0);

            // Lien vers le plan comptable
            if (Schema::hasTable('comptes_comptables')) {
                $table->foreignId('compte_comptable_id')->nullable()
                      ->constrained('comptes_comptables')
                      ->onDelete('set null');
            } else {
                $table->unsignedBigInteger('compte_comptable_id')->nullable();
            }

            // Si c’est un compte lié à une tontine
            if (Schema::hasTable('tontines')) {
                $table->foreignId('tontine_id')->nullable()
                      ->constrained('tontines')
                      ->onDelete('cascade');
            } else {
                $table->unsignedBigInteger('tontine_id')->nullable();
            }

            // Numéro de compte unique
            $table->string('numero_compte')->unique();

            // Champ pour indiquer si modifiable
            $table->boolean('editable')->default(true);

            // Zone géographique
            if (Schema::hasTable('zones')) {
                $table->foreignId('zone_id')->nullable()
                      ->constrained('zones')
                      ->onDelete('set null');
            } else {
                $table->unsignedBigInteger('zone_id')->nullable();
            }

            // Cycle de tontine
            if (Schema::hasTable('cycles_tontine')) {
                $table->foreignId('cycle_tontine_id')->nullable()
                      ->constrained('cycles_tontine')
                      ->onDelete('cascade');
            } else {
                $table->unsignedBigInteger('cycle_tontine_id')->nullable();
            }

            // Si le compte est lié à un membre moral (entreprise, association…)
            if (Schema::hasTable('membres_moraux')) {
                $table->foreignId('membre_moral_id')->nullable()
                      ->constrained('membres_moraux')
                      ->onDelete('cascade');
            } else {
                $table->unsignedBigInteger('membre_moral_id')->nullable();
            }

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};
