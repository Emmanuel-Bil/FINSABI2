<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreGeneral extends Model
{
    use HasFactory;
    protected $table = 'parametres_generaux';
    protected $fillable = [
        'nom_societe', 'slogan', 'adresse', 'email', 'telephone', 'logo', 'devise'
    ];
}

