<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneFacture extends Model
{
    use HasFactory;

    protected $fillable = [
        'facture_id',
        'description',
        'montant',
        'compte_comptable_id',
        'operation_type_id',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function operationType()
    {
        return $this->belongsTo(OperationType::class);
    }
}
