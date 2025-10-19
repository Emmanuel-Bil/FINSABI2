<?php

/*namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zone;
use App\Models\CycleTontine;
use Illuminate\Support\Facades\DB;
use App\Models\Souscription;
use Illuminate\Support\Facades\Log;


class CycleTontineController extends Controller
{
    

public function ouvrirCycle(Request $request, $zoneId)
    {
        try {
            $zone = Zone::findOrFail($zoneId);

            // 🔹 Récupérer la souscription la plus récente liée à un compte de cette zone
            $souscription = Souscription::whereHas('compte', function ($q) use ($zoneId) {
                    $q->where('zone_id', $zoneId);
                })
                ->with('compte')
                ->latest()
                ->first();

            if (!$souscription) {
                return response()->json([
                    'success' => false,
                    'message' => "❌ Aucune souscription trouvée pour cette zone.",
                ]);
            }

            // 🔹 Créer ou récupérer le cycle actif
            $nouveauCycle = $this->creerNouveauCycle($zoneId, $souscription, $request);

            // 🔹 Rattacher la souscription et son compte
            if ($souscription->compte) {
                $souscription->compte->update([
                    'cycle_tontine_id' => $nouveauCycle->id,
                ]);
            }

            $souscription->update([
                'cycle_tontine_id' => $nouveauCycle->id,
                'position' => 0,
                'statut' => 'active',
            ]);

            // 🔹 Vérification après mise à jour
            $souscription->refresh();

            Log::info("✅ Nouveau cycle ouvert avec rattachement réussi", [
                'zone_id' => $zone->id,
                'zone_nom' => $zone->nom,
                'cycle_id' => $nouveauCycle->id,
                'souscription_id' => $souscription->id,
                'cycle_tontine_id' => $souscription->cycle_tontine_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => "✅ Nouveau cycle ouvert avec succès pour la zone {$zone->nom}",
                'cycle_id' => $nouveauCycle->id,
                'numero_cycle' => $nouveauCycle->code_cycle ?? '',
                'date_debut' => $nouveauCycle->date_debut->format('d/m/Y'),
                'date_fin' => $nouveauCycle->date_fin->format('d/m/Y'),
            ]);
        } catch (\Exception $e) {
            Log::error("❌ Erreur ouverture cycle : " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => "❌ Erreur : " . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 🆕 Créer un nouveau cycle ou récupérer celui du mois courant
     *
    private function creerNouveauCycle($zoneId, $souscription, Request $request)
    {
        $today = now();

        // 1️⃣ Clôturer les anciens cycles de la zone
        CycleTontine::where('zone_id', $zoneId)
            ->where('date_fin', '<', $today->startOfDay())
            ->where('cloture', 0)
            ->update(['cloture' => 1]);

        // 2️⃣ Définir les dates du cycle courant
        $dateDebut = $today->copy()->startOfMonth();
        $dateFin   = $today->copy()->endOfMonth();

        // 3️⃣ Vérifier l'existence d'un cycle actif pour ce mois
        $moisCycle = (int) $today->format('Ym'); // ex : 202510

        $cycle = CycleTontine::where('zone_id', $zoneId)
            ->where('mois_cycle', $moisCycle)
            ->first();

        if (!$cycle) {
            $cycle = CycleTontine::create([
                'zone_id'             => $zoneId,
                'date_debut'          => $dateDebut,
                'date_fin'            => $dateFin,
                'cloture'             => 0,
                'cloture_automatique' => 0,
                'statut'              => 'actif',
                'mois_cycle'          => $moisCycle,
                'annee_cycle'         => (int) $today->year,
                'code_cycle'          => 'CYC' . $today->format('Ym') . 'Z' . str_pad($zoneId, 2, '0', STR_PAD_LEFT),
            ]);

            Log::info("🆕 Nouveau cycle créé : {$cycle->code_cycle}");
        } else {
            Log::info("♻️ Cycle déjà existant : {$cycle->code_cycle}");
        }

        // 4️⃣ Réactiver les souscriptions de la zone en attente de cycle
        $souscriptions = Souscription::where('statut', 'attente_cycle')
            ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
            ->get();

        foreach ($souscriptions as $sous) {
            $sous->update([
                'position' => 0,
                'statut' => 'active',
                'cycle_tontine_id' => $cycle->id,
            ]);

            if ($sous->compte) {
                $sous->compte->update([
                    'cycle_tontine_id' => $cycle->id,
                ]);
            }

            Log::info("🔁 Souscription [{$sous->id}] rattachée au cycle [{$cycle->id}]");
        }

        // 5️⃣ Mise à jour optionnelle si nouvelle mise fournie
        if ($request->input('changer_mise') === 'oui' && $request->filled('nouvelle_mise')) {
            $souscription->update([
                'mise_cycle' => floatval($request->input('nouvelle_mise')),
            ]);
        }

        return $cycle;
    }


}*/



namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zone;
use App\Models\CycleTontine;
use App\Models\Souscription;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\MiseCycle; 

class CycleTontineController extends Controller
{
    /**
     * 📅 Ouvrir un nouveau cycle de tontine pour une zone donnée
     */
    private function creerNouveauCycle($zoneId, $souscription, Request $request)
{
    $today = now();

    // 1️⃣ Clôturer automatiquement les anciens cycles non clôturés
    CycleTontine::where('zone_id', $zoneId)
        ->where('date_fin', '<', $today->startOfDay())
        ->where('cloture', 0)
        ->update(['cloture' => 1]);

    // 2️⃣ Définir les dates du nouveau cycle (mois courant)
    $dateDebut = $today->copy()->startOfMonth();
    $dateFin   = $today->copy()->endOfMonth();

    // 3️⃣ Vérifier si un cycle actif existe déjà pour ce mois et cette zone
    $nouveauCycle = CycleTontine::where('zone_id', $zoneId)
        ->where('mois_cycle', (int) $today->format('Ym'))
        ->first();

    // 4️⃣ Créer le cycle s’il n’existe pas
    if (!$nouveauCycle) {
        $nouveauCycle = CycleTontine::create([
            'zone_id'             => $zoneId,
            'date_debut'          => $dateDebut,
            'date_fin'            => $dateFin,
            'cloture'             => 0,
            'cloture_automatique' => 0,
            'statut'              => 'actif',
            'mois_cycle'          => (int) $today->format('Ym'), // ex: 202510
            'annee_cycle'         => (int) $today->year,
            'code_cycle'          => 'CYC' . $today->format('Ym') . 'Z' . $zoneId,
        ]);

        Log::info("🆕 Nouveau cycle créé : {$nouveauCycle->code_cycle}");
    } else {
        Log::info("♻️ Cycle déjà existant : {$nouveauCycle->code_cycle}");
    }

    // 5️⃣ Réactiver les souscriptions "en attente" de la zone et les rattacher au nouveau cycle
    $souscriptions = Souscription::where('statut', 'attente_cycle')
        ->whereHas('compte', function ($q) use ($zoneId) {
            $q->where('zone_id', $zoneId);
        })
        ->get();

    foreach ($souscriptions as $sous) {
        $sous->update([
            'statut'   => 'active',
            'position' => 0,
            'cycle_id' => $nouveauCycle->id, // 🔗 rattachement explicite au nouveau cycle
        ]);

        if ($sous->compte) {
            $sous->compte->update([
                'cycle_tontine_id' => $nouveauCycle->id,
            ]);
        }

        Log::info("🔁 Souscription [{$sous->id}] rattachée au nouveau cycle [{$nouveauCycle->id}]");
    }

    // 6️⃣ Réattacher la souscription actuelle au nouveau cycle (si pas encore faite)
    if ($souscription && $souscription->compte) {
        $souscription->update([
            'cycle_id' => $nouveauCycle->id, // 🔗 très important
            'position' => 0, // 🔄 réinitialisation pour reprise des cotisations
            'statut'   => 'active',
        ]);

        $souscription->compte->update([
            'cycle_tontine_id' => $nouveauCycle->id,
        ]);

        // 🔁 Si l'utilisateur choisit de changer la mise
        if ($request->input('changer_mise') === 'oui' && $request->filled('nouvelle_mise')) {
            $souscription->update([
                'mise_cycle' => floatval($request->input('nouvelle_mise')),
            ]);
        }

        Log::info("✅ Souscription [{$souscription->id}] activée et réinitialisée pour le cycle [{$nouveauCycle->id}]");
    }

    return $nouveauCycle;
}

    public function ouvrirCycle(Request $request, $zoneId)
    {
        try {
            DB::beginTransaction();

            // 🔹 Vérification de la zone
            $zone = Zone::findOrFail($zoneId);

            // 🔹 Clôturer les cycles actifs de la zone
            CycleTontine::where('zone_id', $zoneId)
                ->where('statut', 'actif')
                ->update(['statut' => 'clos']);

            // 🔹 Créer un nouveau cycle actif
            $nouveauCycle = CycleTontine::create([
                'zone_id' => $zoneId,
                'code_cycle' => 'CYC-' . strtoupper(uniqid()),
                'date_debut' => now(),
                'date_fin' => now()->addMonths(12), // ← tu peux adapter ici
                'mois_cycle' => now()->format('Ym'),
                'annee_cycle' => now()->year,
                'statut' => 'actif',
                'cloture' => 0,
                'cloture_automatique' => 0,
            ]);

            // 🔹 Si un compte ou une souscription est fourni
            if ($request->filled('souscription_id')) {
                $souscription = Souscription::find($request->souscription_id);

                if ($souscription) {
                    // 🔸 Rattacher la souscription au nouveau cycle
                    $souscription->update([
                        'cycle_tontine_id' => $nouveauCycle->id,
                        'position' => 0,
                        'statut' => 'active',
                    ]);

                    // 🔸 Rattacher le compte associé
                    if ($souscription->compte) {
                        $souscription->compte->update([
                            'cycle_tontine_id' => $nouveauCycle->id,
                        ]);
                    }

                    // 🔹 Créer une mise initiale (compatible avec ta table)
                    MiseCycle::create([
                        'souscription_id' => $souscription->id,
                        'cycle_id' => $nouveauCycle->id, // ✅ correspond à ta structure
                        'mise' => 0,                     // ✅ correspond à ta structure
                        'operation_type_id' => null,     // facultatif
                    ]);
                }
            }

            DB::commit();

            Log::info("✅ Nouveau cycle ouvert avec rattachement automatique", [
                'zone_id' => $zone->id,
                'zone_nom' => $zone->nom,
                'cycle_id' => $nouveauCycle->id,
                'souscription_id' => $request->souscription_id ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => "✅ Nouveau cycle ouvert avec succès pour la zone {$zone->nom}",
                'nouveau_cycle' => [
                    'id' => $nouveauCycle->id,
                    'code_cycle' => $nouveauCycle->code_cycle,
                    'zone_id' => $zoneId,
                    'date_debut' => $nouveauCycle->date_debut->format('Y-m-d'),
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error("❌ Erreur lors de l’ouverture du cycle : " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => "Erreur lors de l’ouverture du cycle : " . $e->getMessage(),
            ], 500);
        }
    }



}
