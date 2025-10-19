<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationType extends Model
{
    protected $fillable = [
        'code',         // ex: depot_epargne, retrait_tontine...
        'libelle',      // ex: Dépôt Épargne
        'journal',      // ex: caisse, banque
        'prefix_ref',   // ex: DEPOT, RETRAIT
        'actif',        // bool
    ];

    public function lignes()
    {
        return $this->hasMany(OperationTypeLine::class);
    }
}
