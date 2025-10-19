<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Compte;
use App\Models\Tontine;
use App\Models\FraisOuverture;
use Illuminate\Http\Request;

class CompteController extends Controller
{
    public function formOuverture(Membre $membre)
    {
        $tontines = Tontine::all();
        $frais = FraisOuverture::where('actif', true)->get();

        return view('comptes.ouverture', compact('membre', 'tontines', 'frais'));
    }

    public function index()
    {
        $comptes = Compte::with('membre', 'compteComptable', 'tontine')->latest()->get();
        return view('comptes.index', compact('comptes'));
    }
}
