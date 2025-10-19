<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('comptes', function (Blueprint $table) {
            // Ajouter la colonne seulement si elle n'existe pas
            if (!Schema::hasColumn('comptes', 'membre_moral_id')) {
                $table->unsignedBigInteger('membre_moral_id')->nullable()->after('membre_id');
            }
        });

        // Ajouter la clé étrangère seulement si elle n'existe pas
        $foreignKeyExists = DB::select("SELECT CONSTRAINT_NAME 
                                        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                                        WHERE TABLE_SCHEMA = DATABASE() 
                                        AND TABLE_NAME = 'comptes' 
                                        AND COLUMN_NAME = 'membre_moral_id' 
                                        AND REFERENCED_TABLE_NAME = 'membres_moraux'");
        if (empty($foreignKeyExists)) {
            Schema::table('comptes', function (Blueprint $table) {
                $table->foreign('membre_moral_id')
                      ->references('id')->on('membres_moraux')
                      ->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Supprimer la clé étrangère seulement si elle existe
        $foreignKeyExists = DB::select("SELECT CONSTRAINT_NAME 
                                        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                                        WHERE TABLE_SCHEMA = DATABASE() 
                                        AND TABLE_NAME = 'comptes' 
                                        AND COLUMN_NAME = 'membre_moral_id' 
                                        AND REFERENCED_TABLE_NAME = 'membres_moraux'");
        if (!empty($foreignKeyExists)) {
            Schema::table('comptes', function (Blueprint $table) {
                $table->dropForeign(['membre_moral_id']);
            });
        }

        // Supprimer la colonne seulement si elle existe
        if (Schema::hasColumn('comptes', 'membre_moral_id')) {
            Schema::table('comptes', function (Blueprint $table) {
                $table->dropColumn('membre_moral_id');
            });
        }
    }
};
