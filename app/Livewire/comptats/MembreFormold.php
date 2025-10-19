<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;

class MembreForm extends Component
{
    public $nom, $prenom, $date_naissance, $lieu_naissance;
    public $contact1, $contact2, $email, $photo;
    public $type_piece, $numero_piece, $date_prod_piece, $date_expi_piece;
    public $parents, $ayants_droit;
    public $quartier_id, $compte_comptable_id;

    public function render()
    {
        return view('livewire.membre-form', [
            'quartiers' => Quartier::all(),
            'comptes' => CompteComptable::all(),
        ]);
    }

    public function store()
    {
        $this->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|date',
            'contact1' => 'required|string',
            'contact2' => 'nullable|string',
            'email' => 'nullable|email',
            'type_piece' => 'nullable|string',
            'numero_piece' => 'nullable|string',
            'date_prod_piece' => 'nullable|string',
            'date_expi_piece' => 'nullable|string',
            'parents' => 'nullable|string',
            'ayants_droit' => 'nullable|string',
            'quartier_id' => 'nullable|exists:quartiers,id',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
        ]);

        Membre::create($this->only([
            'nom', 'prenom', 'date_naissance', 'lieu_naissance',
            'contact1', 'contact2', 'email', 'type_piece', 'numero_piece',
            'date_prod_piece', 'date_expi_piece', 'parents', 'ayants_droit',
            'quartier_id', 'compte_comptable_id'
        ]));

        session()->flash('success', 'Membre ajouté avec succès.');
        $this->reset();
    }
}
