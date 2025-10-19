<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use App\Models\Alimentation;
use App\Models\Cotisation;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\MiseCycle;


class ZoneController extends Controller
{
    /**
     * 🔹 Retourne le solde actuel d’une zone donnée
     */
    public function solde($id)
    {
        $zone = Zone::findOrFail($id);

        // Calcul du solde : total des alimentations - total des cotisations
        $totalAlimentation = Alimentation::where('zone_id', $zone->id)->sum('montant');

        $totalCotisation = Cotisation::whereHas('souscription', function ($q) use ($zone) {
            $q->where('zone_id', $zone->id);
        })->sum('montant');

        $solde = $totalAlimentation - $totalCotisation;

        return response()->json([
            'zone_id' => $zone->id,
            'zone_nom' => $zone->nom,
            'solde' => round($solde, 2),
        ]);
    }

    /**
     * 🔹 (Optionnel) Liste toutes les zones avec leur solde
     */
    public function index()
    {
        $zones = Zone::all()->map(function ($zone) {
            $totalAlimentation = Alimentation::where('zone_id', $zone->id)->sum('montant');
            $totalCotisation = Cotisation::whereHas('souscription', function ($q) use ($zone) {
                $q->where('zone_id', $zone->id);
            })->sum('montant');

            $zone->solde = $totalAlimentation - $totalCotisation;
            return $zone;
        });

        return response()->json($zones);
    }

   

    public function ouvrirCycle(Request $request, $id)
{
    $zone = Zone::findOrFail($id);

    // ✅ Vérifier s'il existe déjà un cycle actif
    $cycleActif = CycleTontine::where('zone_id', $zone->id)
        ->whereNull('date_fin_effective')
        ->latest()
        ->first();

    if ($cycleActif) {
        return response()->json([
            'success' => false,
            'message' => 'Un cycle est déjà en cours pour cette zone.'
        ], 400);
    }

    // ✅ Créer le nouveau cycle
    $cycle = CycleTontine::create([
        'zone_id' => $zone->id,
        'date_debut' => now(),
        'date_fin' => now()->addDays(31),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Nouveau cycle ouvert avec succès.',
        'cycle' => $cycle,
    ]);
}


}
