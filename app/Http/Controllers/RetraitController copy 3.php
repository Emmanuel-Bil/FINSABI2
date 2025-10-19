<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Retrait;
use App\Models\Ecriture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;


class RetraitController extends Controller
{

    

            public function index()
            {
                return view('retraits.index');
            }

            public function ajaxRechercher(Request $request): JsonResponse
            {
                $compte = Compte::with('membre') // charge les infos du client
                    ->where('numero_compte', $request->numero_compte)
                    ->first();

                if (!$compte) {
                    return response()->json(['error' => 'Compte introuvable'], 404);
                }

                return response()->json([
                    'id' => $compte->id,
                    'numero_compte' => $compte->numero_compte,
                    'solde' => number_format($compte->solde, 2),
                    'type' => $compte->type,
                    'nom' => $compte->membre->nom,
                    'prenom' => $compte->membre->prenom,
                    'numero_carte' => $compte->membre->numero_carte,
                    'date_naissance' => $compte->membre->date_naissance,
                    'date_emission' => $compte->membre->date_emission,
                    'date_expiration' => $compte->membre->date_expiration,
                    'photo' => $compte->membre->photo,
                ]);
            }

            public function ajaxStore(Request $request): JsonResponse
            {
                $request->validate([
                    'compte_id' => 'required|exists:comptes,id',
                    'montant' => 'required|numeric|min:1',
                    'motif' => 'nullable|string',
                ]);

                $compte = Compte::findOrFail($request->compte_id);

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

                $membre = $compte->membre;

                $pdf = Pdf::loadView('retraits.recu', compact('retrait', 'compte', 'membre'));

                // Option : enregistrer sur le serveur
                $filename = 'recu_retrait_' . now()->format('Ymd_His') . '.pdf';
                Storage::put('public/retraits/' . $filename, $pdf->output());

                return response()->json([
                    'message' => 'Retrait effectué avec succès',
                    'new_solde' => number_format($compte->solde, 2),
                    'pdf_url' => asset('storage/retraits/' . $filename)
                ]);
            }

}
