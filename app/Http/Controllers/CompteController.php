<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use Illuminate\Http\Request;

class CompteController extends Controller
{
    public function parNumero(Request $request)
    {
        // Validation des paramètres
        $request->validate([
            'type' => 'required|in:epargne,tontine',
            'numero' => 'required|string',
        ]);

        // Recherche du compte
        $compte = Compte::with('membre')
            ->where('numero', $request->numero)
            ->where('type', $request->type)
            ->first();

        // Si le compte n'existe pas
        if (!$compte) {
            return response()->json([
                'error' => true,
                'message' => '❌ Compte introuvable.',
            ], 404);
        }

        // Retourner le compte avec infos membre
        return response()->json([
            'id' => $compte->id,
            'numero' => $compte->numero,
            'type' => $compte->type,
            'solde' => $compte->solde,
            'membre' => [
                'nom' => $compte->membre->nom ?? '',
                'prenom' => $compte->membre->prenom ?? '',
                'contact1' => $compte->membre->contact1 ?? '',
                'numero_piece' => $compte->membre->numero_piece ?? '',
                'date_delivrance_piece' => $compte->membre->date_delivrance_piece ?? '',
                'date_expiration_piece' => $compte->membre->date_expiration_piece ?? '',
                'photo' => $compte->membre->photo ?? null,
            ],
        ]);
    }
}

