<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuration_comptable', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('operation_type_id');
            $table->enum('sens', ['DEBIT', 'CREDIT']);
            $table->unsignedBigInteger('compte_comptable_id');
            $table->unsignedBigInteger('journal_id');
            $table->string('formule')->default('montant');
            $table->text('description')->nullable();
            $table->boolean('actif')->default(1);
            $table->timestamps();

            // Foreign keys
            $table->foreign('operation_type_id')->references('id')->on('operation_types')->onDelete('cascade');
            $table->foreign('compte_comptable_id')->references('id')->on('comptes_comptables')->onDelete('cascade');
            $table->foreign('journal_id')->references('id')->on('journaux')->onDelete('cascade');

            // Index
            $table->index('operation_type_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuration_comptable');
    }
};
