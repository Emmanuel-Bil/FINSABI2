<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Moral extends Model
{
    use HasFactory;

    protected $table = 'membres_moraux'; // table explicitement définie

    protected $fillable = [
        'raison_sociale',
        'forme_juridique',
        'rccm',
        'nif',
        'siege_social',
        'contact1',
        'contact2',
        'email',
        'date_creation',
    ];

    /**
     * Un membre moral peut avoir plusieurs personnes liées (ex: directeur, président…).
     */
    public function personnes()
    {
        return $this->morphMany(Personne::class, 'personne_lieeable'); // doit correspondre aux colonnes
    }

     /*public function comptes()
    {
        return $this->hasMany(Compte::class);
    }*/


    public function comptes()
    {
        return $this->hasOne(Compte::class, 'membre_moral_id');
    }

    public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

}
