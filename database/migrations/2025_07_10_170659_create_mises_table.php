<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMisesTable extends Migration
{
    public function up()
    {
        Schema::create('mises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('souscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('cycle_id')->constrained('cycles_tontine')->onDelete('cascade');
            $table->decimal('montant', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mises');
    }
};
