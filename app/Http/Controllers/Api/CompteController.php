<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compte;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Api\MiseCycle;


class CompteController extends Controller
{
    /**
     * 🔍 Recherche des comptes par type et par nom ou numéro
     * Route: GET /api/search-comptes
     */
    public function search(Request $request)
    {
        $type = $request->type; // Ex: 'epargne', 'tontine'
        $search = $request->q;  // Texte recherché

        $comptes = Compte::with('membre')
            ->where('type', $type)
            ->where(function ($q) use ($search) {
                $q->where('numero_compte', 'like', "%$search%")
                  ->orWhereHas('membre', fn($m) =>
                      $m->where('nom', 'like', "%$search%")
                        ->orWhere('prenom', 'like', "%$search%"));
            })
            ->limit(20)
            ->get();

        return $comptes->map(fn($c) => [
            'id' => $c->id,
            'text' => "{$c->numero_compte} - {$c->membre->nom} {$c->membre->prenom}"
        ]);
    }

    /**
     * 📋 Récupérer les infos détaillées d'un compte par ID
     * Route: GET /api/compte-par-id/{id}
     */
    public function getById($id)
    {
        $compte = Compte::with('membre')->find($id);

        if (!$compte) {
            return response()->json([
                'error' => true,
                'message' => 'Compte non trouvé.'
            ], 404);
        }

        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'solde' => $compte->solde,
            'type' => $compte->type,
            'membre' => [
                'nom' => $compte->membre->nom,
                'prenom' => $compte->membre->prenom,
                'contact1' => $compte->membre->contact1,
                'numero_piece' => $compte->membre->numero_piece,
                'date_delivrance_piece' => $compte->membre->date_delivrance_piece,
                'date_expiration_piece' => $compte->membre->date_expiration_piece,
                'photo_url' => $compte->membre->photo ? asset('storage/' . $compte->membre->photo) : null,
            ]
        ]);
    }

    /**
     * 📂 Liste des comptes par type (tontine, épargne, etc.)
     * Route: GET /api/comptes/{type}
     */
    public function getByType($type)
    {
        $comptes = Compte::with('membre')
            ->where('type', $type)
            ->orderBy('numero_compte')
            ->get();

        return response()->json($comptes);
    }

    /**
     * 🔎 Recherche d’un compte par numéro et type
     * Route: GET /api/find-compte?numero=...&type=...
     */
    /*public function findByNumero(Request $request)
    {
        Log::info('🔍 Requête reçue pour findByNumero', [
            'numero' => $request->get('numero'),
            'type' => $request->get('type')
        ]);

        $numero = $request->get('numero');
        $type = $request->get('type');

        if (!$numero || !$type) {
            Log::warning('⚠️ Paramètres manquants pour findByNumero', compact('numero', 'type'));
            return response()->json([
                'error' => true,
                'message' => 'Paramètres manquants.'
            ], 400);
        }

        $compte = Compte::with('membre')
            ->where('numero_compte', $numero)
            ->where('type', $type)
            ->first();

        if (!$compte) {
            Log::warning('❌ Compte introuvable', compact('numero', 'type'));
            return response()->json([
                'error' => true,
                'message' => 'Compte introuvable.'
            ], 404);
        }

        Log::info('✅ Compte trouvé', [
            'id' => $compte->id,
            'numero' => $compte->numero_compte,
            'type' => $compte->type,
            'membre' => "{$compte->membre->nom} {$compte->membre->prenom}"
        ]);

        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'solde' => $compte->solde,
            'type' => $compte->type,
            'membre' => [
                'id' => $compte->membre->id,
                'nom' => $compte->membre->nom,
                'prenom' => $compte->membre->prenom,
                'contact1' => $compte->membre->contact1,
            ]
        ]);
    }*/

    public function findByNumero(Request $request)
{
    Log::info('🔍 Requête reçue pour findByNumero', [
        'numero' => $request->get('numero'),
        'type' => $request->get('type')
    ]);

    $numero = $request->get('numero');
    $type = $request->get('type');

    if (!$numero || !$type) {
        Log::warning('⚠️ Paramètres manquants pour findByNumero', compact('numero', 'type'));
        return response()->json([
            'error' => true,
            'message' => 'Paramètres manquants.'
        ], 400);
    }

    // 🔹 Charger le compte + souscription + cycle actif
    $compte = Compte::with(['membre', 'souscription.cycleTontine'])
        ->where('numero_compte', $numero)
        ->where('type', $type)
        ->first();

    if (!$compte) {
        Log::warning('❌ Compte introuvable', compact('numero', 'type'));
        return response()->json([
            'error' => true,
            'message' => 'Compte introuvable.'
        ], 404);
    }

    $souscription = $compte->souscription;

    if (!$souscription) {
        Log::warning('⚠️ Aucune souscription liée à ce compte', [
            'compte_id' => $compte->id,
            'numero' => $compte->numero_compte
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'compte' => [
                    'id' => $compte->id,
                    'numero_compte' => $compte->numero_compte,
                    'type' => $compte->type,
                    'solde' => $compte->solde,
                ],
                'membre' => [
                    'id' => $compte->membre->id,
                    'nom' => $compte->membre->nom,
                    'prenom' => $compte->membre->prenom,
                    'contact1' => $compte->membre->contact1,
                ],
                'souscription' => null,
            ]
        ]);
    }

    // 🔹 Forcer le rafraîchissement de la souscription (en cas de cycle ouvert récemment)
    $souscription->refresh();

    // 🔹 Déterminer la mise active
    $miseActive = $souscription->mise_cycle ?? $souscription->mise_personnalisee ?? 0;

    Log::info('✅ Compte et souscription trouvés', [
        'compte_id' => $compte->id,
        'souscription_id' => $souscription->id,
        'cycle_tontine_id' => $souscription->cycle_tontine_id,
        'mise' => $miseActive,
        'position' => $souscription->position,
    ]);

    return response()->json([
        'success' => true,
        'data' => [
            'compte' => [
                'id' => $compte->id,
                'numero_compte' => $compte->numero_compte,
                'type' => $compte->type,
                'solde' => $compte->solde,
            ],
            'membre' => [
                'id' => $compte->membre->id,
                'nom' => $compte->membre->nom,
                'prenom' => $compte->membre->prenom,
                'contact1' => $compte->membre->contact1,
            ],
            'souscription' => [
                'id' => $souscription->id,
                'cycle_tontine_id' => $souscription->cycle_tontine_id,
                'mise' => $miseActive,
                'position' => $souscription->position ?? 0,
                'statut' => $souscription->statut,
            ],
        ],
    ]);
}


    /**
     * 💰 Vérifier si le solde est suffisant pour une opération
     * Route: GET /api/compte/{compte}/check-solde?montant=...
     */
    public function checkSolde(Compte $compte, Request $request)
    {
        $montant = floatval($request->get('montant', 0));
        $insuffisant = $montant > $compte->solde;

        return response()->json([
            'solde' => $compte->solde,
            'insuffisant' => $insuffisant,
            'message' => $insuffisant
                ? "❌ Solde insuffisant. Solde disponible : {$compte->solde} FCFA."
                : "✅ Solde suffisant."
        ]);
    }
}
