<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cotisation;
use App\Models\Compte;
use App\Models\Depot;
use App\Models\Ecriture;
use App\Models\CompteComptable;
use App\Models\Souscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;



class DepotController extends Controller
{
    public function index()
    {
        return view('depots.index');
    }

    public function ajaxRechercher(Request $request): JsonResponse
{
    $compte = Compte::with(['membre', 'membreMoral'])
        ->where('numero_compte', $request->numero_compte)
        ->first();

    if (!$compte) {
        return response()->json(['error' => 'Compte introuvable'], 404);
    }

    // Si compte lié à un membre physique
    if ($compte->membre) {
        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'solde' => number_format($compte->solde, 2),
            'type' => $compte->type,
            'categorie' => 'physique',
            'nom' => $compte->membre->nom,
            'prenom' => $compte->membre->prenom,
            'numero_carte' => $compte->membre->numero_carte,
            'date_naissance' => $compte->membre->date_naissance,
            'date_emission' => $compte->membre->date_emission,
            'date_expiration' => $compte->membre->date_expiration,
            'photo' => $compte->membre->photo,
        ]);
    }

    // Si compte lié à un membre moral (société)
    if ($compte->membreMoral) {
        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'solde' => number_format($compte->solde, 2),
            'type' => $compte->type,
            'categorie' => 'moral',
            'raison_sociale' => $compte->membreMoral->raison_sociale,
            'rccm' => $compte->membreMoral->rccm,
            'email' => $compte->membreMoral->email,
            'date_creation' => $compte->membreMoral->date_creation,
        ]);
    }

    return response()->json(['error' => 'Aucun membre associé à ce compte'], 404);
}


    public function ajaxStore(Request $request): JsonResponse
    {
        $request->validate([
            'compte_id' => 'required|exists:comptes,id',
            'billetage' => 'required|array|min:1',
            'billetage.*.valeur' => 'required|integer|min:1',
            'billetage.*.quantite' => 'required|integer|min:1',
            'motif' => 'nullable|string',
        ]);

        $totalMontant = collect($request->billetage)->sum(function($item) {
            return $item['valeur'] * $item['quantite'];
        });

        if ($totalMontant <= 0) {
            return response()->json(['error' => 'Montant invalide'], 422);
        }

        $compte = Compte::findOrFail($request->compte_id);

        $depot = Depot::create([
            'compte_id' => $compte->id,
            'montant' => $totalMontant,
            'date_depot' => now(),
            'motif' => $request->motif,
        ]);

        $compte->solde += $totalMontant;
        $compte->save();

        $membre = $compte->membre ?? $compte->membreMoral;
        $pdf = Pdf::loadView('depots.recu', compact('depot', 'compte', 'membre'));

        /*$membre = $compte->membre;
        $pdf = Pdf::loadView('depots.recu', compact('depot', 'compte', 'membre'));*/

        $filename = 'recu_depot_' . now()->format('Ymd_His') . '.pdf';
        Storage::put('public/depots/' . $filename, $pdf->output());

        return response()->json([
            'message' => 'Dépôt effectué avec succès',
            'new_solde' => number_format($compte->solde, 2),
            'pdf_url' => asset('storage/depots/' . $filename)
        ]);
    }
}
