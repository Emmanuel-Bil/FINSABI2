<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\LigneFacture;


class Facture extends Model
{
    protected $fillable = [
        'membre_id',
        'compte_id',
        'montant_total',
        'est_regle',
        'membre_moral_id',
        'operation_type_id'
    ];

        public function membre()
        {
            return $this->belongsTo(Membre::class);
        }

        public function membreMoral()
        {
            return $this->belongsTo(Moral::class, 'membre_moral_id');
        }

        public function compte()
        {
            return $this->belongsTo(Compte::class);
        }

        public function ligneFactures()
        {
            return $this->hasMany(LigneFacture::class);
        }

        public function paiements()
        {
            return $this->hasMany(Paiement::class);
        }


}
