<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Souscription;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\CycleTontine;
use Illuminate\Http\Request;

class SouscriptionController extends Controller
{
    /**
     * Afficher la liste des souscriptions.
     */
    public function index()
    {
        $souscriptions = Souscription::with('membre', 'tontine')->get();
        return view('souscriptions.index', compact('souscriptions'));
    }

    /**
     * Afficher le formulaire de souscription.
     */
    public function create()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();
        return view('souscriptions.create', compact('membres', 'tontines'));
    }

    /**
 * Afficher le formulaire de modification d'une souscription.
 */
    public function edit(Souscription $souscription)
        {
            $membres = Membre::all();
            $tontines = Tontine::all();
            return view('souscriptions.edit', compact('souscription', 'membres', 'tontines'));
        }


    /**
     * Enregistrer une nouvelle souscription.
     */
    public function store(Request $request)
    {
        $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'date_souscription' => 'required|date',
            'mise_personnalisee' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // ✅ Vérifier ou créer le cycle actif
            $cycleActif = CycleTontine::where('tontine_id', $request->tontine_id)
                ->whereDate('date_debut', '<=', now())
                ->whereDate('date_fin', '>=', now())
                ->first();

            if (!$cycleActif) {
                $cycleActif = CycleTontine::create([
                    'tontine_id' => $request->tontine_id,
                    'date_debut' => now()->startOfMonth(),
                    'date_fin'   => now()->addMonths(3)->endOfMonth(), // par ex. cycle trimestriel
                    'libelle'    => 'Cycle auto ' . now()->format('M Y'),
                ]);
            }

            // ✅ Création de la souscription
            $souscription = Souscription::create([
                'membre_id' => $request->membre_id,
                'tontine_id' => $request->tontine_id,
                'date_souscription' => $request->date_souscription,
                'statut' => 'active',
                'mise_personnalisee' => $request->mise_personnalisee,
            ]);

            // ✅ Génération de la mise pour le cycle actif
            \App\Models\Mise::create([
                'souscription_id' => $souscription->id,
                'cycle_id'        => $cycleActif->id,
                'montant'         => $request->mise_personnalisee ?? 0,
            ]);

            DB::commit();

            return redirect()->route('souscriptions.index')
                ->with('success', '✅ Souscription et mise créées avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Erreur lors de la souscription : ' . $e->getMessage());
        }
    }


    /**
 * Supprimer une souscription.
 */
    public function destroy(Souscription $souscription)
    {
        $souscription->delete();
        return redirect()->route('souscriptions.index')->with('success', '🗑️ Souscription supprimée avec succès.');
    }

    /**
 * Mettre à jour une souscription existante.
 */
        public function update(Request $request, Souscription $souscription)
        {
            $request->validate([
                'membre_id' => 'required|exists:membres,id',
                'tontine_id' => 'required|exists:tontines,id',
                'date_souscription' => 'required|date',
                'mise_personnalisee' => 'nullable|numeric|min:0',
            ]);

            $souscription->update([
                'membre_id' => $request->membre_id,
                'tontine_id' => $request->tontine_id,
                'date_souscription' => $request->date_souscription,
                'mise_personnalisee' => $request->mise_personnalisee ?? null,
            ]);

            return redirect()->route('souscriptions.index')->with('success', '✅ Souscription mise à jour avec succès.');
        }

        public function parZone($zoneId)
        {
            $souscriptions = Souscription::with(['compte', 'membre'])
                ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
                ->where('statut', 'active')
                ->get()
                ->map(function ($s) {
                    // Calculer la vraie position
                    $position = MiseCycle::where('souscription_id', $s->id)->count();
                    $s->position = $position;
                    return $s;
                });

            return response()->json($souscriptions);
        }

        



}
