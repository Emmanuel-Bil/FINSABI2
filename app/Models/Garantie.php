<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garantie extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_id',
        'type',
        'description',
        'montant',
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }
}
