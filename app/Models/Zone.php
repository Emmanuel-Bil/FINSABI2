<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Zone extends Model
{
    use HasFactory;
    protected $table = 'zones';
    protected $fillable = ['code_zone','nom', 'quartier_id'];

    public function quartier()
    {
        return $this->belongsTo(Quartier::class);
    }

    public function commerciaux()
    {
        return $this->belongsToMany(User::class, 'user_zone');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_zone');
    }

    public function alimentations()
    {
        return $this->hasMany(Alimentation::class);
    }

    public function comptesCommission()
    {
        return $this->hasMany(CompteCommission::class, 'zone_id');
    }

    
    public function cotisations()
    {
        return $this->hasManyThrough(Cotisation::class, Souscription::class, 'zone_id', 'souscription_id');
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }



    public function getSoldeZone()
    {
        // Exemple : total des alimentations - total des cotisations
        $totalAlimentation = $this->alimentations()->sum('montant');
        $totalCotisation = $this->cotisations()->sum('montant');

        return $totalAlimentation - $totalCotisation;
    }


}
