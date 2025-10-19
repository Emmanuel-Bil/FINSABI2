<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationTypeLinesTable extends Migration
{
    public function up()
    {
        Schema::create('operation_type_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operation_type_id')->constrained()->onDelete('cascade');
            $table->enum('sens', ['D', 'C']); // Débit ou Crédit
            $table->unsignedBigInteger('compte_comptable_id'); // cible
            $table->string('source_montant')->default('montant'); // montant, frais, interet, etc.
            $table->decimal('pourcentage', 5, 2)->nullable(); // pour % appliqué
            $table->string('condition')->nullable(); // expression optionnelle (ex: montant > 1000)
            $table->string('libelle')->nullable(); // libellé modèle (optionnel)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('operation_type_lines');
    }
}

