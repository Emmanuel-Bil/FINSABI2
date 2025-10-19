<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Retrait;
use App\Models\Ecriture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class RetraitController extends Controller
{
    public function create()
    {
        return view('retraits.create');
    }

    public function store(Request $request)
{
    \Log::info('📨 Données reçues pour retrait', $request->all());
    $request->validate([
        'compte_id' => 'required|exists:comptes,id',
        'montant'   => 'required|numeric|min:100',
        'motif'     => 'nullable|string|max:255',
    ]);

    $compte = Compte::with('membre')->findOrFail($request->compte_id);

    // Vérifier le solde disponible
    if ($compte->solde < $request->montant) {
        return back()->with('error', '❌ Solde insuffisant pour effectuer ce retrait.');
    }

    $retrait = DB::transaction(function () use ($compte, $request) {
        // 1. Création du retrait
        $retrait = Retrait::create([
            'compte_id'    => $compte->id,
            'montant'      => $request->montant,
            'motif'        => $request->motif,
            'date_retrait' => now(),
        ]);

        // 2. Mise à jour du solde
        $compte->decrement('solde', $request->montant);

        // 3. Référence comptable
        $ref = 'RETRAIT-' . now()->format('YmdHis');

        // 4. Écritures comptables
        // Crédit : Caisse
        Ecriture::create([
            'date'                => now(),
            'reference'           => $ref,
            'journal_id'          => 1, // Journal de caisse
            'compte_comptable_id' => 1, // Caisse
            'sens'                => 'C',
            'montant'             => $request->montant,
            'libelle'             => "Retrait de {$compte->membre->nom} {$compte->membre->prenom}",
        ]);

        // Débit : Compte client
        Ecriture::create([
            'date'                => now(),
            'reference'           => $ref,
            'journal_id'          => 1, // Journal de caisse
            'compte_comptable_id' => 2, // Compte client
            'sens'                => 'D',
            'montant'             => $request->montant,
            'libelle'             => "Retrait de {$compte->membre->nom} {$compte->membre->prenom}",
        ]);

        return $retrait; // Retourner l'objet retrait
    });

    return redirect()->route('retraits.recu', $retrait->id);
}

    public function recu(Retrait $retrait)
    {
        $pdf = Pdf::loadView('retraits.recu', compact('retrait'))
                ->setPaper('a5', 'landscape');

        return $pdf->stream('recu_retrait_' . $retrait->id . '.pdf');
    }


}
