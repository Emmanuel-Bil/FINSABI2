<?php

namespace App\Http\Controllers;

use App\Models\Quartier;
use App\Models\Ville;
use Illuminate\Http\Request;

class QuartierController extends Controller
{
    public function index()
    {
        $quartiers = Quartier::with('ville')->latest()->get();
        return view('quartiers.index', compact('quartiers'));
    }

    public function create()
    {
        $villes = Ville::all();
        return view('quartiers.create', compact('villes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ville_id' => 'required|exists:villes,id',
        ]);

        Quartier::create($request->all());

        return redirect()->route('quartiers.index')->with('success', 'Quartier ajouté avec succès.');
    }

    public function edit(Quartier $quartier)
    {
        $villes = Ville::all();
        return view('quartiers.edit', compact('quartier', 'villes'));
    }

    public function update(Request $request, Quartier $quartier)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ville_id' => 'required|exists:villes,id',
        ]);

        $quartier->update($request->all());

        return redirect()->route('quartiers.index')->with('success', 'Quartier mis à jour avec succès.');
    }

    public function destroy(Quartier $quartier)
    {
        $quartier->delete();

        return redirect()->route('quartiers.index')->with('success', 'Quartier supprimé avec succès.');
    }
}
