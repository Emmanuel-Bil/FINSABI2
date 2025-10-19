<?php

namespace App\Livewire\Membres;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;

class MembreForm extends Component
{
    use WithFileUploads;

    public $nom, $prenom, $date_naissance, $lieu_naissance,
           $contact1, $contact2, $email, $photo,
           $type_piece, $numero_piece, $date_prod_piece, $date_expi_piece,
           $parents, $ayants_droit, $quartier_id, $compte_comptable_id,
           $profession, $domicile_statut, $duree_domicile, $categorie_age,
           $sexe, $civilite, $situation_matrimoniale, $nom_epoux_se;

    public $heritiers = [
        ['nom' => '', 'lien' => '']
    ];

    public function addHeritier()
    {
        $this->heritiers[] = ['nom' => '', 'lien' => ''];
    }

    public function removeHeritier($index)
    {
        unset($this->heritiers[$index]);
        $this->heritiers = array_values($this->heritiers);
    }

    public function store()
    {
        $this->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string',
            'contact1' => 'required|string',
            'contact2' => 'nullable|string',
            'email' => 'nullable|email',
            'type_piece' => 'nullable|string',
            'numero_piece' => 'nullable|string',
            'date_prod_piece' => 'nullable|date',
            'date_expi_piece' => 'nullable|date',
            'parents' => 'nullable|string',
            'ayants_droit' => 'nullable|string',
            'quartier_id' => 'nullable|exists:quartiers,id',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
            'profession' => 'nullable|string',
            'domicile_statut' => 'nullable|string',
            'duree_domicile' => 'nullable|integer',
            'categorie_age' => 'nullable|string',
            'sexe' => 'nullable|in:masculin,feminin',
            'civilite' => 'nullable|string',
            'situation_matrimoniale' => 'nullable|string',
            'nom_epoux_se' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($this->photo) {
            $path = $this->photo->store('photos_membres', 'public');
        }

        $data = $this->only([
            'nom', 'prenom', 'date_naissance', 'lieu_naissance',
            'contact1', 'contact2', 'email', 'type_piece', 'numero_piece',
            'date_prod_piece', 'date_expi_piece', 'parents', 'ayants_droit',
            'quartier_id', 'compte_comptable_id', 'profession',
            'domicile_statut', 'duree_domicile', 'categorie_age',
            'sexe', 'civilite', 'situation_matrimoniale', 'nom_epoux_se',
        ]);

        if ($path) {
            $data['photo'] = $path;
        }

        // Ajouter héritiers
        foreach ($this->heritiers as $i => $h) {
            $data["heritier" . ($i + 1)] = $h['nom'];
            $data["lien_parente" . ($i + 1)] = $h['lien'];
        }

        Membre::create($data);

        session()->flash('success', '✅ Membre enregistré avec succès.');
        $this->reset();
    }

    public function render()
    {
        //\Log::info('render membre form OK');
        return view('livewire.membres.membre-form', [
            'quartiers' => Quartier::all(),
            'comptes' => CompteComptable::all(),
        ])
        ->extends('adminlte::page')
        ->section('content');
    }
}
