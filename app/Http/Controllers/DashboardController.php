<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Paiement;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total membres (ou 0 si la table n'existe pas encore)
        $totalMembres = class_exists(Membre::class) ? Membre::count() : 0;

        // Crédits en cours (valeur fictive)
        $creditsEnCours = 25000000; // 25 M FCFA

        // Paiements reçus (ou valeur fictive)
        $paiementsRecus = class_exists(Paiement::class) ? Paiement::sum('montant') : 12000000;

        // Liquidités disponibles (valeur fictive)
        $liquidites = 6500000; // 6,5 M FCFA

        // Évolution fictive des crédits pour le graphique
        $evolutionCredits = [5000000, 7000000, 3000000, 8000000, 6000000];

        // Alertes crédits fictives
        $alertesCredits = [
            ['client_nom' => 'Kossi A.', 'retard_jours' => 10],
            ['client_nom' => 'Akouvi B.', 'retard_jours' => 5],
            ['client_nom' => 'Mensah K.', 'retard_jours' => 12],
        ];

        return view('dashboard', compact(
            'totalMembres',
            'creditsEnCours',
            'paiementsRecus',
            'liquidites',
            'evolutionCredits',
            'alertesCredits'
        ));
    }
}
