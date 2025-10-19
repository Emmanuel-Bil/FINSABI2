<?php

namespace App\Http\Controllers;

use App\Models\Annee;
use Illuminate\Http\Request;

class AnneeController extends Controller
{
    public function index()
    {
        $annees = Annee::all();
        return view('annees.index', compact('annees'));
    }

    public function create()
    {
        return view('annees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'annee' => 'required|unique:annees',
        ]);

        Annee::create($request->only('annee'));

        return redirect()->route('annees.index')->with('success', 'Année enregistrée.');
    }

    public function edit(Annee $annee)
    {
        return view('annees.edit', compact('annee'));
    }

    public function update(Request $request, Annee $annee)
    {
        $request->validate([
            'annee' => 'required|unique:annees,annee,' . $annee->id,
        ]);

        $annee->update($request->only('annee'));

        return redirect()->route('annees.index')->with('success', 'Année mise à jour.');
    }

    public function destroy(Annee $annee)
    {
        $annee->delete();
        return redirect()->route('annees.index')->with('success', 'Année supprimée.');
    }
}
