<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use Illuminate\Http\Request;
use App\Models\Membre;
use App\Models\Moral;
use App\Models\Compte;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class CreditController extends Controller
{
    public function index()
    {
        $credits = Credit::with(['membre', 'membreMoral', 'compte'])->latest()->paginate(20);
        return view('credits.index', compact('credits'));
    }

    public function create()
    {
        $membres = Membre::all();
        $membresMoraux = Moral::all();
        $comptes = Compte::all(); // 📌 Pour choisir le compte lié

        return view('credits.create', compact('membres', 'membresMoraux', 'comptes'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'membre_id'        => 'nullable|exists:membres,id',
        'membre_moral_id'  => 'nullable|exists:membres_moraux,id',
        'compte_id'        => 'required|exists:comptes,id',
        'type_credit'      => 'required|in:ordinaire,credit1+1,kpekpedehun,credit_scolaire,autre',
        'type_interet'     => 'required|in:lineaire,degressif',
        'montant_demande'  => 'required|numeric|min:0',
        'taux_interet'     => 'required|numeric|min:0',
        'duree'            => 'required|integer|min:1',
        'periodicite'      => 'required|in:hebdomadaire,mensuel,trimestriel,semestriel,unique',
        'objet_credit'     => 'nullable|string|max:255',
        'date_deblocage'   => 'nullable|date',
    ]);

    if (empty($validated['membre_id']) && empty($validated['membre_moral_id'])) {
        return back()->withErrors(['emprunteur' => 'Veuillez sélectionner un membre ou un membre moral.']);
    }
    if (!empty($validated['membre_id']) && !empty($validated['membre_moral_id'])) {
        return back()->withErrors(['emprunteur' => 'Veuillez sélectionner seulement un type d’emprunteur.']);
    }

    $credit = DB::transaction(function () use ($validated, $request) {
        $datePart = now()->format('ymd');
        $lastCredit = Credit::lockForUpdate()
            ->whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $increment = $lastCredit
            ? str_pad(intval(substr($lastCredit->numero_dossier, -5)) + 1, 5, '0', STR_PAD_LEFT)
            : str_pad(1, 5, '0', STR_PAD_LEFT);

        $numeroDossier = "CR-{$datePart}-{$increment}";

        $montant = $validated['montant_demande'];
        $duree   = $validated['duree'];
        $taux    = $validated['taux_interet'] / 100;

        $frais_dossier   = $montant * 0.015;
        $assurance       = $montant * 0.0007 * $duree;
        $epargne_nantie  = $montant * 0.3;

        $dateDeblocage = $validated['date_deblocage'] ?? now();
        $dateDerniereEcheance = Carbon::parse($dateDeblocage)->addMonths($duree);

        // Création du crédit (montant_interet & montant_total seront mis à jour après)
        $credit = Credit::create(array_merge($validated, [
            'numero_dossier'         => $numeroDossier,
            'frais_dossier'          => $frais_dossier,
            'epargne_nantie'         => $epargne_nantie,
            'date_premiere_echeance' => $dateDeblocage,
            'date_derniere_echeance' => $dateDerniereEcheance,
            'statut'                 => 'en_attente',
        ]));

        // Assurance
        $credit->assurances()->create([
            'montant'          => $assurance,
            'date_debut'       => $dateDeblocage,
            'nombre_echeances' => $duree,
        ]);

        // ✅ Génération du tableau d’amortissement
        $capitalRestant = $montant;
        $tauxMensuel = $taux / 12;
        $mode = $validated['type_interet'];

        $totalInterets = 0;

        for ($i = 1; $i <= $duree; $i++) {
            $dateEcheance = Carbon::parse($dateDeblocage)->addMonths($i);

            if ($mode === 'lineaire') {
                $capital = $montant / $duree;
                $interet = $capitalRestant * $tauxMensuel;
                $montantEcheance = $capital + $interet;
            } else {
                $mensualite = $montant * $tauxMensuel / (1 - pow(1 + $tauxMensuel, -$duree));
                $interet = $capitalRestant * $tauxMensuel;
                $capital = $mensualite - $interet;
                $montantEcheance = $mensualite;
            }

            $capitalRestant -= $capital;
            $totalInterets += $interet;

            $credit->echeanciers()->create([
                'numero'           => $i,
                'date_echeance'    => $dateEcheance,
                'capital'          => round($capital, 2),
                'interet'          => round($interet, 2),
                'montant_echeance' => round($montantEcheance, 2),
                'montant_restant'  => max(round($capitalRestant, 2), 0),
            ]);
        }

        // ✅ Mise à jour du crédit avec totaux
        $credit->update([
            'montant_interet' => round($totalInterets, 2),
            'montant_total'   => round($montant + $totalInterets, 2),
        ]);

        return $credit;
    });

    return redirect()->route('credits.index')
        ->with('success', "Crédit {$credit->numero_dossier} créé avec succès et échéancier généré.");
}


    public function show(Credit $credit)
    {
        $credit->load([
            'membre',
            'membreMoral',
            'compte',      // 📌 Important pour afficher le compte lié
            'garanties',
            'cautions',
            'assurances',
        ]);

        return view('credits.show', compact('credit'));
    }

    public function edit(Credit $credit)
    {
        // 📌 Vérifier si le crédit est débloqué
        if ($credit->statut === 'debloqué') {
            return redirect()->route('credits.index')
                ->with('error', 'Un crédit débloqué ne peut plus être modifié.');
        }

        $membres = Membre::all();
        $membresMoraux = Moral::all();
        $comptes = Compte::all(); // 📌 pour afficher dans le select

        return view('credits.edit', compact('credit', 'membres', 'membresMoraux', 'comptes'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'membre_id'       => 'nullable|exists:membres,id',
            'membre_moral_id' => 'nullable|exists:membres_moraux,id',
            'compte_id'       => 'nullable|exists:comptes,id', // 📌 Nouveau
            'type_credit'     => 'required|string|max:255',
            'type_interet'    => 'required|string|max:255',
            'montant_demande' => 'required|numeric|min:0',
            'taux_interet'    => 'required|numeric|min:0',
            'duree'           => 'required|integer|min:1',
            'periodicite'     => 'required|string|max:255',
            'objet_credit'    => 'nullable|string',
            'date_demande'    => 'required|date',
            'date_decaissement' => 'nullable|date',
            'etat'            => 'nullable|string|max:255',
        ]);

        $credit = Credit::findOrFail($id);
        $credit->update($validated);

        // Sync relations
        $credit->garanties()->sync($request->garanties ?? []);
        $credit->cautions()->sync($request->cautions ?? []);
        $credit->assurances()->sync($request->assurances ?? []);

        return redirect()->route('credits.index')->with('success', 'Crédit mis à jour avec succès');
    }

    public function genererTableauAmortissement(Request $request, $id)
    {
            $credit = Credit::findOrFail($id);

            $montant = $credit->montant; // Montant du prêt
            $taux = $credit->taux_interet / 100 ; // Ex: 5% => 0.05
            $nbMensualites = $credit->duree; // en mois
            $mode = $request->input('mode', 'lineaire'); // "lineaire" ou "degressif"

            $tableau = [];
            $capitalRestant = $montant;

            // Taux mensuel
            $tauxMensuel = $taux / 12;

            for ($i = 1; $i <= $nbMensualites; $i++) {
                if ($mode === 'lineaire') {
                    // Capital constant, intérêts décroissants
                    $partCapital = $montant / $nbMensualites;
                    $interet = $capitalRestant * $tauxMensuel;
                    $mensualite = $partCapital + $interet;
                } elseif ($mode === 'degressif') {
                    // Annuités constantes
                    $mensualite = $montant * $tauxMensuel / (1 - pow(1 + $tauxMensuel, -$nbMensualites));
                    $interet = $capitalRestant * $tauxMensuel;
                    $partCapital = $mensualite - $interet;
                }

                $capitalRestant -= $partCapital;

                $tableau[] = [
                    'periode' => $i,
                    'capital' => round($partCapital, 2),
                    'interet' => round($interet, 2),
                    'mensualite' => round($mensualite, 2),
                    'capital_restant' => round(max($capitalRestant, 0), 2),
                ];
            }

            // Si l’utilisateur veut du JSON (ex: API / AJAX)
            if ($request->wantsJson()) {
                return response()->json([
                    'credit_id' => $credit->id,
                    'mode' => $mode,
                    'tableau' => $tableau
                ]);
            }

            // Sinon, on renvoie vers une vue Blade
            return view('credits.amortissement', compact('credit', 'tableau', 'mode'));
    }
        public function destroy(Credit $credit)
        {
            if ($credit->statut === 'debloqué') {
                return redirect()->route('credits.index')
                    ->with('error', 'Impossible de supprimer un crédit débloqué.');
            }

            $credit->delete();

            return redirect()->route('credits.index')
                ->with('success', 'Crédit supprimé.');
        }

      

    public function debloquer($id)
{
    return DB::transaction(function () use ($id) {
        $credit = Credit::with('compte')->findOrFail($id);

        if ($credit->statut === 'debloqué') {
            return redirect()->route('credits.index')
                ->with('error', '⚠️ Ce crédit a déjà été débloqué.');
        }

        if (!$credit->compte) {
            return redirect()->route('credits.index')
                ->with('error', '⚠️ Ce crédit n’est lié à aucun compte.');
        }

        $credit->update([
            'statut'        => 'en_cours',
            'date_deblocage'=> now(),
        ]);

        $compte = $credit->compte;
        $compte->increment('solde', $credit->montant_demande);

        $credit->historiques()->create([
            'type'       => 'Déblocage',
            'montant'    => $credit->montant_demande,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ---- Génération du tableau d’amortissement ----
        $capital = $credit->montant_demande;
        $tauxMensuel = $credit->taux_interet / 100 / 12;
        $nbMois = $credit->duree;

        $credit->echeanciers()->delete();

        $mensualite = $tauxMensuel > 0
            ? $capital * ($tauxMensuel * pow(1 + $tauxMensuel, $nbMois)) / (pow(1 + $tauxMensuel, $nbMois) - 1)
            : $capital / $nbMois;

        $date = Carbon::parse($credit->date_deblocage);
        $montantRestant = $capital;

        $totalInterets = 0;

        for ($i = 1; $i <= $nbMois; $i++) {
            $interet = $montantRestant * $tauxMensuel;
            $partCapital = $mensualite - $interet;
            $montantRestant -= $partCapital;
            $totalInterets += $interet;

            $credit->echeanciers()->create([
                'numero'           => $i,
                'date_echeance'    => $date->copy()->addMonths($i),
                'capital'          => round($partCapital, 2),
                'interet'          => round($interet, 2),
                'montant_echeance' => round($mensualite, 2),
                'montant_restant'  => round(max($montantRestant, 0), 2),
            ]);
        }

        // ✅ Mise à jour du crédit avec totaux
        $credit->update([
            'montant_interet' => round($totalInterets, 2),
            'montant_total'   => round($capital + $totalInterets, 2),
        ]);

        return redirect()
            ->route('credits.index')
            ->with('success', "✅ Crédit {$credit->numero_dossier} débloqué et échéancier généré avec succès. 
                Nouveau solde du compte : " . number_format($compte->solde, 0, ',', ' ') . " F.");
    });
}


    public function showDebloquer(Credit $credit)
    {
        // Charger le compte et le membre
        $credit->load('compte', 'membre', 'membreMoral');

        return view('credits.debloquer', compact('credit'));
    }

    public function amortissement(Credit $credit)
    {
        // Charger les échéanciers liés
        $credit->load('echeanciers');

        return view('credits.amortissement', compact('credit'));
    }

    

    public function exportEcheancierPdf(Credit $credit)
    {
        $echeances = $credit->echeanciers()->orderBy('numero')->get();

        $pdf = Pdf::loadView('credits.echeancier_pdf', [
            'credit'    => $credit,
            'echeances' => $echeances,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("Echeancier-{$credit->numero_dossier}.pdf");
    }




}
