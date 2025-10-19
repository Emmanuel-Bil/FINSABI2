<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Souscription;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Mise;
use App\Models\CycleTontine;
use App\Models\MiseCycle;

class SouscriptionController extends Controller
{
    /**
     * 📋 Liste des souscriptions
     */
    public function index()
    {
        $souscriptions = Souscription::with('membre', 'tontine')->get();
        return view('souscriptions.index', compact('souscriptions'));
    }

    /**
     * ➕ Formulaire de création
     */
    public function create()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();
        return view('souscriptions.create', compact('membres', 'tontines'));
    }

    /**
     * ✏️ Formulaire de modification
     */
    public function edit(Souscription $souscription)
    {
        $membres = Membre::all();
        $tontines = Tontine::all();
        return view('souscriptions.edit', compact('souscription', 'membres', 'tontines'));
    }

    /**
     * 💾 Enregistrement d'une nouvelle souscription
     */
    public function store(Request $request)
    {
        $request->validate([
            'membre_id'         => 'required|exists:membres,id',
            'tontine_id'        => 'required|exists:tontines,id',
            'date_souscription' => 'required|date',
            'mise_personnalisee'=> 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // ✅ Étape 1 : Créer la souscription
            $souscription = Souscription::create([
                'membre_id'         => $request->membre_id,
                'tontine_id'        => $request->tontine_id,
                'date_souscription' => $request->date_souscription,
                'statut'            => 'active',
                'mise_personnalisee'=> $request->mise_personnalisee,
            ]);

            // ✅ Étape 2 : Créer le premier cycle individuel de cette souscription
            $cycleActif = CycleTontine::create([
                'zone_id'         => optional($souscription->membre->compte)->zone_id ?? 1,
                'souscription_id' => $souscription->id,
                'date_debut'      => now()->startOfMonth(),
                'date_fin'        => now()->addMonths(3)->endOfMonth(),
                'mois_cycle'      => now()->format('Ym'),
                'annee_cycle'     => now()->year,
                'cloture'         => 0,
                'cloture_automatique' => 0,
            ]);

            // ✅ Étape 3 : Créer la première mise pour ce cycle
            Mise::create([
                'souscription_id' => $souscription->id,
                'cycle_id'        => $cycleActif->id,
                'montant'         => $request->mise_personnalisee ?? 0,
            ]);

            DB::commit();

            return redirect()->route('souscriptions.index')
                ->with('success', '✅ Souscription et premier cycle créés avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Erreur lors de la souscription : ' . $e->getMessage());
        }
    }

    /**
     * ♻️ Mise à jour d'une souscription existante
     */
    public function update(Request $request, Souscription $souscription)
    {
        $request->validate([
            'membre_id'         => 'required|exists:membres,id',
            'tontine_id'        => 'required|exists:tontines,id',
            'date_souscription' => 'required|date',
            'mise_personnalisee'=> 'nullable|numeric|min:0',
        ]);

        $souscription->update([
            'membre_id'         => $request->membre_id,
            'tontine_id'        => $request->tontine_id,
            'date_souscription' => $request->date_souscription,
            'mise_personnalisee'=> $request->mise_personnalisee ?? null,
        ]);

        return redirect()->route('souscriptions.index')->with('success', '✅ Souscription mise à jour avec succès.');
    }

    /**
     * 🗑️ Suppression d'une souscription
     */
    public function destroy(Souscription $souscription)
    {
        $souscription->delete();
        return redirect()->route('souscriptions.index')->with('success', '🗑️ Souscription supprimée avec succès.');
    }

    /**
     * 🔎 Lister les souscriptions d'une zone donnée
     */
    public function parZone($zoneId)
    {
        $souscriptions = Souscription::with(['compte', 'membre'])
            ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
            ->where('statut', 'active')
            ->get()
            ->map(function ($s) {
                $position = MiseCycle::where('souscription_id', $s->id)->count();
                $s->position = $position;
                return $s;
            });

        return response()->json($souscriptions);
    }
}
