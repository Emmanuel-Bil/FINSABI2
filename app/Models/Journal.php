<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
        use HasFactory;
        protected $table = 'journaux';
            protected $fillable = [
            'code',
            'intitule',
        ];

            public function ecritures()
                {
                    return $this->hasMany(Ecriture::class);
                }
}
