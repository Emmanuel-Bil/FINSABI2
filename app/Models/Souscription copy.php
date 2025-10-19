<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CycleTontine;
use App\Models\MiseCycle;
use App\Models\Cotisation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Souscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'membre_id',
        'tontine_id',
        'date_souscription',
        'statut',
        'mise_personnalisee',
        'position',        // <--- à ajouter
        'compte_id',       // <--- à ajouter
        'mise_cycle',
        'operation_type_id',
        'cycle_tontine_id'
    ];

    
    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }

    public function mises()
    {
        return $this->hasMany(Mise::class);
    }

    public function cycles()
    {
        return $this->hasManyThrough(CycleTontine::class, Mise::class, 'souscription_id', 'id', 'id', 'cycle_id');
    }

    public function cotisations()
    {
        return $this->hasMany(\App\Models\Cotisation::class, 'souscription_id');
    }

    public function compte()
    {
        return $this->belongsTo(\App\Models\Compte::class);
    }

    public function misesCycle()
    {
        return $this->hasMany(\App\Models\MiseCycle::class);
    }

    public function misePourCycle($cycleId)
    {
        return $this->misesCycle()->where('cycle_id', $cycleId)->first()?->mise;
    }



public function getPositionActuelle()
{
    // 1. Vérifier que la souscription a un compte lié à une zone
    if (!$this->compte || !$this->compte->zone_id) {
        \Log::debug("❌ Pas de compte ou zone pour souscription {$this->id}");
        return 0;
    }

    // 2. Chercher le cycle actif pour la zone
    $cycleActif = \App\Models\CycleTontine::where('zone_id', $this->compte->zone_id)
        ->whereDate('date_debut', '<=', now())
        ->whereDate('date_fin', '>=', now())
        ->first();

    if (!$cycleActif) {
        \Log::debug("❌ Aucun cycle actif trouvé pour la zone " . $this->compte->zone_id);
        return 0;
    }

    // 3. Déterminer la mise (cycle ou personnalisée)
    $mise = floatval($this->mise_cycle ?? $this->mise_personnalisee);
    if ($mise <= 0) {
        \Log::debug("❌ Mise invalide pour souscription {$this->id}");
        return 0;
    }

    // 4. Calcul du total cotisé dans le cycle actif
    $totalCotise = $this->cotisations()
        ->whereBetween(\DB::raw('DATE(date_cotisation)'), [
            Carbon::parse($cycleActif->date_debut)->startOfDay(),
            Carbon::parse($cycleActif->date_fin)->endOfDay()
        ])
        ->sum('montant');

    \Log::debug("📊 Calcul position | souscription={$this->id} | cycle={$cycleActif->id} | mise={$mise} | totalCotise={$totalCotise}");

    // 5. Vérifier si le cycle est terminé
    $cycle = \App\Models\CycleTontine::find($this->compte->cycle_tontine_id);
    if ($cycle && now()->greaterThan(Carbon::parse($cycle->date_fin)->endOfDay())) {
        $this->statut = 'cycle_termine';
    }

    // 6. Retourner la position (limitée à 31 max)
    return min(31, floor($totalCotise / $mise));
}



    public function getMiseActuelle()
    {
            return \App\Models\MiseCycle::where('souscription_id', $this->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->latest('created_at')
                ->value('mise') ?? $this->mise_personnalisee;
    }




}
