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
    // 1️⃣ Vérifier que la souscription a un compte et un cycle lié
    if (!$this->compte) {
        \Log::debug("❌ Pas de compte lié à la souscription {$this->id}");
        return 0;
    }

    $cycleActif = \App\Models\CycleTontine::find($this->compte->cycle_tontine_id);

    if (!$cycleActif) {
        \Log::debug("❌ Aucun cycle rattaché au compte pour la souscription {$this->id}");
        return 0;
    }

    // 2️⃣ Déterminer la mise applicable
    $mise = floatval($this->mise_cycle ?? $this->mise_personnalisee);
    if ($mise <= 0) {
        \Log::debug("❌ Mise invalide pour souscription {$this->id}");
        return 0;
    }

    // 3️⃣ Total cotisé UNIQUEMENT dans ce cycle
    $totalCotise = $this->cotisations()
        ->whereBetween(\DB::raw('DATE(date_cotisation)'), [
            \Carbon\Carbon::parse($cycleActif->date_debut)->startOfDay(),
            \Carbon\Carbon::parse($cycleActif->date_fin)->endOfDay()
        ])
        ->sum('montant');

    \Log::debug("📊 Calcul position | souscription={$this->id} | cycle={$cycleActif->id} | mise={$mise} | totalCotise={$totalCotise}");

    // 4️⃣ Retourner la position (ex: total / mise)
    return max(0, floor($totalCotise / $mise));
}



    public function getMiseActuelle()
    {
            return \App\Models\MiseCycle::where('souscription_id', $this->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->latest('created_at')
                ->value('mise') ?? $this->mise_personnalisee;
    }

private function verifierEtMettreAJourCycle($souscription)
{
    if (!$souscription || !$souscription->compte) {
        Log::warning("⚠️ Souscription ou compte manquant lors de la vérification du cycle.");
        return;
    }

    $zoneId = $souscription->compte->zone_id ?? null;
    if (!$zoneId) {
        Log::warning("⚠️ Zone introuvable pour la souscription {$souscription->id}");
        return;
    }

    // 🔹 Vérifier le cycle actif de la zone
    $cycleActif = CycleTontine::where('zone_id', $zoneId)
        ->where('statut', 'actif')
        ->latest()
        ->first();

    if (!$cycleActif) {
        Log::info("🚫 Aucun cycle actif trouvé pour la zone {$zoneId}");
        return;
    }

    // 🔹 Vérifier si la souscription est déjà dans ce cycle
    if ($souscription->compte->cycle_tontine_id !== $cycleActif->id) {
        $ancienCycle = $souscription->compte->cycle_tontine_id;

        // 🔄 Synchroniser la souscription avec le nouveau cycle actif
        $souscription->update([
            'position' => 0,
            'statut' => 'active',
        ]);

        $souscription->compte->update([
            'cycle_tontine_id' => $cycleActif->id,
        ]);

        Log::info("🔄 Synchronisation automatique du cycle : souscription {$souscription->id} (ancien={$ancienCycle}) → nouveau={$cycleActif->id}");
    }
}





}
