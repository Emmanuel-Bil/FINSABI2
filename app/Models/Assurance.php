<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Assurance extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_id', 'type', 'montant', 'date_debut', 'date_fin','operation_type_id'
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }
}
