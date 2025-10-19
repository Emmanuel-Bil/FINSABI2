<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credit;
use App\Models\Echeancier;
use App\Models\Remboursement;

class RemboursementController extends Controller
{
    public function create(Credit $credit)
    {
        // Récupérer les échéances non payées
        $echeances = $credit->echeanciers()->where('est_paye', 0)->get();

        return view('remboursements.create', compact('credit', 'echeances'));
    }

    public function store(Request $request, Credit $credit)
    {
        $request->validate([
            'numero_echeance' => 'required|integer',
            'date_paiement'   => 'required|date',
            'montant_total'   => 'required|numeric|min:0.01',
            'mode_paiement'   => 'required|string',
        ]);

        Remboursement::create([
            'credit_id'        => $credit->id,
            'numero_echeance'  => $request->numero_echeance,
            'date_paiement'    => $request->date_paiement,
            'montant_principal'=> $request->montant_principal ?? 0,
            'montant_interet'  => $request->montant_interet ?? 0,
            'montant_total'    => $request->montant_total,
            'mode_paiement'    => $request->mode_paiement,
            'reference_paiement' => $request->reference_paiement,
            'statut'           => 'valide'
        ]);

        return redirect()->route('remboursements.create', $credit)->with('success', 'Remboursement enregistré avec succès.');
    }
}
