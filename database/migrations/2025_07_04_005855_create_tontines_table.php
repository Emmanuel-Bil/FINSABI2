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
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('mise', 15, 2);
            $table->foreignId('compte_comptable_id')->nullable()->constrained('comptes_comptables');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tontines');
    }
};
