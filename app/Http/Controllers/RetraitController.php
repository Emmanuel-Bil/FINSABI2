<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Retrait;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class RetraitController extends Controller
{
    public function index()
    {
        return view('retraits.index');
    }

    public function ajaxRechercher(Request $request): JsonResponse
    {
        $compte = Compte::with(['membre', 'membreMoral'])
            ->where('numero_compte', $request->numero_compte)
            ->first();

        if (!$compte) {
            return response()->json(['error' => 'Compte introuvable'], 404);
        }

        // Déterminer si c’est un membre physique ou moral
        if ($compte->membre) {
            $nom = $compte->membre->nom;
            $prenom = $compte->membre->prenom;
            $raison_sociale = null;
            $numero_carte = $compte->membre->numero_carte;
            $date_naissance = $compte->membre->date_naissance;
            $date_emission = $compte->membre->date_emission;
            $date_expiration = $compte->membre->date_expiration;
            $photo = $compte->membre->photo;
        } else {
            $nom = null;
            $prenom = null;
            $raison_sociale = $compte->membreMoral->raison_sociale ?? 'N/A';
            $numero_carte = null;
            $date_naissance = null;
            $date_emission = null;
            $date_expiration = null;
            $photo = null;
        }

        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'solde' => number_format($compte->solde, 2),
            'type' => $compte->type,
            'nom' => $nom,
            'prenom' => $prenom,
            'raison_sociale' => $raison_sociale,
            'numero_carte' => $numero_carte,
            'date_naissance' => $date_naissance,
            'date_emission' => $date_emission,
            'date_expiration' => $date_expiration,
            'photo' => $photo,
        ]);
    }

    public function ajaxStore(Request $request): JsonResponse
    {
        $request->validate([
            'compte_id' => 'required|exists:comptes,id',
            'montant' => 'required|numeric|min:1',
            'motif' => 'nullable|string',
        ]);

        $compte = Compte::with(['membre', 'membreMoral'])->findOrFail($request->compte_id);

        if ($request->montant > $compte->solde) {
            return response()->json(['error' => 'Solde insuffisant'], 422);
        }

        $retrait = Retrait::create([
            'compte_id' => $compte->id,
            'montant' => $request->montant,
            'date_retrait' => now(),
            'motif' => $request->motif,
        ]);

        $compte->solde -= $request->montant;
        $compte->save();

        // Déterminer le titulaire
        $titulaire = $compte->membre 
            ? $compte->membre->nom . ' ' . $compte->membre->prenom 
            : ($compte->membreMoral->raison_sociale ?? 'N/A');

        $pdf = Pdf::loadView('retraits.recu', compact('retrait', 'compte', 'titulaire'));

        // Sauvegarde du reçu
        $filename = 'recu_retrait_' . now()->format('Ymd_His') . '.pdf';
        Storage::put('public/retraits/' . $filename, $pdf->output());

        return response()->json([
            'message' => 'Retrait effectué avec succès',
            'new_solde' => number_format($compte->solde, 2),
            'pdf_url' => asset('storage/retraits/' . $filename)
        ]);
    }


   



}
