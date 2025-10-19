<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'mise',
        'zone_id',
        'membre_id',
        'cycle_tontine_id',
        'compte_comptable_id',
        'operation_type_id'
    ];
    
    /**
     * Relation : cette tontine appartient à un membre.
     */
    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    /**
     * Relation : cette tontine appartient à une zone.
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Relation : cette tontine appartient à un cycle de tontine.
     */
    public function cycle()
    {
        return $this->belongsTo(CycleTontine::class, 'cycle_tontine_id');
    }

    /**
     * Relation : cette tontine est liée à un compte comptable.
     */
    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }

    public function mises()
    {
        return $this->hasMany(Mise::class);
    }

    public function comptes()
    {
        return $this->hasMany(Compte::class);
    }
}

/*//////////////////////////////////

protected $fillable = [
        'nom',
        'mise',
        'zone_id',
        'membre_id',
        'cycle_tontine_id',
        'compte_comptable_id',
    ];

    // 🔁 Relations

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function cycle()
    {
        return $this->belongsTo(CycleTontine::class, 'cycle_tontine_id');
    }

    public function compteComptable()
    {
        return $this->belongsTo(CompteComptable::class);
    }

    public function comptes()
    {
        return $this->hasMany(Compte::class);
    }

    public function souscriptions()
    {
        return $this->hasMany(Souscription::class);
    }*/






