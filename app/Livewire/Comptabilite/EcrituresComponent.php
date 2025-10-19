<?php

namespace App\Livewire\Comptabilite;

use Livewire\Component;
use App\Models\Ecriture;
use App\Models\Journal;

class EcrituresComponent extends Component
{
    public $date, $journal_id, $reference, $libelle, $ecriture_id;
    public $isEditing = false;

    protected $rules = [
        'date' => 'required|date',
        'journal_id' => 'required|exists:journaux,id',
        'reference' => 'required|string|max:50',
        'libelle' => 'required|string|max:255',
    ];

    public function store()
    {
        $this->validate();

        Ecriture::create([
            'date' => $this->date,
            'journal_id' => $this->journal_id,
            'reference' => $this->reference,
            'libelle' => $this->libelle,
        ]);

        session()->flash('success', 'Écriture ajoutée.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $e = Ecriture::findOrFail($id);
        $this->ecriture_id = $e->id;
        $this->date = $e->date;
        $this->journal_id = $e->journal_id;
        $this->reference = $e->reference;
        $this->libelle = $e->libelle;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();

        Ecriture::findOrFail($this->ecriture_id)->update([
            'date' => $this->date,
            'journal_id' => $this->journal_id,
            'reference' => $this->reference,
            'libelle' => $this->libelle,
        ]);

        session()->flash('success', 'Écriture mise à jour.');
        $this->resetForm();
    }

    public function delete($id)
    {
        Ecriture::findOrFail($id)->delete();
        session()->flash('success', 'Écriture supprimée.');
    }

    public function resetForm()
    {
        $this->date = $this->journal_id = $this->reference = $this->libelle = '';
        $this->ecriture_id = null;
        $this->isEditing = false;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.comptabilite.ecritures-component', [
            'ecritures' => Ecriture::with('journal')->get(),
            'journaux' => Journal::all(),
        ]);
    }
}
