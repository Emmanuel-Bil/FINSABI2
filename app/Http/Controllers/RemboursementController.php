<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credit;
use App\Models\Echeancier;
use App\Models\Remboursement;

class RemboursementController extends Controller
{
    /**
     * Formulaire de remboursement
     */
    public function create(Credit $credit)
    {
        // Récupérer uniquement les échéances non payées
        $echeances = $credit->echeanciers()
            ->where('est_paye', 0)
            ->get()
            ->map(function ($e) {
                $e->montant_total = $e->capital + $e->interet; // calcul pour l’affichage
                return $e;
            });

        return view('remboursements.create', compact('credit', 'echeances'));
    }

    /**
     * Enregistrer un remboursement
     */
    public function store(Request $request, Credit $credit)
    {
        $request->validate([
            'numero_echeance' => 'required|integer',
            'date_paiement'   => 'required|date',
            'montant_total'   => 'required|numeric|min:0.01',
            'mode_paiement'   => 'required|string',
        ]);

        // Vérifier que l’échéance existe et n’est pas déjà payée
        $echeance = $credit->echeanciers()
            ->where('numero', $request->numero_echeance)
            ->where('est_paye', 0)
            ->firstOrFail();

        $principal = $echeance->capital;
        $interet   = $echeance->interet;
        $montantDu = $principal + $interet;

        // Sécurisation : éviter de payer un montant différent
        if (round($request->montant_total, 2) != round($montantDu, 2)) {
            return back()->with(
                'error',
                "Le montant à payer doit être exactement " . number_format($montantDu, 2, '.', ' ')
            );
        }

        // Créer le remboursement
        Remboursement::create([
            'credit_id'         => $credit->id,
            'numero_echeance'   => $echeance->numero,
            'date_paiement'     => $request->date_paiement,
            'montant_principal' => $principal,
            'montant_interet'   => $interet,
            'montant_total'     => $montantDu,
            'mode_paiement'     => $request->mode_paiement,
            'reference_paiement'=> $request->reference_paiement ?? uniqid("REM-"),
            'statut'            => 'valide'
        ]);

        // Marquer l’échéance comme payée
        $echeance->update(['est_paye' => 1]);

        return redirect()->route('remboursements.create', $credit)
                        ->with('success', "L'échéance n°{$echeance->numero} a été réglée avec succès.");
    }
}
