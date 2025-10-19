<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prix', 'type', 'stock', 'compte_comptable_id'];

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }
}
