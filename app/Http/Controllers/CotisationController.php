<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Souscription;
use App\Models\MiseCycle;
use App\Models\CycleTontine;
use App\Models\Alimentation;
use App\Models\CompteCommission;
use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\CotisationsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Commission;

class CotisationController extends Controller
{
    /**
     * Affiche la liste des cotisations par zone
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) abort(403, 'Utilisateur non connecté.');

        $zones = $user->zones;
        $zoneId = $request->input('zone_id');

        $souscriptions = Souscription::with(['membre', 'compte', 'tontine'])
            ->when($zoneId, fn($q) => $q->whereHas('tontine', fn($t) => $t->where('zone_id', $zoneId)))
            ->get()
            ->map(function ($s) {
                // Utiliser la méthode de calcul de position
                $s->position = $s->getPositionActuelle();
                return $s;
            });

        return view('cotisations.index', compact('zones', 'souscriptions'));
    }

    /**
     * Enregistre des cotisations (formulaire rapide)
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // 🔹 Récupérer le dernier cycle ouvert (global)
            $cycleActuel = CycleTontine::where('etat', 'ouvert')->latest()->first();

            // --- CAS 1 : OUVRIR UN NOUVEAU CYCLE (global) ---
            if ($request->has('ouvrir_cycle') && $request->ouvrir_cycle == 1) {
                if ($cycleActuel) {
                    $cycleActuel->etat = 'clos';
                    $cycleActuel->fin = now();
                    $cycleActuel->save();
                }

                $nouvelleMise = $request->input('nouvelle_mise_hidden');
                if (!$nouvelleMise && $cycleActuel) {
                    $nouvelleMise = $cycleActuel->mise;
                }

                $nouveauCycle = CycleTontine::create([
                    'mise' => $nouvelleMise,
                    'etat' => 'ouvert',
                    'debut' => now(),
                ]);

                // Enregistrer la première cotisation dans le nouveau cycle si panier présent
                foreach ($request->panier ?? [] as $cotisation) {
                    Cotisation::create([
                        'cycle_tontine_id' => $nouveauCycle->id,
                        'compte_id' => $cotisation['compte_id'] ?? null,
                        'montant' => $cotisation['montant'] ?? 0,
                        'position' => 1,
                    ]);
                }

                DB::commit();
                return back()->with('success', '✅ Nouveau cycle ouvert avec succès !');
            }

            // --- CAS 2 : REPORTER AU MOIS SUIVANT ---
            if ($request->has('reporter_cycle') && $request->reporter_cycle == 1) {
                DB::commit();
                return back()->with('info', 'ℹ️ Cotisation reportée au mois prochain.');
            }

            // --- CAS 3 : CONTINUER DANS LE CYCLE EN COURS ---
            if (!$cycleActuel) {
                return back()->with('error', '❌ Aucun cycle ouvert actuellement.');
            }

            foreach ($request->panier ?? [] as $cotisation) {
                $lastPosition = Cotisation::where('cycle_tontine_id', $cycleActuel->id)->max('position') ?? 0;

                Cotisation::create([
                    'cycle_tontine_id' => $cycleActuel->id,
                    'compte_id' => $cotisation['compte_id'] ?? null,
                    'montant' => $cotisation['montant'] ?? 0,
                    'position' => $lastPosition + 1,
                ]);
            }

            DB::commit();
            return back()->with('success', '✅ Cotisation ajoutée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Valide un panier de cotisations
     */
    public function validerPanier(Request $request)
    {
        $zoneId = $request->zone_id;
        $cotisations = $request->cotisations ?? [];

        if (empty($cotisations)) {
            return $this->respond($request, false, "Aucune cotisation à valider.");
        }

        // Vérification du solde global de la zone
        $totalDemandee = array_sum(array_map(fn($c) => floatval(str_replace(',', '.', $c['montant'] ?? 0)), $cotisations));
        try {
            $this->verifierSolde($zoneId, $totalDemandee);
        } catch (\Exception $e) {
            return $this->respond($request, false, $e->getMessage());
        }

        DB::beginTransaction();
        try {
            $cycleTermine = false;

            foreach ($cotisations as $cotisationData) {
                $souscription = Souscription::find($cotisationData['souscription_id']);

                // ouverture cycle si demandé (local pour la souscription)
                if ($request->input('ouvrir_cycle') === 'oui') {
                    $this->creerNouveauCycle($zoneId, $souscription, $request);
                }

                // enregistrer cotisation (méthode compatible array / Request)
                $this->enregistrerCotisationPanier($cotisationData, $zoneId, $cycleTermine, $request);
            }

            DB::commit();

            return $this->respond($request, true, "Cotisations validées avec succès ✅", [
                'cycle_termine' => $cycleTermine,
                'date'          => now()->day
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->respond($request, false, "Erreur : " . $e->getMessage());
        }
    }

    /* ===========================================================
     *  MÉTHODES PRIVÉES
     * =========================================================== */

    private function enregistrerCotisation(array $item, &$cycleComplet, &$cycleActuel)
    {
        $souscription = Souscription::with('compte', 'tontine')->find($item['souscription_id']);
        if (!$souscription || !$souscription->compte) {
            throw new \Exception("Souscription ou compte introuvable.");
        }

        $mise = floatval($souscription->mise_cycle);
        if ($mise <= 0) throw new \Exception("Mise invalide pour la souscription {$souscription->id}");

        $montant = floatval($item['montant']);

        Cotisation::create([
            'souscription_id' => $souscription->id,
            'montant' => $montant,
            'date_cotisation' => now(),
            'valide' => true,
            'commercial_id' => auth()->id(),
            'note' => 'Ajout par formulaire panier',
        ]);

        // recalcul automatique de la position
        $souscription->position = $souscription->getPositionActuelle();
        $souscription->save();

        // Vérification du cycle
        $cycleActuel = $souscription->compte->cycle_tontine_id;
        $tailleCycle = $souscription->tontine->taille_cycle ?? 31;
        if ($souscription->position >= $tailleCycle) {
            $cycleComplet = true;
        }
    }

    /**
     * Enregistre une cotisation issue du panier.
     *
     * Compatible si $cotisationData est passed en tant que tableau (habituel) ou Request.
     *
     * signature : ($cotisationData, $zoneId, &$cycleTermine, Request $request)
     */
    private function enregistrerCotisationPanier($cotisationData, $zoneId, &$cycleTermine, Request $request)
    {
        // Accept array or JSON string: normalisation
        if ($cotisationData instanceof Request) {
            $cotisationData = $cotisationData->all();
        }
        if (is_string($cotisationData)) {
            $cotisationData = json_decode($cotisationData, true);
        }
        if (!is_array($cotisationData) || !isset($cotisationData['souscription_id'])) {
            throw new \Exception("Format de cotisation invalide");
        }

        return DB::transaction(function () use ($cotisationData, $zoneId, &$cycleTermine, $request) {
            $souscription = Souscription::with('compte', 'membre', 'tontine')->findOrFail($cotisationData['souscription_id']);
            if (!$souscription->compte) {
                throw new \Exception("Aucun compte associé à cette souscription.");
            }

            // Rafraîchir relations si nécessaire
            $souscription->loadMissing('compte', 'tontine');

            // Synchronisation LOCALE : si compte a déjà un cycle différent, on réassigne uniquement cette souscription
            if ($souscription->cycle_tontine_id !== $souscription->compte->cycle_tontine_id) {
                Log::info("🔄 Synchronisation automatique du cycle : souscription {$souscription->id} ({$souscription->cycle_tontine_id}) → compte ({$souscription->compte->cycle_tontine_id})");
                $souscription->update(['cycle_tontine_id' => $souscription->compte->cycle_tontine_id]);
            }

            // Récupération du cycle personnel du compte / souscription
            $cycleActuel = CycleTontine::find($souscription->cycle_tontine_id);
            if (!$cycleActuel) {
                throw new \Exception("Aucun cycle actif trouvé pour cette souscription (compte id: {$souscription->compte->id}).");
            }

            // Empêcher cotisations sur cycle clôturé
            // (on utilise 'cloture' flag si présent, ou date_fin sinon)
            if (isset($cycleActuel->cloture) && $cycleActuel->cloture) {
                throw new \Exception("⚠️ Le cycle est clôturé. Merci d'en ouvrir un nouveau avant de continuer.");
            }
            if ($cycleActuel->date_fin && now()->startOfDay()->greaterThan(Carbon::parse($cycleActuel->date_fin)->endOfDay())) {
                throw new \Exception("⚠️ Le cycle est terminé. Merci d'en ouvrir un nouveau avant de continuer.");
            }

            $montantBrut = floatval(str_replace(',', '.', $cotisationData['montant'] ?? 0));
            if ($montantBrut <= 0) {
                throw new \Exception("Montant invalide pour la souscription {$souscription->id}");
            }

            $mise = $souscription->getMiseActuelle();
            if ($mise <= 0) {
                throw new \Exception("Mise invalide pour la souscription {$souscription->id}");
            }

            // Calcul position actuelle sur CE cycle (plafonnée)
            $positionActuelle = min(31, $souscription->getPositionActuelle());
            $positionsRestantes = max(0, 31 - $positionActuelle);

            // Si cycle plein => ouvrir nouveau cycle uniquement pour CETTE souscription (si demandé)
            if ($positionsRestantes <= 0) {
                if ($request->input('ouvrir_cycle') === 'oui') {
                    if (now()->day < 22) {
                        // création du nouveau cycle pour la zone (mais on rattache uniquement la souscription/compte concernés)
                        $nouveauCycle = $this->creerNouveauCycle($zoneId, $souscription, $request);

                        // rattachement local
                        $souscription->update([
                            'cycle_tontine_id' => $nouveauCycle->id,
                            'position' => 0,
                            'statut' => 'active',
                        ]);
                        $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);

                        $souscription->refresh();
                        $cycleActuel = $nouveauCycle;
                        $positionActuelle = 0;
                        $positionsRestantes = 31;

                        Log::info("✅ Nouveau cycle personnel ouvert et rattachement fait", [
                            'zone_id' => $zoneId,
                            'souscription_id' => $souscription->id,
                            'cycle_id' => $nouveauCycle->id
                        ]);
                    } else {
                        throw new \Exception("🚧 Cycle plein. Le reliquat sera automatiquement reporté au mois prochain.");
                    }
                } else {
                    throw new \Exception("⚠️ Cycle complet. Merci de planifier l’ouverture du prochain.");
                }
            }

            // Calcul des positions que couvre le montant
            $positionsDemandees = floor($montantBrut / $mise);
            $positionsAccordees = min($positionsDemandees, $positionsRestantes);
            $montantUtilise = $positionsAccordees * $mise;
            $reliquat = round($montantBrut - $montantUtilise, 2);

            if ($positionsAccordees <= 0) {
                throw new \Exception("⚠️ Montant trop faible pour accorder une position (mise = {$mise}).");
            }

            // Débiter alimentation (lock)
            Alimentation::where('zone_id', $zoneId)->lockForUpdate();
            Alimentation::debiterAlimentation($zoneId, $montantUtilise);

            // Commission si première position du cycle
            $isCommission = ($positionActuelle == 0);
            $montantCommission = $isCommission ? $mise : 0.0;
            $netCrediter = $montantUtilise - $montantCommission;

            if ($netCrediter > 0) {
                $souscription->compte->increment('solde', $netCrediter);
            }

            // Enregistrer cotisation
            $cotisation = Cotisation::create([
                'souscription_id'   => $souscription->id,
                'compte_id'         => $souscription->compte->id,
                'montant'           => $montantUtilise,
                'date_cotisation'   => now(),
                'position'          => $positionsAccordees,
                'operation_type_id' => $cotisationData['operation_type_id'] ?? 1,
                'note'              => $cotisationData['note'] ?? 'Ajout panier',
                'commission'        => $montantCommission,
                'commercial_id'     => auth()->id(),
                'valide'            => true,
            ]);

            // Log de diagnostic utile
            Log::debug("📊 Calcul position | souscription={$souscription->id} | cycle={$cycleActuel->id} | mise={$mise} | totalCotise=" . number_format($souscription->totalCotise(), 2));

            // Gestion commission record (si applicable)
            if ($montantCommission > 0) {
                try {
                    $commission = Commission::create([
                        'cotisation_id'   => $cotisation->id,
                        'souscription_id' => $souscription->id,
                        'compte_id'       => $souscription->compte->id,
                        'zone_id'         => $zoneId,
                        'user_id'         => auth()->id(),
                        'montant'         => $montantCommission,
                        'date'            => now(),
                        'created_by'      => auth()->id(),
                        'note'            => 'Commission première position cycle',
                    ]);

                    // Optionnel : traitement compte comptable
                    if (class_exists(\App\Models\CompteComptable::class)) {
                        $compteCommission = \App\Models\CompteComptable::where('code', '701-COM')->first();
                        if ($compteCommission) {
                            $compteCommission->increment('solde', $montantCommission);
                            $commission->compte_comptable_id = $compteCommission->id;
                            $commission->save();
                        }
                    }
                } catch (\Throwable $ex) {
                    Log::error("Erreur sauvegarde commission: " . $ex->getMessage());
                }
            }

            // Mettre à jour la position locale de la souscription
            $souscription->position = min(31, $positionActuelle + $positionsAccordees);
            if ($souscription->position >= 31) {
                $cycleTermine = true;
                // gérer fin de cycle (local)
                $this->gererCycle($souscription, $zoneId, $request);
            }
            $souscription->save();

            // Gestion reliquat : possibilité d'essayer sur nouveau cycle si demandé
            if ($reliquat > 0) {
                if ($request->input('ouvrir_cycle') === 'oui' && now()->day < 22) {
                    // Ouvrir nouveau cycle pour la souscription (local), puis tenter d'appliquer reliquat
                    $nouveauCycle = $this->creerNouveauCycle($zoneId, $souscription, $request);

                    $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
                    $souscription->position = 0;
                    $souscription->statut = 'active';
                    $souscription->save();

                    $positionsDansNouveau = floor($reliquat / $mise);
                    $montantUtiliseNouveau = $positionsDansNouveau * $mise;
                    $reliquatFinal = round($reliquat - $montantUtiliseNouveau, 2);

                    if ($positionsDansNouveau > 0) {
                        Alimentation::where('zone_id', $zoneId)->lockForUpdate();
                        Alimentation::debiterAlimentation($zoneId, $montantUtiliseNouveau);

                        $souscription->compte->increment('solde', $montantUtiliseNouveau);

                        $cot2 = Cotisation::create([
                            'souscription_id' => $souscription->id,
                            'compte_id'       => $souscription->compte->id,
                            'montant'         => $montantUtiliseNouveau,
                            'date_cotisation' => now(),
                            'position'        => $positionsDansNouveau,
                            'note'            => 'Cotisation vers nouveau cycle (auto-appliquée)',
                            'commercial_id'   => auth()->id(),
                            'valide'          => true,
                        ]);

                        $souscription->position = min(31, $positionsDansNouveau);
                        if ($souscription->position >= 31) {
                            $this->gererCycle($souscription, $zoneId, $request);
                        }
                        $souscription->save();
                    }

                    if ($reliquatFinal > 0) {
                        Log::info("Reliquat après ouverture nouveau cycle pour souscription {$souscription->id}: {$reliquatFinal}");
                    }
                } else {
                    // On refuse et renvoie erreur : demande ouverture ou report
                    throw new \Exception("⚠️ Débordement : {$montantBrut} versé, seulement {$montantUtilise} utilisé. Reliquat = {$reliquat} à reporter. Choisissez d'ouvrir un nouveau cycle ou de reporter.");
                }
            }

            // Retour
            return [
                'cotisation' => $cotisation,
                'commission' => $montantCommission,
                'reliquat' => $reliquat
            ];
        });
    }

    /**
     * Gère la fin d'un cycle pour une souscription (local)
     */
    private function gererCycle(Souscription $souscription, $zoneId, Request $request)
    {
        $souscription->statut = 'cycle_plein';
        $jour = now()->day;

        if ($request->input('ouvrir_cycle') === "oui" && $jour < 22) {
            // si nouvelle mise fournie, on l'applique (uniquement si demandé)
            if ($request->filled('nouvelle_mise') && floatval($request->nouvelle_mise) > 0) {
                $souscription->mise_cycle = floatval(str_replace(',', '.', $request->nouvelle_mise));
            }
            $nouveauCycle = $this->creerNouveauCycle($zoneId, $souscription, $request);
            $souscription->position = 0;
            $souscription->statut = 'active';
            $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
        } else {
            $this->planifierCycleMoisProchain($souscription, $zoneId);
        }

        $souscription->save();
    }

    private function planifierCycleMoisProchain(Souscription $souscription, $zoneId)
    {
        $dateDebut = now()->addMonthNoOverflow()->startOfMonth();
        $dateFin = $dateDebut->copy()->endOfMonth();

        $nouveauCycle = CycleTontine::create([
            'zone_id' => $zoneId,
            'nom' => 'Cycle Auto ' . $dateDebut->format('d/m/Y'),
            'annee_cycle' => $dateDebut->year,
            'mois_cycle' => (int) $dateDebut->format('Ym'),
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ]);

        $souscription->update([
            'position' => 0,
            'statut' => 'attente_cycle'
        ]);
    }

    /**
     * Crée (ou récupère) le cycle du mois courant pour la zone et rattache uniquement les souscriptions en attente
     * Note : n'écrase pas la mise déjà configurée sur la souscription.
     */
    private function creerNouveauCycle($zoneId, $souscription = null, Request $request = null)
    {
        $today = now();
        $moisActuel = (int) $today->format('Ym');

        // Clôturer les anciens cycles expirés
        CycleTontine::where('zone_id', $zoneId)
            ->where('date_fin', '<', $today->startOfDay())
            ->where('cloture', 0)
            ->update(['cloture' => 1]);

        // Vérifier s’il existe déjà un cycle actif pour ce mois
        $nouveauCycle = CycleTontine::where('zone_id', $zoneId)
            ->where('mois_cycle', $moisActuel)
            ->where('annee_cycle', $today->year)
            ->first();

        if (!$nouveauCycle) {
            $nouveauCycle = CycleTontine::create([
                'zone_id'             => $zoneId,
                'date_debut'          => $today->copy()->startOfMonth(),
                'date_fin'            => $today->copy()->endOfMonth(),
                'cloture'             => 0,
                'cloture_automatique' => 0,
                'statut'              => 'actif',
                'mois_cycle'          => $moisActuel,
                'annee_cycle'         => $today->year,
                'code_cycle'          => 'CYC' . $today->format('Ym') . 'Z' . $zoneId,
            ]);

            Log::info("🆕 Nouveau cycle créé : {$nouveauCycle->code_cycle}");
        } else {
            Log::info("♻️ Cycle existant détecté : {$nouveauCycle->code_cycle}");
        }

        // Rattacher uniquement les souscriptions 'attente_cycle' de la zone
        $souscriptions = Souscription::where('statut', 'attente_cycle')
            ->whereHas('compte', fn($q) => $q->where('zone_id', $zoneId))
            ->get();
        foreach ($souscriptions as $sous) {
            $sous->update([
                'statut' => 'active',
                'position' => 0,
                'cycle_tontine_id' => $nouveauCycle->id,
            ]);
            if ($sous->compte) {
                $sous->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
            }
            Log::info("🔁 Souscription [{$sous->id}] rattachée au cycle [{$nouveauCycle->id}]");
        }

        // Rattacher la souscription passée en param (si fournie) — ne change pas la mise
        if ($souscription && $souscription->compte) {
            $souscription->update([
                'cycle_tontine_id' => $nouveauCycle->id,
                'position' => 0,
                'statut' => 'active',
            ]);

            // changement mise uniquement si demandé explicitement
            if ($request && $request->input('changer_mise') === 'oui' && $request->filled('nouvelle_mise')) {
                $souscription->mise_cycle = floatval($request->input('nouvelle_mise'));
                $souscription->save();
                Log::info("💰 Mise modifiée pour souscription {$souscription->id}");
            }

            Log::info("✅ Souscription [{$souscription->id}] activée pour le cycle [{$nouveauCycle->id}]");
        }

        $nouveauCycle->refresh();
        if ($souscription) $souscription->refresh();

        return $nouveauCycle;
    }

    private function verifierSolde($zoneId, $montant)
    {
        $soldeTotal = Alimentation::where('zone_id', $zoneId)->sum('montant_restant');
        if ($soldeTotal < $montant) {
            throw new \Exception("Solde insuffisant : {$soldeTotal} disponible, {$montant} demandé.");
        }
    }

    private function respond(Request $request, $success, $message, $extra = [])
    {
        if ($request->ajax()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message
            ], $extra), $success ? 200 : 400);
        }
        return redirect()->back()->with($success ? 'success' : 'error', $message);
    }
}
