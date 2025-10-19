<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\Ratio;

class RatiosComponent extends Component
{
    public $nom, $formule, $ratio_id;
    public $isEditing = false;

    protected $rules = [
        'nom' => 'required|string|max:100',
        'formule' => 'required|string',
    ];

    public function store()
    {
        $this->validate();
        Ratio::create([
            'nom' => $this->nom,
            'formule' => $this->formule,
        ]);

        session()->flash('success', 'Ratio ajouté.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $r = Ratio::findOrFail($id);
        $this->ratio_id = $r->id;
        $this->nom = $r->nom;
        $this->formule = $r->formule;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();
        Ratio::findOrFail($this->ratio_id)->update([
            'nom' => $this->nom,
            'formule' => $this->formule,
        ]);

        session()->flash('success', 'Ratio modifié.');
        $this->resetForm();
    }

    public function delete($id)
    {
        Ratio::findOrFail($id)->delete();
        session()->flash('success', 'Ratio supprimé.');
    }

    public function resetForm()
    {
        $this->nom = $this->formule = '';
        $this->ratio_id = null;
        $this->isEditing = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.comptabilite.ratios-component', [
            'ratios' => Ratio::all(),
        ]);
    }
}
