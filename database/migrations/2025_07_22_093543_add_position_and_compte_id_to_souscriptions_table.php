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
        Schema::table('souscriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('compte_id')->nullable()->after('mise_personnalisee');
            $table->unsignedInteger('position')->default(1)->after('compte_id');

            $table->foreign('compte_id')->references('id')->on('comptes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('souscriptions', function (Blueprint $table) {
            $table->dropForeign(['compte_id']);
            $table->dropColumn(['compte_id', 'position']);
        });
    }
};
