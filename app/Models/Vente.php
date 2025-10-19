<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'produit_id', 'commercial_id', 'client_id', 'quantite', 'total', 'date_vente','operation_type_id'
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    public function commercial()
    {
        return $this->belongsTo(User::class, 'commercial_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
