<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personne extends Model
{
    use HasFactory;
    protected $table = 'personnes_liees';
    protected $fillable = [
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'photo',
        'contact1',
        'contact2',
        'type_piece',
        'numero_piece',
        'date_emission',
        'date_expiration',
        'fonction',
        'personnable_id',     // liaison morphique ID
        'personnable_type',   // liaison morphique Type
    ];

    /**
     * Relation morphique : une personne peut appartenir à Moral ou Groupement.
     */
    public function personnable()
    {
        // préciser le nom exact de la colonne si différent
        return $this->morphTo('personne_lieeable'); 
    }
}
