<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OperationType;
use App\Models\OperationTypeLine;
use App\Models\CompteComptable;
use Illuminate\Support\Facades\DB;

class OperationTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyage avant insertion (optionnel mais recommandé)
        DB::table('operation_type_lines')->truncate();
        DB::table('operation_types')->truncate();

        /**
         * Helper pour récupérer l'id d'un compte via son numéro
         */
        $getCompteId = function (string $numero) {
            $compte = CompteComptable::where('numero', $numero)->first();
            if (!$compte) {
                throw new \Exception("Compte comptable avec numéro {$numero} introuvable !");
            }
            return $compte->id;
        };

        /**
         * Helper pour créer un type d'opération avec ses lignes
         */
        $createOperationType = function ($data, $lines) use ($getCompteId) {
            $operationType = OperationType::create([
                'code'            => $data['code'],
                'libelle'         => $data['libelle'],
                'journal'         => $data['journal'],
                'reference_prefix'=> $data['prefix'],
            ]);

            foreach ($lines as $index => $line) {
                OperationTypeLine::create([
                    'operation_type_id'   => $operationType->id,
                    'sens'                => $line['sens'],
                    'compte_comptable_id' => $getCompteId($line['compte']),
                    'source_montant'      => $line['source'] ?? 'montant',
                    //'position'            => $index + 1,
                ]);
            }
        };

        // =========================
        // DEPOT EPARGNE
        // =========================
        $createOperationType(
            [
                'code'   => 'depot_epargne',
                'libelle'=> 'Dépôt Épargne',
                'journal'=> 'caisse',
                'prefix' => 'DEPOT',
            ],
            [
                ['sens' => 'D', 'compte' => '1011', 'source' => 'montant'], // Débit Caisse
                ['sens' => 'C', 'compte' => '2011', 'source' => 'montant'], // Crédit Compte client
            ]
        );

        // =========================
        // RETRAIT EPARGNE
        // =========================
        $createOperationType(
            [
                'code'   => 'retrait_epargne',
                'libelle'=> 'Retrait Épargne',
                'journal'=> 'caisse',
                'prefix' => 'RETRAIT',
            ],
            [
                ['sens' => 'D', 'compte' => '2011', 'source' => 'montant'], // Débit Compte client
                ['sens' => 'C', 'compte' => '1011', 'source' => 'montant'], // Crédit Caisse
            ]
        );

        // =========================
        // OCTROI CREDIT
        // =========================
        $createOperationType(
            [
                'code'   => 'octroi_credit',
                'libelle'=> 'Octroi Crédit',
                'journal'=> 'banque',
                'prefix' => 'CRED',
            ],
            [
                ['sens' => 'D', 'compte' => '3011', 'source' => 'montant'], // Débit Créances
                ['sens' => 'C', 'compte' => '1011', 'source' => 'montant'], // Crédit Caisse
            ]
        );

        // =========================
        // REMBOURSEMENT CREDIT
        // =========================
        $createOperationType(
            [
                'code'   => 'remboursement_credit',
                'libelle'=> 'Remboursement Crédit',
                'journal'=> 'caisse',
                'prefix' => 'REMBOURSE',
            ],
            [
                ['sens' => 'D', 'compte' => '1011', 'source' => 'montant'],   // Débit Caisse
                ['sens' => 'C', 'compte' => '3011', 'source' => 'capital'],   // Crédit Capital
                ['sens' => 'C', 'compte' => '4011', 'source' => 'interet'],   // Crédit Intérêts
            ]
        );

        // =========================
        // FRAIS OUVERTURE
        // =========================
        $createOperationType(
            [
                'code'   => 'frais_ouverture',
                'libelle'=> 'Frais Ouverture Compte',
                'journal'=> 'caisse',
                'prefix' => 'FRAIS',
            ],
            [
                ['sens' => 'D', 'compte' => '1011', 'source' => 'montant'], // Débit Caisse
                ['sens' => 'C', 'compte' => '4021', 'source' => 'montant'], // Crédit Produits divers
            ]
        );

        // =========================
        // ASSURANCE CREDIT
        // =========================
        $createOperationType(
            [
                'code'   => 'assurance_credit',
                'libelle'=> 'Frais Assurance Crédit',
                'journal'=> 'caisse',
                'prefix' => 'ASSUR',
            ],
            [
                ['sens' => 'D', 'compte' => '1011', 'source' => 'montant'], // Débit Caisse
                ['sens' => 'C', 'compte' => '4031', 'source' => 'montant'], // Crédit Produits assurance
            ]
        );

        // =========================
        // COMMISSION TONTINE
        // =========================
        $createOperationType(
            [
                'code'   => 'commission_tontine',
                'libelle'=> 'Commission Tontine',
                'journal'=> 'caisse',
                'prefix' => 'TONTINE',
            ],
            [
                ['sens' => 'D', 'compte' => '1011', 'source' => 'commission'], // Débit Caisse
                ['sens' => 'C', 'compte' => '4041', 'source' => 'commission'], // Crédit Produits commissions
            ]
        );
    }
}
