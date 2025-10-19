<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMisesCycleTable extends Migration
{
    public function up()
    {
        Schema::create('mises_cycle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('souscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('cycle_id')->constrained('cycles_tontine')->onDelete('cascade');
            $table->decimal('mise', 10, 2); // Montant de la mise pour ce cycle
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mises_cycle');
    }
}


