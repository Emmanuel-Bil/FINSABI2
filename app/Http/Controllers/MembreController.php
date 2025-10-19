<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    // Affiche la liste des membres
    public function index()
    {
        $membres = Membre::latest()->paginate(10);
        return view('membres.index', compact('membres'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.create', compact('quartiers', 'comptes'));
    }

    // Enregistre un nouveau membre
    public function store(Request $request)
    {

        //dd($request->all());
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string',
            'contact1' => 'required|string',
            'contact2' => 'nullable|string',
            'email' => 'nullable|email',
            'type_piece' => 'nullable|string',
            'numero_piece' => 'nullable|string',
            'date_prod_piece' => 'nullable|date',
            'date_expi_piece' => 'nullable|date',
            'parents' => 'nullable|string',
            'ayants_droit' => 'nullable|string',
            'quartier_id' => 'nullable|exists:quartiers,id',
            'compte_comptable_id' => 'nullable|exists:comptes_comptables,id',
            'profession' => 'nullable|string',
            'domicile_statut' => 'nullable|string',
            'duree_domicile' => 'nullable|integer',
            'categorie_age' => 'nullable|string',
            'sexe' => 'nullable|in:masculin,feminin',
            'civilite' => 'nullable|string',
            'situation_matrimoniale' => 'nullable|string',
            'nom_epoux_se' => 'nullable|string',
            'heritiers' => 'nullable|json',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Upload de la photo si présente
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Membre::create($data);

        return redirect()->route('membres.index')->with('success', 'Membre ajouté avec succès.');
    }

    // Affiche un membre
    public function show(Membre $membre)
    {
        return view('membres.show', compact('membre'));
    }

    // Affiche le formulaire d'édition
    public function edit(Membre $membre)
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.edit', compact('membre', 'quartiers', 'comptes'));
    }

    // Met à jour les infos du membre
    public function update(Request $request, Membre $membre)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            // ... même validation que dans store()
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $membre->update($data);

        return redirect()->route('membres.index')->with('success', 'Membre mis à jour.');
    }

    // Supprime un membre
    public function destroy(Membre $membre)
    {
        $membre->delete();
        return redirect()->route('membres.index')->with('success', 'Membre supprimé.');
    }
    /* public function getFormPartial($type)
    {
        if (in_array($type, ['physique', 'groupement', 'moral'])) {
            return view("membres.partials.form-$type")->render();
        }

        return '';
    }*/

}
