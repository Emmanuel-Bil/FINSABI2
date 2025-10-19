<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClasseComptable extends Model
{
    use HasFactory;

    protected $table = 'classes_comptables'; // 👈 Corrige le nom ici
    protected $fillable = ['code', 'intitule'];

    public function categories()
    {
        return $this->hasMany(CategorieComptable::class, 'classe_id');
    }
}


