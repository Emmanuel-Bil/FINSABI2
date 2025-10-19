<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agence extends Model
{
    use HasFactory;
    protected $table = 'agences';

    protected $fillable = ['nom', 'adresse', 'compte_comptable_id'];

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }
}


