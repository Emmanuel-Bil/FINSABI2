<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    use HasFactory;

    protected $fillable = [
    'membre_id',
    'type', 
    'solde',
    'compte_comptable_id',
    'tontine_id',
    'numero_compte',
    'editable',
    'zone_id',            
    'cycle_tontine_id', 
    'membre_moral_id',
];


        public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }

    public function miseActuelle()
    {
        return $this->tontine?->mises()->latest('created_at')->first();
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }
    public function depots()
    {
        return $this->hasMany(Depot::class);
    }

    public function souscription()
    {
        return $this->hasOne(Souscription::class);
    }

    public function membreMoral()
    {
        return $this->belongsTo(Moral::class, 'membre_moral_id');
    }




}
