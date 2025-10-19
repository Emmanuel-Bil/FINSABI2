<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMode extends Model
{
    protected $fillable = [
        'code',         // ex: cash, mobile_money, banque
        'libelle',      // ex: Espèces, Mobile Money, Banque
        'compte_comptable_id', // vers la caisse ou banque liée
        'actif',
        'operation_type_id'
    ];

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }
}
