<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\ClasseComptable;
use App\Models\CategorieComptable;

class CategorieComptableComponent extends Component
{
    public $code, $intitule, $categorie_id, $classe_id;
    public $isEditing = false;

    protected $rules = [
        'code' => 'required|string|max:10|unique:categories_comptables,code',
        'intitule' => 'required|string|max:100',
        'classe_id' => 'required|exists:classes_comptables,id',
    ];

    public function resetForm()
    {
        $this->code = '';
        $this->intitule = '';
        $this->classe_id = null;
        $this->categorie_id = null;
        $this->isEditing = false;
    }

    public function store()
    {
        $this->validate();

        CategorieComptable::create([
            'code' => $this->code,
            'intitule' => $this->intitule,
            'classe_comptable_id' => $this->classe_id,
        ]);

        session()->flash('success', 'Catégorie ajoutée avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $categorie = CategorieComptable::findOrFail($id);
        $this->categorie_id = $categorie->id;
        $this->code = $categorie->code;
        $this->intitule = $categorie->intitule;
        $this->classe_id = $categorie->classe_comptable_id;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate([
            'code' => 'required|string|max:10|unique:categories_comptables,code,' . $this->categorie_id,
            'intitule' => 'required|string|max:100',
            'classe_id' => 'required|exists:classes_comptables,id',
        ]);

        $categorie = CategorieComptable::findOrFail($this->categorie_id);
        $categorie->update([
            'code' => $this->code,
            'intitule' => $this->intitule,
            'classe_comptable_id' => $this->classe_id,
        ]);

        session()->flash('success', 'Catégorie mise à jour avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        CategorieComptable::destroy($id);
        session()->flash('success', 'Catégorie supprimée avec succès.');
    }

    public function render()
    {
        return view('livewire.comptabilite.categorie-comptable-component', [
            'categories' => CategorieComptable::with('classe')->get(),
            'classes' => ClasseComptable::all()
        ]);
    }
}
