<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotisations', function (Blueprint $table) {
            // Ajout des colonnes manquantes
            $table->foreignId('souscription_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('commercial_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('commission', 15, 2)->nullable()->after('montant');
            $table->boolean('valide')->default(false);
            $table->text('note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cotisations', function (Blueprint $table) {
            $table->dropForeign(['souscription_id']);
            $table->dropColumn('souscription_id');

            $table->dropForeign(['commercial_id']);
            $table->dropColumn('commercial_id');

            $table->dropColumn(['commission', 'valide', 'note']);
        });
    }
};
