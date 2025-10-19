<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\Models\MiseCycle;
use App\Http\Controllers\AlimentationController;
use Barryvdh\DomPDF\Facade\Pdf; 
use App\Exports\CotisationsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CycleTontine;
use App\Models\Alimentation;


class CotisationController extends Controller
{


        public function index(Request $request)

        {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Utilisateur non connecté.');
        }

        // 🔁 Récupère les zones de l’utilisateur connecté (via la table pivot user_zone)
        $zones = $user->zones;

        // 📌 Si une zone est sélectionnée dans l’URL
        $zoneId = $request->input('zone_id');

        // 🔍 Récupère les souscriptions de cette zone uniquement
        $souscriptions = Souscription::with(['membre', 'compte', 'tontine'])
            ->when($zoneId, function ($query) use ($zoneId) {
                $query->whereHas('tontine', function ($q) use ($zoneId) {
                    $q->where('zone_id', $zoneId);
                });
        })
        ->get()
        ->map(function ($s) {
            $joursCotises = $s->cotisations()->count();
            $s->position = min($joursCotises + 1, 31); // Max 31 jours
            return $s;
        });

            return view('cotisations.index', compact('zones', 'souscriptions'));
        }

    // 👉 Cotisation journalière simple
        public function store(Request $request)
{
    DB::beginTransaction();

    try {
        $cycleComplet = false;
        $cycleActuel = null;

        foreach ($request->input('cotisations', []) as $item) {
            $souscription = Souscription::with('compte')->find($item['souscription_id']);

            if (!$souscription) {
                \Log::error("❌ Souscription introuvable ID: {$item['souscription_id']}");
                continue;
            }

            if (!$souscription->compte) {
                \Log::error("❌ Compte manquant pour souscription ID: {$souscription->id}");
                continue;
            }

            // Mise par défaut
            $mise = floatval($souscription->mise_cycle);

            if ($mise <= 0) {
                \Log::error("❌ Mise invalide pour la souscription ID {$souscription->id}");
                continue;
            }

            $montant = floatval($item['montant']);
            $nombrePositions = floor($montant / $mise);

            \Log::info("📥 Cotisation pour souscription {$souscription->id}", [
                'montant' => $montant,
                'mise' => $mise,
                'positions' => $nombrePositions,
            ]);

            // Création de la cotisation
            Cotisation::create([
                'souscription_id' => $souscription->id,
                'montant' => $montant,
                'date_cotisation' => now(),
                'valide' => true,
                'commercial_id' => auth()->id(),
                'note' => 'Ajout par formulaire panier',
            ]);

            

            // Vérification si cycle plein
            $cycleActuel = $souscription->compte->cycle_tontine_id;
            $tailleCycle = $souscription->tontine->taille_cycle ?? 31; // taille par défaut
            $nbMises = MiseCycle::where('cycle_id', $cycleActuel)->count();

            if ($nbMises >= $tailleCycle) {
                $cycleComplet = true;
            }
        }

        DB::commit();

        // Feedback
        if ($cycleComplet) {
            return back()->with('cycle_complet', "🎉 Le cycle n°{$cycleActuel} est maintenant complet ! Voulez-vous ouvrir un nouveau cycle ou reporter au mois prochain ?");
        }

        return back()->with('success', '✅ Cotisations enregistrées avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("❌ Erreur lors de l'enregistrement des cotisations : " . $e->getMessage());
        return back()->with('error', 'Erreur : ' . $e->getMessage());
    }
}
  

      /*public function validerPanier(Request $request)
{

    
    $zoneId = $request->zone_id;
    $cotisations = $request->cotisations ?? [];

    if (empty($cotisations)) {
        return redirect()->back()->with('error', 'Aucune cotisation à valider.');
    }

    // Vérification du solde
    $totalDemandee = 0;
    foreach ($cotisations as $c) {
        $totalDemandee += floatval(str_replace(',', '.', $c['montant'] ?? 0));
    }
    $soldeTotal = Alimentation::where('zone_id', $zoneId)->sum('montant_restant');
    if ($soldeTotal < $totalDemandee) {
        $msg = "Solde insuffisant : {$soldeTotal} disponible, {$totalDemandee} demandé.";
        return $request->ajax()
            ? response()->json(['success' => false, 'message' => $msg], 400)
            : redirect()->back()->with('error', $msg);
    }

    DB::beginTransaction();
    try {
        $cycleTermine = false;

        foreach ($cotisations as $cotisationData) {
            $souscription = Souscription::with('compte')->findOrFail($cotisationData['souscription_id']);

            $montant = floatval(str_replace(',', '.', $cotisationData['montant'] ?? 0));
            if ($montant <= 0) {
                throw new \Exception("Montant invalide pour la souscription {$souscription->id}");
            }

            $commission = floatval($cotisationData['commission'] ?? 0);

            // 1) Débiter l'alimentation
            Alimentation::debiterAlimentation($zoneId, $montant);

            // 2) Créditer le compte
            $souscription->compte->increment('solde', $montant - $commission);

            // 3) Enregistrer la cotisation
            Cotisation::create([
                'compte_id'         => $souscription->compte->id,
                'montant'           => $montant,
                'date_cotisation'   => now(),
                'position'          => floor($montant / max(1, $souscription->getMiseActuelle())),
                'operation_type_id' => $cotisationData['operation_type_id'] ?? 1,
                'note'              => $cotisationData['note'] ?? 'Ajout panier',
            ]);

            // 4) Mise à jour des positions
            $mise = $souscription->getMiseActuelle();
            $positionsAccordees = floor($montant / max(1, $mise));
            $souscription->position += $positionsAccordees;

            // 5) Gestion fin de cycle
            if ($souscription->position >= 31) {
                $cycleTermine = true;

                if (now()->day < 22) {
                    if ($request->ouvrir_cycle == 1) {
                        // Appliquer nouvelle mise si fournie
                        if ($request->filled('nouvelle_mise') && floatval($request->nouvelle_mise) > 0) {
                            $souscription->mise = floatval(str_replace(',', '.', $request->nouvelle_mise));
                        }

                        // Création d’un nouveau cycle
                        $nouveauCycle = $this->creerNouveauCycle($zoneId);

                        $souscription->position = 0;
                        $souscription->statut = 'active';
                        $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
                    } else {
                        // Mise en attente
                        $souscription->statut = 'attente_cycle';
                    }
                } else {
                    // Après le 22 : cycle planifié mois prochain
                    $this->planifierCycleMoisProchain($souscription, $zoneId);
                }
            }

            $souscription->save();
        }

        DB::commit();

        return $request->ajax()
            ? response()->json([
                'success' => true,
                'cycle_termine' => $cycleTermine,
                'date' => now()->day
            ])
            : redirect()->back()->with('success', 'Cotisations validées avec succès ✅');

    } catch (\Exception $e) {
        DB::rollBack();
        return $request->ajax()
            ? response()->json(['success' => false, 'message' => $e->getMessage()], 500)
            : redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
    }
}*/

public function validerPanier(Request $request)
{
    try {
        \Log::debug('📥 validerPanier() called', $request->all());

        $zoneId = $request->zone_id ?? null;
        $cotisations = $request->cotisations ?? [];

        if (!$zoneId) {
            \Log::warning('❌ Aucun zoneId reçu.');
            return response()->json(['success' => false, 'message' => 'Zone non spécifiée.'], 400);
        }

        if (empty($cotisations)) {
            \Log::warning('❌ Aucun élément dans le panier.');
            return response()->json(['success' => false, 'message' => 'Aucune cotisation reçue.'], 400);
        }

        \Log::debug("📊 ValiderPanier - zoneId={$zoneId}, nbCotisations=" . count($cotisations));

        foreach ($cotisations as $index => $cotisationData) {
            \Log::debug("➡️ Cotisation #{$index}", $cotisationData);

            $souscription = \App\Models\Souscription::find($cotisationData['souscription_id'] ?? null);

            if (!$souscription) {
                \Log::warning("⚠️ Souscription introuvable pour ID=" . ($cotisationData['souscription_id'] ?? 'null'));
                continue;
            }

            \Log::debug('   ↳ Souscription trouvée', [
                'id' => $souscription->id,
                'compte_id' => $souscription->compte_id,
                'cycle_tontine_id' => $souscription->cycle_tontine_id,
            ]);

            // ✅ Créer ou récupérer le cycle actif
            $cycle = \App\Models\CycleTontine::getOrCreateActiveCycle($zoneId);

            // ✅ Enregistrer la cotisation
            $this->enregistrerCotisationPanier($souscription, $cycle, $cotisationData);
        }

        \Log::info("✅ Validation du panier terminée pour zone {$zoneId}");

        return response()->json([
            'success' => true,
            'message' => "Toutes les cotisations ont été enregistrées avec succès pour la zone {$zoneId}."
        ]);
    } catch (\Throwable $e) {
        \Log::error("💥 Erreur dans validerPanier(): " . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'success' => false,
            'message' => "Erreur interne : " . $e->getMessage(),
        ], 500);
    }
}


/**
 * Crée un cycle programmé pour le mois prochain
 */
private function planifierCycleMoisProchain(Souscription $souscription, $zoneId)
{
    $dateDebut = now()->addMonthNoOverflow()->startOfMonth();
    $dateFin   = $dateDebut->copy()->endOfMonth();

    $nouveauCycle = CycleTontine::create([
        'zone_id'     => $zoneId,
        'nom'         => 'Cycle Auto ' . $dateDebut->format('d/m/Y'),
        'annee_cycle' => $dateDebut->year,
        'mois_cycle'  => (int) $dateDebut->format('Ym'),
        'date_debut'  => $dateDebut,
        'date_fin'    => $dateFin,
    ]);

    $souscription->position = 0;
    $souscription->statut   = 'attente_cycle';
    $souscription->save();

    \Log::info("⏳ Nouveau cycle planifié pour {$souscription->id}, début {$dateDebut}");
}


        private function creerNouveauCycle($zoneId)
        {
            return \App\Models\CycleTontine::create([
                'zone_id' => $zoneId,
                'nom' => 'Cycle Auto ' . now()->format('d/m/Y H:i'),
                'annee_cycle' => now()->year,
                'mois_cycle' => (int) now()->format('Ym'),
                'date_debut' => now(),
                'date_fin' => now()->endOfMonth(),
            ]);
        }

        public function souscriptionsParZone($zoneId)
        {
            try {
                

                $souscriptions = \App\Models\Souscription::with(['compte', 'membre'])
                    ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
                    ->get()
                    ->map(function ($s) {
                        $mise = $s->getMiseActuelle();
                        $s->mise_cycle = $mise;

                        $totalCotise = $s->cotisations()
                            ->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->sum('montant');

                        $positions = $mise > 0 ? floor($totalCotise / $mise) : 0;

                        $cycle = floor($positions / 31) + 1;
                        $positionDansCycle = ($positions % 31);

                        $s->cycle = $cycle;
                        $s->position = $positionDansCycle;

                        return $s;
                    });

                return response()->json($souscriptions);
            } catch (\Throwable $e) {
                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ], 500);
            }
        }
        public function rechercherCompte(Request $request)
        {
            $numero = $request->query('numero');
            $zoneId = $request->query('zone_id');

            if (!$numero || !$zoneId) {
                return response()->json(['error' => true, 'message' => 'Paramètres manquants.'], 400);
            }

            $compte = \App\Models\Compte::where('numero_compte', $numero)
                ->where('zone_id', $zoneId)
                ->with(['membre', 'souscription.tontine']) // charge la relation
                ->first();

            if (!$compte || !$compte->souscription) {
                return response()->json(['error' => true, 'message' => 'Compte ou souscription introuvable.']);
            }

            $souscription = $compte->souscription;

            $mise = $souscription->getMiseActuelle();
            //$position = $souscription->load('compte')->getPositionActuelle();
            $position = $souscription->position; // ✅ valeur réelle en BDD

            return response()->json([
                'id' => $compte->id,
                'numero_compte' => $compte->numero_compte,
                'souscription_id' => $souscription->id,
                'membre' => [
                    'nom' => $compte->membre->nom,
                    'prenom' => $compte->membre->prenom,
                ],
                'mise' => $mise,
                'position' => $position,
            ]);
        }
        public function historique(Request $request)
        {
            $query = Cotisation::with([
                'souscription.membre',
                'souscription.compte',
                'souscription.tontine.zone'
            ]);

            // Filtre par zone
            if ($request->filled('zone_id')) {
                $query->whereHas('souscription.tontine', function ($q) use ($request) {
                    $q->where('zone_id', $request->zone_id);
                });
            }

            // Filtre par date unique OU intervalle
            if ($request->filled('date_debut') && $request->filled('date_fin')) {
                $query->whereBetween('date_cotisation', [$request->date_debut, $request->date_fin]);
            } elseif ($request->filled('date_debut')) {
                $query->whereDate('date_cotisation', '>=', $request->date_debut);
            } elseif ($request->filled('date_fin')) {
                $query->whereDate('date_cotisation', '<=', $request->date_fin);
            }

            $cotisations = $query->orderByDesc('date_cotisation')->paginate(30);
            $zones = auth()->user()->zones; // ou Zone::all();

            return view('cotisations.historique', compact('cotisations', 'zones'));
        }

        public function imprimer($id)
        {
            $cotisation = \App\Models\Cotisation::with('souscription.membre', 'souscription.compte', 'souscription.tontine.zone')->findOrFail($id);

            $pdf = PDF::loadView('cotisations.recu', [
                'cotisation' => $cotisation
            ]);

            return $pdf->stream('recu_cotisation_'.$cotisation->id.'.pdf');
        }
          

            public function exportHistoriquePdf(Request $request)
            {
                $query = Cotisation::with([
                    'souscription.membre',
                    'souscription.compte',
                    'souscription.tontine.zone'
                ]);

                // Filtrer par zone
                if ($request->filled('zone_id')) {
                    $query->whereHas('souscription.tontine', function ($q) use ($request) {
                        $q->where('zone_id', $request->zone_id);
                    });
                }

                // Filtrer par intervalle de dates
                if ($request->filled('date_debut') && $request->filled('date_fin')) {
                    $query->whereBetween('date_cotisation', [$request->date_debut, $request->date_fin]);
                } elseif ($request->filled('date_debut')) {
                    $query->whereDate('date_cotisation', '>=', $request->date_debut);
                } elseif ($request->filled('date_fin')) {
                    $query->whereDate('date_cotisation', '<=', $request->date_fin);
                }

                $cotisations = $query->orderBy('date_cotisation')->get();
                $total = $cotisations->sum('montant');

                $zone = null;
                if ($request->filled('zone_id')) {
                    $zone = \App\Models\Zone::find($request->zone_id);
                }

                $pdf = Pdf::loadView('cotisations.rapport', [
                    'cotisations' => $cotisations,
                    'zone' => $zone,
                    'date_debut' => $request->date_debut,
                    'date_fin' => $request->date_fin,
                    'total' => $total,
                ]);

                return $pdf->stream('rapport_cotisations.pdf');
        }

        

        public function exportExcel(Request $request)
        {
            $query = Cotisation::with(['souscription.membre', 'souscription.compte', 'souscription.tontine.zone']);

            if ($request->filled('date_debut')) {
                $query->whereDate('date_cotisation', '>=', $request->date_debut);
            }

            if ($request->filled('date_fin')) {
                $query->whereDate('date_cotisation', '<=', $request->date_fin);
            }

            if ($request->filled('zone_id')) {
                $query->whereHas('souscription.compte', function ($q) use ($request) {
                    $q->where('zone_id', $request->zone_id);
                });
            }

            $cotisations = $query->latest()->get();
            $total = $cotisations->sum('montant');
            $zone = $request->filled('zone_id') ? \App\Models\Zone::find($request->zone_id) : null;

            return Excel::download(new CotisationsExport($cotisations, $zone, $request->date_debut, $request->date_fin, $total), 'cotisations.xlsx');
        }





        
}



