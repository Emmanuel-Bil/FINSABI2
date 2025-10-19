<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'souscription_id',	
        'commercial_id', 
        'date_cotisation',	
        'montant',	
        'commission',	
        'valide',	
        'note',	
        'position',
        'operation_type_id',
        'compte_id'
    ];
    
    public function souscription()
    {
        return $this->belongsTo(Souscription::class);
    }
    
    public function commercial()
    {
        return $this->belongsTo(User::class, 'commercial_id');
        // ou Commercial::class si tu as un modèle dédié
    }
    
    public function operationType()
    {
        return $this->belongsTo(OperationType::class);
    }
    
    public function validations()
    {
        return $this->hasMany(CotisationValidation::class);
    }

    public function compte()
    {
        return $this->belongsTo(Compte::class);
    }
}