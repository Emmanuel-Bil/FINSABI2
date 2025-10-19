<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caution extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_id',
        'nom',
        'prenom',
        'numero_piece',
        'compte_epargne',
        'montant_nantie',
        'adresse',
        'contact',
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }
}
