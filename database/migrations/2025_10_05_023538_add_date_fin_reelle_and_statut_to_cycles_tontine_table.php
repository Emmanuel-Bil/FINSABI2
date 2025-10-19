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
            $table->dateTime('date_fin_reelle')->nullable()->after('date_fin');
            $table->string('statut', 50)->nullable()->after('date_fin_reelle');
        });
    }

    public function down(): void
    {
        Schema::table('cycles_tontine', function (Blueprint $table) {
            $table->dropColumn(['date_fin_reelle', 'statut']);
        });
    }
};
