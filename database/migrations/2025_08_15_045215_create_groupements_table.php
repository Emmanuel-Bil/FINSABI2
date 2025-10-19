<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groupements', function (Blueprint $table) {
            $table->id();

            // Infos de base
            $table->string('nom_groupement');
            $table->string('numero_enregistrement')->nullable();
            $table->date('date_creation')->nullable();

            // Contact
            $table->string('contact_groupement1')->nullable();
            $table->string('contact_groupement2')->nullable();
            $table->string('email_groupement')->nullable();
            $table->string('adresse_geo_groupement')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groupements');
    }
};
