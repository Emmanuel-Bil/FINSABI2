<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousCategorieComptable extends Model
{
    use HasFactory;

    protected $table = 'sous_categories_comptables';

    protected $fillable = ['categorie_id', 'code', 'intitule'];

    public function categorie()
    {
        return $this->belongsTo(CategorieComptable::class, 'categorie_id');
    }

    public function comptesComptables()
    {
        return $this->hasMany(CompteComptable::class, 'sous_categorie_id');
    }

    public function comptes()
    {
        return $this->hasMany(CompteComptable::class, 'sous_categorie_id');
    }
}
