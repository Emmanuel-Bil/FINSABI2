<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_id')->constrained('factures')->onDelete('cascade');
            $table->date('date_paiement');
            $table->decimal('montant', 15, 2);
            $table->string('mode')->nullable(); // ex : "Espèces", "Mobile Money", etc.
            $table->foreignId('compte_comptable_id')->nullable()->constrained('comptes_comptables')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
