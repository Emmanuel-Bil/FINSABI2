<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneEcriture extends Model
{
        use HasFactory;

        protected $table = 'lignes_ecritures';
            protected $fillable = [
            'ecriture_id',
            'compte_comptable_id',
            'debit',
            'credit',
            'operation_type_id'
        ];

            public function ecriture()
        {
            return $this->belongsTo(Ecriture::class);
        }

        public function compte()
        {
            return $this->belongsTo(CompteComptable::class, 'compte_comptable_id');
        }
}
