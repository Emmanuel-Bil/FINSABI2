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
            // ✅ Ajouts
            $table->foreignId('membre_id')->nullable()->after('facture_id')->constrained('membres')->onDelete('set null');
            $table->string('reference')->nullable()->after('mode');
            $table->boolean('valide')->default(true)->after('reference');
            $table->text('note')->nullable()->after('valide');

            // 🛠 Optionnel : renommer `mode` en `mode_paiement`
            $table->renameColumn('mode', 'mode_paiement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            // ✅ Rollback
            $table->dropForeign(['membre_id']);
            $table->dropColumn(['membre_id', 'reference', 'valide', 'note']);

            // 🛠 Si renommé
            $table->renameColumn('mode_paiement', 'mode');
        });
    }
};
