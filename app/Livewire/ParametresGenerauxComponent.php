<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ParametreGeneral;

class ParametresGenerauxComponent extends Component
{
    use WithFileUploads;

    public $parametres;
    public $nom_societe, $slogan, $adresse, $email, $telephone, $devise;
    public $logo, $logo_preview;

    public function mount()
    {
        $this->parametres = ParametreGeneral::first();
        if ($this->parametres) {
            $this->fill($this->parametres->toArray());
            $this->logo_preview = $this->parametres->logo;
        }
    }

    public function save()
    {
        $data = $this->validate([
            'nom_societe' => 'required|string',
            'slogan' => 'nullable|string',
            'adresse' => 'nullable|string',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
            'devise' => 'required|string',
            'logo' => 'nullable|image|max:1024',
        ]);

        // Gestion du logo
        if ($this->logo instanceof \Livewire\TemporaryUploadedFile) {
            $data['logo'] = $this->logo->store('logos', 'public');
        }

        // Sauvegarde ou mise à jour
        ParametreGeneral::updateOrCreate(
            ['id' => $this->parametres->id ?? null],
            $data
        );

        // Recharger les données mises à jour
        $this->parametres = ParametreGeneral::first();
        $this->logo_preview = $this->parametres->logo ?? null;

        session()->flash('success', 'Paramètres mis à jour avec succès !');
        //$this->dispatchBrowserEvent('success', ['message' => 'Paramètres mis à jour avec succès !']);
        //$this->dispatchBrowserEvent('error', ['message' => 'Une erreur est survenue.']);


    }

    public function resetForm()
    {
        if ($this->parametres) {
            $this->fill($this->parametres->toArray());
            $this->logo = null;
            $this->logo_preview = $this->parametres->logo ?? null;
        } else {
            $this->reset([
                'nom_societe', 'slogan', 'adresse', 'email',
                'telephone', 'devise', 'logo', 'logo_preview'
            ]);
        }
    }

    public function render()
    {
        return view('livewire.parametres-generaux-component');
    }
}
