<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class CycleTontine extends Model
{
    use HasFactory;
    protected $table = 'cycles_tontine';
    protected $fillable = [
        'zone_id',
        'date_debut',
        'date_fin',
        'cloture',
        'cloture_automatique',
        'mois_cycle',
        'annee_cycle',
        'code_cycle',
    ];

    /**
     * Relation : un cycle appartient à une zone.
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Relation : un cycle peut avoir plusieurs tontines.
     */
    public function tontines()
    {
        return $this->hasMany(Tontine::class);
    }

    public function mises()
    {
        return $this->hasMany(Mise::class, 'cycle_id');
    }
    public function comptesCommission()
    {
        return $this->hasMany(CompteCommission::class, 'cycle_tontine_id');
    }

    
    public static function getOrCreateActiveCycle($zoneId)
    {
        $now = Carbon::now();

        // 1️⃣ Vérifier si un cycle actif existe déjà
        $cycle = self::where('zone_id', $zoneId)
            ->where('date_debut', '<=', $now)
            ->where('date_fin', '>=', $now)
            ->where('cloture', 0)
            ->first();

        if ($cycle) {
            return $cycle;
        }

        // 2️⃣ Aucun cycle trouvé → on en crée un automatiquement
        $startDate = $now->copy()->startOfMonth();
        $endDate   = $now->copy()->endOfMonth();

        return self::create([
            'zone_id'             => $zoneId,
            'date_debut'          => $startDate,
            'date_fin'            => $endDate,
            'mois_cycle'          => $now->format('Ym'),
            'annee_cycle'         => $now->year,
            'code_cycle'          => 'CYC' . $now->format('Ym') . 'Z' . $zoneId,
            'cloture'             => 0,
            'cloture_automatique' => 0,
        ]);
    }
}



