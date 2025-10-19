<?php

namespace App\Http\Controllers;

use App\Models\Credit;
use Illuminate\Http\Request;
use App\Models\Membre;
use App\Models\Moral;
use Illuminate\Support\Facades\DB;

class CreditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $credits = Credit::with(['membre', 'membreMoral'])->latest()->paginate(20);
        return view('credits.index', compact('credits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $membres = Membre::all();
        $membresMoraux = Moral::all();
        return view('credits.create', compact('membres', 'membresMoraux'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'membre_id'        => 'nullable|exists:membres,id',
            'membre_moral_id'  => 'nullable|exists:membres_moraux,id',
            'type_interet'     => 'required|in:lineaire,degressif',
            'montant_demande'  => 'required|numeric|min:0',
            'taux_interet'     => 'required|numeric|min:0',
            'duree'            => 'required|integer|min:1',
            'periodicite'      => 'required|in:hebdomadaire,mensuel,trimestriel,semestriel,unique',
            'objet_credit'     => 'nullable|string|max:255',
            'frais_dossier'    => 'nullable|numeric|min:0',
            'epargne_nantie'   => 'nullable|numeric|min:0',
            'date_deblocage'   => 'nullable|date',
        ]);

        // ⚡ Contrainte XOR : soit membre_id soit membre_moral_id
        if (empty($validated['membre_id']) && empty($validated['membre_moral_id'])) {
            return back()->withErrors(['emprunteur' => 'Veuillez sélectionner un membre ou un membre moral.']);
        }
        if (!empty($validated['membre_id']) && !empty($validated['membre_moral_id'])) {
            return back()->withErrors(['emprunteur' => 'Veuillez sélectionner seulement un type d’emprunteur.']);
        }

        // ⚡ Transaction pour éviter les doublons
        $credit = DB::transaction(function () use ($validated) {

            // Génération du numéro de dossier unique
            $datePart = now()->format('ymd'); // ex : 250826

            $lastCredit = Credit::lockForUpdate()
                ->whereDate('created_at', now()->toDateString())
                ->orderBy('id', 'desc')
                ->first();

            if ($lastCredit) {
                $lastIncrement = intval(substr($lastCredit->numero_dossier, -5));
                $increment = str_pad($lastIncrement + 1, 5, '0', STR_PAD_LEFT);
            } else {
                $increment = str_pad(1, 5, '0', STR_PAD_LEFT);
            }

            $numeroDossier = "CR-{$datePart}-{$increment}";

            // Création du crédit
            return Credit::create(array_merge($validated, [
                'numero_dossier' => $numeroDossier,
            ]));
        });

        return redirect()->route('credits.index', $credit)
            ->with('success', "Crédit {$credit->numero_dossier} créé avec succès.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Credit $credit)
    {
        $credit->load(['membre', 'membreMoral']);
        return view('credits.show', compact('credit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Credit $credit)
    {
        $membres = Membre::all();
        $membresMoraux = Moral::all();
        return view('credits.edit', compact('credit', 'membres', 'membresMoraux'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Credit $credit)
    {
        $validated = $request->validate([
            'type_interet'     => 'required|in:lineaire,degressif',
            'montant_demande'  => 'required|numeric|min:1000',
            'taux_interet'     => 'required|numeric|min:0',
            'duree'            => 'required|integer|min:1',
            'periodicite'      => 'required|in:hebdomadaire,mensuel,trimestriel,semestriel,unique',
            'objet_credit'     => 'nullable|string',
            'frais_dossier'    => 'nullable|numeric|min:0',
            'epargne_nantie'   => 'nullable|numeric|min:0',
            'date_deblocage'   => 'nullable|date',
            'date_premiere_echeance' => 'nullable|date',
            'date_derniere_echeance' => 'nullable|date',
            'statut'           => 'required|in:en_cours,solde,retard,rejete',
        ]);

        $credit->update($validated);

        return redirect()->route('credits.show', $credit)->with('success', 'Crédit mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Credit $credit)
    {
        $credit->delete();
        return redirect()->route('credits.index')->with('success', 'Crédit supprimé.');
    }
}
