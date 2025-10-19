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
        // Vérifie si la table n'existe pas avant de la créer
        if (!Schema::hasTable('cotisations')) {
            Schema::create('cotisations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('souscription_id')
                      ->constrained()
                      ->onDelete('cascade');

                $table->foreignId('commercial_id')
                      ->nullable()
                      ->constrained('users')
                      ->onDelete('set null'); // utilisateur connecté

                $table->date('date_cotisation');
                $table->decimal('montant', 12, 2);
                $table->boolean('commission')->default(false); // true pour la 1ère cotisation du cycle
                $table->boolean('valide')->default(false);
                $table->text('note')->nullable();
                $table->timestamps();

                // Index unique pour éviter les doublons par souscription + date
                $table->unique(['souscription_id', 'date_cotisation'], 'cotisation_unique_per_day');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotisations');
    }
};
