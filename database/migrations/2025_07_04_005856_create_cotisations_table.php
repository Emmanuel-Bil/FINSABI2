<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('cotisations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compte_id')->constrained('comptes')->onDelete('cascade');
            $table->decimal('montant', 15, 2);
            $table->date('date_cotisation');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cotisations');
    }
};
