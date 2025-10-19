<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Souscription;
use App\Models\MiseCycle;
use App\Models\CycleTontine;
use App\Models\Alimentation;
use App\Models\CompteCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\CotisationsExport;
use Maatwebsite\Excel\Facades\Excel;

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
                $joursCotises = $s->cotisations()->count();
                $s->position = min($joursCotises + 1, 31);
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

        // Vérification du solde
        $totalDemandee = array_sum(array_map(fn($c) => floatval(str_replace(',', '.', $c['montant'] ?? 0)), $cotisations));
        $this->verifierSolde($zoneId, $totalDemandee);

        DB::beginTransaction();
        try {
            $cycleTermine = false;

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
        $nombrePositions = floor($montant / $mise);

        Cotisation::create([
            'souscription_id' => $souscription->id,
            'montant' => $montant,
            'date_cotisation' => now(),
            'valide' => true,
            'commercial_id' => auth()->id(),
            'note' => 'Ajout par formulaire panier',
        ]);

        // Vérification du cycle
        $cycleActuel = $souscription->compte->cycle_tontine_id;
        $tailleCycle = $souscription->tontine->taille_cycle ?? 31;
        $nbMises = MiseCycle::where('cycle_id', $cycleActuel)->count();
        if ($nbMises >= $tailleCycle) {
            $cycleComplet = true;
        }
    }

    private function enregistrerCotisationPanier(array $data, $zoneId, &$cycleTermine, Request $request)
    {
        $souscription = Souscription::with('compte')->findOrFail($data['souscription_id']);
        $montant = floatval(str_replace(',', '.', $data['montant'] ?? 0));
        if ($montant <= 0) throw new \Exception("Montant invalide pour la souscription {$souscription->id}");

        $commission = floatval($data['commission'] ?? 0);

        // 1) Débiter alimentation (avec verrouillage)
        Alimentation::where('zone_id', $zoneId)->lockForUpdate();
        Alimentation::debiterAlimentation($zoneId, $montant);

        // 2) Créditer compte
        $souscription->compte->increment('solde', $montant - $commission);

        // 3) Enregistrer cotisation
        \Log::info('Mise actuelle pour la souscription ' . $souscription->id, [
            'mise_actuelle' => $souscription->getMiseActuelle()
        ]);

        Cotisation::create([
            'souscription_id' => $souscription->id, // ✅ Ajouté
            'compte_id' => $souscription->compte->id,
            'montant' => $montant,
            'date_cotisation' => now(),
            'position' => floor($montant / max(1, $souscription->getMiseActuelle())),
            'operation_type_id' => $data['operation_type_id'] ?? 1,
            'note' => $data['note'] ?? 'Ajout panier',
        ]);


        // 4) Mise à jour des positions
        $mise = $souscription->getMiseActuelle();
        $positionsAccordees = floor($montant / max(1, $mise));
        $souscription->position += $positionsAccordees;

        // 5) Gestion cycle
        if ($souscription->position >= 31) {
            $cycleTermine = true;
            $this->gererCycle($souscription, $zoneId, $request);
        }

        $souscription->save();
    }

    private function gererCycle(Souscription $souscription, $zoneId, Request $request)
    {
        $souscription->statut = 'cycle_plein';
        $jour = now()->day;

        if ($request->has('cotisation_apres_cycle')) {
            if ($jour < 25 && $request->ouvrir_cycle === "oui") {
                if ($request->filled('nouvelle_mise') && floatval($request->nouvelle_mise) > 0) {
                    $souscription->mise = floatval($request->nouvelle_mise);
                }
                $nouveauCycle = $this->creerNouveauCycle($zoneId);
                $souscription->position = 0;
                $souscription->statut = 'active';
                $souscription->compte->update(['cycle_tontine_id' => $nouveauCycle->id]);
            } else {
                $this->planifierCycleMoisProchain($souscription, $zoneId);
            }
        }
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

    private function creerNouveauCycle($zoneId)
    {
        return CycleTontine::create([
            'zone_id' => $zoneId,
            'nom' => 'Cycle Auto ' . now()->format('d/m/Y H:i'),
            'annee_cycle' => now()->year,
            'mois_cycle' => (int) now()->format('Ym'),
            'date_debut' => now(),
            'date_fin' => now()->endOfMonth(),
        ]);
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
