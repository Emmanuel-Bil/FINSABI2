<?php

/*namespace App\Models;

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
        'date_fin_reelle',
    ];

    /**
     * 🔥 Cast auto des dates en Carbon
     */
    /*protected $casts = [
        'date_debut' => 'datetime',
        'date_fin'   => 'datetime',
        'date_fin_reelle',
    ];

    /**
     * 🧠 Boot method pour remplir automatiquement les champs manquants
     */
    /*protected static function booted()
    {
        static::creating(function ($cycle) {
            $now = Carbon::now();

            // 🔹 Si non défini, on met les valeurs par défaut cohérentes
            if (empty($cycle->mois_cycle)) {
                $cycle->mois_cycle = (int) $now->format('Ym'); // ex : 202510
            }

            if (empty($cycle->annee_cycle)) {
                $cycle->annee_cycle = $now->year;
            }

            if (empty($cycle->code_cycle)) {
                $zoneId = $cycle->zone_id ?? 0;
                $cycle->code_cycle = 'CYC' . $now->format('Ym') . 'Z' . $zoneId;
            }

            if (!isset($cycle->cloture)) {
                $cycle->cloture = 0;
            }

            if (!isset($cycle->cloture_automatique)) {
                $cycle->cloture_automatique = 0;
            }

            if (empty($cycle->statut)) {
                $cycle->statut = 'actif';
            }
        });
    }


    /**
     * Relation : un cycle appartient à une zone.
     */
    /*public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Relation : un cycle peut avoir plusieurs tontines.
     */
    /*public function tontines()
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
*/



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
        'souscription_id',
        'date_debut',
        'date_fin',
        'date_fin_reelle',
        'cloture',
        'cloture_automatique',
        'mois_cycle',
        'annee_cycle',
        'code_cycle',
        'numero_cycle',
        'statut',
    ];

    /**
     * 🔥 Cast auto des dates en Carbon
     */
    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin'   => 'datetime',
        'date_fin_reelle' => 'datetime',
    ];

    /**
     * 🧠 Boot method pour remplir automatiquement les champs manquants
     */
    protected static function booted()
    {
        static::creating(function ($cycle) {
            $now = Carbon::now();

            // 🔹 Génération automatique du numéro de cycle par zone
            if (empty($cycle->numero_cycle) && !empty($cycle->zone_id)) {
                $dernierCycle = self::where('zone_id', $cycle->zone_id)
                    ->orderByDesc('numero_cycle')
                    ->first();

                $cycle->numero_cycle = $dernierCycle ? $dernierCycle->numero_cycle + 1 : 1;
            }

            // 🔹 Détermination du mois et de l'année du cycle
            if (empty($cycle->mois_cycle)) {
                $cycle->mois_cycle = (int) $now->format('Ym');
            }

            if (empty($cycle->annee_cycle)) {
                $cycle->annee_cycle = $now->year;
            }

            // 🔹 Génération du code unique du cycle
            if (empty($cycle->code_cycle)) {
                $zoneId = $cycle->zone_id ?? 0;
                $numero = str_pad($cycle->numero_cycle ?? 1, 2, '0', STR_PAD_LEFT);
                $cycle->code_cycle = "CYC{$now->format('Ym')}Z{$zoneId}-{$numero}";
            }

            // 🔹 Valeurs par défaut
            $cycle->cloture = $cycle->cloture ?? 0;
            $cycle->cloture_automatique = $cycle->cloture_automatique ?? 0;
            $cycle->statut = $cycle->statut ?? 'actif';
        });
    }

    /**
     * 🔗 Relations
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function souscription()
    {
        return $this->belongsTo(Souscription::class, 'souscription_id');
    }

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

    /**
     * 🔄 Obtenir ou créer le cycle actif d'une zone
     */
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
            'cloture'             => 0,
            'cloture_automatique' => 0,
        ]);
    }
}
