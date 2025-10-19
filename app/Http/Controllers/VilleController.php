<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ville;   // ✅ Import du modèle Ville
use App\Models\Pays;    // ✅ Import du modèle Pays
class VilleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $villes = Ville::with('pays')->get();
        return view('villes.index', compact('villes'));
    }


    /**
     * Show the form for creating a new resource.
     */
  
    public function create()
    {
        $pays = \App\Models\Pays::all();
        return view('villes.create', compact('pays'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'pays_id' => 'required|exists:pays,id',
        ]);

        \App\Models\Ville::create($request->all());

        return redirect()->route('villes.index')->with('success', 'Ville ajoutée.');
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $ville = Ville::with('pays')->findOrFail($id);
        return view('villes.show', compact('ville'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $ville = Ville::findOrFail($id);
        $pays = Pays::all();
        return view('villes.edit', compact('ville', 'pays'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required',
            'pays_id' => 'required|exists:pays,id',
        ]);

        $ville = Ville::findOrFail($id);
        $ville->update($request->all());

        return redirect()->route('villes.index')->with('success', 'Ville mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $ville = Ville::findOrFail($id);
        $ville->delete();

        return redirect()->route('villes.index')->with('success', 'Ville supprimée.');
    }
}
