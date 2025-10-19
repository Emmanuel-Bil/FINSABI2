<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditHistorique extends Model
{
    use HasFactory;
    protected $fillable = ['credit_id','montant','type'];
    
    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }

}
