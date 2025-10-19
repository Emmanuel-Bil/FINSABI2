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
        Schema::create('parametres_generaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom_societe');
            $table->string('slogan')->nullable();
            $table->text('adresse')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('logo')->nullable(); // nom du fichier image
            $table->string('devise')->default('XOF');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametres_generaux');
    }
};
