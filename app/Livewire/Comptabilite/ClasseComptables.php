<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\ClasseComptable;

class ClasseComptableComponent extends Component
{
    public $code, $intitule, $classe_id;
    public $isEditing = false;

    protected $rules = [
        'code' => 'required|string|max:10',
        'intitule' => 'required|string|max:100',
    ];

    public function resetForm()
    {
        $this->code = '';
        $this->intitule = '';
        $this->classe_id = null;
        $this->isEditing = false;
    }

    public function store()
    {
        $this->validate();

        ClasseComptable::create([
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Classe ajoutée avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $classe = ClasseComptable::findOrFail($id);
        $this->classe_id = $classe->id;
        $this->code = $classe->code;
        $this->intitule = $classe->intitule;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();

        $classe = ClasseComptable::findOrFail($this->classe_id);
        $classe->update([
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Classe mise à jour avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        ClasseComptable::destroy($id);
        session()->flash('success', 'Classe supprimée avec succès.');
    }

    public function render()
    {
        return view('livewire.comptabilite.classe-comptable', [
            'classes' => ClasseComptable::with('categories.sousCategories.comptes.compteComptable')->get()
        ]);
    }
}
