<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionCommission extends Model
{
    protected $table = 'transactions_commission';

    protected $fillable = [
        'compte_commission_id',
        'cotisation_id',
        'montant',
        'type',
        'description',
    ];

    /********************************
     * RELATIONS
     ********************************/

    /**
     * Chaque transaction appartient à un compte commission
     */
    public function compteCommission()
    {
        return $this->belongsTo(CompteCommission::class, 'compte_commission_id');
    }

    /**
     * Une transaction peut être liée à une cotisation
     */
    public function cotisation()
    {
        return $this->belongsTo(Cotisation::class, 'cotisation_id');
    }
}
