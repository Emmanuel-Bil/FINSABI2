<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\CompteComptable;
use App\Models\User;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits = Produit::with('compteComptable')->latest()->paginate(10);
        return view('produits.index', compact('produits'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $comptes = CompteComptable::all();
        return view('produits.create', compact('comptes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|in:produit,service',
            'stock' => 'nullable|integer|min:0',
            'compte_comptable_id' => 'required|exists:comptes_comptables,id',
        ]);

        Produit::create($request->all());

        return redirect()->route('produits.index')->with('success', 'Produit créé avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
