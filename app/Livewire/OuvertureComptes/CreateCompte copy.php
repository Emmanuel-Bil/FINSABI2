<?php

namespace App\Livewire\OuvertureComptes;

use Livewire\Component;
use App\Models\Membre;
use App\Models\Compte;
use App\Models\CompteComptable;
use App\Models\FraisOuverture;
use App\Models\Facture;
use App\Models\LigneFacture;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CreateCompte extends Component
{
    public $membre_id, $type, $compte_comptable_id, $numero_compte;
    public $frais_id;
    public $frais_disponibles = [];
    public $comptes_comptables = [];
    public $panier = [];
    public $total = 0;
    public $debug_message = '💡 En attente d’action...';

    public function mount()
    {
        $this->frais_disponibles = FraisOuverture::where('actif', true)->get();
        $this->comptes_comptables = CompteComptable::all();
        $this->numero_compte = $this->genererNumeroCompte();
    }

    public function updatedType()
    {
        $this->numero_compte = $this->genererNumeroCompte();
    }

    public function genererNumeroCompte()
    {
        $prefix = strtoupper(substr($this->type ?? 'XX', 0, 3));
        return $prefix . '-' . date('Ymd') . '-' . Str::random(5);
    }

    public function ajouterFrais()
    {
        $frais = FraisOuverture::find($this->frais_id);
        if (!$frais) return;

        $this->panier[] = [
            'id' => $frais->id,
            'libelle' => $frais->libelle,
            'montant' => $frais->montant,
            'compte_comptable_id' => $frais->compte_comptable_id,
        ];

        $this->total = collect($this->panier)->sum('montant');
        $this->frais_id = null;
    }

    public function supprimerFrais($index)
    {
        unset($this->panier[$index]);
        $this->panier = array_values($this->panier);
        $this->total = collect($this->panier)->sum('montant');
    }

    public function save()
    {


       
        $this->validate([
            'membre_id' => 'required|exists:membres,id',
            'type' => 'required|in:epargne,tontine,dat,courant',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        ]);

        if (empty($this->panier)) {
            $this->addError('panier', 'Veuillez ajouter au moins un frais.');
            return;
        }

        DB::beginTransaction();
        try {
            // Création du compte
            $compte = Compte::create([
                'membre_id' => $this->membre_id,
                'type' => $this->type,
                'solde' => 0,
                'compte_comptable_id' => $this->compte_comptable_id,
            ]);

            //$this->debug_message = '✅ Compte créé avec ID : ' . $compte->id;

            // Création de la facture
            $facture = Facture::create([
                'membre_id' => $this->membre_id,
                'compte_id' => $compte->id,
                'montant_total' => $this->total,
                'est_regle' => false,
            ]);

            //$this->debug_message = '🧾 Facture générée, ID : ' . $facture->id;

            // Lignes de facture
            foreach ($this->panier as $item) {
                LigneFacture::create([
                    'facture_id' => $facture->id,
                    'description' => $item['libelle'],
                    'montant' => $item['montant'],
                    'compte_comptable_id' => $item['compte_comptable_id'],
                ]);
            }

            DB::commit();

            session()->flash('success', '✅ Compte créé et facture générée.');
            //return redirect()->route('paiement.facture', $facture->id);
            $this->debug_message = '🚀 Redirection vers paiement prévue pour facture ID : ' . $facture->id;


        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('general', 'Erreur : ' . $e->getMessage());
        }
    }

    public function render()
    {
        logger('🟢 Composant rendu');
        return view('livewire.ouverture-comptes.create-compte', [
            'membres' => Membre::all(),
        ])
        ->extends('adminlte::page')
        ->section('content');
    }
}
