<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClasseComptable;
use App\Models\CategorieComptable;
use App\Models\SousCategorieComptable;
use App\Models\CompteComptable;

class PlanComptableClasse1Seeder extends Seeder
{
    public function run(): void
    {
        // Création de la classe
        $classe = ClasseComptable::firstOrCreate(
            ['code' => '1'],
            ['intitule' => 'Comptes de capitaux']
        );

        // Tableau des sous-catégories
        $sousCategories = [
            '10' => 'Capital',
            '11' => 'Réserves',
            '12' => 'Résultat net',
            '13' => 'Subventions d’investissement',
            '14' => 'Provisions réglementées',
            '15' => 'Emprunts et dettes assimilées',
            '16' => 'Provisions pour risques et charges',
            '17' => 'Passifs non courants divers',
            '18' => 'Autres comptes de capitaux',
            '19' => 'Résultat en instance d’affectation',
        ];

        foreach ($sousCategories as $code => $intitule) {
            // Création de la catégorie
            $categorie = CategorieComptable::firstOrCreate(
                ['code' => $code],
                ['intitule' => $intitule, 'classe_id' => $classe->id]
            );

            // Création de la sous-catégorie (1:1 même code ici pour simplifier)
            SousCategorieComptable::firstOrCreate(
                ['code' => $code],
                ['intitule' => $intitule, 'categorie_id' => $categorie->id]
            );
        }
    }
}
