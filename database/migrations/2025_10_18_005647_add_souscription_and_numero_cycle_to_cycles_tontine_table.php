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
        Schema::table('cycles_tontine', function (Blueprint $table) {
            // Ajout de la colonne souscription_id
            if (!Schema::hasColumn('cycles_tontine', 'souscription_id')) {
                $table->unsignedBigInteger('souscription_id')
                    ->nullable()
                    ->after('zone_id')
                    ->comment('Lien direct avec la souscription individuelle');
            }

            // Ajout de la colonne numero_cycle
            if (!Schema::hasColumn('cycles_tontine', 'numero_cycle')) {
                $table->unsignedInteger('numero_cycle')
                    ->default(1)
                    ->after('souscription_id')
                    ->comment('Numéro du cycle propre à la souscription');
            }

            // Index pour accélérer les recherches
            $table->index(['souscription_id', 'numero_cycle']);
        });
    }

    /**
     * Annuler les migrations.
     */
    public function down(): void
    {
        Schema::table('cycles_tontine', function (Blueprint $table) {
            if (Schema::hasColumn('cycles_tontine', 'souscription_id')) {
                $table->dropColumn('souscription_id');
            }
            if (Schema::hasColumn('cycles_tontine', 'numero_cycle')) {
                $table->dropColumn('numero_cycle');
            }
        });
    }
};
