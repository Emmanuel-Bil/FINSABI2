<?php

namespace App\Livewire\Membres;

use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Membre $membre;
    public $photo_tmp;

    public $quartiers = [];
    public $comptes = [];

    public function mount(Membre $membre)
    {
        $this->membre = $membre;
        $this->quartiers = Quartier::all();
        $this->comptes = CompteComptable::all();
    }

    public function update()
    {
        $data = $this->validate([
            'membre.nom' => 'required|string|max:255',
            'membre.prenom' => 'required|string|max:255',
            'membre.date_naissance' => 'required|date',
            'membre.lieu_naissance' => 'nullable|string|max:255',
            'membre.contact1' => 'required|string|max:20',
            'membre.contact2' => 'nullable|string|max:20',
            'membre.email' => 'nullable|email|max:255',
            'membre.type_piece' => 'nullable|string|max:255',
            'membre.numero_piece' => 'nullable|string|max:255',
            'membre.date_prod_piece' => 'nullable|date',
            'membre.date_expi_piece' => 'nullable|date',
            'membre.parents' => 'nullable|string',
            'membre.ayants_droit' => 'nullable|string',
            'membre.quartier_id' => 'nullable|exists:quartiers,id',
            'membre.compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
        ]);

        if ($this->photo_tmp) {
            $path = $this->photo_tmp->store('membres', 'public');
            $this->membre->photo = $path;
        }

        $this->membre->save();

        session()->flash('success', 'Membre mis à jour avec succès.');
        return redirect()->route('membre.index');
    }

    

    public function render()
        {
            return view('livewire.membres.create', [
                
            ])
            ->extends('adminlte::page')           // Utilise le layout AdminLTE
            ->section('title', '➕ Nouveau Membre') // Titre de la page (onglet)
            ->section('content');                 // Injection dans @section('content')
        }



    public function layout()
    {
        return view('adminlte::page');
    }

}
