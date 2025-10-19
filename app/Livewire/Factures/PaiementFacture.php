<?php



namespace App\Livewire\Factures;

use App\Models\Facture;
use App\Models\Paiement;
use App\Models\Ecriture;
use App\Models\LigneEcriture;
use App\Models\Journal;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaiementFacture extends Component
{
    public $facture_id;
    public $facture;
    public $montant;
    public $mode;
    public $date_paiement;
    public $journal_id;

    public function mount($id)
    {
        $this->facture_id = $id;
        $this->facture = Facture::with('ligneFactures')->findOrFail($id);
        $this->montant = $this->facture->montant_total;
        $this->date_paiement = now()->toDateString();
    }

    public function regler()
    {
        $this->validate([
            'montant' => 'required|numeric|min:1',
            'date_paiement' => 'required|date',
            'mode' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Paiement
            $paiement = Paiement::create([
                'facture_id' => $this->facture_id,
                'montant' => $this->montant,
                'date_paiement' => $this->date_paiement,
                'mode' => $this->mode,
                'compte_comptable_id' => null,
            ]);

            // Mise à jour de la facture
            $this->facture->est_regle = true;
            $this->facture->save();

            // Création de l'écriture comptable
            $journal = Journal::where('code', 'CAIS')->first();
            $ecriture = Ecriture::create([
                'date' => $this->date_paiement,
                'journal_id' => $journal->id,
                'reference' => 'FAC-' . $this->facture->id,
                'libelle' => 'Règlement facture #' . $this->facture->id,
            ]);

            foreach ($this->facture->ligneFactures as $ligne) {
                // Ligne de produit = crédit (produit vendu)
                LigneEcriture::create([
                    'ecriture_id' => $ecriture->id,
                    'compte_comptable_id' => $ligne->compte_comptable_id,
                    'debit' => 0,
                    'credit' => $ligne->montant,
                ]);
            }

            // Ligne de caisse (client paie) = débit
            LigneEcriture::create([
                'ecriture_id' => $ecriture->id,
                'compte_comptable_id' => $this->facture->compte->compte_comptable_id,
                'debit' => $this->montant,
                'credit' => 0,
            ]);

            DB::commit();
            session()->flash('success', 'Facture règlée avec succès.');
            return redirect()->route('factures.index');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('general', 'Erreur: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.factures.paiement-facture', [
            'facture' => $this->facture,
        ])
        ->extends('adminlte::page')
        ->section('content');
    }
}
