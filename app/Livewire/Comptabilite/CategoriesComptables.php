<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\CategorieComptable;
use App\Models\ClasseComptable;

class CategoriesComptables extends Component
{
    public $code, $intitule, $classe_id, $categorie_id;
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
            'classe_id' => $this->classe_id,
        ]);

        session()->flash('success', 'Catégorie ajoutée avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $cat = CategorieComptable::findOrFail($id);
        $this->categorie_id = $cat->id;
        $this->code = $cat->code;
        $this->intitule = $cat->intitule;
        $this->classe_id = $cat->classe_id;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate([
            'code' => 'required|string|max:10|unique:categories_comptables,code,' . $this->categorie_id,
            'intitule' => 'required|string|max:100',
            'classe_id' => 'required|exists:classes_comptables,id',
        ]);

        $cat = CategorieComptable::findOrFail($this->categorie_id);
        $cat->update([
            'code' => $this->code,
            'intitule' => $this->intitule,
            'classe_id' => $this->classe_id,
        ]);

        session()->flash('success', 'Catégorie mise à jour avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        CategorieComptable::findOrFail($id)->delete();
        session()->flash('success', 'Catégorie supprimée.');
    }

    public function render()
    {
        return view('livewire.comptabilite.categories-comptables', [
            'categories' => CategorieComptable::with('classe')->get(),
            'classes' => ClasseComptable::all(),
        ]);
    }
}
