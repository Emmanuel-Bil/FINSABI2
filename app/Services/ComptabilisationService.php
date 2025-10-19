<?php

namespace App\Services;

use App\Models\Ecriture;
use App\Models\OperationType;
use Illuminate\Support\Facades\Log;

class ComptabilisationService
{
    /**
     * Génère les écritures comptables pour un type d’opération donné.
     *
     * @param string $operationCode Code du type d’opération (ex: depot_epargne)
     * @param array $context         Contexte des données : montant, frais, compte, membre, etc.
     * @return void
     */
    public function comptabiliser(string $operationCode, array $context): void
    {
        $type = OperationType::where('code', $operationCode)->with('lignes')->first();

        if (!$type) {
            throw new \Exception("Type d'opération '{$operationCode}' introuvable.");
        }

        $ref = strtoupper($type->prefix_ref) . '-' . now()->format('YmdHis');
        $date = $context['date_operation'] ?? now();

        foreach ($type->lignes as $ligne) {
            $source = $ligne->source_montant; // ex: montant, frais, interet
            $base = $context[$source] ?? 0;

            // Calcul du montant à enregistrer
            $montant = $ligne->pourcentage
                ? round(($ligne->pourcentage / 100) * $base, 2)
                : $base;

            if ($montant <= 0) {
                Log::warning("⏭ Ligne ignorée car montant nul", ['ligne' => $ligne]);
                continue;
            }

            Ecriture::create([
                'date_operation' => $date,
                'reference' => $ref,
                'compte_comptable_id' => $ligne->compte_comptable_id,
                'sens' => $ligne->sens, // D ou C
                'montant' => $montant,
                'libelle' => $context['libelle'] ?? $type->libelle,
                'justificatif' => $context['justificatif'] ?? null,
            ]);

            Log::info("✅ Écriture comptable ajoutée", [
                'compte' => $ligne->compte_comptable_id,
                'sens' => $ligne->sens,
                'montant' => $montant
            ]);
        }
    }
}
