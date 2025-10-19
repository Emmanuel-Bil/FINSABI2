<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOperationTypesTable extends Migration
{
    public function up()
    {
        Schema::create('operation_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: depot_epargne
            $table->string('libelle');        // ex: Dépôt Épargne
            $table->string('journal')->nullable(); // ex: caisse, banque
            $table->string('reference_prefix')->nullable(); // ex: DEPOT
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('operation_types');
    }
}

