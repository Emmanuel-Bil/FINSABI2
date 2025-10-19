<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
  
    use HasFactory;

    protected $fillable = [
        'membre_id','membre_moral_id','type_credit','numero_dossier','type_interet',
        'montant_demande','taux_interet','duree','periodicite',
        'nombre_echeances','montant_echeance',
        'montant_interet','montant_total',
        'date_deblocage','date_premiere_echeance','date_derniere_echeance',
        'objet_credit','frais_dossier','epargne_nantie','statut','compte_id','montant_penalites','operation_type_id'
    ];

    protected $casts = [
    'date_deblocage' => 'date',
    'date_premiere_echeance' => 'date',
    'date_derniere_echeance' => 'date',
];

    public function membre() 
    { 
        return $this->belongsTo(Membre::class);       
    }
    public function membreMoral()  
    { 
        return $this->belongsTo(Moral::class);
    }

    // Accesseur pratique : $credit->emprunteur renvoie soit le Membre soit le MembreMoral
    public function getEmprunteurAttribute()
    {
        return $this->membre ?? $this->membreMoral;
    }

    public function assurances()
    {
        return $this->hasMany(Assurance::class);
    }

    public function garanties()
    {
        return $this->hasMany(Garantie::class);
    }

    
    public function cautions()
    {
        return $this->hasMany(Caution::class);
    }

    public function compte()
    {
        return $this->belongsTo(Compte::class, 'compte_id');
    }

    public function historiques()
    {
        return $this->hasMany(CreditHistorique::class);
    }

    public function echeanciers()
    {
        return $this->hasMany(Echeancier::class)
                    ->orderBy('numero', 'asc')
                    ->distinct('numero');
    }

    public function remboursements()
    {
        return $this->hasMany(Remboursement::class);
    }

}
