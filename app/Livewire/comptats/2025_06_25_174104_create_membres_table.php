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
        Schema::create('membres', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->date('lieu_naissance'); 
            $table->string('contact1');
            $table->string('contact2');
            $table->string('email');
            $table->string('photo')->nullable();
            $table->string('type_piece')->nullable();
            $table->string('numero_piece')->nullable();
            $table->date('date_prod_piece');
            $table->date('date_expi_piece');
            $table->text('parents')->nullable();
            $table->text('ayants_droit')->nullable();
            $table->foreignId('quartier_id')->nullable()->constrained('quartiers');
            $table->foreignId('compte_comptable_id')->nullable()->constrained('comptes_comptables');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membres');
    }
};
