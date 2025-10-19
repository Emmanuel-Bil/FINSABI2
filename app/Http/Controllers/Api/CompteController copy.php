<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Compte;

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

    public function getByType($type)
    {
        $comptes = Compte::with('membre')
            ->where('type', $type)
            ->orderBy('numero_compte')
            ->get();

        return response()->json($comptes);
    }

    /*public function findByNumero(Request $request)
        {
            \Log::info('🔍 Requête reçue', $request->all());
            
            $numero = $request->get('numero');
            $type = $request->get('type');

            if (!$numero || !$type) {
                return response()->json([
                    'error' => true,
                    'message' => 'Paramètres manquants.'
                ], 400);
            }

            $compte = \App\Models\Compte::with('membre')
                ->where('numero_compte', $numero)
                ->where('type', $type)
                ->first();

            if (!$compte) {
                return response()->json([
                    'error' => true,
                    'message' => 'Compte introuvable.'
                ], 404);
            }

            return response()->json($compte);
    }*/

    public function findByNumero(Request $request)
    {
        \Log::info('🔍 Requête reçue', $request->all());

        $numero = $request->get('numero');
        $type = $request->get('type');
        $zoneId = $request->get('zone_id'); // 🔹 Important : zone envoyée depuis le front

        if (!$numero || !$type || !$zoneId) {
            return response()->json([
                'error' => true,
                'message' => 'Paramètres manquants.'
            ], 400);
        }

        // 🔹 1. Récupérer le compte
        $compte = \App\Models\Compte::with(['membre', 'cycleTontine', 'souscription'])
            ->where('numero_compte', $numero)
            ->where('type', $type)
            ->where('zone_id', $zoneId)
            ->first();

        if (!$compte) {
            return response()->json([
                'error' => true,
                'message' => 'Compte introuvable.'
            ], 404);
        }

        // 🔹 2. Vérifier le cycle actif de la zone
        $cycleActif = \App\Models\CycleTontine::where('zone_id', $zoneId)
            ->where('cloture', 0)
            ->where('statut', 'actif')
            ->latest('id')
            ->first();

        if ($cycleActif) {
            // Si le compte n'est pas encore sur le bon cycle, on corrige
            if ($compte->cycle_tontine_id != $cycleActif->id) {
                $compte->update(['cycle_tontine_id' => $cycleActif->id]);
                \Log::info("🔁 Compte {$compte->id} réassigné au cycle actif {$cycleActif->id}");
            }
        }

        // 🔹 3. Trouver la souscription liée au cycle actif
        $souscription = \App\Models\Souscription::where('compte_id', $compte->id)
            ->whereHas('compte', function ($q) use ($cycleActif) {
                $q->where('cycle_tontine_id', optional($cycleActif)->id);
            })
            ->latest('id')
            ->first();

        // 🔹 4. Déterminer la position réelle
        $position = 0;
        $mise = 0;

        if ($souscription) {
            $position = $souscription->position ?? 0;
            $mise = $souscription->mise_cycle ?? $souscription->mise ?? 0;
        }

        // 🔹 5. Retourner la réponse complète
        return response()->json([
            'id' => $compte->id,
            'numero_compte' => $compte->numero_compte,
            'type' => $compte->type,
            'zone_id' => $compte->zone_id,
            'membre' => [
                'nom' => $compte->membre->nom,
                'prenom' => $compte->membre->prenom,
            ],
            'mise' => $mise,
            'position' => $position,
            'cycle_id' => optional($cycleActif)->id,
            'cycle_code' => optional($cycleActif)->code_cycle,
        ]);
    }


    public function checkSolde(Compte $compte, Request $request)
    {
        $montant = $request->get('montant', 0);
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
