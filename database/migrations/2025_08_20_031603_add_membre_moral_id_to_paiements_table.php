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
        Schema::table('paiements', function (Blueprint $table) {
            $table->unsignedBigInteger('membre_moral_id')->nullable()->after('membre_id');

            $table->foreign('membre_moral_id')
                  ->references('id')->on('membres_moraux')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropForeign(['membre_moral_id']);
            $table->dropColumn('membre_moral_id');
        });
    }
};
