<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupement extends Model
{
    use HasFactory;

    protected $table = 'groupements';

    protected $fillable = [
        'nom_groupement',
        'numero_enregistrement',
        'contact_groupement',
        'contact_groupement1',
        'contact_groupement2',
        'email_groupement',
        'adresse_geo_groupement',
    ];

    /**
     * Un groupement peut avoir plusieurs membres liés.
     */
    public function personnesLiees()
    {
        return $this->morphMany(Personne::class, 'personneable');
    }
}
