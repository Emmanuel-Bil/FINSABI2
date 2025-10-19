<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotisations', function (Blueprint $table) {
            if (Schema::hasColumn('cotisations', 'souscription_id') &&
                Schema::hasColumn('cotisations', 'date_cotisation')) {
                $table->unique(['souscription_id', 'date_cotisation'], 'cotisation_unique_per_day');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cotisations', function (Blueprint $table) {
            if (Schema::hasColumn('cotisations', 'souscription_id') &&
                Schema::hasColumn('cotisations', 'date_cotisation')) {
                $table->dropUnique('cotisation_unique_per_day');
            }
        });
    }
};
