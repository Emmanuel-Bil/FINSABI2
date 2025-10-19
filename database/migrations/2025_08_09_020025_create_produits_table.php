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
        // Vérifie si la table n'existe pas avant de créer
        if (!Schema::hasTable('produits')) {
            Schema::create('produits', function (Blueprint $table) {
                $table->id();
                $table->string('nom');
                $table->decimal('prix', 12, 2);
                $table->enum('type', ['produit', 'service'])->default('produit');
                $table->integer('stock')->nullable();
                $table->foreignId('compte_comptable_id')->constrained('comptes_comptables');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
