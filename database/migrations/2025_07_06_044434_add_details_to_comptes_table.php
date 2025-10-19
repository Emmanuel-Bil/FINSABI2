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
        Schema::table('comptes', function (Blueprint $table) {
            // Ajouter zone_id si elle n'existe pas
            if (!Schema::hasColumn('comptes', 'zone_id')) {
                $table->foreignId('zone_id')->nullable()->constrained('zones')->after('compte_comptable_id');
            }

            // Ajouter cycle_tontine_id si elle n'existe pas
            if (!Schema::hasColumn('comptes', 'cycle_tontine_id')) {
                $table->foreignId('cycle_tontine_id')->nullable()->constrained('cycles_tontine')->after('zone_id');
            }

            // Ajouter editable seulement si elle n'existe pas déjà
            if (!Schema::hasColumn('comptes', 'editable')) {
                $table->boolean('editable')->default(true)->after('numero_compte');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('comptes', function (Blueprint $table) {
            if (Schema::hasColumn('comptes', 'zone_id')) {
                $table->dropForeign(['zone_id']);
                $table->dropColumn('zone_id');
            }

            if (Schema::hasColumn('comptes', 'cycle_tontine_id')) {
                $table->dropForeign(['cycle_tontine_id']);
                $table->dropColumn('cycle_tontine_id');
            }

            if (Schema::hasColumn('comptes', 'editable')) {
                $table->dropColumn('editable');
            }
        });
    }
};
