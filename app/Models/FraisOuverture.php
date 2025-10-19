<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FraisOuverture extends Model
{
    protected $table = 'frais_ouverture';

    protected $fillable = [
    'libelle',
    'montant',
    'type', // epargne, courant, dat, tontine
    'actif',
    'compte_comptable_id',
    'operation_type_id'
];

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }
}
