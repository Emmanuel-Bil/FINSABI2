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
    Schema::table('zones', function (Blueprint $table) {
        $table->string('code_zone')->after('id'); // ou 'libelle' selon ton champ existant
    });
}

public function down()
{
    Schema::table('zones', function (Blueprint $table) {
        $table->dropColumn('code_zone');
    });
}

};
