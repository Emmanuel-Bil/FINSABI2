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
            $table->decimal('mise_cycle', 10, 2)->nullable()->after('mise_personnalisee');
        });
    }

    public function down()
    {
        Schema::table('souscriptions', function (Blueprint $table) {
            $table->dropColumn('mise_cycle');
        });
    }
};
