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
        Schema::create('remboursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_id')
                  ->constrained('credits')
                  ->onDelete('cascade');

            $table->unsignedInteger('numero_echeance')->nullable();
            $table->date('date_paiement');
            $table->decimal('montant_principal', 15, 2)->default(0);
            $table->decimal('montant_interet', 15, 2)->default(0);
            $table->decimal('montant_total', 15, 2);

            $table->enum('mode_paiement', ['cash','mobile_money','cheque','virement'])->default('cash');
            $table->string('reference_paiement')->nullable();

            $table->enum('statut', ['valide','en_attente','rejete'])->default('valide');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('remboursements');
    }
};
