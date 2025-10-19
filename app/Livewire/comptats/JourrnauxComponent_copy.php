<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\Journal;

class JournauxComponent extends Component
{
    public $code, $intitule, $journal_id;
    public $isEditing = false;

    protected $rules = [
        'code' => 'required|string|max:10|unique:journaux,code',
        'intitule' => 'required|string|max:100',
    ];

    public function resetForm()
    {
        $this->code = '';
        $this->intitule = '';
        $this->journal_id = null;
        $this->isEditing = false;
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate();

        Journal::create([
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Journal ajouté avec succès.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $journal = Journal::findOrFail($id);
        $this->journal_id = $journal->id;
        $this->code = $journal->code;
        $this->intitule = $journal->intitule;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate([
            'code' => 'required|string|max:10|unique:journaux,code,' . $this->journal_id,
            'intitule' => 'required|string|max:100',
        ]);

        $journal = Journal::findOrFail($this->journal_id);
        $journal->update([
            'code' => $this->code,
            'intitule' => $this->intitule,
        ]);

        session()->flash('success', 'Journal modifié avec succès.');
        $this->resetForm();
    }

    public function delete($id)
    {
        Journal::findOrFail($id)->delete();
        session()->flash('success', 'Journal supprimé.');
    }

    public function render()
    {
        return view('livewire.comptabilite.journaux-component', [
            'journaux' => Journal::all()
        ]);
    }
}
