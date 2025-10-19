<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'cotisation_id',
        'souscription_id',
        'compte_id',
        'zone_id',
        'user_id',
        'montant',
        'compte_comptable_id',
        'date',
        'created_by',
        'note',
    ];
    // 🔗 Relations

    

        public function cotisation()
    {
        return $this->belongsTo(Cotisation::class);
    }

    public function souscription()
    {
        return $this->belongsTo(Souscription::class);
    }

    public function compte()
    {
        return $this->belongsTo(Compte::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function commercial()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 📊 Scopes utiles
    public function scopeParZone($query, $zoneId)
    {
        return $query->where('zone_id', $zoneId);
    }

    public function scopeEntreDates($query, $debut, $fin)
    {
        return $query->whereBetween('date_commission', [$debut, $fin]);
    }

    public function scopeTotalParZone($query, $zoneId, $debut = null, $fin = null)
    {
        $q = $query->where('zone_id', $zoneId);
        if ($debut && $fin) {
            $q->whereBetween('date_commission', [$debut, $fin]);
        }
        return $q->sum('montant');
    }

    public function scopeTotalGlobal($query, $debut = null, $fin = null)
    {
        if ($debut && $fin) {
            $query->whereBetween('date_commission', [$debut, $fin]);
        }
        return $query->sum('montant');
    }
}
