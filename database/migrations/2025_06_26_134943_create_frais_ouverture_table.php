<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('frais_ouverture', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->decimal('montant', 15, 2);
            $table->boolean('actif')->default(true);
            $table->foreignId('compte_comptable_id')
                ->nullable()
                ->constrained('comptes_comptables')
                ->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frais_ouverture');
    }
};
