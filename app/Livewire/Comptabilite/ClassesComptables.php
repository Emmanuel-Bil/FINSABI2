<?php



namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\ClasseComptable;

class ClassesComptables extends Component
{
    public $code, $intitule, $classe_id;
    public $isEditing = false;

    protected $rules = [
        'code' => 'required|string|max:10|unique:classes_comptables,code',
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

        session()->flash('success', 'Classe mise à jour.');
        $this->resetForm();
    }

    public function delete($id)
    {
        ClasseComptable::findOrFail($id)->delete();
        session()->flash('success', 'Classe supprimée.');
    }

    public function render()
    {
        return view('livewire.comptabilite.classes-comptables', [
            'classes' => ClasseComptable::all()
        ]);
    }
}

