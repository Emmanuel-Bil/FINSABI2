<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Echeancier extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_id',
        'numero',
        'date_echeance',
        'capital',
        'interet',
        'montant_echeance',
        'montant_restant',
        'est_paye',
        'operation_type_id'
    ];

    // Relation avec crédit
    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }

    public function remboursements()
    {
        return $this->hasMany(Remboursement::class, 'numero_echeance', 'numero')
            ->whereColumn('credit_id', 'echeanciers.credit_id');
    }
}
