<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteComptable extends Model
{
    use HasFactory;

    protected $table = 'comptes_comptables';

    protected $fillable = ['numero', 'libelle', 'sous_categorie_id'];

    public function sousCategorieComptable()
    {
        return $this->belongsTo(SousCategorieComptable::class, 'sous_categorie_id');
    }

    public function agences()
    {
        return $this->hasMany(Agence::class);
    }

    public function membres()
    {
        return $this->hasMany(Membre::class);
    }

    public function fraisOuvertures()
    {
        return $this->hasMany(FraisOuverture::class);
    }
    public function produits()
    {
        return $this->hasMany(Produit::class);
    }


}
