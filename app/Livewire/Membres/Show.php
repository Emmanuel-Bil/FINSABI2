<?php


namespace App\Livewire\Membres;

use App\Models\Membre;
use Livewire\Component;

class Show extends Component
{
    public $membre;

    public function mount($id)
    {
        $this->membre = Membre::with(['quartier', 'compteComptable'])->findOrFail($id);
    }

   public function render()
    {
        return view('livewire.membres.show')
            ->extends('adminlte::page')
            ->section('title', '👤 Détails du membre')
            ->section('content');
    }
}

