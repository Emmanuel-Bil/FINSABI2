<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorieComptable extends Model
{
    use HasFactory;

    protected $table = 'categories_comptables';

    protected $fillable = ['code', 'intitule', 'classe_id'];

    public function classe()
    {
        return $this->belongsTo(ClasseComptable::class, 'classe_id');
    }

    public function sousCategories()
    {
        return $this->hasMany(SousCategorieComptable::class, 'categorie_id');
    }

    // Nouvelle relation pour accéder directement aux comptes
    public function comptes()
    {
        return $this->hasManyThrough(
            CompteComptable::class,           // Le modèle final
            SousCategorieComptable::class,    // Le modèle intermédiaire
            'categorie_id',                   // Clé étrangère sur le modèle intermédiaire
            'sous_categorie_id',              // Clé étrangère sur le modèle final
            'id',                             // Clé locale sur CategorieComptable
            'id'                              // Clé locale sur SousCategorieComptable
        );
    }
}
