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
                $table->unsignedInteger('position')->default(0)->change();
            });
        }

        public function down()
        {
            Schema::table('souscriptions', function (Blueprint $table) {
                $table->unsignedInteger('position')->default(1)->change();
            });
        }

};
