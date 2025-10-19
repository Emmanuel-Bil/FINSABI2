<?php

namespace App\Observers;

use App\Models\CycleTontine;
use App\Models\Souscription;
use App\Models\MiseCycle;

class CycleTontineObserver
{
    /**
     * Handle the CycleTontine "created" event.
     */
    public function created(CycleTontine $cycle)
    {
        $zoneId = $cycle->zone_id;

        $souscriptions = Souscription::with('compte')
            ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
            ->get();

        foreach ($souscriptions as $souscription) {
            // Vérifie si une mise existe déjà pour ce cycle + souscription
            $exists = MiseCycle::where('souscription_id', $souscription->id)
                ->where('cycle_id', $cycle->id)
                ->exists();

            if (!$exists) {
                MiseCycle::create([
                    'souscription_id' => $souscription->id,
                    'cycle_id'        => $cycle->id,
                    'mise'            => $souscription->mise_personnalisee,
                    'position'        => 0, // 🔥 Initialisation à 0 à la création
                    'total_cotise'    => 0, // 🔥 Toujours commencer à 0
                ]);
            }
        }
    }

    /**
     * Handle the CycleTontine "updated" event.
     */
    public function updated(CycleTontine $cycleTontine): void
    {
        //
    }

    /**
     * Handle the CycleTontine "deleted" event.
     */
    public function deleted(CycleTontine $cycleTontine): void
    {
        //
    }

    /**
     * Handle the CycleTontine "restored" event.
     */
    public function restored(CycleTontine $cycleTontine): void
    {
        //
    }

    /**
     * Handle the CycleTontine "force deleted" event.
     */
    public function forceDeleted(CycleTontine $cycleTontine): void
    {
        //
    }
}
