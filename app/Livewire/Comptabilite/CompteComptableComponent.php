<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\CompteComptable;
use App\Models\SousCategorieComptable;

class CompteComptableComponent extends Component
{
    public $numero, $libelle, $compte_id, $sous_categorie_id;
    public $isEditing = false;

    public $sousCategories = [];

    protected $rules = [
        'sous_categorie_id' => 'required|exists:sous_categories_comptables,id',
        'numero' => 'required|string|max:20|unique:comptes_comptables,numero',
        'libelle' => 'required|string|max:255',
    ];

    public function mount()
    {
        $this->sousCategories = SousCategorieComptable::all();
    }

    public function resetForm()
    {
        $this->numero = '';
        $this->libelle = '';
        $this->compte_id = null;
        $this->sous_categorie_id = null;
        $this->isEditing = false;
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate();

        CompteComptable::create([
            'numero' => $this->numero,
            'libelle' => $this->libelle,
            'sous_categorie_id' => $this->sous_categorie_id,
        ]);

        session()->flash('success', 'Compte ajouté avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $compte = CompteComptable::findOrFail($id);
        $this->compte_id = $compte->id;
        $this->numero = $compte->numero;
        $this->libelle = $compte->libelle;
        $this->sous_categorie_id = $compte->sous_categorie_id;
        $this->isEditing = true;
        $this->resetValidation();
    }

    public function update()
    {
        $this->validate([
            'sous_categorie_id' => 'required|exists:sous_categories_comptables,id',
            'numero' => 'required|string|max:20|unique:comptes_comptables,numero,' . $this->compte_id,
            'libelle' => 'required|string|max:255',
        ]);

        $compte = CompteComptable::findOrFail($this->compte_id);
        $compte->update([
            'numero' => $this->numero,
            'libelle' => $this->libelle,
            'sous_categorie_id' => $this->sous_categorie_id,
        ]);

        session()->flash('success', 'Compte mis à jour avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        CompteComptable::destroy($id);
        session()->flash('success', 'Compte supprimé.');
    }

    public function render()
    {
        return view('livewire.comptabilite.compte-comptable-component', [
            'comptes' => CompteComptable::with('sousCategorie')->latest()->get(),
        ]);
    }
}
