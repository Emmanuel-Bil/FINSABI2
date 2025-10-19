<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentModesTable extends Migration
{
    public function up()
    {
        Schema::create('payment_modes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();  // ex: espece, mobile_money, virement
            $table->string('libelle');         // ex: Espèces, Mobile Money
            $table->unsignedBigInteger('compte_comptable_id'); // compte caisse ou banque lié
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_modes');
    }
}

