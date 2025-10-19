<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionsTable extends Migration
{
    public function up()
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cotisation_id')->nullable();
            $table->unsignedBigInteger('souscription_id')->nullable();
            $table->unsignedBigInteger('compte_id')->nullable(); // compte client lié
            $table->unsignedBigInteger('zone_id')->nullable();
            $table->decimal('montant', 15, 2);
            $table->unsignedBigInteger('compte_comptable_id')->nullable(); // si tu as un plan comptable
            $table->dateTime('date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index('zone_id');
            $table->index('date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('commissions');
    }
}
