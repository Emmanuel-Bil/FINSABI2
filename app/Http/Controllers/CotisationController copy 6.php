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
    /*public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $cycleComplet = false;
            $cycleActuel = null;

            foreach ($request->input('cotisations', []) as $item) {
                $this->enregistrerCotisation($item, $cycleComplet, $cycleActuel);
            }

            DB::commit();

            return $this->respond($request, true,
                $cycleComplet
                    ? "🎉 Le cycle n°{$cycleActuel} est maintenant complet !"
                    : "✅ Cotisations enregistrées avec succès."
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->respond($request, false, "Erreur : " . $e->getMessage());
        }
    }*/

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // 🔹 Récupérer le dernier cycle ouvert
            $cycleActuel = CycleTontine::where('etat', 'ouvert')->latest()->first();

            // --- CAS 1 : OUVRIR UN NOUVEAU CYCLE ---
            if ($request->has('ouvrir_cycle') && $request->ouvrir_cycle == 1) {
                // Fermer le cycle actuel si existe
                if ($cycleActuel) {
                    $cycleActuel->etat = 'clos';
                    $cycleActuel->fin = now();
                    $cycleActuel->save();
                }

                // Déterminer la mise du nouveau cycle
                $nouvelleMise = $request->input('nouvelle_mise_hidden');
                if (!$nouvelleMise && $cycleActuel) {
                    $nouvelleMise = $cycleActuel->mise;
                }

                // Créer le nouveau cycle
                $nouveauCycle = CycleTontine::create([
                    'mise' => $nouvelleMise,
                    'etat' => 'ouvert',
                    'debut' => now(),
                ]);

                // Enregistrer la première cotisation dans le nouveau cycle
                foreach ($request->panier as $cotisation) {
                    Cotisation::create([
                        'cycle_tontine_id' => $nouveauCycle->id,
                        'compte_id' => $cotisation['compte_id'],
                        'montant' => $cotisation['montant'],
                        'position' => 1, // nouvelle position
                    ]);
                }

                DB::commit();
                return back()->with('success', '✅ Nouveau cycle ouvert avec succès !');
            }

            // --- CAS 2 : REPORTER AU MOIS SUIVANT ---
            if ($request->has('reporter_cycle') && $request->reporter_cycle == 1) {
                // Ici tu ne crées rien → tu laisses en attente
                DB::commit();
                return back()->with('info', 'ℹ️ Cotisation reportée au mois prochain.');
            }

            // --- CAS 3 : CONTINUER DANS LE CYCLE EN COURS ---
            if (!$cycleActuel) {
                return back()->with('error', '❌ Aucun cycle ouvert actuellement.');
            }

            foreach ($request->panier as $cotisation) {
                $lastPosition = Cotisation::where('cycle_tontine_id', $cycleActuel->id)->max('position') ?? 0;

                Cotisation::create([
                    'cycle_tontine_id' => $cycleActuel->id,
                    'compte_id' => $cotisation['compte_id'],
                    'montant' => $cotisation['montant'],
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
    /*public function validerPanier(Request $request)
    {
        $zoneId = $request->zone_id;
        $cotisations = $request->cotisations ?? [];

        if (empty($cotisations)) {
            return $this->respond($request, false, "Aucune cotisation à valider.");
        }

        // Vérification du solde
        $totalDemandee = array_sum(array_map(fn($c) => floatval(str_replace(',', '.', $c['montant'] ?? 0)), $cotisations));
        try {
            $this->verifierSolde($zoneId, $totalDemandee);
        } catch (\Exception $e) {
            return $this->respond($request, false, $e->getMessage());
        }

        DB::beginTransaction();
        try {
            $cycleTermine = false;
            // On passe la requête pour décider ouverture/report si nécessaire
            foreach ($cotisations as $cotisationData) {
                $this->enregistrerCotisationPanier($cotisationData, $zoneId, $cycleTermine, $request);
            }

            DB::commit();

            return $this->respond($request, true, "Cotisations validées avec succès ✅", [
                'cycle_termine' => $cycleTermine,
                'date' => now()->day
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->respond($request, false, "Erreur : " . $e->getMessage());
        }
    }*/
    public function validerPanier(Request $request)
{
    $zoneId = $request->zone_id;
    $cotisations = $request->cotisations ?? [];

    if (empty($cotisations)) {
        return $this->respond($request, false, "Aucune cotisation à valider.");
    }

    // Vérification du solde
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

            // ⚡ Nouveau : ouverture cycle si demandé
            if ($request->input('ouvrir_cycle') === 'oui') {
                $this->creerNouveauCycle($zoneId, $souscription, $request);
            }

            // ⚡ Ensuite on enregistre la cotisation normalement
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

    
    
    /*private function enregistrerCotisationPanier($cotisationData, $zoneId, &$cycleTermine, Request $request)
    {
        // Normaliser
        if (is_string($cotisationData)) {
            $cotisationData = json_decode($cotisationData, true);
        }
        if (!is_array($cotisationData) || !isset($cotisationData['souscription_id'])) {
            throw new \Exception("Format de cotisation invalide");
        }

        $souscription = Souscription::with('compte', 'membre', 'tontine')->findOrFail($cotisationData['souscription_id']);
        if (!$souscription->compte) {
            throw new \Exception("Aucun compte associé à cette souscription.");
        }

        // Vérifier cycle actif
        $cycleActuel = CycleTontine::find($souscription->compte->cycle_tontine_id);
        if (!$cycleActuel) {
            throw new \Exception("Aucun cycle actif trouvé pour cette souscription (compte id: {$souscription->compte->id}).");
        }

        if (now()->startOfDay()->greaterThan(Carbon::parse($cycleActuel->date_fin)->endOfDay())) {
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

        // Position actuelle
        $positionActuelle = min(31, $souscription->getPositionActuelle());
        $positionsRestantes = max(0, 31 - $positionActuelle);

        if ($positionsRestantes <= 0) {
            if ($request->input('ouvrir_cycle') === 'oui' && now()->day < 22) {
                $nouveauCycle = $this->creerNouveauCycle($zoneId);
                $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
                $souscription->position = 0;
                $souscription->save();
                $positionActuelle = 0;
                $positionsRestantes = 31;
            } else {
                throw new \Exception("⚠️ Cycle déjà complet (31/31) pour {$souscription->membre->nom}. Merci d'ouvrir ou reporter le cycle.");
            }
        }

        $positionsDemandees = floor($montantBrut / $mise);
        $positionsAccordees = min($positionsDemandees, $positionsRestantes);
        $montantUtilise = $positionsAccordees * $mise;
        $reliquat = round($montantBrut - $montantUtilise, 2);

        if ($positionsAccordees <= 0) {
            throw new \Exception("⚠️ Montant trop faible pour accorder une position (mise = {$mise}).");
        }

        // Débiter alimentation
        Alimentation::where('zone_id', $zoneId)->lockForUpdate();
        Alimentation::debiterAlimentation($zoneId, $montantUtilise);

        // 👉 Gestion commission automatique
        // Si positionActuelle == 0 → première cotisation du cycle = commission
        $isCommission = $positionActuelle == 0 ? 1 : 0;

        // Créditer le compte (sauf la partie commission)
        $souscription->compte->increment('solde', $montantUtilise - ($isCommission ? $mise : 0));

        // Enregistrer la cotisation
        Cotisation::create([
            'souscription_id'   => $souscription->id,
            'compte_id'         => $souscription->compte->id,
            'montant'           => $montantUtilise,
            'date_cotisation'   => now(),
            'position'          => $positionsAccordees,
            'operation_type_id' => $cotisationData['operation_type_id'] ?? 1,
            'note'              => $cotisationData['note'] ?? 'Ajout panier',
            'commission'        => $isCommission ? $mise : 0,
            'commercial_id'     => auth()->id(),
            'valide'            => true,
        ]);

        // Mettre à jour la position
        $souscription->position = min(31, $positionActuelle + $positionsAccordees);

        if ($souscription->position >= 31) {
            $cycleTermine = true;
            $this->gererCycle($souscription, $zoneId, $request);
        }

        $souscription->save();

        // --- Reliquat ---
        if ($reliquat > 0) {
            if ($request->input('ouvrir_cycle') === 'oui' && now()->day < 22) {
                $nouveauCycle = $this->creerNouveauCycle($zoneId);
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

                    Cotisation::create([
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
                throw new \Exception("⚠️ Débordement : {$montantBrut} versé, seulement {$montantUtilise} utilisé. Reliquat = {$reliquat} à reporter. Choisissez d'ouvrir un nouveau cycle ou de reporter.");
            }
        }
    }*/

    

private function enregistrerCotisationPanier($cotisationData, $zoneId, &$cycleTermine, Request $request)
{
    // Normaliser entrée
    if (is_string($cotisationData)) {
        $cotisationData = json_decode($cotisationData, true);
    }
    if (!is_array($cotisationData) || !isset($cotisationData['souscription_id'])) {
        throw new \Exception("Format de cotisation invalide");
    }

    // Démarrer transaction
    return DB::transaction(function () use ($cotisationData, $zoneId, &$cycleTermine, $request) {

        $souscription = Souscription::with('compte', 'membre', 'tontine')->findOrFail($cotisationData['souscription_id']);
        if (!$souscription->compte) {
            throw new \Exception("Aucun compte associé à cette souscription.");
        }

        // Vérifier cycle actif
        $cycleActuel = CycleTontine::find($souscription->compte->cycle_tontine_id);
        if (!$cycleActuel) {
            throw new \Exception("Aucun cycle actif trouvé pour cette souscription (compte id: {$souscription->compte->id}).");
        }
        if (now()->startOfDay()->greaterThan(Carbon::parse($cycleActuel->date_fin)->endOfDay())) {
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

        // Position actuelle (plafonnée à 31)
        $positionActuelle = min(31, $souscription->getPositionActuelle());
        $positionsRestantes = max(0, 31 - $positionActuelle);

        // Si plus de positions restantes
        /*if ($positionsRestantes <= 0) {
            if ($request->input('ouvrir_cycle') === 'oui' && now()->day < 22) {
                // création nouveau cycle -> méthode existante
                $nouveauCycle = $this->creerNouveauCycle($zoneId);
                $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
                $souscription->position = 0;
                $souscription->save();
                $positionActuelle = 0;
                $positionsRestantes = 31;
            } else {
                throw new \Exception("⚠️ Cycle déjà complet (31/31) pour {$souscription->membre->nom}. Merci d'ouvrir ou reporter le cycle.");
            }
        }*/
        if ($positionsRestantes <= 0) {
            if ($request->input('ouvrir_cycle') === 'oui') {
                if (now()->day < 22) {
                    // ✅ On ouvre un nouveau cycle directement
                    $nouveauCycle = $this->creerNouveauCycle($zoneId, $souscription, $request);

                    $positionActuelle   = 0;
                    $positionsRestantes = 31;

                } else {
                    // 🚧 Après le 22 → reporter
                    throw new \Exception("🚧 Cycle plein. Le reliquat sera automatiquement reporté au mois prochain.");
                }
            } else {
                throw new \Exception("⚠️ Cycle complet. Merci de planifier l’ouverture du prochain.");
            }
        }


        // Calcul des positions accordées à partir du montant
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

        // Gestion commission automatique
        // Si positionActuelle == 0 → première cotisation du cycle = commission
        $isCommission = ($positionActuelle == 0) ? 1 : 0;
        $montantCommission = $isCommission ? $mise : 0.0;

        // 1) Créditer le compte client avec montantUtilise moins commission (si commission)
        $netCrediter = $montantUtilise - $montantCommission;
        if ($netCrediter > 0) {
            $souscription->compte->increment('solde', $netCrediter);
        }

        // 2) Enregistrer la cotisation (correspond à la partie utilisée)
        $cot = Cotisation::create([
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

        // 3) Si commission due : enregistrer en table commissions + ecriture comptable si applic.
        if ($montantCommission > 0) {
            // Enregistrer traçage commission
            $commission = Commission::create([
                    'cotisation_id'   => $cot->id,
                    'souscription_id' => $souscription->id,
                    'compte_id'       => $souscription->compte->id,
                    'zone_id'         => $zoneId,
                    'user_id'         => auth()->id(), // ✅ le commercial en session
                    'montant'         => $montantCommission,
                    'date'            => now(),
                    'created_by'      => auth()->id(),
                    'note'            => 'Commission première position cycle',
            ]);

            // Optionnel : créditer un compte comptable "commissions" si tu as un plan comptable
            // Exemple : si tu as un modèle CompteComptable avec un enregistrement dédié aux commissions
            try {
                // Remplace l'ID ou la recherche par ta logique
                $compteCommission = CompteComptable::where('code', '701-COM')->first(); // adapte code
                if ($compteCommission) {
                    // Exemple d'incrémentation de solde (si tu stockes soldes par compte comptable)
                    $compteCommission->increment('solde', $montantCommission);

                    // On relie la commission au compte comptable
                    $commission->compte_comptable_id = $compteCommission->id;
                    $commission->save();

                    // Tu peux aussi créer une écriture de journal si tu as une table 'ecritures'
                    // Ecriture::create([...]);
                }
            } catch (\Throwable $ex) {
                // Ne pas bloquer la cotisation si la mise à jour comptable échoue
                Log::error("Erreur comptable commission: " . $ex->getMessage());
            }
        }

        // Mettre à jour la position de la souscription
        $souscription->position = min(31, $positionActuelle + $positionsAccordees);

        if ($souscription->position >= 31) {
            $cycleTermine = true;
            // ta méthode existante pour gérer cycle terminé (ouverture automatique, notifications...)
            $this->gererCycle($souscription, $zoneId, $request);
        }

        $souscription->save();

        // --- Gestion reliquat ---
        if ($reliquat > 0) {
            if ($request->input('ouvrir_cycle') === 'oui' && now()->day < 22) {
                // On ouvre nouveau cycle et on tente d'appliquer le reliquat
                $nouveauCycle = $this->creerNouveauCycle($zoneId);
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

                    // On crédite le compte du client (ici on ne gère pas de commission automatique sur nouveau cycle; si tu veux, applique même logique)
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
                // on refuse l'opération et on demande ouverture ou report
                throw new \Exception("⚠️ Débordement : {$montantBrut} versé, seulement {$montantUtilise} utilisé. Reliquat = {$reliquat} à reporter. Choisissez d'ouvrir un nouveau cycle ou de reporter.");
            }
        }

        // Retourner la cotisation enregistrée et éventuel flag
        return [
            'cotisation' => $cot,
            'commission' => $montantCommission,
            'reliquat' => $reliquat
        ];
    });
}



    /**
     * Gère la fin d'un cycle pour une souscription
     * - si la requête indique cotisation_apres_cycle + ouvrir_cycle===oui et jour < 22 => créer nouveau cycle et réinitialiser
     * - sinon planifier pour le mois prochain
     */
    private function gererCycle(Souscription $souscription, $zoneId, Request $request)
    {
        $souscription->statut = 'cycle_plein';
        $jour = now()->day;

        // Si front a indiqué explicitement qu'il s'agit d'une cotisation après cycle (pour traiter ouverture immédiate)
        if ($request->input('ouvrir_cycle') === "oui" && $jour < 22) {
            // si nouvelle mise fournie, on l'applique
            if ($request->filled('nouvelle_mise') && floatval($request->nouvelle_mise) > 0) {
                $souscription->mise = floatval(str_replace(',', '.', $request->nouvelle_mise));
            }
            $nouveauCycle = $this->creerNouveauCycle($zoneId);
            $souscription->position = 0;
            $souscription->statut = 'active';
            $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
        } else {
            // planifier pour mois prochain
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

   /* private function creerNouveauCycle($zoneId)
    {
        return CycleTontine::create([
            'zone_id' => $zoneId,
            'nom' => 'Cycle Auto ' . now()->format('d/m/Y H:i'),
            'annee_cycle' => now()->year,
            'mois_cycle' => (int) now()->format('Ym'),
            'date_debut' => now(),
            'date_fin' => now()->endOfMonth(),
        ]);
    }*/

   private function creerNouveauCycle($zoneId, $souscription, Request $request)
{
    $today = now();

    // 1️⃣ Clôturer automatiquement les anciens cycles
    CycleTontine::where('zone_id', $zoneId)
        ->where('date_fin', '<', $today->startOfDay())
        ->where('cloture', 0)
        ->update(['cloture' => 1]);

    // 2️⃣ Définir période du cycle du mois courant
    $dateDebut = $today->copy()->startOfMonth();
    $dateFin   = $today->copy()->endOfMonth();

    // 3️⃣ Vérifier si un cycle existe déjà ce mois-ci
    $nouveauCycle = CycleTontine::where('zone_id', $zoneId)
        ->where('date_debut', $dateDebut)
        ->where('date_fin', $dateFin)
        ->first();

    if (!$nouveauCycle) {
        $nouveauCycle = CycleTontine::create([
            'zone_id'    => $zoneId,
            'date_debut' => $dateDebut,
            'date_fin'   => $dateFin,
            'cloture'    => 0,
            'statut'     => 'actif',
        ]);
    }

    // 4️⃣ Réattacher la souscription au nouveau cycle
    $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);

    if ($request->input('changer_mise') === 'oui' && $request->filled('nouvelle_mise')) {
        $souscription->mise = floatval($request->input('nouvelle_mise'));
    }

    $souscription->position = 0;
    $souscription->statut   = 'active';
    $souscription->save();

    Log::info("✅ Nouveau cycle {$nouveauCycle->id} créé/attaché pour zone {$zoneId}, souscription {$souscription->id}");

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
