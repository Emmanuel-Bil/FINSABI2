<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Retrait extends Model
{
    protected $fillable = ['compte_id', 'montant', 'motif', 'date_retrait','operation_type_id'];

    public function compte()
    {
        return $this->belongsTo(Compte::class);
    }
}
