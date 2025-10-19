<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Paiement;
use App\Models\CompteComptable;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaiementController extends Controller
{
    public function showFacture($facture_id)
    {
        $facture = Facture::with(['membre', 'ligneFactures'])->findOrFail($facture_id);
        $comptes = CompteComptable::all();

        return view('paiement.form', compact('facture', 'comptes'));
    }


    public function show($facture_id)
    {
        $facture = Facture::with(['membre', 'ligneFactures'])->findOrFail($facture_id);
        $paiements = Paiement::where('facture_id', $facture_id)->get();
        $comptes_comptables = CompteComptable::all();

        return view('paiements.show', compact('facture', 'paiements', 'comptes_comptables'));
    }


    /*public function store(Request $request)
    {
        $validated = $request->validate([
            'facture_id' => 'required|exists:factures,id',
            'membre_id' => 'required|exists:membres,id',
            'date_paiement' => 'required|date',
            'montant' => 'required|numeric|min:1',
            'mode_paiement' => 'required|string',
            'reference' => 'required|string|unique:paiements,reference',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
            'note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Création du paiement
            $paiement = new Paiement();
            $paiement->facture_id = $validated['facture_id'];
            $paiement->membre_id = $validated['membre_id'];
            $paiement->date_paiement = $validated['date_paiement'];
            $paiement->montant = $validated['montant'];
            $paiement->mode_paiement = $validated['mode_paiement'];
            $paiement->reference = $validated['reference'];
            $paiement->note = $validated['note'] ?? null;
            $paiement->valide = true;
            $paiement->compte_comptable_id = $validated['compte_comptable_id'];
            $paiement->save();

            // Mise à jour de la facture si totalement réglée
            $facture = Facture::find($validated['facture_id']);
            if ($paiement->montant >= $facture->montant_total) {
                $facture->est_regle = true;
                $facture->save();
            }

            DB::commit();

            return redirect()->route('comptes.index')
                ->with('success', '✅ Paiement enregistré avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', '❌ Erreur lors du paiement : ' . $e->getMessage());
        }
    }*/

    

public function store(Request $request)
{
    $request->validate([
        'facture_id' => 'required|exists:factures,id',
        'date_paiement' => 'required|date',
        'montant' => 'required|numeric|min:1',
        'mode_paiement' => 'required|string',
        'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        'note' => 'nullable|string',
    ]);

    // ⚡ Vérification : il faut AU MOINS un des deux
    if (!$request->filled('membre_id') && !$request->filled('membre_moral_id')) {
        return back()->with('error', '❌ Aucun membre associé à ce paiement.');
    }

    DB::beginTransaction();

    try {
        // ✅ Génération de la référence automatique
        $mois = now()->format('m');
        $annee = now()->format('y');
        $prefix = "PAY{$mois}{$annee}-";

        $last = Paiement::where('reference', 'like', $prefix . '%')
            ->orderBy('reference', 'desc')
            ->first();

        $increment = $last ? ((int)substr($last->reference, -5)) + 1 : 1;
        $reference = $prefix . str_pad($increment, 5, '0', STR_PAD_LEFT);

        // ✅ Création du paiement
        $paiement = Paiement::create([
            'facture_id'        => $request->facture_id,
            'membre_id'         => $request->membre_id ?? null,
            'membre_moral_id'   => $request->membre_moral_id ?? null,
            'date_paiement'     => $request->date_paiement,
            'montant'           => $request->montant,
            'mode_paiement'     => $request->mode_paiement,
            'reference'         => $reference,
            'valide'            => true,
            'note'              => $request->note,
            'compte_comptable_id' => $request->compte_comptable_id,
        ]);

        // ✅ Vérification si facture est totalement réglée
        $totalPaye = Paiement::where('facture_id', $request->facture_id)->sum('montant');
        $facture = $paiement->facture;

        if ($totalPaye >= $facture->montant_total) {
            $facture->est_regle = true;
            $facture->save();
        }

        /*// ✅ Mise à jour du solde du compte associé à la facture
        if ($facture->compte) {
            $facture->compte->solde += $paiement->montant;
            $facture->compte->save();
        }*/

        DB::commit();

        return redirect()->back()->with('success', '✅ Paiement enregistré avec référence ' . $reference);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', '❌ Erreur : ' . $e->getMessage());
    }
}




}
