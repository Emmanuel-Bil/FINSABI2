<?php

namespace App\Livewire\Membres;

use App\Models\Membre;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $search = '';
    public $confirmDeleteId = null;
    public $showingMember = null;
    public $editingMember = null;


    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->confirmDeleteId = $id;
    }

    public function delete()
    {
        if ($this->confirmDeleteId) {
            Membre::find($this->confirmDeleteId)?->delete();
            session()->flash('success', 'Membre supprimé avec succès.');
            $this->confirmDeleteId = null;
        }
    }

    public function show($id)
    {
        $this->editingMember = null; // annuler l'édition
        $this->showingMember = Membre::with('quartier', 'compteComptable')->findOrFail($id);
    }

    public function edit($id)
        {
            $this->showingMember = null; // annuler l'affichage
            $this->editingMember = Membre::findOrFail($id);

            
        }


    public function render()
{
    $membres = Membre::with('quartier')
        ->where(function ($query) {
            $query->where('nom', 'like', "%{$this->search}%")
                  ->orWhere('prenom', 'like', "%{$this->search}%");
        })
        ->orderBy('nom')
        ->paginate(10);

    return view('livewire.membres.index', [
        'membres' => $membres,
    ])
    ->extends('adminlte::page')
    ->section('title', 'Liste des Membres')
    ->section('content');
}


    

}




