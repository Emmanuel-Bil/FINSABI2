<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compte;
use App\Models\Membre;

class RetraitController extends Controller
{

    public function create()
    {
        return view('retraits.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'compte_id' => 'required|exists:comptes,id',
        'montant' => 'required|numeric|min:100',
        'motif' => 'nullable|string|max:255',
    ]);

    $compte = Compte::with('membre')->findOrFail($request->compte_id);

    if ($compte->solde < $request->montant) {
        return back()->with('error', 'Solde insuffisant');
    }

    DB::transaction(function () use ($compte, $request) {
        $retrait = Retrait::create([
            'compte_id' => $compte->id,
            'montant' => $request->montant,
            'motif' => $request->motif,
            'date_retrait' => now(),
        ]);

        $compte->decrement('solde', $request->montant);

        // 🔁 Moteur de comptabilisation
        app(\App\Services\ComptabilisationService::class)->comptabiliser('retrait_' . $compte->type, [
            'compte' => $compte,
            'montant' => $request->montant,
            'libelle' => "Retrait de {$compte->membre->nom} {$compte->membre->prenom}",
            'reference' => 'RETR-' . now()->format('YmdHis'),
        ]);
    });

    return back()->with('success', '✅ Retrait effectué et enregistré');
}

}
