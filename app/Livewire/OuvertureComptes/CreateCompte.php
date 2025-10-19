<?php



namespace App\Livewire\OuvertureComptes;

use Livewire\Component;
use App\Models\Membre;
use App\Models\Compte;
use App\Models\CompteComptable;
use App\Models\Facture;
use Illuminate\Support\Facades\DB;

class CreateCompte extends Component
{
    public $membre_id;
    public $type;
    public $compte_comptable_id;
    public $numero_compte;

    public function mount()
    {
        $this->numero_compte = 'CPT-' . strtoupper(uniqid());
    }

    public function save()
    {
        //logger('🟢 Entrée dans save()');
        $this->validate([
            'membre_id' => 'required|exists:membres,id',
            'type' => 'required|in:epargne,tontine,dat,courant',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        ]);

        logger('✅ Validation passée');

        DB::beginTransaction();
        try {
            // Création du compte
            $compte = Compte::create([
                'membre_id' => $this->membre_id,
                'type' => $this->type,
                'solde' => 0,
                'compte_comptable_id' => $this->compte_comptable_id,
            ]);

            // Création d’une facture vide pour test
            $facture = Facture::create([
                'membre_id' => $this->membre_id,
                'compte_id' => $compte->id,
                'montant_total' => 0,
                'est_regle' => false,
            ]);

            DB::commit();

            session()->flash('success', '✅ Compte créé et facture vide générée.');
            $this->dispatchBrowserEvent('redirectTo', ['url' => route('paiement.facture', $facture->id)]);


        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('general', 'Erreur : ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.ouverture-comptes.create-compte', [
            'membres' => Membre::all(),
            'comptes_comptables' => CompteComptable::all(),
        ])
        ->extends('adminlte::page')
        ->section('content');
    }
}
