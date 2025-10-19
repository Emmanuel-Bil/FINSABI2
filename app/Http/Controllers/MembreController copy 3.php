<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Quartier;
use App\Models\CompteComptable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MembreController extends Controller
{

    public function index()
    {
        $membres = Membre::latest()->paginate(10);
        return view('membres.index', compact('membres'));
    }
    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.create', compact('quartiers', 'comptes'));
    }

    /**
     * Enregistre un nouveau membre.
     */
    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        DB::beginTransaction();
        try {
            // 📌 Sauvegarde de la photo principale si présente
            if ($request->hasFile('photo')) {
                $validated['photo'] = $request->file('photo')->store('photos', 'public');
            }

            // 📌 Création du membre principal
            $membre = Membre::create($validated);

            // 📌 Gestion des sous-éléments selon type
            if ($request->type_membre === 'moral' && $request->personnes_liees) {
                foreach ($request->personnes_liees as $pl) {
                    if (!empty($pl['nom'])) {
                        if (!empty($pl['photo']) && $pl['photo'] instanceof \Illuminate\Http\UploadedFile) {
                            $pl['photo'] = $pl['photo']->store('photos', 'public');
                        }
                        $pl['membre_id'] = $membre->id;
                        PersonneLiee::create($pl);
                    }
                }
            }

            if ($request->type_membre === 'groupement' && $request->membres_groupement) {
                foreach ($request->membres_groupement as $mg) {
                    if (!empty($mg['nom'])) {
                        if (!empty($mg['photo']) && $mg['photo'] instanceof \Illuminate\Http\UploadedFile) {
                            $mg['photo'] = $mg['photo']->store('photos', 'public');
                        }
                        $mg['membre_id'] = $membre->id;
                        MembreGroupement::create($mg);
                    }
                }
            }

            DB::commit();
            return redirect()->route('membres.index')->with('success', 'Membre créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function validateData(Request $request, $id = null)
    {
        // Détecter type
        $type = $request->input('type_membre');

        // Règles communes
        $rules = [
            'type_membre' => 'required|in:physique,moral,groupement',
            'photo' => 'nullable|image|max:2048',
            'heritiers' => 'nullable|json', // on gère la conversion après
        ];

        // Physique
        if ($type === 'physique') {
            $rules = array_merge($rules, [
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
            ]);
        }

        // Moral
        if ($type === 'moral') {
            $rules = array_merge($rules, [
                'nom_entreprise' => 'required|string',
                'rccm' => 'required|string',
                'annee_creation' => 'required|integer',
                'contact_entreprise' => 'required|string',
                'email_entreprise' => 'nullable|email',
                'adresse_geo' => 'nullable|string',
                'personnes_liees' => 'nullable|json',
                'personnes_liees.*.nom' => 'required_with:personnes_liees|string',
                'personnes_liees.*.prenom' => 'nullable|string',
                'personnes_liees.*.date_naissance' => 'nullable|date',
                'personnes_liees.*.contact' => 'nullable|string',
                'personnes_liees.*.photo' => 'nullable|image|max:2048',
                'personnes_liees.*.type_piece' => 'nullable|string',
                'personnes_liees.*.numero_piece' => 'nullable|string',
                'personnes_liees.*.date_emission' => 'nullable|date',
                'personnes_liees.*.date_expiration' => 'nullable|date',
            ]);
        }

        // Groupement
        if ($type === 'groupement') {
            $rules = array_merge($rules, [
                'nom_groupement' => 'required|string',
                'numero_enregistrement' => 'required|string',
                'date_creation' => 'required|date',
                'contact_groupement' => 'required|string',
                'email_groupement' => 'nullable|email',
                'adresse_geo_groupement' => 'nullable|string',
                'membres_groupement' => 'nullable|json',
                'membres_groupement.*.nom' => 'required_with:membres_groupement|string',
                'membres_groupement.*.prenom' => 'nullable|string',
                'membres_groupement.*.date_naissance' => 'nullable|date',
                'membres_groupement.*.contact' => 'nullable|string',
                'membres_groupement.*.photo' => 'nullable|image|max:2048',
                'membres_groupement.*.type_piece' => 'nullable|string',
                'membres_groupement.*.numero_piece' => 'nullable|string',
                'membres_groupement.*.date_emission' => 'nullable|date',
                'membres_groupement.*.date_expiration' => 'nullable|date',
            ]);
        }

        $validated = $request->validate($rules);

        // 📌 Conversion heritiers si chaîne
        if (isset($validated['heritiers']) && is_string($validated['heritiers'])) {
            $decoded = json_decode($validated['heritiers'], true);
            $validated['heritiers'] = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }

        return $validated;
    }



    public function edit(Membre $membre)
    {
        $quartiers = Quartier::all();
        $comptes = CompteComptable::all();
        return view('membres.edit', compact('membre', 'quartiers', 'comptes'));
    }

    public function update(Request $request, Membre $membre)
{
    $validated = $this->validateData($request, $membre->id);

    DB::beginTransaction();
    try {
        // 📌 Mise à jour photo principale
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // 📌 Mise à jour des infos principales
        $membre->update($validated);

        // 📌 On vide et on recrée les relations selon type
        if ($request->type_membre === 'moral') {
            $membre->personnesLiees()->delete();
            if ($request->personnes_liees) {
                foreach ($request->personnes_liees as $pl) {
                    if (!empty($pl['nom'])) {
                        if (!empty($pl['photo']) && $pl['photo'] instanceof \Illuminate\Http\UploadedFile) {
                            $pl['photo'] = $pl['photo']->store('photos', 'public');
                        }
                        $pl['membre_id'] = $membre->id;
                        PersonneLiee::create($pl);
                    }
                }
            }
        }

        if ($request->type_membre === 'groupement') {
            $membre->membresGroupement()->delete();
            if ($request->membres_groupement) {
                foreach ($request->membres_groupement as $mg) {
                    if (!empty($mg['nom'])) {
                        if (!empty($mg['photo']) && $mg['photo'] instanceof \Illuminate\Http\UploadedFile) {
                            $mg['photo'] = $mg['photo']->store('photos', 'public');
                        }
                        $mg['membre_id'] = $membre->id;
                        MembreGroupement::create($mg);
                    }
                }
            }
        }

        DB::commit();
        return redirect()->route('membres.index')->with('success', 'Membre mis à jour avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => $e->getMessage()]);
    }
}


}
