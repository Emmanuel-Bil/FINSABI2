<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\Ecriture;
use App\Models\CompteComptable;
use App\Models\LigneEcriture;

class LignesEcrituresComponent extends Component
{
    public $ecriture_id, $compte_comptable_id, $debit = 0, $credit = 0, $ligne_id;
    public $isEditing = false;

    protected $rules = [
        'ecriture_id' => 'required|exists:ecritures,id',
        'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        'debit' => 'nullable|numeric|min:0',
        'credit' => 'nullable|numeric|min:0',
    ];

    public function store()
    {
        $this->validate();

        LigneEcriture::create([
            'ecriture_id' => $this->ecriture_id,
            'compte_comptable_id' => $this->compte_comptable_id,
            'debit' => $this->debit,
            'credit' => $this->credit,
        ]);

        session()->flash('success', 'Ligne ajoutée.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $l = LigneEcriture::findOrFail($id);
        $this->ligne_id = $l->id;
        $this->ecriture_id = $l->ecriture_id;
        $this->compte_comptable_id = $l->compte_comptable_id;
        $this->debit = $l->debit;
        $this->credit = $l->credit;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();

        LigneEcriture::findOrFail($this->ligne_id)->update([
            'ecriture_id' => $this->ecriture_id,
            'compte_comptable_id' => $this->compte_comptable_id,
            'debit' => $this->debit,
            'credit' => $this->credit,
        ]);

        session()->flash('success', 'Ligne modifiée.');
        $this->resetForm();
    }

    public function delete($id)
    {
        LigneEcriture::findOrFail($id)->delete();
        session()->flash('success', 'Ligne supprimée.');
    }

    public function resetForm()
    {
        $this->ecriture_id = $this->compte_comptable_id = '';
        $this->debit = $this->credit = 0;
        $this->ligne_id = null;
        $this->isEditing = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.comptabilite.lignes-ecritures-component', [
            'lignes' => LigneEcriture::with(['ecriture', 'compte'])->get(),
            'ecritures' => Ecriture::all(),
            'comptes' => CompteComptable::all(),
        ]);
    }
}
