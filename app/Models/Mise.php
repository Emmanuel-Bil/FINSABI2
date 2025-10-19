<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mise extends Model
    {
        protected $fillable = [
        'souscription_id',
        'cycle_id',
        'montant',
        'operation_type_id'
    ];
        public function souscription()
        {
            return $this->belongsTo(Souscription::class);
        }

        public function cycle()
        {
            return $this->belongsTo(CycleTontine::class, 'cycle_id'); // si ton modèle s’appelle CycleTontine
        }

}
