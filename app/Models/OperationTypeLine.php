<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperationTypeLine extends Model
{
    protected $fillable = [
        'operation_type_id',
        'sens',                  // D ou C
        'compte_comptable_id',   // vers quel compte écrire
        'source_montant',        // montant, frais, interet, etc.
        'pourcentage',           // si applicable
        'formula',               // JSON ou texte pour logique personnalisée
        'position',              // ordre des lignes
    ];

    public function type()
    {
        return $this->belongsTo(OperationType::class, 'operation_type_id');
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }
}
