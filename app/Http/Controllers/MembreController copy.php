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
        // Validation
        $validated = $request->validate([
            // --- CHAMPS MEMBRE ---
            'nom' => 'nullable|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'contact1' => 'nullable|string|max:20',
            'contact2' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'photo' => 'nullable|image|max:2048',
            'type_piece' => 'nullable|string|max:50',
            'numero_piece' => 'nullable|string|max:50',
            'date_prod_piece' => 'nullable|date',
            'date_expi_piece' => 'nullable|date',
            'parents' => 'nullable|string|max:255',
            'ayants_droit' => 'nullable|string|max:255',
            'quartier_id' => 'nullable|integer|exists:quartiers,id',
            'compte_comptable_id' => 'nullable|integer|exists:comptes_comptables,id',
            'profession' => 'nullable|string|max:255',
            'domicile_statut' => 'nullable|string|max:50',
            'duree_domicile' => 'nullable|integer',
            'categorie_age' => 'nullable|string|max:50',
            'sexe' => 'nullable|string|max:10',
            'civilite' => 'nullable|string|max:50',
            'situation_matrimoniale' => 'nullable|string|max:50',
            'nom_epoux_se' => 'nullable|string|max:255',
            'type_membre' => 'required|in:physique,moral,groupement',
            'heritiers' => 'nullable|array',

            // --- CHAMPS MORAL ---
            'nom_entreprise' => 'nullable|string|max:255',
            'rccm' => 'nullable|string|max:50',
            'annee_creation' => 'nullable|digits:4',
            'contact_entreprise' => 'nullable|string|max:20',
            'email_entreprise' => 'nullable|email|max:255',
            'adresse_geo' => 'nullable|string|max:255',

            // --- CHAMPS GROUPEMENT ---
            'nom_groupement' => 'nullable|string|max:255',
            'numero_enregistrement' => 'nullable|string|max:50',
            'date_creation' => 'nullable|date',
            'contact_groupement' => 'nullable|string|max:20',
            'email_groupement' => 'nullable|email|max:255',
            'adresse_geo_groupement' => 'nullable|string|max:255',

            // --- MEMBRES GROUPEMENT ---
            'membres_groupement' => 'nullable|array',
            'membres_groupement.*.nom' => 'nullable|string|max:255',
            'membres_groupement.*.prenom' => 'nullable|string|max:255',
            'membres_groupement.*.date_naissance' => 'nullable|date',
            'membres_groupement.*.contact' => 'nullable|string|max:20',
            'membres_groupement.*.photo' => 'nullable|image|max:2048',
            'membres_groupement.*.type_piece' => 'nullable|string|max:50',
            'membres_groupement.*.numero_piece' => 'nullable|string|max:50',
            'membres_groupement.*.date_emission' => 'nullable|date',
            'membres_groupement.*.date_expiration' => 'nullable|date',

            // --- PERSONNES LIÉES ---
            'personnes_liees' => 'nullable|array',
            'personnes_liees.*.nom' => 'nullable|string|max:255',
            'personnes_liees.*.prenom' => 'nullable|string|max:255',
            'personnes_liees.*.date_naissance' => 'nullable|date',
            'personnes_liees.*.contact' => 'nullable|string|max:20',
            'personnes_liees.*.photo' => 'nullable|image|max:2048',
            'personnes_liees.*.type_piece' => 'nullable|string|max:50',
            'personnes_liees.*.numero_piece' => 'nullable|string|max:50',
            'personnes_liees.*.date_emission' => 'nullable|date',
            'personnes_liees.*.date_expiration' => 'nullable|date',
        ]);

        // Séparer données Membre / annexes
        $membreData = collect($validated)->except(['membres_groupement', 'personnes_liees'])->toArray();

        // Upload photo du membre
        if ($request->hasFile('photo')) {
            $membreData['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // Création du membre principal
        $membre = Membre::create($membreData);

        // Si GROUPEMENT → enregistrer membres
        if (!empty($validated['membres_groupement'])) {
            foreach ($validated['membres_groupement'] as $mg) {
                if (!empty($mg['photo']) && $mg['photo'] instanceof \Illuminate\Http\UploadedFile) {
                    $mg['photo'] = $mg['photo']->store('photos', 'public');
                }
                $mg['membre_id'] = $membre->id;
                $membre->membresGroupement()->create($mg);
            }
        }

        // Si MORAL → enregistrer personnes liées
        if (!empty($validated['personnes_liees'])) {
            foreach ($validated['personnes_liees'] as $pl) {
                if (!empty($pl['photo']) && $pl['photo'] instanceof \Illuminate\Http\UploadedFile) {
                    $pl['photo'] = $pl['photo']->store('photos', 'public');
                }
                $pl['membre_id'] = $membre->id;
                $membre->personnesLiees()->create($pl);
            }
        }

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

    public function getFormPartial($type)
{
    if (in_array($type, ['physique', 'groupement', 'moral'])) {
        return view("membres.partials.form-$type")->render();
    }

    return '';
}

}
