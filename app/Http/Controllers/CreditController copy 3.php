<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use Illuminate\Http\Request;
use App\Models\Membre;
use App\Models\Moral;
use App\Models\Compte;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
            'compte_id'        => 'required|exists:comptes,id', // 📌 désormais obligatoire
            'type_credit'      => 'required|in:ordinaire,credit1+1,kpekpedehun,credit_scolaire,autre',
            'type_interet'     => 'required|in:lineaire,degressif',
            'montant_demande'  => 'required|numeric|min:0',
            'taux_interet'     => 'required|numeric|min:0',
            'duree'            => 'required|integer|min:1',
            'periodicite'      => 'required|in:hebdomadaire,mensuel,trimestriel,semestriel,unique',
            'objet_credit'     => 'nullable|string|max:255',
            'date_deblocage'   => 'nullable|date',

            // Garanties
            'garanties'          => 'nullable|array',
            'garanties.*.type'   => 'required_with:garanties|string|max:255',
            'garanties.*.valeur' => 'nullable|string|max:255',

            // Cautions
            'cautions'                => 'nullable|array',
            'cautions.*.nom'          => 'required_with:cautions|string|max:255',
            'cautions.*.prenom'       => 'nullable|string|max:255',
            'cautions.*.numero_piece' => 'nullable|string|max:50',
            'cautions.*.adresse'      => 'nullable|string|max:255',
            'cautions.*.contact'      => 'nullable|string|max:50',
        ]);

        // Vérification XOR emprunteur
        if (empty($validated['membre_id']) && empty($validated['membre_moral_id'])) {
            return back()->withErrors(['emprunteur' => 'Veuillez sélectionner un membre ou un membre moral.']);
        }
        if (!empty($validated['membre_id']) && !empty($validated['membre_moral_id'])) {
            return back()->withErrors(['emprunteur' => 'Veuillez sélectionner seulement un type d’emprunteur.']);
        }

        // Transaction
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

            $frais_dossier   = $montant * 0.015;
            $assurance       = $montant * 0.0007 * $duree;
            $epargne_nantie  = $montant * 0.3;

            // 📌 Création du crédit avec compte_id inclus
            $credit = Credit::create(array_merge($validated, [
                'numero_dossier' => $numeroDossier,
                'frais_dossier'  => $frais_dossier,
                'epargne_nantie' => $epargne_nantie,
            ]));

            // Garanties
            if ($request->filled('garanties')) {
                foreach ($request->garanties as $g) {
                    $credit->garanties()->create($g);
                }
            }

            // Cautions
            if ($request->filled('cautions')) {
                foreach ($request->cautions as $c) {
                    $credit->cautions()->create($c);
                }
            }

            // Assurance
            $credit->assurances()->create([
                'montant'          => $assurance,
                'date_debut'       => $credit->date_deblocage ?? now(),
                'nombre_echeances' => $duree,
            ]);

            return $credit;
        });

        return redirect()->route('credits.index')
            ->with('success', "Crédit {$credit->numero_dossier} créé avec succès.");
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
            $taux = $credit->taux_interet / 100; // Ex: 5% => 0.05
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
                $credit->delete();
                return redirect()->route('credits.index')->with('success', 'Crédit supprimé.');
            }
      

    public function debloquer($id)
    {
        $credit = Credit::with('compte')->findOrFail($id);

        // Vérifier que le crédit est en attente
        if ($credit->statut !== 'en_attente') {
            return back()->with('error', 'Ce crédit n’est pas en attente de déblocage.');
        }

        // Vérifier si la date de déblocage est atteinte
        if ($credit->date_deblocage && now()->lt($credit->date_deblocage)) {
            return back()->with('error', 'La date de déblocage n’est pas encore atteinte.');
        }

        if (!$credit->compte_id) {
            return back()->with('error', 'Aucun compte n’est lié à ce crédit.');
        }

        DB::transaction(function () use ($credit) {
            // Créditer le compte lié
            $credit->compte->increment('solde', $credit->montant_demande);

            // Mettre à jour le crédit
            $credit->update([
                'statut' => 'en_cours',
                'date_deblocage' => now(),
            ]);

            // Historique : utiliser les champs définis dans ta migration
            DB::table('credit_historiques')->insert([
                'credit_id'  => $credit->id,
                'montant'    => $credit->montant_demande,
                'type'       => 'déblocage', // correspond au champ défini
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('credits.show', $credit->id)
            ->with('success', "Le crédit {$credit->numero_dossier} a été débloqué et le compte {$credit->compte->numero} crédité.");
    }


    public function showDebloquer(Credit $credit)
    {
        // Charger le compte du membre
        $credit->load('compte', 'membre', 'membreMoral');

        return view('credits.debloquer', compact('credit'));
    }




}
