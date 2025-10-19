<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
        use HasFactory;

        protected $table = 'membres';
       protected $fillable = [
        'nom', 'prenom', 'date_naissance', 'lieu_naissance',
        'contact1', 'contact2', 'email', 'photo',
        'type_piece', 'numero_piece', 'date_prod_piece', 'date_expi_piece',
        'parents', 'ayants_droit', 'quartier_id', 'compte_comptable_id',
        'profession', 'domicile_statut', 'duree_domicile', 'categorie_age',
        'sexe', 'civilite', 'situation_matrimoniale', 'nom_epoux_se',
        'heritier1', 'lien_parente1', 'heritier2', 'lien_parente2',
        'heritier3', 'lien_parente3', 'heritier4', 'lien_parente4',
        'heritier5', 'lien_parente5'
    ];

    public function getSexeLabelAttribute()
{
    return match($this->sexe) {
        'M' => 'Masculin',
        'F' => 'Féminin',
        default => 'Non renseigné',
    };
}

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


}
