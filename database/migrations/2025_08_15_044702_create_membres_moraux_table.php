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
        Schema::create('membres_moraux', function (Blueprint $table) {
            $table->id();

            // Informations légales
            $table->string('raison_sociale');
            $table->string('forme_juridique')->nullable();
            $table->string('rccm')->nullable(); // Registre du commerce
            $table->string('nif')->nullable();  // Numéro fiscal

            // Informations de contact
            $table->string('siege_social')->nullable();
            $table->string('contact1')->nullable();
            $table->string('contact2')->nullable();
            $table->string('email')->nullable();

            // Informations administratives
            $table->date('date_creation')->nullable();

            // Pièce jointe / logo
            $table->string('logo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres_moraux');
    }
};


