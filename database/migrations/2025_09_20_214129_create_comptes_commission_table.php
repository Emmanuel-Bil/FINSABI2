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
        Schema::create('comptes_commission', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // ex: "Commission Tontine"
            $table->string('code')->unique(); // code interne, ex: COMM_TONTINE
            $table->foreignId('compte_comptable_id')->constrained()->cascadeOnDelete(); // lien avec compte comptable
            $table->text('description')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comptes_commission');
    }
};
