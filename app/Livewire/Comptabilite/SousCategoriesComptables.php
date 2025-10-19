<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\CategorieComptable;
use App\Models\SousCategorieComptable;
use App\Models\CompteComptable;

class SousCategoriesComptables extends Component
{
    public $categorie_id, $code, $intitule, $sous_categorie_id;
    public $isEditingSousCategorie = false;
    public $search = '';


    // Champs comptes comptables
    public $compte_id, $numero, $libelle, $compte_sous_categorie_id;
    public $isEditingCompte = false;


    protected $rules = [
        'categorie_id' => 'required|exists:categories_comptables,id',
        'code' => 'required|string|max:10|unique:sous_categories_comptables,code',
        'intitule' => 'required|string|max:100',
    ];

    protected $rulesCompte = [
        'compte_sous_categorie_id' => 'required|exists:sous_categories_comptables,id',
        'numero' => 'required|string|max:20|unique:comptes_comptables,numero',
        'libelle' => 'required|string|max:150',
    ];

    public function resetForm()
    {
        $this->categorie_id = '';
        $this->code = '';
        $this->intitule = '';
        $this->sous_categorie_id = null;
        $this->isEditingSousCategorie = false;
        $this->resetValidation();
    }

    public function resetCompteForm()
    {
        $this->compte_id = null;
        $this->numero = '';
        $this->libelle = '';
        $this->compte_sous_categorie_id = '';
        $this->isEditingCompte = false;
        $this->resetValidation();
    }

    // --- Sous-catégories ---

    public function store()
    {
        $this->validate();

        SousCategorieComptable::create([
            'categorie_id' => $this->categorie_id,
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Sous-catégorie ajoutée avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $sc = SousCategorieComptable::findOrFail($id);
        $this->sous_categorie_id = $sc->id;
        $this->categorie_id = $sc->categorie_id;
        $this->code = $sc->code;
        $this->intitule = $sc->intitule;
        $this->isEditingSousCategorie = true;
        $this->resetValidation();
    }

    public function update()
    {
        $this->validate([
            'categorie_id' => 'required|exists:categories_comptables,id',
            'code' => 'required|string|max:10|unique:sous_categories_comptables,code,' . $this->sous_categorie_id,
            'intitule' => 'required|string|max:100',
        ]);

        $sc = SousCategorieComptable::findOrFail($this->sous_categorie_id);
        $sc->update([
            'categorie_id' => $this->categorie_id,
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Sous-catégorie modifiée avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        // Supprime aussi les comptes liés (optionnel, selon ta logique)
        $sc = SousCategorieComptable::findOrFail($id);
        $sc->comptesComptables()->delete();
        $sc->delete();

        session()->flash('success', 'Sous-catégorie supprimée.');
    }

    // --- Comptes comptables ---

    public function openAddCompteModal($sous_categorie_id)
    {
        $this->resetCompteForm();
        $this->compte_sous_categorie_id = $sous_categorie_id;
        $this->js(<<<'JS'
        window.dispatchEvent(new CustomEvent('showCompteModal'));
        JS);
    }

    public function storeCompte()
    {
        $this->validate($this->rulesCompte);

        CompteComptable::create([
            'sous_categorie_id' => $this->compte_sous_categorie_id,
            'numero' => $this->numero,
            'libelle' => $this->libelle,
        ]);

        session()->flash('success', 'Compte comptable ajouté avec succès.');
        $this->resetCompteForm();
        $this->js(<<<'JS'
        window.dispatchEvent(new CustomEvent('hideCompteModal'));
        JS);
    }

    public function editCompte($id)
    {
        $compte = CompteComptable::findOrFail($id);
        $this->compte_id = $compte->id;
        $this->numero = $compte->numero;
        $this->libelle = $compte->libelle;
        $this->compte_sous_categorie_id = $compte->sous_categorie_id;
        $this->isEditingCompte = true;

        $this->js(<<<'JS'
    window.dispatchEvent(new CustomEvent('showCompteModal'));
    JS);
    }

    public function updateCompte()
    {
        $this->validate([
            'compte_sous_categorie_id' => 'required|exists:sous_categories_comptables,id',
            'numero' => 'required|string|max:20|unique:comptes_comptables,numero,' . $this->compte_id,
            'libelle' => 'required|string|max:150',
        ]);

        $compte = CompteComptable::findOrFail($this->compte_id);
        $compte->update([
            'sous_categorie_id' => $this->compte_sous_categorie_id,
            'numero' => $this->numero,
            'libelle' => $this->libelle,
        ]);

        session()->flash('success', 'Compte modifié avec succès.');
        $this->resetCompteForm();
        $this->js(<<<'JS'
        window.dispatchEvent(new CustomEvent('hideCompteModal'));
        JS);
    }

    public function deleteCompte($id)
    {
        CompteComptable::findOrFail($id)->delete();
        session()->flash('success', 'Compte supprimé.');
    }

    public function render()
{
    $sousCategories = SousCategorieComptable::with('categorie', 'comptesComptables')
        ->where(function($query) {
            $query->where('code', 'like', '%' . $this->search . '%')
                ->orWhere('intitule', 'like', '%' . $this->search . '%')
                ->orWhereHas('categorie', function ($subQuery) {
                    $subQuery->where('intitule', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                });
        })
        ->get();

    return view('livewire.comptabilite.sous-categories-comptables', [
        'sous_categories' => $sousCategories,
        'categories' => CategorieComptable::all()
    ]);
}

}

