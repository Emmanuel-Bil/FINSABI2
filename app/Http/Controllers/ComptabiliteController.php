<?php

namespace App\Http\Controllers;

use App\Models\ClasseComptable;
use App\Models\CategorieComptable;
use App\Models\SousCategorieComptable;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class ComptabiliteController extends Controller
{
    public function index()
    {
        $classes = ClasseComptable::with('categories.sousCategories.comptes')->get();
        return view('comptabilite.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'data' => 'required|array',
        ]);

        switch ($validated['type']) {
            case 'classe':
                ClasseComptable::create($validated['data']);
                break;
            case 'categorie':
                CategorieComptable::create($validated['data']);
                break;
            case 'sous_categorie':
                SousCategorieComptable::create($validated['data']);
                break;
            case 'compte':
                CompteComptable::create($validated['data']);
                break;
        }

        return redirect()->route('comptabilite.index')->with('success', 'Ajout réussi !');

    }

    public function update(Request $request, $type, $id)
    {
        $data = $request->validate([
            'code' => 'nullable|string',
            'intitule' => 'nullable|string',
            'numero' => 'nullable|string',
            'libelle' => 'nullable|string',
        ]);

        switch ($type) {
            case 'classe':
                ClasseComptable::findOrFail($id)->update($data);
                break;
            case 'categorie':
                CategorieComptable::findOrFail($id)->update($data);
                break;
            case 'sous_categorie':
                SousCategorieComptable::findOrFail($id)->update($data);
                break;
            case 'compte':
                CompteComptable::findOrFail($id)->update($data);
                break;
        }

        return redirect()->back()->with('success', 'Modifié avec succès');
    }

    public function destroy($type, $id)
    {
        switch ($type) {
            case 'classe':
                ClasseComptable::destroy($id);
                break;
            case 'categorie':
                CategorieComptable::destroy($id);
                break;
            case 'sous_categorie':
                SousCategorieComptable::destroy($id);
                break;
            case 'compte':
                CompteComptable::destroy($id);
                break;
        }

        return redirect()->back()->with('success', 'Supprimé avec succès');
    }
}
