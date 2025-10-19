<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'depots',
            'retraits',
            'credits',
            'remboursements',
            'paiements',
            'ventes',
            'factures',
            'cotisations',
            'mises',
            'alimentations',
            'souscriptions',
            'ecritures',
            'lignes_ecritures',
            'assurances',
            'frais_ouverture',
            'mises_cycle',
      
        ];

        foreach ($tables as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                if (!Schema::hasColumn($tbl, 'operation_type_id')) {
                    $table->unsignedBigInteger('operation_type_id')->nullable()->after('id');

                    $table->foreign('operation_type_id')
                          ->references('id')
                          ->on('operation_types')
                          ->onDelete('cascade');
                }
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'depots',
            'retraits',
            'credits',
            'remboursements',
            'paiements',
            'ventes',
            'factures',
            'cotisations',
            'mises',
            'alimentations',
            'souscriptions',
            'ecritures',
            'lignes_ecritures',
            'assurances',
            'frais_ouverture',
            'mises_cycle',

        ];

        foreach ($tables as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                if (Schema::hasColumn($tbl, 'operation_type_id')) {
                    $table->dropForeign([$tbl . '_operation_type_id_foreign']);
                    $table->dropColumn('operation_type_id');
                }
            });
        }
    }
};
