<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'facture_id',
        'membre_id',
        'date_paiement',
        'montant',
        'mode_paiement',
        'reference',
        'valide',
        'note',
        'compte_comptable_id',
        'membre_moral_id',
        'operation_type_id'
        
    ];

    // Relations

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function membreMoral()
    {
        return $this->belongsTo(Moral::class);
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }
}
