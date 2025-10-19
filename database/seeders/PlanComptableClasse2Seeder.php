<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClasseComptable;
use App\Models\CategorieComptable;
use App\Models\SousCategorieComptable;

class PlanComptableClasse2Seeder extends Seeder
{
    public function run(): void
    {
        // Création de la classe 2
        $classe = ClasseComptable::firstOrCreate(
            ['code' => '2'],
            ['intitule' => "Comptes d'immobilisations"]
        );

        // Liste des catégories/sous-catégories
        $sousCategories = [
            '20' => 'Immobilisations incorporelles',
            '21' => 'Immobilisations corporelles',
            '22' => 'Immobilisations en cours',
            '23' => 'Immobilisations financières',
            '27' => 'Amortissements des immobilisations',
            '28' => 'Provisions pour dépréciation des immobilisations',
        ];

        foreach ($sousCategories as $code => $intitule) {
            $categorie = CategorieComptable::firstOrCreate(
                ['code' => $code],
                ['intitule' => $intitule, 'classe_id' => $classe->id]
            );

            SousCategorieComptable::firstOrCreate(
                ['code' => $code],
                ['intitule' => $intitule, 'categorie_id' => $categorie->id]
            );
        }
    }
}
