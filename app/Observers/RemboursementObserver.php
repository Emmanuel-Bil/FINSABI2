<?php

namespace App\Observers;

use App\Models\Remboursement;
use App\Models\Echeancier;
use App\Models\Credit;
use Carbon\Carbon;




class RemboursementObserver
{
    /**
     * Handle the Remboursement "created" event.
     */
    public function created(Remboursement $remboursement): void
    {
       // 🔹 1. Mise à jour de l’échéance
        $echeance = Echeancier::where('credit_id', $remboursement->credit_id)
            ->where('numero', $remboursement->numero_echeance)
            ->first();

        if ($echeance) {
            $echeance->montant_restant = max(0, $echeance->montant_restant - $remboursement->montant_total);

            if ($echeance->montant_restant <= 0) {
                $echeance->est_paye = 1;
            }

            $echeance->save();
        }

        // 🔹 2. Vérifier si toutes les échéances sont payées → crédit soldé
        $reste = Echeancier::where('credit_id', $remboursement->credit_id)
            ->where('est_paye', 0)
            ->count();

        $credit = Credit::find($remboursement->credit_id);

        if ($credit) {
            if ($reste === 0) {
                $credit->statut = 'solde';
            } else {
                // 🔹 3. Vérifier si des échéances sont en retard
                $enRetard = Echeancier::where('credit_id', $remboursement->credit_id)
                    ->where('est_paye', 0)
                    ->where('date_echeance', '<', Carbon::today())
                    ->exists();

                if ($enRetard) {
                    $credit->statut = 'retard';

                    // 🔹 4. Calcul des pénalités (exemple : 1% du montant restant par jour de retard)
                    $penaliteTotale = 0;

                    $echeancesEnRetard = Echeancier::where('credit_id', $remboursement->credit_id)
                        ->where('est_paye', 0)
                        ->where('date_echeance', '<', Carbon::today())
                        ->get();

                    foreach ($echeancesEnRetard as $e) {
                        $joursRetard = Carbon::parse($e->date_echeance)->diffInDays(Carbon::today());
                        $penaliteTotale += ($e->montant_restant * 0.01 * $joursRetard); // 1% par jour
                    }

                    // Tu peux stocker la pénalité directement sur le crédit
                    $credit->montant_penalites = $penaliteTotale;
                } else {
                    // Sinon crédit encore "en cours"
                    $credit->statut = 'en_cours';
                }
            }

            $credit->save();
        }
        
    }
    

    /**
     * Handle the Remboursement "updated" event.
     */
    public function updated(Remboursement $remboursement): void
    {
        //
    }

    /**
     * Handle the Remboursement "deleted" event.
     */
    public function deleted(Remboursement $remboursement): void
    {
        //
    }

    /**
     * Handle the Remboursement "restored" event.
     */
    public function restored(Remboursement $remboursement): void
    {
        //
    }

    /**
     * Handle the Remboursement "force deleted" event.
     */
    public function forceDeleted(Remboursement $remboursement): void
    {
        //
    }
}
