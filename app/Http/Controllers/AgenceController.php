<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class AgenceController extends Controller
{
    public function index()
    {
        $agences = Agence::with('compteComptable')->latest()->get();
        return view('agences.index', compact('agences'));
    }

    public function create()
    {
        $comptes = CompteComptable::all();
        return view('agences.create', compact('comptes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
        ]);

        Agence::create($request->all());

        return redirect()->route('agences.index')->with('success', 'Agence ajoutée avec succès.');
    }

    public function edit(Agence $agence)
    {
        $comptes = CompteComptable::all();
        return view('agences.edit', compact('agence', 'comptes'));
    }

    public function update(Request $request, Agence $agence)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
        ]);

        $agence->update($request->all());

        return redirect()->route('agences.index')->with('success', 'Agence mise à jour avec succès.');
    }

    public function destroy(Agence $agence)
    {
        $agence->delete();
        return redirect()->route('agences.index')->with('success', 'Agence supprimée avec succès.');
    }
}
