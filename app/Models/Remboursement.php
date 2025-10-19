<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remboursement extends Model
{
    use HasFactory;
   protected $fillable = [
        'credit_id','numero_echeance','date_paiement',
        'montant_principal','montant_interet','montant_total',
        'mode_paiement','reference_paiement','statut','operation_type_id'
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }
 

    public function echeancier()
    {
        return $this->belongsTo(Echeancier::class, 'numero_echeance', 'numero')
            ->whereColumn('credit_id', 'remboursements.credit_id');
    }



}
