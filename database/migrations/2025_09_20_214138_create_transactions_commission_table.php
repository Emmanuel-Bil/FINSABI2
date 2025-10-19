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
        Schema::create('transactions_commission', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('compte_commission_id')->index(); // Lien avec comptes_commission
            $table->unsignedBigInteger('cotisation_id')->nullable()->index(); // Lien avec la cotisation
            $table->decimal('montant', 15, 2); // Montant de la commission
            $table->enum('type', ['credit', 'debit'])->default('credit'); // Type de transaction
            $table->string('description')->nullable(); // Détails de la transaction
            $table->timestamps();

            // Foreign keys
            $table->foreign('compte_commission_id')->references('id')->on('comptes_commission')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions_commission');
    }
};
