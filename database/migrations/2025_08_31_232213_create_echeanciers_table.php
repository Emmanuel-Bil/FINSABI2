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
        Schema::create('echeanciers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('credit_id')->constrained()->onDelete('cascade');
        $table->integer('numero'); // N° échéance
        $table->date('date_echeance');
        $table->decimal('capital', 15, 2);
        $table->decimal('interet', 15, 2);
        $table->decimal('montant_echeance', 15, 2); // capital + intérêt
        $table->decimal('montant_restant', 15, 2);
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('echeanciers');
    }
};
