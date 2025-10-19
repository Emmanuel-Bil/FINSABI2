<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembreGroupement extends Model
{
    use HasFactory;

    protected $table = 'membres_groupement';

    protected $fillable = [
        'membre_id', 'nom', 'prenom', 'date_naissance', 'contact',
        'photo', 'type_piece', 'numero_piece', 'date_emission', 'date_expiration'
    ];

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }
}
