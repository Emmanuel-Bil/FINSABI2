<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    use HasFactory;

    protected $fillable = [
    'nom', 'prenom', 'date_naissance', 'lieu_naissance', 'contact1', 'contact2', 'email',
    'photo', 'type_piece', 'numero_piece', 'date_prod_piece', 'date_expi_piece',
    'parents', 'ayants_droit', 'quartier_id', 'compte_comptable_id',
    'profession', 'domicile_statut', 'duree_domicile', 'categorie_age',
    'sexe', 'civilite', 'situation_matrimoniale', 'nom_epoux_se','type_membre',
    'heritiers', // nouvelle colonne de type JSON

    // Champs spécifiques MORAL (entreprise)
        'nom_entreprise',
        'rccm',
        'annee_creation',
        'contact_entreprise',
        'email_entreprise',
        'adresse_geo',

        // Champs spécifiques GROUPEMENT
        'nom_groupement',
        'numero_enregistrement',
        'date_creation',
        'contact_groupement',
        'email_groupement',
        'adresse_geo_groupement',
    ];

        protected $casts = [
        'heritiers' => 'array',
    ];

    // (optionnel) constantes utiles
        public const TYPE_PHYSIQUE = 'physique';
        public const TYPE_MORAL = 'moral';
        public const TYPE_GROUPEMENT = 'groupement';

        // Relations éventuelles
        public function quartier()
        {
            return $this->belongsTo(Quartier::class);
        }

        public function compteComptable()
        {
            return $this->belongsTo(CompteComptable::class);
        }

            public function comptes()
        {
            return $this->hasMany(Compte::class);
        }

        public function factures()
        {
            return $this->hasMany(Facture::class);
        }

        public function souscriptions()
        {
            return $this->hasMany(Souscription::class);
        }

        public function personnesLiees()
        {
            return $this->hasMany(PersonneLiee::class);
        }

        public function membresGroupement()
        {
            return $this->hasMany(MembreGroupement::class);
        }

        public function credits()
        {
            return $this->hasMany(Credit::class);
        }
        public function compteCommission()
        {
            return $this->hasOne(CompteCommission::class, 'membre_id');
        }

}
