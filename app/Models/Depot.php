<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depot extends Model
{
    use HasFactory;
    protected $fillable = [
        'compte_id',
        'montant',
        'date_depot',
        'motif',
        'operation_type_id'
    ];

    public function compte()
    {
        return $this->belongsTo(Compte::class);
    }

}
