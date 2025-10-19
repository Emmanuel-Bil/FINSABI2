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
        Schema::table('cycles_tontine', function (Blueprint $table) {
            $table->boolean('cloture_automatique')->default(false)->after('cloture');
            $table->integer('mois_cycle')->after('date_fin');
            $table->integer('annee_cycle')->after('mois_cycle');
            $table->string('code_cycle')->nullable()->after('annee_cycle');
        });
    }

    public function down()
    {
        Schema::table('cycles_tontine', function (Blueprint $table) {
            $table->dropColumn([
                'cloture_automatique',
                'mois_cycle',
                'annee_cycle',
                'code_cycle',
            ]);
        });
    }
};
