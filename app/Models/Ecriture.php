<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ecriture extends Model
{
        use HasFactory;
            protected $fillable = [
            'date',
            'journal_id',
            'reference',
            'libelle',
            'operation_type_id'
        ];

            public function journal()
        {
            return $this->belongsTo(Journal::class);
        }

        public function lignes()
        {
            return $this->hasMany(LigneEcriture::class);
        }
}
