<?php

namespace App\Livewire;

use Livewire\Component;

class TestLivewire extends Component
{
    public $message = 'Hello Livewire';
    public $inputValue;

    public function save()
    {
        $this->message = '✅ Bouton cliqué avec succès !';
    }

    public function submitForm()
    {
        $this->message = '📨 Formulaire soumis avec : ' . $this->inputValue;
    }

    public function render()
    {
        return view('livewire.test-livewire')
            ->extends('adminlte::page')
            ->section('content');
    }
}

